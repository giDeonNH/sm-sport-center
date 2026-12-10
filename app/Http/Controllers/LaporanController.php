<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use App\Models\Pengguna;
use App\Models\Reservasi;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $now = Carbon::now('Asia/Jakarta');
        $defaultMulai = $now->copy()->startOfMonth()->toDateString();
        $defaultSelesai = $now->copy()->endOfMonth()->toDateString();

        try {
            $tglMulai = $request->filled('tgl_mulai')
                ? Carbon::createFromFormat('Y-m-d', $request->input('tgl_mulai'))->toDateString()
                : $defaultMulai;
        } catch (\Throwable $e) {
            $tglMulai = $defaultMulai;
        }

        try {
            $tglSelesai = $request->filled('tgl_selesai')
                ? Carbon::createFromFormat('Y-m-d', $request->input('tgl_selesai'))->toDateString()
                : $defaultSelesai;
        } catch (\Throwable $e) {
            $tglSelesai = $defaultSelesai;
        }

        if ($tglSelesai < $tglMulai) {
            $tglSelesai = $tglMulai;
        }

        $reservasiList = Reservasi::with(['pengguna', 'lapangan'])
            ->whereBetween('tanggal', [$tglMulai, $tglSelesai])
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_mulai', 'desc')
            ->get();

        // Tetap sediakan map untuk kompatibilitas view laporan
        $penggunaMap = Pengguna::pluck('nama', 'id_pengguna');
        $lapanganMap = Lapangan::all()->keyBy('id_lapangan');

        $reservasiAktif = $reservasiList->where('status', '!=', Reservasi::STATUS_DIBATALKAN);

        $totalPendapatan = $reservasiAktif
            ->where('status_bayar', Reservasi::BAYAR_LUNAS)
            ->sum('total_bayar');

        $totalTransaksi = $reservasiAktif->count();

        $idLapanganFavorit = $reservasiAktif
            ->groupBy('id_lapangan')
            ->sortByDesc(fn ($item) => $item->count())
            ->keys()
            ->first();

        $lapanganFavorit = $idLapanganFavorit && isset($lapanganMap[$idLapanganFavorit])
            ? $lapanganMap[$idLapanganFavorit]->nama_lapangan
            : '-';

        return view('admin.laporan.index', compact(
            'reservasiList',
            'penggunaMap',
            'lapanganMap',
            'tglMulai',
            'tglSelesai',
            'totalPendapatan',
            'totalTransaksi',
            'lapanganFavorit'
        ));
    }

    public function kwitansi($id)
    {
        $reservasi = Reservasi::with(['pengguna', 'lapangan'])->findOrFail($id);
        $lapangan = $reservasi->lapangan;
        $pengguna = $reservasi->pengguna;

        return view('admin.laporan.kwitansi', compact('reservasi', 'lapangan', 'pengguna'));
    }
}