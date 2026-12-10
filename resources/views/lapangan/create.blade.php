@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <a href="{{ route('lapangan.index') }}" class="text-xs font-bold text-emerald-600 hover:underline mb-2 block">← Kembali ke Daftar Lapangan</a>
        <h1 class="text-2xl font-bold text-slate-900">Tambah Lapangan Baru</h1>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <form action="{{ route('lapangan.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-2">Nama Lapangan</label>
                <input type="text" name="nama_lapangan" value="{{ old('nama_lapangan') }}" required placeholder="Contoh: Lapangan Futsal 1" 
                    class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-2">Jenis Lapangan</label>
                    <select name="jenis_lapangan" required class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition">
                        <option value="Futsal">Futsal</option>
                        <option value="Badminton">Badminton</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-2">Status Lapangan</label>
                    <select name="status" required class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition">
                        <option value="Tersedia">Tersedia</option>
                        <option value="Maintenance">Maintenance</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-2">Tarif Per Jam (Rp)</label>
                <input type="number" name="tarif_per_jam" value="{{ old('tarif_per_jam') }}" required placeholder="100000" 
                    class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition">
            </div>

            <button type="submit" class="w-full py-3.5 px-6 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-lg shadow-emerald-600/30 transition">
                Simpan Lapangan Baru
            </button>
        </form>
    </div>
</div>
@endsection