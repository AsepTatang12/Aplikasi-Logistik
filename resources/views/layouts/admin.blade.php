<!DOCTYPE html>
<html lang="id" x-data="{ sidebarOpen: false }" x-cloak>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Tagamon Artha Selaras</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>

    <style>
        [x-cloak] { display: none !important; }
        :root{
            --ink:#0e1013;
            --panel:#171a1f;
            --panel-2:#1e222a;
            --line: rgba(255,255,255,0.07);
            --red:#e13a2e;
            --red-dim: rgba(225,58,46,0.15);
            --amber:#f2a93c;
            --green:#33c37e;
            --text:#eef0f3;
            --muted:#8b93a1;
        }
        html,body{ background:var(--ink); color:var(--text); font-family:'Inter',sans-serif; }
        .font-display{ font-family:'Poppins',sans-serif; }
        ::-webkit-scrollbar{ width:8px; height:8px; }
        ::-webkit-scrollbar-thumb{ background:#2a2f38; border-radius:8px; }
        ::-webkit-scrollbar-track{ background:transparent; }

        .nav-link{
            display:flex; align-items:center; gap:.7rem;
            padding:.62rem .8rem; border-radius:.65rem;
            color:var(--muted); font-size:.875rem; font-weight:500;
            transition:.15s ease; border-left:2px solid transparent;
        }
        .nav-link:hover{ background:rgba(255,255,255,0.04); color:var(--text); }
        .nav-link.active{
            background: linear-gradient(90deg, var(--red-dim), transparent);
            color:#fff; border-left-color:var(--red);
        }
        .nav-link.active svg{ color:var(--red); }
        .nav-group-label{
            font-size:.68rem; letter-spacing:.12em; text-transform:uppercase;
            color:#5b6270; font-weight:600; padding:1.1rem .8rem .35rem;
        }
        .card{
            background: linear-gradient(180deg, var(--panel-2), var(--panel));
            border:1px solid var(--line);
            border-radius: 1rem;
        }
        .btn-primary{
            background: linear-gradient(180deg,#ef4436, #d32a1f);
            box-shadow: 0 6px 18px -6px rgba(225,58,46,.55);
        }
        .btn-primary:hover{ filter:brightness(1.06); }
        nav[role="navigation"] { color: var(--muted); font-size: .8rem; }
        nav[role="navigation"] a, nav[role="navigation"] span {
            border-radius: .5rem !important;
        }
        nav[role="navigation"] a:hover { background: rgba(255,255,255,0.05); }

        .ticket-notch{
            background:
                radial-gradient(circle at 0 50%, var(--ink) 8px, transparent 8.5px) left center,
                radial-gradient(circle at 100% 50%, var(--ink) 8px, transparent 8.5px) right center;
            background-repeat:no-repeat; background-size:50% 100%;
        }

        .form-label{ display:block; font-size:.8rem; font-weight:500; color:var(--muted); margin-bottom:.4rem; }
        .form-input, .form-select, .form-textarea{
            width:100%; background:var(--ink); border:1px solid var(--line); border-radius:.6rem;
            padding:.6rem .8rem; font-size:.875rem; color:var(--text); outline:none; transition:.15s ease;
        }
        .form-input:focus, .form-select:focus, .form-textarea:focus{ border-color:var(--red); box-shadow:0 0 0 3px var(--red-dim); }
        .form-error{ color:#f87171; font-size:.75rem; margin-top:.35rem; }
        .btn-outline{
            border:1px solid var(--line); color:var(--text); border-radius:.6rem;
            padding:.6rem 1rem; font-size:.875rem; font-weight:500; transition:.15s ease;
        }
        .btn-outline:hover{ background:var(--panel-2); }
        .badge{ display:inline-flex; align-items:center; gap:.35rem; padding:.3rem .65rem; border-radius:.5rem; font-size:.72rem; font-weight:600; }
        .table-wrap table{ width:100%; font-size:.875rem; }
        .table-wrap thead th{
            text-align:left; font-size:.68rem; text-transform:uppercase; letter-spacing:.08em;
            color:var(--muted); font-weight:600; padding:.7rem 1.1rem; border-bottom:1px solid var(--line);
        }
        .table-wrap tbody td{ padding:.85rem 1.1rem; border-bottom:1px solid var(--line); color:var(--text); }
        .table-wrap tbody tr:last-child td{ border-bottom:none; }
        .table-wrap tbody tr:hover{ background:rgba(255,255,255,0.02); }
        .pagination-wrap nav{ color:var(--muted); }
        .pagination-wrap nav span, .pagination-wrap nav a{ font-size:.8rem !important; }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen">

    <!-- Mobile overlay -->
    <div x-show="sidebarOpen" @click="sidebarOpen=false" class="fixed inset-0 bg-black/60 z-30 lg:hidden" x-cloak></div>

    <div class="flex min-h-screen">

        <!-- SIDEBAR -->
        <aside
            class="fixed lg:static z-40 top-0 left-0 h-full w-[15.5rem] shrink-0 bg-[var(--panel)] border-r border-[var(--line)] flex flex-col transition-transform duration-200 -translate-x-full lg:translate-x-0"
            :class="sidebarOpen && '!translate-x-0'"
        >
            <div class="flex items-center gap-3 px-5 py-5 border-b border-[var(--line)]">
                <div class="w-9 h-9 rounded-lg bg-[var(--red-dim)] flex items-center justify-center">
                    <span class="font-display font-extrabold text-[var(--red)] text-sm">AS</span>
                </div>
                <div class="leading-tight">
                    <p class="font-display font-bold text-[13.5px] text-white tracking-wide">TAGAMON ARTHA</p>
                    <p class="text-[10px] text-[var(--muted)] tracking-[0.15em]">SISTEM LOGISTIK MATERIAL</p>
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 pb-6">
                <p class="nav-group-label">Utama</p>
                <a href="{{ route('dashboard') ?? '#' }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    @include('partials.icon', ['name'=>'grid'])
                    Dashboard
                </a>

                <p class="nav-group-label">Transaksi Material</p>
                <a href="{{ url('/material-masuk') }}" class="nav-link {{ request()->is('material-masuk*') ? 'active' : '' }}">
                    @include('partials.icon', ['name'=>'arrow-down-circle'])
                    Material Masuk
                </a>
                <a href="{{ url('/material-keluar') }}" class="nav-link {{ request()->is('material-keluar*') ? 'active' : '' }}">
                    @include('partials.icon', ['name'=>'arrow-up-circle'])
                    Material Keluar
                </a>
                <a href="{{ url('/stok-material') }}" class="nav-link {{ request()->is('stok-material*') ? 'active' : '' }}">
                    @include('partials.icon', ['name'=>'layers'])
                    Stok Material
                </a>

                <p class="nav-group-label">Data Master</p>
                <a href="{{ url('/data-material') }}" class="nav-link {{ request()->is('data-material*') ? 'active' : '' }}">
                    @include('partials.icon', ['name'=>'box'])
                    Data Material
                </a>
                <a href="{{ url('/kategori-material') }}" class="nav-link {{ request()->is('kategori-material*') ? 'active' : '' }}">
                    @include('partials.icon', ['name'=>'tag'])
                    Kategori Material
                </a>
                <a href="{{ url('/data-supplier') }}" class="nav-link {{ request()->is('data-supplier*') ? 'active' : '' }}">
                    @include('partials.icon', ['name'=>'truck'])
                    Data Supplier
                </a>
                <a href="{{ url('/data-proyek') }}" class="nav-link {{ request()->is('data-proyek*') ? 'active' : '' }}">
                    @include('partials.icon', ['name'=>'briefcase'])
                    Data Proyek
                </a>

                <p class="nav-group-label">Laporan &amp; Akun</p>
                <a href="{{ url('/laporan') }}" class="nav-link {{ request()->is('laporan*') ? 'active' : '' }}">
                    @include('partials.icon', ['name'=>'file-text'])
                    Lihat Laporan
                </a>
                <a href="{{ url('/profil') }}" class="nav-link {{ request()->is('profil*') ? 'active' : '' }}">
                    @include('partials.icon', ['name'=>'user'])
                    Kelola Profil
                </a>
            </nav>

            <div class="p-3 border-t border-[var(--line)]">
                <form method="POST" action="{{ url('/logout') }}">
                    @csrf
                    <button type="submit" class="nav-link w-full text-left hover:!text-[var(--red)]">
                        @include('partials.icon', ['name'=>'log-out'])
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN -->
        <div class="flex-1 flex flex-col min-w-0">

            <!-- TOPBAR -->
            <header class="sticky top-0 z-20 flex items-center gap-3 px-4 sm:px-6 h-16 bg-[var(--ink)]/90 backdrop-blur border-b border-[var(--line)]">
                <button @click="sidebarOpen=!sidebarOpen" class="lg:hidden p-2 -ml-2 text-[var(--muted)]">
                    @include('partials.icon', ['name'=>'menu'])
                </button>

                <div>
                    <h1 class="font-display font-semibold text-[15px] text-white leading-none">@yield('title', 'Dashboard')</h1>
                    <p class="text-[11px] text-[var(--muted)] mt-1 hidden sm:block">@yield('subtitle', 'Ringkasan aktivitas logistik material')</p>
                </div>

                <div class="ml-auto flex items-center gap-3">
                    <div class="hidden md:flex items-center gap-2 bg-[var(--panel)] border border-[var(--line)] rounded-lg px-3 py-2 w-64">
                        @include('partials.icon', ['name'=>'search', 'class'=>'w-4 h-4 text-[var(--muted)]'])
                        <input type="text" placeholder="Cari material, supplier, proyek…" class="bg-transparent text-sm outline-none w-full placeholder:text-[var(--muted)]">
                    </div>

                    <button class="relative p-2 rounded-lg hover:bg-[var(--panel)] text-[var(--muted)]">
                        @include('partials.icon', ['name'=>'bell'])
                        <span class="absolute top-1.5 right-1.5 w-1.5 h-1.5 rounded-full bg-[var(--red)]"></span>
                    </button>

                    <div class="flex items-center gap-2.5 pl-3 border-l border-[var(--line)]">
                        <div class="w-8 h-8 rounded-full bg-[var(--red-dim)] flex items-center justify-center font-display font-semibold text-[var(--red)] text-xs">
                            {{ strtoupper(substr(auth()->user()->name ?? 'AD', 0, 2)) }}
                        </div>
                        <div class="hidden sm:block leading-tight">
                            <p class="text-xs font-semibold text-white">{{ auth()->user()->name ?? 'Admin' }}</p>
                            <p class="text-[10px] text-[var(--muted)]">Administrator</p>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6">
                @include('partials.alerts')
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
