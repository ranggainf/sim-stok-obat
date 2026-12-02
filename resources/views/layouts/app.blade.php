<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Informasi Stok Obat')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { colors: { brand: '#0f766e' } } }
        }
    </script>
</head>
<body class="bg-slate-100 font-sans text-slate-800">
    <div class="min-h-screen lg:flex">
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 -translate-x-full transform bg-slate-900 px-4 py-6 text-white transition lg:static lg:translate-x-0">
            <div class="mb-8 flex items-center gap-3 px-2">
                <div class="grid h-10 w-10 place-items-center rounded-xl bg-teal-500 text-xl font-bold">+</div>
                <div>
                    <p class="font-bold">Sim Obat</p>
                    <p class="text-xs text-slate-400">Kendali Stok Apotek</p>
                </div>
            </div>

            <nav class="space-y-1">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 {{ request()->routeIs('dashboard') ? 'bg-teal-600' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span>▦</span> <span>Dashboard</span>
                </a>
                <a href="{{ route('obats.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 {{ request()->routeIs('obats.*') ? 'bg-teal-600' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span>◫</span> <span>Data Obat</span>
                </a>
                <a href="{{ route('stock-movements.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 {{ request()->routeIs('stock-movements.*') ? 'bg-teal-600' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span>⇄</span> <span>Mutasi Stok</span>
                </a>

                @if(auth()->user()?->isAdmin())
                <a href="{{ route('petugas.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 {{ request()->routeIs('petugas.*') ? 'bg-teal-600' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span>♙</span> <span>Kelola Petugas</span>
                </a>
                @endif
                <a href="{{ route('laporan.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 {{ request()->routeIs('laporan.*') ? 'bg-teal-600' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span>▤</span> <span>Laporan PDF</span>
                </a>
                <a href="{{ route('pengaturan.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 {{ request()->routeIs('pengaturan.*') ? 'bg-teal-600' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span>⚙</span> <span>Pengaturan</span>
                </a>
            </nav>
        </aside>

        <div id="overlay" class="fixed inset-0 z-30 hidden bg-slate-950/50 lg:hidden"></div>

        <div class="min-w-0 flex-1">
            <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 shadow-sm sm:px-6 lg:px-8">
                <button id="menuButton" type="button" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden" aria-label="Buka menu">☰</button>
                <div>
                    <p class="text-sm text-slate-500">Sistem Informasi Stok Obat</p>
                    <p class="text-xs text-slate-400">{{ now()->isoFormat('dddd, D MMMM Y') }}</p>
                </div>
                @auth
                <div class="flex items-center gap-3">
                    <div class="hidden text-right sm:block">
                        <p class="text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-500">{{ ucfirst(auth()->user()->role) }}</p>
                    </div>
                    <span class="rounded-full {{ auth()->user()->isAdmin() ? 'bg-violet-100 text-violet-700' : 'bg-blue-100 text-blue-700' }} px-2.5 py-1 text-xs font-bold">{{ strtoupper(auth()->user()->role) }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Keluar</button>
                    </form>
                </div>
                @endauth
            </header>

            <main class="p-4 sm:p-6 lg:p-8">
                @if (session('success'))
                    <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        <strong>Berhasil:</strong> {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        <strong>Gagal:</strong> {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        <strong>Periksa kembali input berikut:</strong>
                        <ul class="mt-2 list-inside list-disc">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        const menuButton = document.getElementById('menuButton');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        function toggleMenu(open) {
            sidebar.classList.toggle('-translate-x-full', !open);
            overlay.classList.toggle('hidden', !open);
        }

        menuButton?.addEventListener('click', () => toggleMenu(true));
        overlay?.addEventListener('click', () => toggleMenu(false));
    </script>
</body>
</html>
