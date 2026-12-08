<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if ($user) {
            if ($user->is_active != 1) {
                return back()->with('error', 'Akun Anda tidak aktif. Silakan hubungi pengurus.');
            }

            if (Auth::attempt($credentials)) {
                $request->session()->regenerate();
                if ((int) $user->role_id === 1) {
                    return redirect()->intended('admin/dashboard');
                }
                return redirect()->intended('/');
            }
        }

        return back()->with('error', 'Login gagal. Periksa kembali Email dan Password');
    }

    public function loginMember(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if ($user) {
            if ($user->is_active != 1) {
                return back()->with('error', 'Akun Anda tidak aktif. Silakan hubungi pengurus RT/RW.');
            }

            if ((int) $user->role_id !== 2) {
                return back()->with('error', 'Akun ini terdaftar sebagai Admin/Pengurus. Silakan login melalui portal Admin.');
            }

            if (Auth::attempt($credentials)) {
                $request->session()->regenerate();
                return redirect()->intended('/')->with('success', 'Selamat datang kembali, ' . $user->nama . '!');
            }
        }

        return back()->with('error', 'Login gagal. Periksa kembali Email dan Password.');
    }

    public function registerMember(Request $request)
    {
        $messages = [
            'nama.required' => 'Nama lengkap harus diisi.',
            'alamat.required' => 'Alamat harus diisi.',
            'email.required' => 'Email harus diisi.',
            'email.email' => 'Email harus berformat email yang benar.',
            'email.unique' => 'Email sudah terdaftar. Silakan gunakan email lain.',
            'password.required' => 'Password harus diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'konfirmasi_password.required' => 'Konfirmasi Password harus diisi.',
            'konfirmasi_password.min' => 'Konfirmasi Password minimal 8 karakter.',
            'konfirmasi_password.same' => 'Password dan konfirmasi password tidak cocok.',
        ];

        $request->validate([
            'nama' => 'required|string|max:128',
            'alamat' => 'required|string',
            'email' => 'required|string|email|max:128|unique:users',
            'password' => 'required|string|min:8',
            'konfirmasi_password' => 'required|string|min:8|same:password',
        ], $messages);

        User::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'email' => $request->email,
            'image' => 'profil-pic/default.jpg',
            'password' => Hash::make($request->password),
            'role_id' => 2, // 2: Member / Warga
            'is_active' => 1,
        ]);

        return response()->json([
            'success' => 'Registrasi warga berhasil! Silakan login untuk mulai meminjam fasilitas.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Anda telah berhasil logout.');
    }
}
