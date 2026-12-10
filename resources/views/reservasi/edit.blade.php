@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        {{-- Header --}}
        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-slate-900">Edit Status Reservasi</h1>
                <p class="text-xs text-slate-500 mt-1">Perbarui status operasional dan status pembayaran pesanan #RES-{{ $reservasi->id_reservasi }}.</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">
                #RES-{{ $reservasi->id_reservasi }}
            </span>
        </div>

        <div class="p-6">
            {{-- Ringkasan Data Reservasi --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-slate-50 p-4 rounded-xl border border-slate-200/70 mb-6 text-xs">
                <div>
                    <span class="text-slate-400 font-bold uppercase block">Pemesan</span>
                    <span class="text-slate-800 font-bold text-sm">{{ $reservasi->pengguna->nama ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-slate-400 font-bold uppercase block">Lapangan</span>
                    <span class="text-slate-800 font-bold text-sm">{{ $reservasi->lapangan->nama_lapangan ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-slate-400 font-bold uppercase block">Jadwal Main</span>
                    <span class="text-slate-800 font-semibold">
                        {{ \Carbon\Carbon::parse($reservasi->tanggal)->locale('id')->translatedFormat('d F Y') }}
                        ({{ substr($reservasi->jam_mulai, 0, 5) }} - {{ substr($reservasi->jam_selesai, 0, 5) }})
                    </span>
                </div>
                <div>
                    <span class="text-slate-400 font-bold uppercase block">Total Tagihan</span>
                    <span class="text-emerald-600 font-extrabold text-sm">
                        Rp {{ number_format($reservasi->total_bayar, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            {{-- Form Update Status --}}
            <form action="{{ route('reservasi.update', $reservasi->id_reservasi) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                        Status Reservasi
                    </label>
                    <select id="status" name="status"
                        class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 transition">
                        @php $currentStatus = old('status', $reservasi->status); @endphp
                        <option value="Dikonfirmasi" {{ $currentStatus === 'Dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi</option>
                        <option value="Selesai" {{ $currentStatus === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="Dibatalkan" {{ $currentStatus === 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                    @error('status')
                        <p class="text-rose-600 text-xs font-medium mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status_bayar" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                        Status Pembayaran
                    </label>
                    <select id="status_bayar" name="status_bayar"
                        class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 transition">
                        @php $currentBayar = old('status_bayar', $reservasi->status_bayar); @endphp
                        <option value="Belum Bayar" {{ $currentBayar === 'Belum Bayar' ? 'selected' : '' }}>Belum Bayar</option>
                        <option value="Lunas" {{ $currentBayar === 'Lunas' ? 'selected' : '' }}>Lunas</option>
                        <option value="Dibatalkan" {{ $currentBayar === 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                    @error('status_bayar')
                        <p class="text-rose-600 text-xs font-medium mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200/80 text-[11px] text-amber-800 leading-relaxed">
                    <strong>Catatan:</strong> Status <em>Selesai</em> hanya dapat dipilih apabila pembayaran sudah <em>Lunas</em>. Jika reservasi <em>Dibatalkan</em>, kedua status harus sama-sama diset ke <em>Dibatalkan</em>.
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <a href="{{ route('reservasi.index') }}"
                       class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-sm transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection