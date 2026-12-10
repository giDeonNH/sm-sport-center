@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 md:p-8 shadow-sm">
        <h1 class="text-2xl font-bold text-slate-900 mb-1">Form Reservasi Lapangan</h1>
        <p class="text-xs text-slate-500 mb-6">Lengkapi detail pemesanan jadwal main di SM Sport Center.</p>

        @if(session('error'))
            <div class="mb-4 p-4 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-xl font-semibold">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('reservasi.store') }}" method="POST" class="space-y-4">
            @csrf

            {{-- Jika Admin, tampilkan dropdown pilihan pelanggan --}}
            @if(auth()->user()->role === 'admin')
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">PILIH PELANGGAN</label>
                <select name="id_pengguna" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach($pengguna as $p)
                        <option value="{{ $p->id_pengguna }}" {{ old('id_pengguna') == $p->id_pengguna ? 'selected' : '' }}>
                            {{ $p->nama }} ({{ $p->no_hp ?? $p->email }})
                        </option>
                    @endforeach
                </select>
            </div>
            @endif

            <!-- Pilih Lapangan -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">LAPANGAN</label>
                <select name="id_lapangan" id="id_lapangan" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold" required>
                    <option value="">-- Pilih Lapangan --</option>
                    @foreach($lapangan as $item)
                        <option value="{{ $item->id_lapangan }}" {{ (old('id_lapangan', $selectedLapangan) == $item->id_lapangan) ? 'selected' : '' }}>
                            {{ $item->nama_lapangan }} - Rp {{ number_format($item->tarif_per_jam, 0, ',', '.') }}/jam
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Tanggal -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">TANGGAL MAIN</label>
                <input type="date" name="tanggal" value="{{ old('tanggal', $selectedTanggal) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold" required>
            </div>

            <!-- Slot Jam -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">JAM MULAI</label>
                    <input type="time" name="jam_mulai" value="{{ old('jam_mulai', $selectedJamMulai) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">JAM SELESAI</label>
                    <input type="time" name="jam_selesai" value="{{ old('jam_selesai', $selectedJamSelesai) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold" required>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('reservasi.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition">Batal</a>
                <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-md transition">Simpan Reservasi</button>
            </div>
        </form>
    </div>
</div>
@endsection