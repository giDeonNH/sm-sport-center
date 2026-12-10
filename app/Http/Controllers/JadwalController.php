<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use App\Models\Reservasi;
use Carbon\Carbon;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today('Asia/Jakarta')->toDateString();
        $tanggalInput = $request->input('tanggal', $today);

        try {
            $tanggal = Carbon::createFromFormat('Y-m-d', $tanggalInput)->toDateString();
        } catch (\Throwable $e) {
            $tanggal = $today;
        }

        $lapanganList = Lapangan::orderBy('id_lapangan')->get();

        $reservasiList = Reservasi::with('pengguna')
            ->where('tanggal', $tanggal)
            ->aktif()
            ->get();

        $jamOperasional = [];
        for ($i = 8; $i < 22; $i++) {
            $jamOperasional[] = sprintf('%02d:00', $i);
        }

        return view('jadwal.index', compact('lapanganList', 'reservasiList', 'jamOperasional', 'tanggal'));
    }
}