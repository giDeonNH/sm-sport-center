<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReservasiRequest;
use App\Http\Requests\UpdateReservasiRequest;
use App\Models\Lapangan;
use App\Models\Pengguna;
use App\Models\Reservasi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReservasiController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $search = $request->input('search');

        $reservasi = Reservasi::with(['pengguna', 'lapangan'])
            ->when(!$user->isAdmin(), function ($query) use ($user) {
                return $query->where('id_pengguna', $user->id_pengguna);
            })
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->whereHas('pengguna', function ($sub) use ($search) {
                        $sub->where('nama', 'like', "%{$search}%");
                    })->orWhereHas('lapangan', function ($sub) use ($search) {
                        $sub->where('nama_lapangan', 'like', "%{$search}%");
                    })->orWhere('status', 'like', "%{$search}%");
                });
            })
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_mulai', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('reservasi.index', compact('reservasi', 'search'));
    }

    public function create(Request $request)
    {
        $lapangan = Lapangan::where('status', Lapangan::STATUS_TERSEDIA)->get();

        $pengguna = Auth::user()->isAdmin()
            ? Pengguna::where('role', 'pelanggan')->orderBy('nama')->get()
            : collect([]);

        $selectedLapangan   = $request->query('id_lapangan');
        $selectedTanggal    = $request->query('tanggal', Carbon::today('Asia/Jakarta')->toDateString());
        $selectedJamMulai   = $request->query('jam_mulai');
        $selectedJamSelesai = $request->query('jam_selesai');

        return view('reservasi.create', compact(
            'lapangan',
            'pengguna',
            'selectedLapangan',
            'selectedTanggal',
            'selectedJamMulai',
            'selectedJamSelesai'
        ));
    }

    public function store(StoreReservasiRequest $request)
    {
        $user = Auth::user();
        $idPengguna = $user->isAdmin() ? $request->validated('id_pengguna') : $user->id_pengguna;

        return DB::transaction(function () use ($request, $idPengguna) {
            // Kunci baris induk lapangan agar tidak terjadi race condition pada slot kosong
            $lapangan = Lapangan::where('id_lapangan', $request->validated('id_lapangan'))
                ->lockForUpdate()
                ->firstOrFail();

            if (!$lapangan->isTersedia()) {
                return redirect()->back()
                    ->withInput()
                    ->with('title', 'Lapangan Tidak Tersedia')
                    ->with('error', 'Lapangan sedang dalam masa maintenance dan tidak dapat dipesan.');
            }

            $isBentrok = Reservasi::where('id_lapangan', $lapangan->id_lapangan)
                ->where('tanggal', $request->validated('tanggal'))
                ->aktif()
                ->where('jam_mulai', '<', $request->validated('jam_selesai'))
                ->where('jam_selesai', '>', $request->validated('jam_mulai'))
                ->lockForUpdate()
                ->exists();

            if ($isBentrok) {
                return redirect()->back()
                    ->withInput()
                    ->with('title', 'Jadwal Bentrok')
                    ->with('error', 'Lapangan sudah dipesan pada waktu tersebut. Silakan pilih jadwal lain.');
            }

            $mulai = Carbon::createFromFormat('H:i', $request->validated('jam_mulai'));
            $selesai = Carbon::createFromFormat('H:i', $request->validated('jam_selesai'));
            $durasiJam = (int) ($mulai->diffInMinutes($selesai) / 60);
            $totalBayar = $durasiJam * $lapangan->tarif_per_jam;

            Reservasi::create([
                'id_pengguna'  => $idPengguna,
                'id_lapangan'  => $lapangan->id_lapangan,
                'tanggal'      => $request->validated('tanggal'),
                'jam_mulai'    => $request->validated('jam_mulai'),
                'jam_selesai'  => $request->validated('jam_selesai'),
                'status'       => Reservasi::STATUS_DIKONFIRMASI,
                'status_bayar' => Reservasi::BAYAR_BELUM,
                'total_bayar'  => $totalBayar,
            ]);

            return redirect()->route('reservasi.index')
                ->with('title', 'Reservasi Berhasil')
                ->with('success', 'Reservasi ' . $lapangan->nama_lapangan . ' berhasil dibuat.');
        });
    }

    public function edit($id)
    {
        abort_unless(Auth::user()->isAdmin(), 403);

        $reservasi = Reservasi::with(['pengguna', 'lapangan'])->findOrFail($id);

        return view('reservasi.edit', compact('reservasi'));
    }

    public function update(UpdateReservasiRequest $request, $id)
    {
        $reservasi = Reservasi::findOrFail($id);

        $reservasi->update($request->validated());

        return redirect()->route('reservasi.index')
            ->with('title', 'Reservasi Diperbarui')
            ->with('success', 'Perubahan reservasi berhasil disimpan.');
    }

    public function cancel($id)
    {
        $user = Auth::user();
        $reservasi = Reservasi::findOrFail($id);

        if (!$user->isAdmin() && $reservasi->id_pengguna !== $user->id_pengguna) {
            abort(403, 'Anda tidak memiliki akses untuk membatalkan reservasi ini.');
        }

        if ($reservasi->status === Reservasi::STATUS_DIBATALKAN) {
            return back()
                ->with('title', 'Sudah Dibatalkan')
                ->with('error', 'Reservasi ini sudah dibatalkan sebelumnya.');
        }

        if ($reservasi->status === Reservasi::STATUS_SELESAI) {
            return back()
                ->with('title', 'Tidak Dapat Dibatalkan')
                ->with('error', 'Reservasi yang sudah selesai tidak dapat dibatalkan.');
        }

        if ($reservasi->status_bayar === Reservasi::BAYAR_LUNAS) {
            return back()
                ->with('title', 'Tidak Dapat Dibatalkan')
                ->with('error', 'Reservasi yang sudah Lunas tidak dapat dibatalkan.');
        }

        $reservasi->update([
            'status'       => Reservasi::STATUS_DIBATALKAN,
            'status_bayar' => Reservasi::BAYAR_DIBATALKAN,
        ]);

        return back()
            ->with('title', 'Reservasi Dibatalkan')
            ->with('success', 'Reservasi berhasil dibatalkan.');
    }

    public function destroy($id)
    {
        abort_unless(Auth::user()->isAdmin(), 403);

        $reservasi = Reservasi::findOrFail($id);
        $reservasi->delete();

        return redirect()->route('reservasi.index')
            ->with('title', 'Data Dihapus')
            ->with('success', 'Data reservasi berhasil dihapus.');
    }
}