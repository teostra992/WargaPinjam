<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Pinjam;
use App\Models\PinjamDetail;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Buku::count();
        $totalKategori = Kategori::count();
        $totalWarga = User::where('role_id', 2)->count();
        $totalDipinjam = PinjamDetail::where('status', 'Pinjam')->count();
        $totalBooking = Booking::count();
        
        $recentPinjam = Pinjam::with(['pinjam_detail.buku', 'anggota'])
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        $barangPopuler = Buku::orderBy('dipinjam', 'desc')->take(4)->get();

        return view('admin.dashboard', compact(
            'totalBarang',
            'totalKategori',
            'totalWarga',
            'totalDipinjam',
            'totalBooking',
            'recentPinjam',
            'barangPopuler'
        ));
    }

    public function tampilProfil()
    {
        return view('admin.profil');
    }

    public function updateProfil(Request $request)
    {
        $messages = [
            'nama.required' => 'Nama lengkap harus diisi.',
            'alamat.required' => 'Alamat harus diisi.',
            'image.image' => 'Gambar harus berupa file image.',
            'image.max' => 'Maksimal ukuran file 1 MB.',
        ];

        $validatedData = $request->validate([
            'nama' => 'required|string|max:128',
            'alamat' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,jpg,png|file|max:1024',
        ], $messages);

        if ($request->file('image')) {
            if ($request->oldImage && $request->oldImage !== 'profil-pic/default.jpg') {
                Storage::delete($request->oldImage);
            }
            $validatedData['image'] = $request->file('image')->store('profil-pic', 'public');
        }

        User::where('id', Auth::user()->id)->update($validatedData);

        return redirect()->route('admin.profil')->with('success', 'Profil admin berhasil diperbarui.');
    }

    public function tampilGantiPassword()
    {
        return view('admin.ganti_password');
    }

    public function updateGantiPassword(Request $request)
    {
        $messages = [
            'password_saat_ini.required' => 'Password saat ini harus diisi.',
            'password_saat_ini.min' => 'Minimal 8 karakter.',
            'password_baru.required' => 'Password baru harus diisi.',
            'password_baru.min' => 'Minimal 8 karakter.',
            'konfirmasi_password.required' => 'Konfirmasi password harus diisi.',
            'konfirmasi_password.min' => 'Minimal 8 karakter.',
            'konfirmasi_password.same' => 'Password baru dan konfirmasi password tidak cocok.',
        ];

        $request->validate([
            'password_saat_ini' => 'required|string|min:8',
            'password_baru' => 'required|string|min:8',
            'konfirmasi_password' => 'required|string|min:8|same:password_baru',
        ], $messages);

        if (!Hash::check($request->password_saat_ini, Auth::user()->password)) {
            return redirect()->back()->with('error', 'Gagal, password saat ini salah.');
        }

        User::where('id', Auth::user()->id)->update([
            'password' => Hash::make($request->password_baru),
        ]);

        return redirect()->route('admin.ganti-password')->with('success', 'Password admin berhasil diupdate.');
    }
}
