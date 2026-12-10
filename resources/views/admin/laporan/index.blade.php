@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Laporan & Analytics Pendapatan</h1>
            <p class="text-slate-500 text-sm mt-1">Rekapitulasi transaksi sewa dan statistik operasional SM Sport Center.</p>
        </div>

        {{-- Filter Tanggal --}}
        <form action="{{ route('laporan.index') }}" method="GET" class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm flex flex-wrap items-center gap-3">
            <div class="flex items-center gap-2">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-500">Mulai:</label>
                <input type="date" name="tgl_mulai" value="{{ $tglMulai }}"
                    class="px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500">
            </div>
            <div class="flex items-center gap-2">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-500">Selesai:</label>
                <input type="date" name="tgl_selesai" value="{{ $tglSelesai }}"
                    class="px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500">
            </div>
            <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs rounded-xl transition shadow-sm">
                Filter Data
            </button>
        </form>
    </div>

    {{-- Ringkasan KPI Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Total Pendapatan -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Total Pendapatan (Lunas)</p>
            <h3 class="text-2xl font-extrabold text-emerald-600">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
            <p class="text-xs text-slate-400 mt-2">
                Periode: {{ \Carbon\Carbon::parse($tglMulai)->locale('id')->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($tglSelesai)->locale('id')->translatedFormat('d M Y') }}
            </p>
        </div>

        <!-- Total Transaksi -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Total Reservasi Aktif</p>
            <h3 class="text-2xl font-extrabold text-slate-900">{{ $totalTransaksi }} <span class="text-sm font-semibold text-slate-500">Transaksi</span></h3>
            <p class="text-xs text-slate-400 mt-2">Tidak termasuk reservasi yang dibatalkan</p>
        </div>

        <!-- Lapangan Terfavorit -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Lapangan Terfavorit</p>
            <h3 class="text-xl font-bold text-indigo-600 truncate">{{ $lapanganFavorit }}</h3>
            <p class="text-xs text-slate-400 mt-2">Paling banyak dipesan pada periode ini</p>
        </div>
    </div>

    {{-- Tabel Laporan --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
            <h2 class="font-bold text-slate-800 text-sm">Detail Riwayat Transaksi</h2>
            <span class="text-xs text-slate-500">Menampilkan {{ count($reservasiList) }} data</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold uppercase tracking-wider text-slate-600">
                        <th class="py-3.5 px-6">ID / Tanggal</th>
                        <th class="py-3.5 px-6">Pelanggan</th>
                        <th class="py-3.5 px-6">Lapangan</th>
                        <th class="py-3.5 px-6">Jam Main</th>
                        <th class="py-3.5 px-6">Total Bayar</th>
                        <th class="py-3.5 px-6">Status Bayar</th>
                        <th class="py-3.5 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                    @forelse($reservasiList as $item)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="py-4 px-6">
                            <span class="font-bold text-slate-900">#RES-{{ $item->id_reservasi }}</span>
                            <div class="text-[11px] text-slate-500">{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</div>
                        </td>
                        <td class="py-4 px-6 font-semibold text-slate-800">
                            {{ $item->pengguna?->nama ?? ($penggunaMap[$item->id_pengguna] ?? 'Pengguna ID #'.$item->id_pengguna) }}
                        </td>
                        <td class="py-4 px-6">
                            {{ $item->lapangan?->nama_lapangan ?? ($lapanganMap[$item->id_lapangan]->nama_lapangan ?? '-') }}
                        </td>
                        <td class="py-4 px-6 text-slate-600">
                            {{ substr($item->jam_mulai, 0, 5) }} - {{ substr($item->jam_selesai, 0, 5) }}
                        </td>
                        <td class="py-4 px-6 font-bold text-slate-900">
                            Rp {{ number_format($item->total_bayar, 0, ',', '.') }}
                        </td>
                        <td class="py-4 px-6">
                            @php
                                $badgeClass = match ($item->status_bayar) {
                                    'Lunas' => 'bg-emerald-100 text-emerald-800 border border-emerald-200',
                                    'Dibatalkan' => 'bg-rose-100 text-rose-800 border border-rose-200',
                                    default => 'bg-amber-100 text-amber-800 border border-amber-200',
                                };
                            @endphp
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $badgeClass }}">
                                {{ $item->status_bayar }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <a href="{{ route('laporan.kwitansi', $item->id_reservasi) }}" target="_blank"
                                class="inline-flex items-center gap-1 px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-lg transition text-[11px]">
                                🖨️ Cetak Kwitansi
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-slate-400 text-xs">
                            Tidak ada data transaksi pada rentang tanggal terpilih.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection