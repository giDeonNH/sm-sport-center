@extends('layouts.app')

@section('content')
<div class="min-h-[85vh] flex items-center justify-center">
    <div class="w-full max-w-5xl bg-white rounded-3xl shadow-2xl shadow-slate-300/60 overflow-hidden grid grid-cols-1 md:grid-cols-12 border border-slate-100">
        
        <!-- Left Banner Side -->
        <div class="md:col-span-5 bg-brand-dark p-8 md:p-12 text-white flex flex-col justify-between relative overflow-hidden">
            <div class="absolute -top-20 -left-20 w-64 h-64 bg-emerald-500/20 rounded-full blur-3xl"></div>
            
            <div class="relative z-10">
                <div class="inline-flex items-center gap-2 bg-slate-800/80 border border-slate-700 px-3 py-1.5 rounded-full text-xs text-emerald-400 font-semibold mb-8">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span> Bergabung Bersama Kami
                </div>
                <h2 class="text-3xl font-extrabold leading-tight tracking-tight mb-4">
                    SM Sport Center <br><span class="text-emerald-400">Booking sekarang.</span>
                </h2>
                <p class="text-slate-400 text-sm leading-relaxed mb-6">
                    Buat akun sekarang untuk kemudahan reservasi lapangan secara online tanpa perlu antre.
                </p>
            </div>

            <div class="relative z-10 pt-6 border-t border-slate-800">
                <p class="text-xs text-slate-400">Sudah punya akun?</p>
                <a href="{{ route('login') }}" class="inline-block mt-2 text-sm font-bold text-emerald-400 hover:text-emerald-300 underline underline-offset-4">
                    Masuk ke Akun Anda →
                </a>
            </div>
        </div>

        <!-- Right Form Side -->
        <div class="md:col-span-7 p-8 md:p-12 flex flex-col justify-center bg-slate-50/50">
            <div class="mb-6">
                <h3 class="text-2xl font-bold text-slate-900 mb-1">Daftar Akun Baru</h3>
                <p class="text-sm text-slate-500">Lengkapi formulir di bawah ini untuk mendaftar.</p>
            </div>

            <form action="{{ url('/register') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" required autofocus
                        placeholder="Masukkan nama lengkap Anda"
                        class="w-full px-4 py-3 rounded-xl bg-white border border-slate-200 text-slate-900 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition @error('nama') border-red-500 @enderror">
                    @error('nama')
                        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        placeholder="nama@gmail.com"
                        class="w-full px-4 py-3 rounded-xl bg-white border border-slate-200 text-slate-900 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition @error('email') border-red-500 @enderror">
                    @error('email')
                        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">No. HP / WhatsApp</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp') }}" required
                        placeholder="081234567890"
                        class="w-full px-4 py-3 rounded-xl bg-white border border-slate-200 text-slate-900 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition @error('no_hp') border-red-500 @enderror">
                    @error('no_hp')
                        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Kata Sandi</label>
                        <input type="password" name="password" required
                            placeholder="••••••••"
                            class="w-full px-4 py-3 rounded-xl bg-white border border-slate-200 text-slate-900 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition @error('password') border-red-500 @enderror">
                        @error('password')
                            <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Konfirmasi Kata Sandi</label>
                        <input type="password" name="password_confirmation" required
                            placeholder="••••••••"
                            class="w-full px-4 py-3 rounded-xl bg-white border border-slate-200 text-slate-900 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition">
                    </div>
                </div>

                <button type="submit" 
                    class="w-full py-3.5 px-6 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-lg shadow-emerald-600/30 transition transform active:scale-[0.99] mt-2">
                    Daftar Akun Pelanggan
                </button>
            </form>

            <p class="mt-6 text-center text-xs text-slate-400">
                Dengan mendaftar, Anda menyetujui ketentuan layanan SM Sport Center.
            </p>
        </div>

    </div>
</div>
@endsection