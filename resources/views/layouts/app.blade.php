<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SnackJoy') | Cemilan Enak, Mood Jadi Naik!</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --snack-orange: #F97316;
            --snack-orange-dark: #EA580C;
            --sidebar-bg: linear-gradient(180deg, #0d6efd 0%, #0a58ca 100%);
            --sidebar-width: 260px;
        }
        * { font-family: 'Nunito', sans-serif; }
        body { background: #f0f2f5; overflow-x: hidden; }

        /* ─── Sidebar ──────────────────────────────────── */
        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: var(--sidebar-bg);
            position: fixed; top: 0; left: 0;
            z-index: 1000;
            transition: width 0.3s;
            display: flex; flex-direction: column;
        }
        .sidebar .brand {
            padding: 20px 18px 14px;
            border-bottom: 1px solid rgba(255,255,255,0.15);
        }
        .brand-title { font-size: 22px; font-weight: 900; color: #fff; letter-spacing: -0.5px; }
        .brand-sub   { font-size: 11px; color: rgba(255,255,255,0.65); }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 10px 18px;
            border-radius: 10px;
            margin: 2px 10px;
            font-weight: 700;
            font-size: 14px;
            transition: all 0.2s;
            display: flex; align-items: center; gap: 10px;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.18);
            color: #fff;
            padding-left: 22px;
        }
        .sidebar .nav-section {
            font-size: 10px; font-weight: 800;
            color: rgba(255,255,255,0.45);
            letter-spacing: 1px; text-transform: uppercase;
            padding: 12px 20px 4px;
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 14px;
            border-top: 1px solid rgba(255,255,255,0.15);
        }
        .user-box {
            background: rgba(255,255,255,0.12);
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 10px;
        }

        /* ─── Main content ─────────────────────────────── */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex; flex-direction: column;
        }
        .topbar {
            background: #fff;
            padding: 12px 28px;
            border-bottom: 1px solid #e2e8f0;
            position: sticky; top: 0; z-index: 100;
            display: flex; align-items: center; justify-content: space-between;
        }
        .content-area { padding: 28px; flex: 1; }

        /* ─── Cards ────────────────────────────────────── */
        .stat-card {
            background: #fff;
            border-radius: 16px;
            padding: 22px;
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            transition: transform 0.2s;
        }
        .stat-card:hover { transform: translateY(-3px); }
        .stat-card .icon {
            width: 52px; height: 52px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 24px;
        }
        .stat-card .value { font-size: 28px; font-weight: 900; color: #1e293b; }
        .stat-card .label { font-size: 13px; color: #64748b; font-weight: 600; }

        /* ─── Product Cards ─────────────────────────────── */
        .product-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            transition: all 0.25s;
        }
        .product-card:hover {
            box-shadow: 0 8px 24px rgba(0,0,0,0.12);
            transform: translateY(-4px);
        }
        .product-card .img-wrap {
            position: relative;
            padding-top: 68%;
            overflow: hidden;
        }
        .product-card .img-wrap img {
            position: absolute; top:0; left:0;
            width:100%; height:100%;
            object-fit: cover;
            transition: transform 0.3s;
        }
        .product-card:hover .img-wrap img { transform: scale(1.06); }

        /* ─── Nutrition bars ────────────────────────────── */
        .nut-bar-track { background: #f1f5f9; border-radius: 6px; height: 8px; overflow: hidden; }
        .nut-bar-fill  { height: 100%; border-radius: 6px; transition: width 0.6s ease; }

        /* ─── Smart Filter ──────────────────────────────── */
        .diet-filter-card {
            border: 2px solid #e2e8f0;
            border-radius: 14px;
            padding: 14px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .diet-filter-card.selected { border-color: #0d6efd; background: #eff6ff; }
        .diet-filter-card:hover    { border-color: #93c5fd; }

        /* ─── Alert ─────────────────────────────────────── */
        .alert { border-radius: 12px; border: none; font-weight: 600; }

        /* ─── Badge ─────────────────────────────────────── */
        .badge { font-weight: 700; font-size: 11px; }

        /* ─── Cart badge on nav ─────────────────────────── */
        .cart-badge-nav {
            position: absolute; top: -5px; right: -8px;
            background: var(--snack-orange);
            color: #fff; border-radius: 50%;
            width: 18px; height: 18px;
            font-size: 10px; font-weight: 900;
            display: flex; align-items: center; justify-content: center;
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-thumb { background: #0d6efd; border-radius: 4px; }
    </style>
    @stack('styles')
</head>
<body>

{{-- ═══ SIDEBAR ═══════════════════════════════════════════════════════════ --}}
<div class="sidebar shadow">
    <div class="brand">
        <div class="d-flex align-items-center gap-2 mb-1">
            <span style="font-size:26px">🍿</span>
            <div>
                <div class="brand-title">SnackJoy</div>
                <div class="brand-sub">Sistem Penjualan Snack</div>
            </div>
        </div>
    </div>
    
    <nav class="flex-grow-1 py-2">
        <div class="nav-section">Menu Utama</div>
        <a href="{{ route('dashboard') }}"
           class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('produk.index') }}"
           class="nav-link {{ request()->is('produk*') && !request()->is('admin*') ? 'active' : '' }}">
            <i class="bi bi-bag-heart"></i> Katalog Snack
        </a>
        <a href="{{ route('keranjang') }}"
           class="nav-link {{ request()->is('keranjang') ? 'active' : '' }}" style="position:relative">
            <i class="bi bi-cart3"></i> Keranjang
            @php $cartCount = collect(session('keranjang', []))->sum('qty') @endphp
            @if($cartCount > 0)
                <span class="badge bg-warning text-dark ms-auto">{{ $cartCount }}</span>
            @endif
        </a>
        <a href="{{ route('transaksi.riwayat') }}"
           class="nav-link {{ request()->is('transaksi/riwayat') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i> Riwayat Pesanan
        </a>

        @if(auth()->user()->role === 'admin')
        <div class="nav-section mt-2">Admin Panel</div>
        <a href="{{ url('/admin') }}"
           class="nav-link {{ request()->is('admin') ? 'active' : '' }}">
            <i class="bi bi-shield-lock-fill"></i> Admin Panel
        </a>
        <a href="{{ url('/admin/produk') }}"
           class="nav-link {{ request()->is('admin/produk*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Kelola Produk
        </a>
        <a href="{{ url('/admin/transaksi') }}"
           class="nav-link {{ request()->is('admin/transaksi*') ? 'active' : '' }}">
            <i class="bi bi-cart-check"></i> Semua Transaksi
            @php $pending = \App\Models\Transaksi::where('status','pending')->count() @endphp
            @if($pending > 0)
                <span class="badge bg-danger ms-auto">{{ $pending }}</span>
            @endif
        </a>
        <a href="{{ url('/laporan') }}"
           class="nav-link {{ request()->is('laporan*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line"></i> Laporan
        </a>
        <a href="{{ url('/admin/users') }}"
           class="nav-link {{ request()->is('admin/users*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i> Data User
        </a>
        <a href="{{ url('/setting') }}"
           class="nav-link {{ request()->is('setting*') ? 'active' : '' }}">
            <i class="bi bi-gear-fill"></i> Setting
        </a>
        @endif
    </nav>

    <div class="sidebar-footer">
        @auth
        <div class="user-box text-white mb-2">
            <div class="d-flex align-items-center gap-2">
                <div style="width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,0.25);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:15px">
                    {{ strtoupper(substr(auth()->user()->name,0,1)) }}
                </div>
                <div>
                    <div style="font-weight:800;color:#fff;font-size:13px">{{ auth()->user()->name }}</div>
                    <div style="font-size:11px;color:rgba(255,255,255,0.65)">{{ ucfirst(auth()->user()->role) }}</div>
                </div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-danger btn-sm w-100 rounded-pill fw-bold">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
        @endauth
    </div>
</div>

{{-- ═══ MAIN CONTENT ═══════════════════════════════════════════════════════ --}}
<div class="main-content">
    {{-- Topbar --}}
    <div class="topbar">
        <div>
            <span class="fw-800" style="font-size:16px;font-weight:800">@yield('page-title', 'Dashboard')</span>
            <div style="font-size:12px;color:#64748b">@yield('page-subtitle', '')</div>
        </div>
        <div class="d-flex align-items-center gap-3">
            {{-- Cart icon --}}
            <a href="{{ route('keranjang') }}" style="position:relative;color:#1e293b">
                <i class="bi bi-cart3" style="font-size:20px"></i>
                @if(isset($cartCount) && $cartCount > 0 || collect(session('keranjang',[])) ->sum('qty') > 0)
                    <span class="cart-badge-nav">{{ collect(session('keranjang',[])) ->sum('qty') }}</span>
                @endif
            </a>
            {{-- User dropdown --}}
            <div class="dropdown">
                <button class="btn btn-light border shadow-sm dropdown-toggle btn-sm fw-bold" data-bs-toggle="dropdown">
                    👤 {{ auth()->user()->name }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person-circle me-2"></i>Profile</a></li>
                    <li><a class="dropdown-item" href="{{ route('transaksi.riwayat') }}"><i class="bi bi-receipt me-2"></i>Pesananku</a></li>
                    @if(auth()->user()->role === 'admin')
                    <li><a class="dropdown-item" href="{{ url('/admin') }}"><i class="bi bi-shield-lock me-2"></i>Admin Panel</a></li>
                    @endif
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Flash Messages --}}
    <div class="px-4 pt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <div class="content-area">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
@stack('scripts')
</body>
</html>
