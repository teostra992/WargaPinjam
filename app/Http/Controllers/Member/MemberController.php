<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::with('kategori');

        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        if ($request->filled('cari')) {
            $q = $request->cari;
            $query->where(function ($sub) use ($q) {
                $sub->where('judul_buku', 'like', "%{$q}%")
                    ->orWhere('pengarang', 'like', "%{$q}%")
                    ->orWhere('penerbit', 'like', "%{$q}%")
                    ->orWhere('isbn', 'like', "%{$q}%");
            });
        }

        $buku = $query->orderBy('id', 'desc')->paginate(12)->withQueryString();
        $kategori = Kategori::withCount('buku')->get();

        return view('member.index', compact('buku', 'kategori'));
    }

    public function detailBuku(Buku $buku)
    {
        $detailBuku = Buku::with('kategori')->find($buku->id);
        return response()->json($detailBuku);
    }

    public function tampilProfil()
    {
        return view('member.profil');
    }

    public function updateProfil(Request $request)
    {
        $messages = [
            'nama.required' => 'Nama lengkap harus diisi.',
            'alamat.required' => 'Alamat harus diisi.',
            'image.image' => 'Gambar harus berupa file gambar.',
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

        return redirect()->route('member.profil')->with('success', 'Profilmu berhasil diupdate.');
    }

    public function tampilGantiPassword()
    {
        return view('member.ganti_password');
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
            'konfirmasi_password.same' => 'Password dan konfirmasi password tidak cocok.',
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

        return redirect()->route('member.ganti-password')->with('success', 'Password berhasil diupdate.');
    }
}
