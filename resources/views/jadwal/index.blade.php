@extends('layouts.app')

@section('content')
@php
    $now = \Carbon\Carbon::now('Asia/Jakarta');
    $today = $now->toDateString();
    $currentTime = $now->format('H:i');

    $selectedDate = \Carbon\Carbon::parse($tanggal)->locale('id');
    $prevDate = $selectedDate->copy()->subDay()->toDateString();
    $nextDate = $selectedDate->copy()->addDay()->toDateString();

    $jenisList = $lapanganList->pluck('jenis_lapangan')->filter()->unique()->values();
    $isAdmin = auth()->user()?->isAdmin() ?? false;
@endphp

<div class="space-y-5 sm:space-y-6">
    {{-- Header & Navigasi Tanggal --}}
    <div class="bg-white p-4 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 sm:gap-5">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Papan Jadwal Lapangan</h1>
                @if($tanggal === $today)
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">
                        Hari Ini
                    </span>
                @endif
            </div>
            <p class="text-slate-500 text-xs sm:text-sm mt-1">
                Ketersediaan slot: <span class="font-semibold text-slate-800">{{ $selectedDate->translatedFormat('l, d F Y') }}</span>
            </p>
        </div>

        {{-- Kontrol Tanggal Cepat + Date Picker --}}
        <div class="flex flex-col sm:flex-row sm:items-center gap-2 w-full lg:w-auto">
            <div class="grid grid-cols-2 sm:flex items-center gap-2">
                <a href="{{ route('jadwal.index', ['tanggal' => $prevDate]) }}"
                   class="text-center px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                    &larr; Kemarin
                </a>

                <a href="{{ route('jadwal.index', ['tanggal' => $nextDate]) }}"
                   class="text-center px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                    Besok &rarr;
                </a>
            </div>

            <div class="flex items-center gap-2">
                @if($tanggal !== $today)
                    <a href="{{ route('jadwal.index', ['tanggal' => $today]) }}"
                       class="px-3 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-bold transition shrink-0">
                        Hari Ini
                    </a>
                @endif

                <form action="{{ route('jadwal.index') }}" method="GET" class="flex-1 sm:flex-initial">
                    <input type="date" id="tanggal" name="tanggal" value="{{ $tanggal }}" onchange="this.form.submit()"
                        class="w-full sm:w-auto px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-800 focus:outline-none focus:border-emerald-500 transition cursor-pointer">
                </form>
            </div>
        </div>
    </div>

    {{-- Filter Kategori & Legenda Status --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 sm:gap-4">
        <div class="flex flex-wrap items-center gap-2" id="filterKategori">
            <button type="button" onclick="filterLapangan('all', this)"
                class="filter-btn px-3.5 py-2 rounded-xl text-xs font-bold bg-slate-900 text-white shadow-sm transition">
                Semua ({{ $lapanganList->count() }})
            </button>
            @foreach($jenisList as $jenis)
                <button type="button" onclick="filterLapangan('{{ strtolower($jenis) }}', this)"
                    class="filter-btn px-3.5 py-2 rounded-xl text-xs font-bold bg-white hover:bg-slate-50 text-slate-600 border border-slate-200 transition">
                    {{ $jenis }}
                </button>
            @endforeach
        </div>

        <div class="flex flex-wrap items-center gap-3 sm:gap-4 text-[11px] sm:text-xs font-semibold text-slate-600 bg-white px-3.5 sm:px-4 py-2.5 rounded-xl border border-slate-200/80">
            <div class="flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                <span>Tersedia</span>
            </div>
            <div class="flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                <span>Terisi</span>
            </div>
            <div class="flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-slate-300"></span>
                <span>Lewat</span>
            </div>
            <div class="flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                <span>Maintenance</span>
            </div>
        </div>
    </div>

    {{-- Daftar Kartu Lapangan --}}
    <div class="space-y-4 sm:space-y-5">
        @forelse($lapanganList as $lapangan)
            @php
                $isMaintenance = !$lapangan->isTersedia();
                $reservasiLapangan = $reservasiList->where('id_lapangan', $lapangan->id_lapangan);

                $availableCount = 0;
                if (!$isMaintenance) {
                    foreach ($jamOperasional as $jamCek) {
                        $jamH = (int) substr($jamCek, 0, 2);
                        $jamS = sprintf('%02d:00', $jamH + 1);
                        $bookedCek = $reservasiLapangan->contains(fn ($r) => substr($r->jam_mulai, 0, 5) < $jamS && substr($r->jam_selesai, 0, 5) > $jamCek);
                        $pastCek = ($tanggal < $today) || ($tanggal === $today && $jamCek <= $currentTime);
                        if (!$bookedCek && !$pastCek) {
                            $availableCount++;
                        }
                    }
                }

                $jenisBadge = match (strtolower($lapangan->jenis_lapangan)) {
                    'futsal' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                    'badminton' => 'bg-amber-50 text-amber-700 border-amber-200',
                    'mini soccer' => 'bg-sky-50 text-sky-700 border-sky-200',
                    default => 'bg-slate-100 text-slate-700 border-slate-200',
                };
            @endphp

            <div class="lapangan-card bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden transition"
                 data-jenis="{{ strtolower($lapangan->jenis_lapangan) }}">
                {{-- Header Kartu Lapangan --}}
                <div class="px-4 sm:px-6 py-4 bg-slate-50/70 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5">
                    <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                        <h2 class="text-sm sm:text-base font-extrabold text-slate-900">{{ $lapangan->nama_lapangan }}</h2>
                        <span class="px-2 py-0.5 rounded-lg text-[11px] font-bold border {{ $jenisBadge }}">
                            {{ $lapangan->jenis_lapangan }}
                        </span>
                        <span class="text-[11px] sm:text-xs font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-lg border border-emerald-200/70">
                            Rp {{ number_format($lapangan->tarif_per_jam, 0, ',', '.') }}/jam
                        </span>
                    </div>

                    <div>
                        @if($isMaintenance)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] sm:text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                🛠️ Sedang Maintenance
                            </span>
                        @elseif($availableCount > 0)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] sm:text-xs font-bold bg-emerald-100 text-emerald-800">
                                ● {{ $availableCount }} Slot Tersedia
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] sm:text-xs font-bold bg-slate-200 text-slate-600">
                                Penuh / Selesai
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Body Kartu: Grid Slot Jam --}}
                <div class="p-4 sm:p-6">
                    @if($isMaintenance)
                        <div class="py-6 px-4 rounded-xl bg-amber-50/60 border border-dashed border-amber-300 text-center">
                            <p class="text-sm font-bold text-amber-900">Lapangan sedang dalam perawatan berkala</p>
                            <p class="text-xs text-amber-700 mt-1">Pemesanan untuk lapangan ini ditutup sementara hingga status kembali Tersedia.</p>
                        </div>
                    @else
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 lg:grid-cols-7 gap-2.5 sm:gap-3">
                            @foreach($jamOperasional as $jam)
                                @php
                                    $jamHour = (int) substr($jam, 0, 2);
                                    $jamSelesai = sprintf('%02d:00', $jamHour + 1);

                                    $bookedRes = $reservasiLapangan->first(function ($res) use ($jam, $jamSelesai) {
                                        $resMulai = substr($res->jam_mulai, 0, 5);
                                        $resSelesai = substr($res->jam_selesai, 0, 5);
                                        return $resMulai < $jamSelesai && $resSelesai > $jam;
                                    });

                                    $isPast = ($tanggal < $today) || ($tanggal === $today && $jam <= $currentTime);
                                @endphp

                                @if($bookedRes)
                                    <div class="p-2.5 sm:p-3 rounded-xl bg-rose-50/90 border border-rose-200 text-center select-none"
                                         title="{{ $isAdmin ? 'Dipesan oleh: ' . ($bookedRes->pengguna?->nama ?? 'Pelanggan') . ' (' . $bookedRes->status_bayar . ')' : 'Slot sudah dipesan' }}">
                                        <div class="text-[11px] sm:text-xs font-extrabold text-rose-900 whitespace-nowrap">{{ $jam }} - {{ $jamSelesai }}</div>
                                        <div class="mt-1 inline-block px-2 py-0.5 rounded-md bg-rose-500 text-white text-[10px] font-bold tracking-wide">
                                            TERISI
                                        </div>
                                        @if($isAdmin)
                                            <div class="text-[10px] font-semibold text-rose-700 truncate mt-1">
                                                {{ $bookedRes->pengguna?->nama ?? 'Pelanggan' }}
                                            </div>
                                        @endif
                                    </div>
                                @elseif($isPast)
                                    <div class="p-2.5 sm:p-3 rounded-xl bg-slate-50 border border-slate-200/70 text-center opacity-60 select-none">
                                        <div class="text-[11px] sm:text-xs font-bold text-slate-400 line-through whitespace-nowrap">{{ $jam }} - {{ $jamSelesai }}</div>
                                        <div class="mt-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                            Lewat
                                        </div>
                                    </div>
                                @else
                                    <a href="{{ route('reservasi.create', ['id_lapangan' => $lapangan->id_lapangan, 'tanggal' => $tanggal, 'jam_mulai' => $jam, 'jam_selesai' => $jamSelesai]) }}"
                                       class="group p-2.5 sm:p-3 rounded-xl bg-white hover:bg-emerald-600 border-2 border-emerald-200 hover:border-emerald-600 text-center transition-all duration-150 shadow-sm hover:shadow-md hover:-translate-y-0.5 flex flex-col items-center justify-center">
                                        <span class="text-[11px] sm:text-xs font-extrabold text-slate-800 group-hover:text-white transition whitespace-nowrap">
                                            {{ $jam }} - {{ $jamSelesai }}
                                        </span>
                                        <span class="mt-1 px-2.5 py-0.5 rounded-md bg-emerald-50 group-hover:bg-white/20 text-emerald-700 group-hover:text-white text-[10px] font-bold transition">
                                            <span class="group-hover:hidden">Tersedia</span>
                                            <span class="hidden group-hover:inline">+ Booking</span>
                                        </span>
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-slate-200/80 p-12 text-center">
                <p class="text-slate-500 font-semibold text-sm">Belum ada data lapangan yang terdaftar.</p>
            </div>
        @endforelse
    </div>
</div>

<script>
function filterLapangan(jenis, btn) {
    document.querySelectorAll('.filter-btn').forEach(el => {
        el.classList.remove('bg-slate-900', 'text-white', 'shadow-sm');
        el.classList.add('bg-white', 'text-slate-600', 'border', 'border-slate-200');
    });

    btn.classList.remove('bg-white', 'text-slate-600', 'border', 'border-slate-200');
    btn.classList.add('bg-slate-900', 'text-white', 'shadow-sm');

    document.querySelectorAll('.lapangan-card').forEach(card => {
        if (jenis === 'all' || card.dataset.jenis === jenis) {
            card.classList.remove('hidden');
        } else {
            card.classList.add('hidden');
        }
    });
}
</script>
@endsection