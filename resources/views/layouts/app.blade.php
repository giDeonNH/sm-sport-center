<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='25' fill='%230f172a'/><text x='50%' y='58%' dominant-baseline='middle' text-anchor='middle' fill='%2334d399' font-family='sans-serif' font-weight='900' font-size='48'>SM</text></svg>">
    <title>SM Sport Center</title>

    <style>
        html { visibility: hidden; }
    </style>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.documentElement.style.visibility = "visible";
        });
    </script>

    <!-- Font Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            dark: '#0f172a',
                        }
                    }
                }
            }
        }
    </script>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-slate-100/80 font-sans text-slate-800 antialiased min-h-screen flex flex-col">

<!-- Top Navbar -->
@auth
<header class="max-w-7xl w-full mx-auto px-4 pt-4 sm:pt-6 relative z-50">
    <div class="bg-white/80 backdrop-blur-md border border-slate-200/60 rounded-2xl px-4 sm:px-6 py-3.5 sm:py-4 shadow-sm relative">
        <div class="flex justify-between items-center gap-3">
            <!-- Logo & Brand -->
            <a href="{{ route('reservasi.index') }}" class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 sm:w-10 sm:h-10 shrink-0 rounded-xl bg-brand-dark text-emerald-400 font-extrabold flex items-center justify-center text-base sm:text-lg shadow-inner">
                    SM
                </div>
                <div class="truncate">
                    <h1 class="font-bold text-slate-900 leading-none text-sm sm:text-base truncate">SM Sport Center</h1>
                    <span class="text-[11px] sm:text-xs text-slate-400 font-medium block truncate">Sistem Reservasi Lapangan</span>
                </div>
            </a>

            <!-- Desktop Navigation Links -->
            <div class="hidden md:flex items-center gap-2 lg:gap-3">
                <span class="text-sm font-semibold text-slate-700 hidden xl:inline-block mr-1">
                    👋 {{ auth()->user()->nama ?? 'Pengguna' }}
                </span>

                <a href="{{ route('reservasi.index') }}"
                   class="text-sm font-medium px-3 py-2 rounded-lg transition {{ request()->routeIs('reservasi.*') ? 'bg-emerald-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                    Dashboard
                </a>

                <a href="{{ route('jadwal.index') }}"
                   class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('jadwal.*') ? 'bg-emerald-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                    Papan Jadwal
                </a>

                @if(auth()->user()->isAdmin())
                    <a href="{{ route('lapangan.index') }}"
                       class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('lapangan.*') ? 'bg-emerald-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                        Master Lapangan
                    </a>
                    <a href="{{ route('laporan.index') }}"
                       class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('laporan.*') ? 'bg-emerald-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                        Laporan & Analytics
                    </a>
                @endif

                <!-- Dropdown Roda Gigi Desktop -->
                <div class="relative">
                    <button type="button" onclick="toggleDropdown(event)"
                            class="p-2 text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-xl border border-slate-200/80 transition flex items-center justify-center shadow-sm focus:outline-none">
                        <svg class="w-5 h-5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </button>

                    <div id="profileDropdown"
                         class="hidden absolute right-0 mt-2 w-48 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50">
                        <div class="px-4 py-2 border-b border-slate-100 mb-1">
                            <p class="text-xs font-bold text-slate-800 truncate">{{ auth()->user()->nama ?? 'Pengguna' }}</p>
                            <p class="text-[10px] text-slate-400 capitalize font-medium">{{ auth()->user()->role }}</p>
                        </div>
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-2 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                            ✏️ Edit Profil
                        </a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="w-full text-left flex items-center gap-2 px-4 py-2 text-xs font-bold text-rose-600 hover:bg-rose-50 transition">
                                🚪 Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Tombol Hamburger Mobile -->
            <button type="button" onclick="toggleMobileMenu()"
                    class="md:hidden p-2 rounded-xl border border-slate-200/80 text-slate-700 hover:bg-slate-100 transition focus:outline-none"
                    aria-label="Menu Navigasi">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>

        <!-- Drawer Menu Mobile -->
        <div id="mobileMenu" class="hidden md:hidden mt-4 pt-4 border-t border-slate-100 space-y-1.5">
            <div class="px-3 py-2 mb-2 rounded-xl bg-slate-50 flex items-center justify-between">
                <span class="text-xs font-bold text-slate-800">👋 {{ auth()->user()->nama ?? 'Pengguna' }}</span>
                <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-700">{{ auth()->user()->role }}</span>
            </div>

            <a href="{{ route('reservasi.index') }}"
               class="block text-sm font-semibold px-3 py-2.5 rounded-xl transition {{ request()->routeIs('reservasi.*') ? 'bg-emerald-600 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                Dashboard
            </a>

            <a href="{{ route('jadwal.index') }}"
               class="block text-sm font-semibold px-3 py-2.5 rounded-xl transition {{ request()->routeIs('jadwal.*') ? 'bg-emerald-600 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                Papan Jadwal
            </a>

            @if(auth()->user()->isAdmin())
                <a href="{{ route('lapangan.index') }}"
                   class="block text-sm font-semibold px-3 py-2.5 rounded-xl transition {{ request()->routeIs('lapangan.*') ? 'bg-emerald-600 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                    Master Lapangan
                </a>
                <a href="{{ route('laporan.index') }}"
                   class="block text-sm font-semibold px-3 py-2.5 rounded-xl transition {{ request()->routeIs('laporan.*') ? 'bg-emerald-600 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                    Laporan & Analytics
                </a>
            @endif

            <div class="pt-2 mt-2 border-t border-slate-100 flex items-center gap-2">
                <a href="{{ route('profile.edit') }}"
                   class="flex-1 text-center px-3 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700 transition">
                    ✏️ Edit Profil
                </a>
                <form action="{{ route('logout') }}" method="POST" class="flex-1">
                    @csrf
                    <button type="submit"
                            class="w-full px-3 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-xs font-bold text-rose-600 transition">
                        🚪 Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>

