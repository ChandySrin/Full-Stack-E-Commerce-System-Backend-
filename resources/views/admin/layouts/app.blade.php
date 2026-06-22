<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>
    <style>
        :root { color-scheme: light; --border: #d8dee8; --ink: #172033; --muted: #64748b; --panel: #ffffff; --bg: #f5f7fb; --brand: #0f766e; --danger: #b42318; }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--bg); color: var(--ink); font-family: Arial, Helvetica, sans-serif; }
        a { color: inherit; text-decoration: none; }
        .shell { display: grid; grid-template-columns: 260px 1fr; min-height: 100vh; }
        .sidebar { background: #111827; color: #e5e7eb; padding: 24px 18px; }
        .brand { font-size: 20px; font-weight: 700; margin-bottom: 24px; }
        .nav { display: grid; gap: 6px; }
        .nav a { border-radius: 8px; color: #cbd5e1; padding: 11px 12px; }
        .nav a.active, .nav a:hover { background: #1f2937; color: #ffffff; }
        .main { padding: 28px; }
        .topbar { align-items: center; display: flex; gap: 16px; justify-content: space-between; margin-bottom: 24px; }
        .page-title { margin: 0; font-size: 28px; }
        .panel { background: var(--panel); border: 1px solid var(--border); border-radius: 8px; padding: 20px; }
        .grid { display: grid; gap: 16px; }
        .stats { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .stat { background: var(--panel); border: 1px solid var(--border); border-radius: 8px; padding: 18px; }
        .stat span { color: var(--muted); display: block; font-size: 13px; margin-bottom: 8px; }
        .stat strong { font-size: 30px; }
        .actions { align-items: center; display: flex; flex-wrap: wrap; gap: 8px; }
        .btn { align-items: center; border: 1px solid transparent; border-radius: 8px; cursor: pointer; display: inline-flex; font-size: 14px; font-weight: 700; min-height: 38px; padding: 9px 13px; }
        .btn.primary { background: var(--brand); color: #ffffff; }
        .btn.secondary { background: #ffffff; border-color: var(--border); color: var(--ink); }
        .btn.danger { background: #fff1f0; border-color: #f7c4bf; color: var(--danger); }
        table { border-collapse: collapse; width: 100%; }
        th, td { border-bottom: 1px solid var(--border); padding: 13px 10px; text-align: left; vertical-align: middle; }
        th { color: var(--muted); font-size: 12px; text-transform: uppercase; }
        .badge { border-radius: 999px; display: inline-block; font-size: 12px; font-weight: 700; padding: 5px 9px; }
        .badge.on { background: #dcfce7; color: #166534; }
        .badge.off { background: #fee2e2; color: #991b1b; }
        .form { display: grid; gap: 16px; max-width: 760px; }
        label { display: grid; gap: 7px; font-weight: 700; }
        input, textarea, select { border: 1px solid var(--border); border-radius: 8px; font: inherit; min-height: 42px; padding: 10px 12px; width: 100%; }
        textarea { min-height: 120px; resize: vertical; }
        .check { align-items: center; display: flex; gap: 10px; font-weight: 700; }
        .check input { min-height: auto; width: auto; }
        .alert { border-radius: 8px; margin-bottom: 16px; padding: 12px 14px; }
        .alert.success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }
        .alert.error { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }
        .muted { color: var(--muted); }
        .pagination { margin-top: 18px; }
        @media (max-width: 900px) {
            .shell { grid-template-columns: 1fr; }
            .sidebar { position: static; }
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .main { padding: 18px; }
            table { font-size: 14px; }
        }
    </style>
</head>
<body>
    <div class="shell">
        <aside class="sidebar">
            <div class="brand">Admin Panel</div>
            <nav class="nav">
                <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">Categories</a>
                <a class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">Products</a>
                <a class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">Orders</a>
                <a class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">Users</a>
            </nav>
        </aside>
        <main class="main">
            <header class="topbar">
                <h1 class="page-title">@yield('title', 'Admin Panel')</h1>
                <div class="actions">
                    <a class="btn secondary" href="{{ config('app.frontend_url') }}">Website</a>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button class="btn secondary" type="submit">Logout</button>
                    </form>
                </div>
            </header>

            @if (session('success'))
                <div class="alert success">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert error">{{ session('error') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert error">{{ $errors->first() }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
