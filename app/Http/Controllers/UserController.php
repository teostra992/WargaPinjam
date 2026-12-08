<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('id', 'asc')->get();
        return view('admin.user.index', compact('users'));
    }

    public function store(Request $request)
    {
        $messages = [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'alamat.required' => 'Alamat tinggal warga wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar. Silakan gunakan email lain.',
            'image.image' => 'File harus berupa gambar.',
            'image.max' => 'Ukuran file gambar maksimal 1 MB.',
        ];

        $request->validate([
            'nama' => 'required|string|max:128',
            'alamat' => 'required|string',
            'email' => 'required|email|max:128|unique:users,email',
            'role_id' => 'required|in:1,2',
            'image' => 'nullable|image|mimes:jpeg,jpg,png|max:1024',
        ], $messages);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('profil-pic', 'public');
        } else {
            $imagePath = 'profil-pic/default.jpg';
        }

        $data = $request->only(['nama', 'alamat', 'email', 'role_id']);
        $data['image'] = $imagePath;
        $data['password'] = Hash::make('password'); // default password
        $data['is_active'] = 1;

        User::create($data);

        return redirect()->back()->with('success', 'Data warga/pengurus berhasil ditambahkan! Password default: password');
    }

    public function show(User $user)
    {
        return response()->json($user);
    }

    public function edit(User $user)
    {
        return response()->json($user);
    }

    public function update(Request $request, User $user)
    {
        $messages = [
            'nama.required' => 'Nama lengkap harus diisi.',
            'alamat.required' => 'Alamat harus diisi.',
            'image.image' => 'Gambar harus berupa file foto.',
            'image.max' => 'Ukuran file gambar maksimal 1 MB.',
        ];

        $request->validate([
            'nama' => 'required|string|max:128',
            'alamat' => 'required|string',
            'role_id' => 'required|in:1,2',
            'image' => 'nullable|image|mimes:jpeg,jpg,png|max:1024',
        ], $messages);

        $data = $request->only(['nama', 'alamat', 'role_id']);

        if ($request->hasFile('image')) {
            if ($request->oldImage && $request->oldImage !== 'profil-pic/default.jpg') {
                Storage::delete($request->oldImage);
            }
            $data['image'] = $request->file('image')->store('profil-pic', 'public');
        }

        $data['is_active'] = $request->input('status', 1);

        $user->update($data);

        return redirect()->back()->with('success', 'Data pengguna berhasil diupdate!');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->image && $user->image !== 'profil-pic/default.jpg') {
            Storage::delete($user->image);
        }

        $user->delete();

        return redirect()->back()->with('success', 'Pengguna berhasil dihapus.');
    }

    public function resetPassword(User $user)
    {
        $user->update([
            'password' => Hash::make('password'),
        ]);

        return redirect()->route('admin.master.user.index')->with('success', "Password untuk {$user->nama} berhasil direset menjadi 'password'.");
    }
}
