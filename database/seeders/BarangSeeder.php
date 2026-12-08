<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Buku;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $kategoriList = [
            'Tenda & Perlengkapan Acara',
            'Perkakas & Alat Pertukangan',
            'Sound System & Audio Visual',
            'Kebersihan & Sanitasi Lingkungan',
            'Olahraga & Rekreasi Warga',
            'Medis & Tanggap Darurat',
        ];

        $kategoriModels = [];
        foreach ($kategoriList as $nama) {
            $kategoriModels[$nama] = Kategori::firstOrCreate(['nama_kategori' => $nama]);
        }

        $items = [
            [
                'judul_buku' => 'Tenda Terop Pesta 4x6 Meter',
                'id_kategori' => $kategoriModels['Tenda & Perlengkapan Acara']->id,
                'pengarang' => 'Safari Canopy Rangka Besi',
                'penerbit' => 'Gudang RW - Sangat Bagus',
                'tahun_terbit' => 2024,
                'isbn' => 'BRG-TND-001',
                'stok' => 4,
                'dipinjam' => 0,
                'dibooking' => 0,
                'image' => 'cover-buku/tenda.jpg',
            ],
            [
                'judul_buku' => 'Kursi Lipat Futura (Set 20 Unit)',
                'id_kategori' => $kategoriModels['Tenda & Perlengkapan Acara']->id,
                'pengarang' => 'Futura Classic Stainless',
                'penerbit' => 'Balai Warga RT 05 - Baik',
                'tahun_terbit' => 2023,
                'isbn' => 'BRG-KRS-002',
                'stok' => 6,
                'dipinjam' => 0,
                'dibooking' => 0,
                'image' => 'cover-buku/kursi.jpg',
            ],
            [
                'judul_buku' => 'Mesin Bor Listrik Impact 13mm',
                'id_kategori' => $kategoriModels['Perkakas & Alat Pertukangan']->id,
                'pengarang' => 'Bosch GSB 550 Professional',
                'penerbit' => 'Pos Kamling RT 05 - Siap Pakai',
                'tahun_terbit' => 2024,
                'isbn' => 'BRG-BOR-003',
                'stok' => 3,
                'dipinjam' => 0,
                'dibooking' => 0,
                'image' => 'cover-buku/bor.jpg',
            ],
            [
                'judul_buku' => 'Genset Listrik Silent 3500 Watt',
                'id_kategori' => $kategoriModels['Perkakas & Alat Pertukangan']->id,
                'pengarang' => 'Honda ER2500 4-Stroke',
                'penerbit' => 'Rumah Pengurus RW - Normal',
                'tahun_terbit' => 2023,
                'isbn' => 'BRG-GEN-004',
                'stok' => 2,
                'dipinjam' => 0,
                'dibooking' => 0,
                'image' => 'cover-buku/genset.jpg',
            ],
            [
                'judul_buku' => 'Mesin Fogging Nyamuk DBD Portable',
                'id_kategori' => $kategoriModels['Kebersihan & Sanitasi Lingkungan']->id,
                'pengarang' => 'Tasco KB-250 Mini Fogger',
                'penerbit' => 'Posko Kesehatan Warga - Sangat Baik',
                'tahun_terbit' => 2024,
                'isbn' => 'BRG-FOG-005',
                'stok' => 2,
                'dipinjam' => 0,
                'dibooking' => 0,
                'image' => 'cover-buku/fogging.jpg',
            ],
            [
                'judul_buku' => 'Portable PA Sound System & 2 Mic Wireless',
                'id_kategori' => $kategoriModels['Sound System & Audio Visual']->id,
                'pengarang' => 'Baretone BT-3H1515BWR 15 Inch',
                'penerbit' => 'Balai Pertemuan - Sangat Bagus',
                'tahun_terbit' => 2024,
                'isbn' => 'BRG-SND-006',
                'stok' => 3,
                'dipinjam' => 0,
                'dibooking' => 0,
                'image' => 'cover-buku/sound.jpg',
            ],
            [
                'judul_buku' => 'Tangga Lipat Aluminium Teleskopik 3.8 Meter',
                'id_kategori' => $kategoriModels['Perkakas & Alat Pertukangan']->id,
                'pengarang' => 'Krisbow Heavy Duty 150kg',
                'penerbit' => 'Gudang RW - Normal',
                'tahun_terbit' => 2023,
                'isbn' => 'BRG-TGG-007',
                'stok' => 3,
                'dipinjam' => 0,
                'dibooking' => 0,
                'image' => 'cover-buku/tangga.jpg',
            ],
            [
                'judul_buku' => 'Mesin Potong Rumput Gendong 2 Tak',
                'id_kategori' => $kategoriModels['Kebersihan & Sanitasi Lingkungan']->id,
                'pengarang' => 'Stihl FR-3001 Backpack Brushcutter',
                'penerbit' => 'Pos Kamling RW - Bagus',
                'tahun_terbit' => 2024,
                'isbn' => 'BRG-RMP-008',
                'stok' => 3,
                'dipinjam' => 0,
                'dibooking' => 0,
                'image' => 'cover-buku/potong_rumput.jpg',
            ],
            [
                'judul_buku' => 'Tensimeter Digital & Tas Pertolongan Medis P3K',
                'id_kategori' => $kategoriModels['Medis & Tanggap Darurat']->id,
                'pengarang' => 'Omron HEM-7120 + First Aid Kit',
                'penerbit' => 'Posyandu Teratai - Baru',
                'tahun_terbit' => 2024,
                'isbn' => 'BRG-MDS-009',
                'stok' => 4,
                'dipinjam' => 0,
                'dibooking' => 0,
                'image' => 'cover-buku/tensi.jpg',
            ],
        ];

        foreach ($items as $item) {
            Buku::firstOrCreate(['isbn' => $item['isbn']], $item);
        }
    }
}
