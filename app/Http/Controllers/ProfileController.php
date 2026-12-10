<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Pengguna::findOrFail(Auth::user()->id_pengguna);

        $validated = $request->validate([
            'nama'          => 'required|string|max:100',
            'email'         => 'required|email|max:100|unique:pengguna,email,' . $user->id_pengguna . ',id_pengguna',
            'no_hp'         => 'required|string|max:20',
            'password_lama' => 'nullable|required_with:password_baru|string',
            'password_baru' => 'nullable|string|min:6|confirmed',
        ], [
            'no_hp.required'                  => 'Nomor HP wajib diisi.',
            'password_lama.required_with'     => 'Password lama wajib diisi untuk mengganti password.',
            'password_baru.min'               => 'Password baru minimal 6 karakter.',
            'password_baru.confirmed'         => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user->nama = $validated['nama'];
        $user->email = $validated['email'];
        $user->no_hp = $validated['no_hp'];

        if ($request->filled('password_baru')) {
            if (!Hash::check($request->input('password_lama'), $user->password)) {
                return back()
                    ->with('title', 'Password Salah')
                    ->with('error', 'Password lama tidak cocok!')
                    ->withInput();
            }
            $user->password = Hash::make($validated['password_baru']);
        }

        $user->save();

        return back()
            ->with('title', 'Profil Diperbarui')
            ->with('success', 'Profil & Password berhasil diperbarui!');
    }
}