<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LapanganController extends Controller
{
    public function index()
    {
        $lapangan = Lapangan::orderBy('jenis_lapangan')->orderBy('nama_lapangan')->get();
        return view('lapangan.index', compact('lapangan'));
    }

    public function create()
    {
        return view('lapangan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lapangan'  => 'required|string|max:100',
            'jenis_lapangan' => 'required|string|max:50',
            'tarif_per_jam'  => 'required|integer|min:0',
            'status'         => ['required', Rule::in([Lapangan::STATUS_TERSEDIA, Lapangan::STATUS_MAINTENANCE])],
        ], [
            'nama_lapangan.required'  => 'Nama lapangan wajib diisi.',
            'jenis_lapangan.required' => 'Jenis lapangan wajib dipilih.',
            'tarif_per_jam.required'  => 'Tarif per jam wajib diisi.',
            'status.required'         => 'Status lapangan wajib dipilih.',
        ]);

        Lapangan::create($validated);

        return redirect()->route('lapangan.index')
            ->with('title', 'Berhasil Ditambahkan')
            ->with('success', 'Data lapangan berhasil disimpan.');
    }

    public function edit($id)
    {
        $lapangan = Lapangan::findOrFail($id);
        return view('lapangan.edit', compact('lapangan'));
    }

    public function update(Request $request, $id)
    {
        $lapangan = Lapangan::findOrFail($id);

        $validated = $request->validate([
            'nama_lapangan'  => 'required|string|max:100',
            'jenis_lapangan' => 'required|string|max:50',
            'tarif_per_jam'  => 'required|integer|min:0',
            'status'         => ['required', Rule::in([Lapangan::STATUS_TERSEDIA, Lapangan::STATUS_MAINTENANCE])],
        ]);

        $lapangan->update($validated);

        return redirect()->route('lapangan.index')
            ->with('title', 'Berhasil Diperbarui')
            ->with('success', 'Data lapangan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $lapangan = Lapangan::findOrFail($id);

        if ($lapangan->reservasi()->exists()) {
            return redirect()->back()
                ->with('title', 'Gagal Menghapus')
                ->with('error', 'Lapangan tidak bisa dihapus karena memiliki riwayat reservasi.');
        }

        $lapangan->delete();

        return redirect()->route('lapangan.index')
            ->with('title', 'Berhasil Dihapus')
            ->with('success', 'Data lapangan berhasil dihapus.');
    }
}