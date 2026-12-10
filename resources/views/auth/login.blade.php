@extends('layouts.app')

@section('content')
<div class="min-h-[85vh] flex items-center justify-center">
    <div class="w-full max-w-5xl bg-white rounded-3xl shadow-2xl shadow-slate-300/60 overflow-hidden grid grid-cols-1 md:grid-cols-12 border border-slate-100">
        
        <!-- Left Banner Side -->
        <div class="md:col-span-6 bg-brand-dark p-8 md:p-12 text-white flex flex-col justify-between relative overflow-hidden">
            <div class="absolute -top-20 -left-20 w-64 h-64 bg-emerald-500/20 rounded-full blur-3xl"></div>
            
            <div class="relative z-10">
                <div class="inline-flex items-center gap-2 bg-slate-800/80 border border-slate-700 px-3 py-1.5 rounded-full text-xs text-emerald-400 font-semibold mb-8">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span> Arena Booking Platform
                </div>
                <h2 class="text-3xl md:text-4xl font-extrabold leading-tight tracking-tight mb-4">
                    SM Sport Center <br><span class="text-emerald-400">Booking sekarang.</span>
                </h2>
                <p class="text-slate-400 text-sm leading-relaxed mb-6">
                    Sistem pemesanan real-time untuk kemudahan jadwal olahraga Anda. Praktis, akurat, dan terorganisir.
                </p>
            </div>

            <div class="relative z-10 space-y-3 pt-6 border-t border-slate-800">
                <div class="flex items-center gap-3 text-sm text-slate-300">
                    <div class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xs font-bold">✓</div>
                    <span>Cek ketersediaan jadwal secara real-time</span>
                </div>
                <div class="flex items-center gap-3 text-sm text-slate-300">
                    <div class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xs font-bold">✓</div>
                    <span>Sistem pencegah double booking otomatis</span>
                </div>
            </div>
        </div>

        <!-- Right Form Side -->
        <div class="md:col-span-6 p-8 md:p-12 flex flex-col justify-center bg-slate-50/50">
            <div class="mb-8">
                <h3 class="text-2xl font-bold text-slate-900 mb-1">Selamat Datang</h3>
                <p class="text-sm text-slate-500">Silakan masuk menggunakan akun Anda.</p>
            </div>

            @if($errors->any())
                <div class="mb-4 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-600 text-sm font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ url('/login') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                        placeholder="nama@email.com"
                        class="w-full px-4 py-3 rounded-xl bg-white border border-slate-200 text-slate-900 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Kata Sandi</label>
                    <input type="password" name="password" required
                        placeholder="••••••••"
                        class="w-full px-4 py-3 rounded-xl bg-white border border-slate-200 text-slate-900 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition">
                </div>

                <button type="submit" 
                    class="w-full py-3.5 px-6 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-lg shadow-emerald-600/30 transition transform active:scale-[0.99]">
                    Masuk ke Sistem
                </button>
            </form>

            <p class="mt-8 text-center text-xs text-slate-400">
                Gunakan akun admin atau pelanggan yang telah terdaftar.
            </p>
            <p class="mt-6 text-center text-xs text-slate-500">
    Belum punya akun? 
    <a href="{{ route('register') }}" class="font-bold text-emerald-600 hover:text-emerald-700 underline underline-offset-2">
        Daftar Pelanggan Baru
    </a>
</p>
        </div>

    </div>
</div>
@endsection