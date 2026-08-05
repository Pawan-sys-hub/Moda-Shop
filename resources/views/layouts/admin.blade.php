<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — MODA Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --sidebar-w: 240px; }
        body { font-family: 'Inter', sans-serif; background: #f8f8f8; margin: 0; }
        h1,h2,h3,h4,h5,h6 { font-family: 'Poppins', sans-serif; }

        .sidebar { position: fixed; top: 0; left: 0; width: var(--sidebar-w); height: 100vh; background: #000; overflow-y: auto; z-index: 100; }
        .sidebar-brand { font-family: 'Poppins', sans-serif; font-weight: 900; font-size: 1.6rem; letter-spacing: 0.08em; color: #fff; padding: 1.5rem 1.5rem 0.5rem; display: block; text-decoration: none; }
        .sidebar-label { font-size: 0.65rem; text-transform: uppercase; letter-spacing: 0.12em; color: rgba(255,255,255,0.35); padding: 1.2rem 1.5rem 0.4rem; font-family: 'Poppins', sans-serif; font-weight: 600; }
        .sidebar-link { display: flex; align-items: center; gap: 0.75rem; padding: 0.65rem 1.5rem; color: rgba(255,255,255,0.7); text-decoration: none; font-size: 0.875rem; font-weight: 500; transition: all .2s; border-left: 3px solid transparent; }
        .sidebar-link:hover, .sidebar-link.active { color: #fff; background: rgba(255,255,255,0.07); border-left-color: #fff; }
        .sidebar-link i { font-size: 1rem; width: 18px; }

        .topbar { height: 64px; background: #fff; border-bottom: 1px solid #e8e8e8; display: flex; align-items: center; padding: 0 2rem; justify-content: space-between; }
        .page-title { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 1.1rem; margin: 0; }
        .admin-name { font-size: 0.875rem; font-weight: 500; color: #444; }

        .main-content { margin-left: var(--sidebar-w); min-height: 100vh; }
        .content-area { padding: 2rem; }

        .stat-card { background: #fff; border: 1px solid #e8e8e8; border-radius: 4px; padding: 1.5rem; }
        .stat-card .stat-num { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 2rem; }
        .stat-card .stat-label { font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.08em; color: #888; font-weight: 600; }
        .stat-card .stat-icon { font-size: 2rem; opacity: 0.15; }

        .admin-table th { font-family: 'Poppins', sans-serif; font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.08em; font-weight: 600; color: #888; border-bottom: 2px solid #000; }
        .admin-table td { vertical-align: middle; font-size: 0.88rem; }

        .btn-sm-dark { background: #000; color: #fff; border: 1px solid #000; padding: 0.3rem 0.8rem; font-size: 0.78rem; font-family: 'Poppins', sans-serif; font-weight: 600; border-radius: 2px; transition: all .2s; text-decoration: none; display: inline-block; cursor: pointer; }
        .btn-sm-dark:hover { background: #fff; color: #000; }
        .btn-sm-outline { background: #fff; color: #000; border: 1px solid #000; padding: 0.3rem 0.8rem; font-size: 0.78rem; font-family: 'Poppins', sans-serif; font-weight: 600; border-radius: 2px; transition: all .2s; text-decoration: none; display: inline-block; cursor: pointer; }
        .btn-sm-outline:hover { background: #000; color: #fff; }

        .alert { border-radius: 2px; font-size: 0.88rem; }
        .form-control, .form-select { border-radius: 2px; font-size: 0.88rem; }
        .form-control:focus, .form-select:focus { box-shadow: none; border-color: #000; }
        .form-label { font-family: 'Poppins', sans-serif; font-size: 0.8rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); transition: transform .3s; }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }

        /* ─── Admin Compact Pagination ─── */
        nav[role="navigation"] { display: flex; justify-content: center; flex-wrap: wrap; gap: 2px; }
        nav[role="navigation"] svg { width: 12px !important; height: 12px !important; display: inline-block; vertical-align: middle; }
        nav[role="navigation"] span,
        nav[role="navigation"] a {
            display: inline-flex; align-items: center; justify-content: center;
            min-width: 32px; height: 32px; padding: 0 8px; margin: 0 1px;
            font-family: 'Poppins', sans-serif; font-size: 0.75rem; font-weight: 500;
            border: 1px solid #e0e0e0; text-decoration: none; color: #333;
            transition: background .15s, color .15s, border-color .15s;
        }
        nav[role="navigation"] a:hover { background: #000; color: #fff; border-color: #000; }
        nav[role="navigation"] span[aria-current="page"] > span {
            background: #000; color: #fff; border-color: #000;
            min-width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; padding: 0 8px;
        }
        nav[role="navigation"] span[aria-disabled="true"] span { color: #ccc; border-color: #eee; cursor: default; }
        .pagination { display: flex; flex-wrap: wrap; gap: 2px; list-style: none; padding: 0; margin: 1rem 0 0; justify-content: center; }
        .pagination .page-item .page-link {
            border-radius: 0; font-family: 'Poppins', sans-serif; font-size: 0.75rem;
            color: #333; border: 1px solid #e0e0e0; padding: 0.3rem 0.6rem;
            min-height: 32px; display: inline-flex; align-items: center;
        }
        .pagination .page-item.active .page-link { background: #000; border-color: #000; color: #fff; }
        .pagination .page-item .page-link:hover { background: #000; color: #fff; border-color: #000; }
        .pagination svg { width: 12px !important; height: 12px !important; max-width: 12px; }
    </style>
    @stack('styles')
</head>
<body>
{{-- Sidebar --}}
<div class="sidebar" id="sidebar">
    <a class="sidebar-brand" href="{{ route('admin.dashboard') }}">MODA</a>
    <div class="sidebar-label">Menu</div>

    <a class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
        <i class="bi bi-grid-1x2"></i> Dashboard
    </a>
    <a class="sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
        <i class="bi bi-box-seam"></i> Products
    </a>
    <a class="sidebar-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
        <i class="bi bi-receipt"></i> Orders
    </a>
    <a class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
        <i class="bi bi-people"></i> Customers
    </a>
    <a class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
        <i class="bi bi-tags"></i> Categories
    </a>
    <a class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.index') }}">
        <i class="bi bi-sliders"></i> Settings
    </a>

    <div class="sidebar-label" style="margin-top:auto">Account</div>
    <a class="sidebar-link" href="{{ route('home') }}" target="_blank">
        <i class="bi bi-arrow-up-right-square"></i> View Store
    </a>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="sidebar-link w-100 text-start border-0" style="background:none;color:rgba(255,255,255,0.7)">
            <i class="bi bi-box-arrow-left"></i> Logout
        </button>
    </form>
</div>

{{-- Main content --}}
<div class="main-content">
    <div class="topbar">
        <h1 class="page-title">@yield('title', 'Dashboard')</h1>
        <div class="d-flex align-items-center gap-3">
            @if(session('success'))
            <div class="alert alert-success py-1 mb-0 px-3">{{ session('success') }}</div>
            @endif
            @if(session('error'))
            <div class="alert alert-danger py-1 mb-0 px-3">{{ session('error') }}</div>
            @endif
            <span class="admin-name"><i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}</span>
        </div>
    </div>

    <div class="content-area">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
