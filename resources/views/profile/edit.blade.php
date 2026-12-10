@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h1 class="text-xl font-bold text-slate-900 mb-1">Pengaturan Profil & Keamanan</h1>
        <p class="text-xs text-slate-500 mb-6">Perbarui data diri atau kata sandi akun kamu.</p>

        @if(session('success'))
            <div class="mb-4 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs rounded-xl font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 p-4 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-xl font-semibold">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="text-xs font-bold text-slate-700 block mb-1">NAMA LENGKAP</label>
                <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold" required>
            </div>

            <div>
                <label class="text-xs font-bold text-slate-700 block mb-1">EMAIL</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold" required>
            </div>

            <div>
                <label class="text-xs font-bold text-slate-700 block mb-1">NO. HANDPHONE</label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold">
            </div>

            <hr class="my-6 border-slate-100">
            <h2 class="text-sm font-bold text-slate-800">Ubah Password (Opsional)</h2>

            <div>
                <label class="text-xs font-bold text-slate-700 block mb-1">PASSWORD LAMA</label>
                <input type="password" name="password_lama" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-xs font-bold text-slate-700 block mb-1">PASSWORD BARU</label>
                    <input type="password" name="password_baru" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold">
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-700 block mb-1">KONFIRMASI PASSWORD</label>
                    <input type="password" name="password_baru_confirmation" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold">
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl transition shadow-md">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection