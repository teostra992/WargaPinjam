<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\User;
use App\Models\Booking;
use App\Models\Pinjam;
use Database\Seeders\UserSeeder;
use Database\Seeders\BarangSeeder;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class WargaPinjamFlowTest extends TestCase
{
    use DatabaseMigrations;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(UserSeeder::class);
        $this->seed(BarangSeeder::class);
    }

    public function test_public_catalog_can_be_accessed(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('WargaPinjam');
    }

    public function test_detail_buku_api(): void
    {
        $barang = Buku::first();
        $this->assertNotNull($barang);

        $response = $this->get('/detail-buku/' . $barang->id);
        $response->assertStatus(200);
        $response->assertJsonFragment([
            'id' => $barang->id,
            'judul_buku' => $barang->judul_buku,
        ]);
    }

    public function test_admin_dashboard_protected_from_guest(): void
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_admin_can_access_dashboard(): void
    {
        $admin = User::where('role_id', 1)->first();
        $this->assertNotNull($admin);

        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Selamat datang');
    }

    public function test_member_cannot_access_admin_dashboard(): void
    {
        $member = User::where('role_id', 2)->first();
        $this->assertNotNull($member);

        $response = $this->actingAs($member)->get('/admin/dashboard');
        $response->assertRedirect('/');
        $response->assertSessionHas('error');
    }

    public function test_member_complete_borrow_and_booking_flow(): void
    {
        $member = User::where('role_id', 2)->first();
        $barang = Buku::where('stok', '>', 0)->first();
        $this->assertNotNull($barang);

        $initialStock = $barang->stok;

        // 1. Member adds item to cart (temp)
        $addResponse = $this->actingAs($member)->post('/member/tambah-ke-keranjang', [
            'id' => $barang->id
        ]);
        $addResponse->assertRedirect('/');
        $addResponse->assertSessionHas('success');

        // Verify in temp table
        $this->assertDatabaseHas('temp', [
            'id_buku' => $barang->id,
            'id_user' => $member->id,
        ]);

        // 2. Member views cart
        $cartResponse = $this->actingAs($member)->get('/member/data-keranjang/' . $member->id);
        $cartResponse->assertStatus(200);
        $cartResponse->assertSee($barang->judul_buku);

        // 3. Member submits booking (Selesai Booking)
        $bookingResponse = $this->actingAs($member)->post('/member/simpan-booking', [
            'id' => $member->id
        ]);
        $bookingResponse->assertSessionHas('success');

        // Check booking created and temp cleared
        $this->assertDatabaseMissing('temp', [
            'id_user' => $member->id,
        ]);

        $booking = Booking::where('id_user', $member->id)->orderBy('id', 'desc')->first();
        $this->assertNotNull($booking);
        $this->assertStringStartsWith('B', $booking->id_booking);

        // Check stock reduced
        $barang->refresh();
        $this->assertEquals($initialStock - 1, $barang->stok);
        $this->assertEquals(1, $barang->dibooking);

        // 4. Member views booking details
        $viewBooking = $this->actingAs($member)->get('/member/data-booking/' . $member->id);
        $viewBooking->assertStatus(200);
        $viewBooking->assertSee($booking->id_booking);

        // 5. Member downloads booking PDF
        $pdfResponse = $this->actingAs($member)->get('/member/booking-pdf/' . $member->id);
        $pdfResponse->assertStatus(200);
        $this->assertEquals('application/pdf', $pdfResponse->headers->get('content-type'));

        // 6. Admin processes booking into loan (Proses Pinjam)
        $admin = User::where('role_id', 1)->first();
        $loanResponse = $this->actingAs($admin)->post('/admin/transaksi/peminjaman', [
            'id_booking' => $booking->id_booking,
            'denda' => [5000],
            'lama' => [3],
        ]);
        $loanResponse->assertRedirect(route('admin.transaksi.booking.index'));

        // Check pinjam record created and booking deleted
        $pinjam = Pinjam::where('id_booking', $booking->id_booking)->first();
        $this->assertNotNull($pinjam);
        $this->assertStringStartsWith('P', $pinjam->no_pinjam);

        $this->assertDatabaseMissing('booking', [
            'id_booking' => $booking->id_booking,
        ]);

        // Stock check: dibooking decremented, dipinjam incremented
        $barang->refresh();
        $this->assertEquals(0, $barang->dibooking);
        $this->assertEquals(1, $barang->dipinjam);

        // 7. Member views active loans (Sedang Pinjam)
        $sedangPinjamResponse = $this->actingAs($member)->get('/member/sedang-pinjam/' . $member->id);
        $sedangPinjamResponse->assertStatus(200);
        $sedangPinjamResponse->assertSee($pinjam->no_pinjam);

        // 8. Admin returns item (Kembalikan Buku/Barang)
        $returnResponse = $this->actingAs($admin)->put(
            "/admin/transaksi/pinjam/kembalikanBuku/{$pinjam->no_pinjam}/{$barang->id}"
        );
        $returnResponse->assertRedirect();
        $returnResponse->assertSessionHas('success');

        // Stock check: dipinjam decremented, stok restored
        $barang->refresh();
        $this->assertEquals(0, $barang->dipinjam);
        $this->assertEquals($initialStock, $barang->stok);

        // 9. Member views loan history
        $historyResponse = $this->actingAs($member)->get('/member/riwayat-pinjam/' . $member->id);
        $historyResponse->assertStatus(200);
        $historyResponse->assertSee($pinjam->no_pinjam);
    }

    public function test_admin_can_create_and_edit_barang_with_simplified_form(): void
    {
        $admin = User::where('role_id', 1)->first();
        $kategori = Kategori::first();

        // 1. Tambah Barang Baru (tanpa field pengarang / dipinjam / dibooking manual)
        $responseCreate = $this->actingAs($admin)->post('/admin/master/buku', [
            'judul_buku' => 'Mesin Rumput Honda GXV160',
            'id_kategori' => $kategori->id,
            'stok' => 5,
            'penerbit' => 'Gudang RW 03',
            'isbn' => 'INV-MSN-001',
            'tahun_terbit' => 2026,
            'dipinjam' => 0,
            'dibooking' => 0,
        ]);

        $responseCreate->assertRedirect(route('admin.master.buku.index'));
        $this->assertDatabaseHas('buku', [
            'judul_buku' => 'Mesin Rumput Honda GXV160',
            'stok' => 5,
            'pengarang' => '-',
        ]);

        $barang = Buku::where('judul_buku', 'Mesin Rumput Honda GXV160')->first();

        // 2. Edit Barang
        $responseUpdate = $this->actingAs($admin)->put('/admin/master/barang/' . $barang->id, [
            'judul_buku' => 'Mesin Rumput Honda GXV160 (Update)',
            'id_kategori' => $kategori->id,
            'stok' => 4,
            'penerbit' => 'Gudang RW 03 - Siap Pakai',
            'isbn' => 'INV-MSN-001',
            'tahun_terbit' => 2026,
            'dipinjam' => 0,
            'dibooking' => 0,
        ]);

        $responseUpdate->assertRedirect(route('admin.master.buku.index'));
        $this->assertDatabaseHas('buku', [
            'id' => $barang->id,
            'judul_buku' => 'Mesin Rumput Honda GXV160 (Update)',
            'stok' => 4,
        ]);

        // 3. Create page prefills automatic code & store generates one when omitted
        $responseCreatePage = $this->actingAs($admin)->get('/admin/master/barang/create');
        $responseCreatePage->assertStatus(200);
        $responseCreatePage->assertSee('BRG-');

        $responseAjaxKode = $this->actingAs($admin)->get('/admin/master/barang-generate-kode');
        $responseAjaxKode->assertStatus(200)
            ->assertJsonStructure(['kode']);
        $this->assertMatchesRegularExpression('/^BRG-\d{3,}$/', $responseAjaxKode->json('kode'));

        $responseAutoCode = $this->actingAs($admin)->post('/admin/master/barang', [
            'judul_buku' => 'Tangga Lipat Otomatis',
            'id_kategori' => $kategori->id,
            'stok' => 2,
            'tahun_terbit' => 2026,
        ]);

        $responseAutoCode->assertRedirect(route('admin.master.buku.index'));
        $createdAuto = Buku::where('judul_buku', 'Tangga Lipat Otomatis')->first();
        $this->assertNotNull($createdAuto);
        $this->assertMatchesRegularExpression('/^BRG-\d{3,}$/', $createdAuto->isbn);
    }
}
