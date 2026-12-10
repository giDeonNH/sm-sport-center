@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Hero Card Banner -->
    <div class="bg-brand-dark rounded-3xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="space-y-2 relative z-10 max-w-xl">
            <span class="inline-block px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-400 text-xs font-semibold">Panel Kelola Reservasi</span>
            <h2 class="text-2xl sm:text-3xl font-bold">Halo, {{ \Auth::user()->nama ?? 'Pengguna' }}!</h2>
            <p class="text-slate-400 text-sm leading-relaxed">
                Kelola jadwal penyewaan lapangan, pantau status pembayaran, dan tambah reservasi baru dalam satu halaman.
            </p>
        </div>
        <div class="relative z-10 w-full md:w-auto">
            <a href="{{ route('reservasi.create') }}" 
                class="inline-flex items-center justify-center w-full md:w-auto px-6 py-3.5 bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-sm rounded-2xl shadow-lg shadow-emerald-500/30 transition transform active:scale-95">
                + Tambah Reservasi
            </a>
        </div>
    </div>

    <!-- Main Table Container -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xl shadow-slate-200/40 space-y-6">
        
        <!-- Filter & Search Bar -->
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
            <h3 class="text-lg font-bold text-slate-900 w-full sm:w-auto">Daftar Reservasi</h3>
            
            <form action="{{ route('reservasi.index') }}" method="GET" class="w-full sm:w-auto flex gap-2">
                <input type="text" name="search" value="{{ $search ?? '' }}" 
                    placeholder="Cari pelanggan / lapangan..." 
                    class="w-full sm:w-72 px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition">
                <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm rounded-xl transition">
                    Cari
                </button>
            </form>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto rounded-2xl border border-slate-100">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs uppercase font-bold tracking-wider border-b border-slate-100">
                        <th class="p-4">No</th>
                        <th class="p-4">Pelanggan</th>
                        <th class="p-4">Lapangan</th>
                        <th class="p-4">Tanggal & Jam</th>
                        <th class="p-4">Total Biaya</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm font-medium text-slate-700">
                    @forelse($reservasi as $r)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="p-4 text-slate-400">{{ $loop->iteration }}</td>
                        <td class="p-4 font-bold text-slate-900">{{ $r->pengguna->nama ?? '-' }}</td>
                        <td class="p-4">
                            <span class="inline-block px-2.5 py-1 rounded-lg bg-slate-100 text-slate-800 text-xs font-semibold">
                                {{ $r->lapangan->nama_lapangan ?? '-' }}
                            </span>
                        </td>
                        <td class="p-4">
                            <div class="font-semibold text-slate-900">{{ $r->tanggal }}</div>
                            <div class="text-xs text-slate-400 font-normal">{{ substr($r->jam_mulai,0,5) }} - {{ substr($r->jam_selesai,0,5) }}</div>
                        </td>
                        <td class="p-4 font-bold text-emerald-600">
                            Rp {{ number_format($r->total_bayar, 0, ',', '.') }}
                        </td>
                        
                        {{-- Tampilan 2 Badge: Status Reservasi (Jadwal) & Status Pembayaran --}}
                        <td class="p-4">
                            <div class="flex flex-col sm:flex-row gap-1.5 items-start sm:items-center">
                                
                                {{-- 1. Badge Status Reservasi (Jadwal) --}}
                                @if($r->status === 'Dibatalkan')
                                    <span class="px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-700 text-[11px] font-bold">
                                        Dibatalkan
                                    </span>
                                @elseif($r->status === 'Selesai')
                                    <span class="px-2.5 py-0.5 rounded-full bg-slate-200 text-slate-700 text-[11px] font-bold">
                                        Selesai
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-700 text-[11px] font-bold">
                                        Dikonfirmasi
                                    </span>
                                @endif

                                {{-- 2. Badge Status Pembayaran (Muncul jika tidak dibatalkan) --}}
                                @if($r->status !== 'Dibatalkan')
                                    @if($r->status_bayar === 'Lunas')
                                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[11px] font-bold">
                                            Lunas
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-700 text-[11px] font-bold">
                                            Belum Bayar
                                        </span>
                                    @endif
                                @endif

                            </div>
                        </td>

                        {{-- Kolom Aksi Berdasarkan Role --}}
                        <td class="p-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                
                                {{-- KONTROL KHUSUS ADMIN --}}
                                @if(auth()->user()->role === 'admin')
                                    <a href="{{ route('reservasi.edit', $r->id_reservasi) }}" 
                                        class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('reservasi.destroy', $r->id_reservasi) }}" method="POST" onsubmit="return confirm('Hapus reservasi ini secara permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs font-semibold transition">
                                            Hapus
                                        </button>
                                    </form>

                                {{-- KONTROL KHUSUS PELANGGAN --}}
                                @else
                                    {{-- Pelanggan bisa membatalkan selama status belum dibatalkan, belum selesai, dan belum lunas --}}
                                    @if($r->status !== 'Dibatalkan' && $r->status !== 'Selesai' && $r->status_bayar !== 'Lunas')
                                        <form action="{{ route('reservasi.cancel', $r->id_reservasi) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan reservasi ini?')">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg text-xs font-bold transition">
                                                Batalkan
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-400 font-medium">-</span>
                                    @endif
                                @endif

                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-slate-400">Belum ada data reservasi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-2">
            {{ $reservasi->links() }}
        </div>
    </div>
</div>
@endsection