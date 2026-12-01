<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Teknik Servis Yönetimi')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --success: #16a34a;
            --warning: #d97706;
            --danger: #dc2626;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            color: var(--gray-800);
            background: var(--gray-100);
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--gray-900);
            color: white;
            display: flex;
            flex-direction: column;
            z-index: 100;
            overflow-y: auto;
        }

        .sidebar-logo {
            padding: 20px 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-logo h1 {
            font-size: 13px;
            font-weight: 700;
            color: white;
            line-height: 1.3;
            letter-spacing: 0.02em;
            text-transform: uppercase;
        }

        .sidebar-logo span {
            font-size: 11px;
            color: var(--gray-400);
            font-weight: 400;
        }

        .sidebar-nav { padding: 12px 0; flex: 1; }

        .nav-section-label {
            font-size: 10px;
            font-weight: 600;
            color: var(--gray-500);
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: 8px 20px 4px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 20px;
            color: var(--gray-300);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            transition: background 0.15s, color 0.15s;
            border-radius: 0;
        }

        .nav-link:hover { background: rgba(255,255,255,0.06); color: white; }
        .nav-link.active { background: var(--primary); color: white; }
        .nav-link i { width: 18px; text-align: center; font-size: 13px; }

        .sidebar-user {
            padding: 14px 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 34px; height: 34px;
            border-radius: 50%;
            background: var(--primary);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 13px;
            flex-shrink: 0;
        }

        .user-info { flex: 1; min-width: 0; }
        .user-info .name { font-size: 13px; font-weight: 600; color: white; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .user-info .role { font-size: 11px; color: var(--gray-400); }

        /* Main */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: white;
            border-bottom: 1px solid var(--gray-200);
            padding: 0 24px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .page-title { font-size: 16px; font-weight: 600; color: var(--gray-800); }
        .breadcrumb { font-size: 12px; color: var(--gray-400); margin-top: 2px; }

        .topbar-right { display: flex; align-items: center; gap: 16px; }

        .btn-icon {
            width: 34px; height: 34px;
            border-radius: 8px;
            border: 1px solid var(--gray-200);
            background: white;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            color: var(--gray-500);
            transition: all 0.15s;
            text-decoration: none;
        }
        .btn-icon:hover { background: var(--gray-50); color: var(--gray-700); }

        .content { padding: 24px; flex: 1; }

        /* Buttons */
        .btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 500;
            cursor: pointer;
            border: 1px solid transparent;
            text-decoration: none;
            transition: all 0.15s;
            white-space: nowrap;
        }
        .btn-primary { background: var(--primary); color: white; border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-secondary { background: white; color: var(--gray-700); border-color: var(--gray-300); }
        .btn-secondary:hover { background: var(--gray-50); }
        .btn-danger { background: #fef2f2; color: var(--danger); border-color: #fecaca; }
        .btn-danger:hover { background: #fee2e2; }
        .btn-success { background: #f0fdf4; color: var(--success); border-color: #bbf7d0; }
        .btn-success:hover { background: #dcfce7; }
        .btn-sm { padding: 5px 10px; font-size: 12px; }

        /* Cards */
        .card {
            background: white;
            border-radius: 12px;
            border: 1px solid var(--gray-200);
            overflow: hidden;
        }

        .card-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--gray-100);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-title { font-size: 14px; font-weight: 600; color: var(--gray-800); }
        .card-body { padding: 20px; }

        /* Stat Cards */
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px; }

        .stat-card {
            background: white;
            border-radius: 12px;
            border: 1px solid var(--gray-200);
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .stat-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .stat-icon.blue  { background: #eff6ff; color: var(--primary); }
        .stat-icon.green { background: #f0fdf4; color: var(--success); }
        .stat-icon.red   { background: #fef2f2; color: var(--danger); }
        .stat-icon.yellow{ background: #fffbeb; color: var(--warning); }

        .stat-value { font-size: 28px; font-weight: 700; color: var(--gray-900); line-height: 1; }
        .stat-label { font-size: 12px; color: var(--gray-500); margin-top: 4px; }

        /* Table */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead th {
            padding: 10px 14px;
            text-align: left;
            font-size: 11px;
            font-weight: 600;
            color: var(--gray-500);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            background: var(--gray-50);
            border-bottom: 1px solid var(--gray-200);
        }
        tbody td {
            padding: 12px 14px;
            border-bottom: 1px solid var(--gray-100);
            vertical-align: middle;
        }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: var(--gray-50); }

        /* Badges */
        .badge {
            display: inline-flex; align-items: center;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }
        .badge-blue   { background: #eff6ff; color: #1d4ed8; }
        .badge-green  { background: #f0fdf4; color: #15803d; }
        .badge-red    { background: #fef2f2; color: #b91c1c; }
        .badge-yellow { background: #fffbeb; color: #b45309; }
        .badge-gray   { background: var(--gray-100); color: var(--gray-600); }
        .badge-purple { background: #faf5ff; color: #7c3aed; }
        .badge-orange { background: #fff7ed; color: #c2410c; }

        /* Forms */
        .form-group { margin-bottom: 16px; }
        .form-label { display: block; font-size: 13px; font-weight: 500; color: var(--gray-700); margin-bottom: 6px; }
        .form-control {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid var(--gray-300);
            border-radius: 8px;
            font-size: 13.5px;
            color: var(--gray-800);
            background: white;
            transition: border-color 0.15s;
            font-family: inherit;
        }
        .form-control:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
        .form-control.is-invalid { border-color: var(--danger); }
        .invalid-feedback { font-size: 12px; color: var(--danger); margin-top: 4px; }

        select.form-control { cursor: pointer; }
        textarea.form-control { resize: vertical; min-height: 80px; }

        .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; }

        /* Alerts */
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13.5px;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 16px;
        }
        .alert-success { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }
        .alert-danger  { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
        .alert-warning { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }

        /* Pagination */
        .pagination-wrap {
            display: flex; align-items: center; justify-content: space-between;
            padding: 12px 20px;
            border-top: 1px solid var(--gray-100);
            font-size: 13px;
            color: var(--gray-500);
        }
        .pagination { display: flex; gap: 4px; }
        .pagination a, .pagination span {
            padding: 5px 10px;
            border-radius: 6px;
            border: 1px solid var(--gray-200);
            text-decoration: none;
            color: var(--gray-600);
            font-size: 13px;
        }
        .pagination .active span { background: var(--primary); color: white; border-color: var(--primary); }
        .pagination a:hover { background: var(--gray-50); }

        /* Filter Bar */
        .filter-bar {
            display: flex; gap: 10px; align-items: center;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }
        .filter-bar .form-control { width: auto; }
        .filter-bar input[type="text"] { min-width: 220px; }

        /* Status Timeline */
        .timeline { padding: 0; list-style: none; }
        .timeline-item { display: flex; gap: 12px; padding-bottom: 20px; position: relative; }
        .timeline-item:last-child { padding-bottom: 0; }
        .timeline-item:not(:last-child)::before {
            content: '';
            position: absolute;
            left: 15px; top: 32px;
            width: 2px; bottom: 0;
            background: var(--gray-200);
        }
        .timeline-dot {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: var(--gray-100);
            border: 2px solid var(--gray-300);
            display: flex; align-items: center; justify-content: center;
            font-size: 12px;
            color: var(--gray-500);
            flex-shrink: 0;
            z-index: 1;
        }
        .timeline-dot.done { background: var(--primary); border-color: var(--primary); color: white; }
        .timeline-content { padding-top: 4px; }
        .timeline-content .ts { font-size: 11px; color: var(--gray-400); }

        /* Page Actions */
        .page-actions { display: flex; gap: 8px; align-items: center; }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 48px 24px;
            color: var(--gray-400);
        }
        .empty-state i { font-size: 40px; margin-bottom: 12px; }
        .empty-state p { font-size: 14px; }

        @media (max-width: 1024px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
    @stack('styles')
</head>
<body>
    {{-- Sidebar --}}
    <aside class="sidebar">
        <div class="sidebar-logo">
            <h1>Teknik Servis<br>Yönetim Sistemi</h1>
            <span>Operasyon Platformu</span>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section-label">Genel</div>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i> Dashboard
            </a>

            <div class="nav-section-label">Operasyon</div>
            <a href="{{ route('work-orders.index') }}" class="nav-link {{ request()->routeIs('work-orders.*') ? 'active' : '' }}">
                <i class="fas fa-clipboard-list"></i> İş Emirleri
            </a>
            <a href="{{ route('subcontractors.index') }}" class="nav-link {{ request()->routeIs('subcontractors.*') ? 'active' : '' }}">
                <i class="fas fa-hard-hat"></i> Taşeronlar
            </a>
            <a href="{{ route('locations.index') }}" class="nav-link {{ request()->routeIs('locations.*') ? 'active' : '' }}">
                <i class="fas fa-store"></i> Mağazalar
            </a>

            <div class="nav-section-label">Depo</div>
            <a href="{{ route('warehouses.index') }}" class="nav-link {{ request()->routeIs('warehouses.*') ? 'active' : '' }}">
                <i class="fas fa-warehouse"></i> Depolar
            </a>
            <a href="{{ route('materials.index') }}" class="nav-link {{ request()->routeIs('materials.*') ? 'active' : '' }}">
                <i class="fas fa-boxes"></i> Malzemeler
            </a>
            <a href="{{ route('stock-movements.index') }}" class="nav-link {{ request()->routeIs('stock-movements.*') ? 'active' : '' }}">
                <i class="fas fa-exchange-alt"></i> Stok Hareketleri
            </a>
            <a href="{{ route('stock-transfers.index') }}" class="nav-link {{ request()->routeIs('stock-transfers.*') ? 'active' : '' }}">
                <i class="fas fa-truck"></i> Transferler
            </a>

            <div class="nav-section-label">Analiz</div>
            <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <i class="fas fa-chart-bar"></i> Raporlar
            </a>

            @if(auth()->user()?->isAdmin())
            <div class="nav-section-label">Sistem</div>
            <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Kullanıcılar
            </a>
            @endif
        </nav>

        <div class="sidebar-user">
            <div class="user-avatar">{{ strtoupper(substr(auth()->user()?->name ?? 'U', 0, 1)) }}</div>
            <div class="user-info">
                <div class="name">{{ auth()->user()?->name }}</div>
                <div class="role">{{ auth()->user()?->role?->display_name }}</div>
            </div>
            <form action="{{ route('logout') }}" method="POST" style="margin-left: auto;">
                @csrf
                <button type="submit" class="btn-icon" title="Çıkış" style="background:transparent;border-color:rgba(255,255,255,0.2);color:var(--gray-400);">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </form>
        </div>
    </aside>

    {{-- Main --}}
    <div class="main-content">
        <header class="topbar">
            <div>
                <div class="page-title">@yield('page-title', 'Dashboard')</div>
                @hasSection('breadcrumb')
                <div class="breadcrumb">@yield('breadcrumb')</div>
                @endif
            </div>
            <div class="topbar-right">
                @yield('topbar-actions')
            </div>
        </header>

        <main class="content">
            @if(session('success'))
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
