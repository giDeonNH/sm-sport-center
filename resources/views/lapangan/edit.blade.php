@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <a href="{{ route('lapangan.index') }}" class="text-xs font-bold text-emerald-600 hover:underline mb-2 block">← Kembali ke Daftar Lapangan</a>
        <h1 class="text-2xl font-bold text-slate-900">Edit Data Lapangan</h1>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <form action="{{ route('lapangan.update', $lapangan->id_lapangan) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-2">Nama Lapangan</label>
                <input type="text" name="nama_lapangan" value="{{ old('nama_lapangan', $lapangan->nama_lapangan) }}" required 
                    class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-2">Jenis Lapangan</label>
                    <select name="jenis_lapangan" required class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition">
                        <option value="Futsal" {{ $lapangan->jenis_lapangan === 'Futsal' ? 'selected' : '' }}>Futsal</option>
                        <option value="Badminton" {{ $lapangan->jenis_lapangan === 'Badminton' ? 'selected' : '' }}>Badminton</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-2">Status Lapangan</label>
                    <select name="status" required class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition">
                        <option value="Tersedia" {{ $lapangan->status === 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="Maintenance" {{ $lapangan->status === 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-2">Tarif Per Jam (Rp)</label>
                <input type="number" name="tarif_per_jam" value="{{ old('tarif_per_jam', $lapangan->tarif_per_jam) }}" required 
                    class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition">
            </div>

            <button type="submit" class="w-full py-3.5 px-6 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-lg shadow-emerald-600/30 transition">
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>
@endsection