<script>
function toggleDropdown(event) {
    event.stopPropagation();
    const dropdown = document.getElementById('profileDropdown');
    if (dropdown) dropdown.classList.toggle('hidden');
}

function toggleMobileMenu() {
    const mobileMenu = document.getElementById('mobileMenu');
    if (mobileMenu) mobileMenu.classList.toggle('hidden');
}

window.addEventListener('click', function() {
    const dropdown = document.getElementById('profileDropdown');
    if (dropdown && !dropdown.classList.contains('hidden')) {
        dropdown.classList.add('hidden');
    }
});
</script>
@endauth

<!-- Main Content -->
<main class="flex-1 max-w-7xl w-full mx-auto p-4 sm:p-6">
    @yield('content')
</main>

<!-- SweetAlert Popups -->
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: @json(session('title') ?? 'Berhasil!'),
        text: @json(session('success')),
        confirmButtonText: 'Oke',
        confirmButtonColor: '#2563eb',
        customClass: {
            popup: 'rounded-[2rem] p-6 shadow-2xl',
            confirmButton: 'px-8 py-2.5 rounded-xl font-bold text-sm'
        }
    });
</script>
@endif

@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: @json(session('title') ?? 'Terjadi Kesalahan'),
        text: @json(session('error')),
        confirmButtonText: 'Oke',
        confirmButtonColor: '#2563eb',
        customClass: {
            popup: 'rounded-[2rem] p-6 shadow-2xl',
            confirmButton: 'px-8 py-2.5 rounded-xl font-bold text-sm'
        }
    });
</script>
@endif

@if($errors->any())
<script>
    Swal.fire({
        icon: 'error',
        title: 'Validasi Gagal',
        text: @json($errors->first()),
        confirmButtonText: 'Oke',
        confirmButtonColor: '#2563eb',
        customClass: {
            popup: 'rounded-[2rem] p-6 shadow-2xl',
            confirmButton: 'px-8 py-2.5 rounded-xl font-bold text-sm'
        }
    });
</script>
@endif

</body>
</html>