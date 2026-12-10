<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:pengguna,email',
            'no_hp'    => 'required|numeric|digits_between:10,15',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'nama.required'      => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah terdaftar, gunakan email lain.',
            'no_hp.required'     => 'Nomor HP/WhatsApp wajib diisi.',
            'no_hp.numeric'      => 'Nomor HP harus berupa angka.',
            'no_hp.digits_between' => 'Nomor HP harus antara 10 hingga 15 digit.',
            'password.required'  => 'Kata sandi wajib diisi.',
            'password.min'       => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        // 1. Simpan data pengguna baru dengan role 'pelanggan'
        $pengguna = Pengguna::create([
            'nama'     => $request->nama,
            'email'    => $request->email,
            'no_hp'    => $request->no_hp,
            'password' => Hash::make($request->password),
            'role'     => 'pelanggan',
        ]);

        // 2. Auto-login pengguna yang baru mendaftar
        Auth::login($pengguna);

        // 3. Redirect ke dashboard dengan pop-up SweetAlert2
        return redirect()->route('reservasi.index')
            ->with('title', 'Selamat Datang!')
            ->with('success', 'Akun Anda berhasil dibuat. Selamat datang di SM Sport Center!');
    }
}