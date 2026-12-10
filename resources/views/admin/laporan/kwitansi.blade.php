<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi & Tanda Terima - #RES-{{ $reservasi->id_reservasi }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none; }
            body { background: white; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 font-sans p-6">

    {{-- Tombol Cetak (Hanya tampil di layar, hilang saat diprint) --}}
    <div class="max-w-2xl mx-auto mb-4 flex justify-between items-center no-print">
        <a href="{{ route('laporan.index') }}" class="text-xs font-semibold text-slate-600 hover:underline">&larr; Kembali ke Laporan</a>
        <button onclick="window.print()" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-md transition">
            🖨️ Cetak Kwitansi (Print / PDF)
        </button>
    </div>

    {{-- Dokumen Bukti / Kwitansi --}}
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl border border-slate-200 shadow-sm">
        <!-- Header Nota -->
        <div class="flex justify-between items-start border-b border-slate-200 pb-6 mb-6">
            <div>
                <h1 class="text-2xl font-black text-slate-900 uppercase tracking-wide">SM SPORT CENTER</h1>
                <p class="text-xs text-slate-500 mt-1">Sistem Reservasi Lapangan Futsal & Badminton</p>
                <p class="text-xs text-slate-500">Jl. Olahraga No. 123, Telp: (021) 555-0192</p>
            </div>
            <div class="text-right">
                <span class="px-3 py-1 bg-emerald-100 text-emerald-800 font-extrabold text-xs rounded-md">OUTPUT CETAK</span>
                <p class="text-xs font-bold text-slate-800 mt-2">TANDA TERIMA & KWITANSI</p>
                <p class="text-xs text-slate-500">No: #RES-{{ $reservasi->id_reservasi }}</p>
            </div>
        </div>

        <!-- Rincian Transaksi -->
        <div class="grid grid-cols-2 gap-4 text-xs mb-6 bg-slate-50 p-4 rounded-xl border border-slate-100">
            <div>
                <span class="text-slate-400 block font-bold uppercase">Nama Pemesan:</span>
                <span class="font-bold text-slate-800 text-sm">{{ $pengguna->nama ?? 'Pelanggan Walk-In' }}</span>
            </div>
            <div>
                <span class="text-slate-400 block font-bold uppercase">Tanggal Main:</span>
                <span class="font-bold text-slate-800 text-sm">
                    {{ \Carbon\Carbon::parse($reservasi->tanggal)->locale('id')->translatedFormat('d F Y') }}
                </span>
            </div>
            <div>
                <span class="text-slate-400 block font-bold uppercase">Lapangan:</span>
                <span class="font-bold text-slate-800 text-sm">{{ $lapangan->nama_lapangan ?? '-' }} ({{ $lapangan->jenis_lapangan ?? '-' }})</span>
            </div>
            <div>
                <span class="text-slate-400 block font-bold uppercase">Slot Jam:</span>
                <span class="font-bold text-slate-800 text-sm">{{ substr($reservasi->jam_mulai, 0, 5) }} - {{ substr($reservasi->jam_selesai, 0, 5) }} WIB</span>
            </div>
        </div>

        <!-- Rincian Pembayaran -->
        <table class="w-full text-xs text-left mb-6">
            <thead>
                <tr class="border-b border-slate-200 text-slate-500 font-bold uppercase">
                    <th class="py-2">Deskripsi Item</th>
                    <th class="py-2 text-right">Jumlah</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <tr>
                    <td class="py-3">
                        <div class="font-bold text-slate-800">Sewa Lapangan {{ $lapangan->nama_lapangan ?? '' }}</div>
                        <div class="text-slate-400 text-[11px]">Tarif Rp {{ number_format($lapangan->tarif_per_jam ?? 0, 0, ',', '.') }}/jam</div>
                    </td>
                    <td class="py-3 text-right font-bold text-slate-800">
                        Rp {{ number_format($reservasi->total_bayar, 0, ',', '.') }}
                    </td>
                </tr>
            </tbody>
            <tfoot>
                <tr class="border-t-2 border-slate-800 font-bold">
                    <td class="py-3 text-sm text-slate-900">TOTAL BAYAR</td>
                    <td class="py-3 text-right text-base text-emerald-600">Rp {{ number_format($reservasi->total_bayar, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        <!-- Footer Tanda Tangan -->
        @php
            $statusTextColor = match ($reservasi->status_bayar) {
                'Lunas' => 'text-emerald-600',
                'Dibatalkan' => 'text-rose-600',
                default => 'text-amber-600',
            };
        @endphp
        <div class="flex justify-between items-end mt-12 pt-6 border-t border-slate-200 text-xs text-slate-500">
            <div>
                <p>Status Pembayaran: <strong class="{{ $statusTextColor }} uppercase">{{ $reservasi->status_bayar }}</strong></p>
                <p class="text-[10px] text-slate-400 mt-1">
                    Dicetak otomatis oleh Sistem SM Sport Center pada {{ \Carbon\Carbon::now('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
                </p>
            </div>
            <div class="text-center w-36">
                <p class="mb-12">Petugas Kasir,</p>
                <p class="font-bold border-b border-slate-400 pb-1 text-slate-800">( SM Sport Center )</p>
            </div>
        </div>
    </div>

</body>
</html>