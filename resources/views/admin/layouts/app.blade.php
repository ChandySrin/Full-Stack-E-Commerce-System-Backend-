<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>

    <style>
        :root {
            color-scheme: light;
            --border: #dbeafe;
            --ink: #0f172a;
            --muted: #475569;
            --panel: #ffffff;
            --bg: #f8fafc;
            --brand: #2563eb;
            --danger: #dc2626;
            --brand-weak: #eff6ff;
            --brand-hover: #1d4ed8;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--ink);
            font-family: 'Inter', Arial, Helvetica, sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .shell {
            display: grid;
            grid-template-columns: 264px 1fr;
            min-height: 100vh;
        }

        .sidebar {
            background: #0b1220;
            color: #e5e7eb;
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 28px;
            padding: 0 8px;
            color: #ffffff;
            letter-spacing: 0.2px;
        }

        .brand-mark {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: linear-gradient(135deg, var(--brand), #1d4ed8);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: #fff;
            flex-shrink: 0;
        }

        .nav {
            display: grid;
            gap: 4px;
        }

        .nav a {
            display: flex;
            align-items: center;
            gap: 11px;
            border-radius: 10px;
            color: #94a3b8;
            padding: 11px 12px;
            font-size: 14px;
            font-weight: 500;
            border: 1px solid transparent;
            transition: background 120ms ease, border-color 120ms ease, color 120ms ease;
        }

        .nav a i {
            font-size: 16px;
            width: 18px;
            text-align: center;
        }

        .nav a.active,
        .nav a:hover {
            background: rgba(37, 99, 235, 0.15);
            border-color: rgba(37, 99, 235, 0.35);
            color: #ffffff;
        }

        .nav a.active {
            background: var(--brand);
            color: #ffffff;
        }

        .sidebar-footer {
            margin-top: auto;
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        .user-chip {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px;
            border-radius: 10px;
        }

        .user-chip-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            flex-shrink: 0;
        }

        .user-chip-name {
            font-size: 13px;
            font-weight: 600;
            color: #f1f5f9;
        }

        .user-chip-role {
            font-size: 12px;
            color: #64748b;
        }

        .main {
            padding: 28px 32px;
        }

        .topbar {
            align-items: center;
            display: flex;
            gap: 16px;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .topbar .actions .btn.primary {
            white-space: nowrap;
        }

        .page-title {
            margin: 0;
            font-size: 26px;
            font-weight: 700;
        }

        .page-subtitle {
            margin: 4px 0 0;
            font-size: 14px;
            color: var(--muted);
        }

        .panel {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .grid {
            display: grid;
            gap: 16px;
        }

        .stats {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .stat {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 18px;
        }

        .stat span {
            color: var(--muted);
            display: block;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .stat strong {
            font-size: 30px;
        }

        .actions {
            align-items: center;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .btn {
            align-items: center;
            border: 1px solid transparent;
            border-radius: 10px;
            cursor: pointer;
            display: inline-flex;
            gap: 8px;
            font-size: 14px;
            font-weight: 600;
            min-height: 40px;
            padding: 9px 15px;
            transition: .15s ease;
        }

        .btn.primary {
            background: var(--brand);
            color: #ffffff;
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.18);
        }

        .btn.primary:hover {
            background: var(--brand-hover);
        }

        .btn.secondary:hover {
            border-color: rgba(37, 99, 235, 0.35);
        }

        .btn.secondary {
            background: #ffffff;
            border-color: var(--border);
            color: var(--ink);
        }

        .btn.danger {
            background: #fff1f0;
            border-color: #f7c4bf;
            color: var(--danger);
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border-bottom: 1px solid var(--border);
            padding: 13px 10px;
            text-align: left;
            vertical-align: middle;
        }

        th {
            color: var(--muted);
            font-size: 12px;
            text-transform: uppercase;
        }

        .badge {
            border-radius: 999px;
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            padding: 5px 9px;
        }

        .badge.on {
            background: #dcfce7;
            color: #166534;
        }

        .badge.off {
            background: #fee2e2;
            color: #991b1b;
        }

        .form {
            display: grid;
            gap: 18px;
            max-width: 760px;
        }

        .form-group {
            display: grid;
            gap: 7px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .form-group label {
            display: block;
            font-weight: 700;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            padding-top: 6px;
        }

        .form-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .form-header .back-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #F3F4F6;
            border: 1px solid var(--border);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--ink);
            flex-shrink: 0;
            transition: .15s ease;
        }

        .form-header .back-circle:hover {
            background: var(--brand-weak);
            border-color: rgba(37, 99, 235, 0.35);
        }

        .form-header h2 {
            margin: 0;
        }

        .form-header p {
            margin: 2px 0 0;
        }

        label {
            display: grid;
            gap: 7px;
            font-weight: 700;
        }

        input,
        textarea,
        select {
            border: 1px solid var(--border);
            border-radius: 10px;
            font: inherit;
            min-height: 42px;
            padding: 10px 12px;
            width: 100%;
            transition: .15s ease;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .check {
            align-items: center;
            display: flex;
            gap: 10px;
            font-weight: 700;
        }

        .check input {
            min-height: auto;
            width: auto;
        }

        .alert {
            border-radius: 10px;
            margin-bottom: 16px;
            padding: 12px 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }

        .alert.success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }

        .alert.error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .muted {
            color: var(--muted);
        }

        .pagination {
            margin-top: 18px;
        }

        @media (max-width: 900px) {
            .shell {
                grid-template-columns: 1fr;
            }

            .sidebar {
                position: static;
            }

            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .main {
                padding: 18px;
            }

            table {
                font-size: 14px;
            }
        }

        /* product */
        .product-thumb {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid #E5E7EB;
            background: #F9FAFB;
            flex-shrink: 0;
        }

        .product-thumb-placeholder {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: #F3F4F6;
            border: 1px dashed #D1D5DB;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #9CA3AF;
            font-size: 18px;
            flex-shrink: 0;
        }

        .product-name-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .product-name {
            font-weight: 600;
            color: #1f2937;
            font-size: 14px;
            line-height: 1.3;
        }

        .product-sku {
            font-size: 11px;
            color: #9CA3AF;
            margin-top: 2px;
        }

        .category-tag {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            background: #F3F4F6;
            color: #4B5563;
            font-size: 12px;
            font-weight: 500;
        }

        .price-cell {
            font-weight: 700;
            color: #111827;
            font-size: 14px;
        }


        .stock-cell {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
            font-size: 13px;
        }

        .stock-cell::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
        }

        .stock-ok {
            color: #047857;
        }

        .stock-ok::before {
            background: #10B981;
        }

        .stock-low {
            color: #B45309;
        }

        .stock-low::before {
            background: #F59E0B;
        }

        .stock-out {
            color: #B91C1C;
        }

        .stock-out::before {
            background: #EF4444;
        }


        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 11px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-pill::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
        }

        .status-active {
            background: #ECFDF5;
            color: #047857;
        }

        .status-active::before {
            background: #10B981;
        }

        .status-inactive {
            background: #F3F4F6;
            color: #6B7280;
        }

        .status-inactive::before {
            background: #9CA3AF;
        }

        .row-actions {
            display: flex;
            gap: 6px;
            justify-content: flex-end;
        }

        .icon-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 11px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 500;
            text-decoration: none;
            border: 1px solid transparent;
            transition: .15s ease;
            cursor: pointer;
            white-space: nowrap;
        }

        .icon-btn i {
            font-size: 13px;
        }

        .icon-btn.view {
            background: #F0FDF4;
            color: #15803D;
            border-color: #BBF7D0;
        }

        .icon-btn.view:hover {
            background: #DCFCE7;
        }

        .icon-btn.edit {
            background: #EFF6FF;
            color: #1D4ED8;
            border-color: #BFDBFE;
        }

        .icon-btn.edit:hover {
            background: #DBEAFE;
        }

        .icon-btn.delete {
            background: #FEF2F2;
            color: #B91C1C;
            border-color: #FECACA;
        }

        .icon-btn.delete:hover {
            background: #FEE2E2;
        }


        table tbody tr {
            transition: .15s ease;
        }

        table tbody tr:hover {
            background: #FAFBFC;
        }

        .btn.primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .custom-pagination {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .custom-pagination a,
        .custom-pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            height: 32px;
            padding: 0 10px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            transition: .15s ease;
        }

        .custom-pagination a.pg-nav {
            background: #F9FAFB;
            color: #374151;
            border: 1px solid #E5E7EB;
        }

        .custom-pagination a.pg-nav:hover {
            background: #F3F4F6;
            border-color: #D1D5DB;
        }

        .custom-pagination a.pg-num {
            background: #F9FAFB;
            color: #374151;
            border: 1px solid #E5E7EB;
        }

        .custom-pagination a.pg-num:hover {
            background: #EFF6FF;
            color: #1D4ED8;
            border-color: #BFDBFE;
        }

        .custom-pagination span.pg-current {
            background: #1D4ED8;
            color: #fff;
            border: 1px solid #1D4ED8;
        }

        .custom-pagination span.pg-disabled {
            background: #F9FAFB;
            color: #D1D5DB;
            border: 1px solid #E5E7EB;
            cursor: not-allowed;
        }

        .pagination-info {
            text-align: center;
            font-size: 12px;
            color: #9CA3AF;
            margin-top: 8px;
        }


        /* orders */
        .order-number {
            font-weight: 700;
            color: #1f2937;
            font-size: 13px;
            font-family: monospace;
            letter-spacing: 0.3px;
        }

        .order-date {
            font-size: 11px;
            color: #9CA3AF;
            margin-top: 2px;
        }
        .customer-cell {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .customer-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            flex-shrink: 0;
        }

        .customer-avatar.guest {
            background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
            color: #6366F1;
        }

        .customer-name {
            font-weight: 500;
            color: #1f2937;
            font-size: 13px;
        }
        .total-cell {
            font-weight: 700;
            color: #111827;
            font-size: 14px;
        }

        .status-select-wrap {
            position: relative;
            display: inline-block;
        }

        .status-select {
            appearance: none;
            -webkit-appearance: none;
            padding: 5px 28px 5px 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid transparent;
            cursor: pointer;
            transition: .15s ease;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' stroke='%236B7280' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 9px center;
        }

        .status-select:focus {
            outline: none;
        }


        .status-select.s-pending {
            background-color: #FFFBEB;
            color: #B45309;
            border-color: #FDE68A;
        }

        .status-select.s-processing {
            background-color: #EFF6FF;
            color: #1D4ED8;
            border-color: #BFDBFE;
        }

        .status-select.s-shipped {
            background-color: #F0F9FF;
            color: #0369A1;
            border-color: #BAE6FD;
        }

        .status-select.s-delivered {
            background-color: #ECFDF5;
            color: #047857;
            border-color: #A7F3D0;
        }

        .status-select.s-cancelled {
            background-color: #FEF2F2;
            color: #B91C1C;
            border-color: #FECACA;
        }
        .custom-pagination {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .custom-pagination a,
        .custom-pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            height: 32px;
            padding: 0 10px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            transition: .15s ease;
        }

        .custom-pagination a.pg-nav {
            background: #F9FAFB;
            color: #374151;
            border: 1px solid #E5E7EB;
        }

        .custom-pagination a.pg-nav:hover {
            background: #F3F4F6;
            border-color: #D1D5DB;
        }

        .custom-pagination a.pg-num {
            background: #F9FAFB;
            color: #374151;
            border: 1px solid #E5E7EB;
        }

        .custom-pagination a.pg-num:hover {
            background: #EFF6FF;
            color: #1D4ED8;
            border-color: #BFDBFE;
        }

        .custom-pagination span.pg-current {
            background: #1D4ED8;
            color: #fff;
            border: 1px solid #1D4ED8;
        }

        .custom-pagination span.pg-disabled {
            background: #F9FAFB;
            color: #D1D5DB;
            border: 1px solid #E5E7EB;
            cursor: not-allowed;
        }

        .pagination-info {
            text-align: center;
            font-size: 12px;
            color: #9CA3AF;
            margin-top: 8px;
        }

        /* User */
        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid #E5E7EB;
            flex-shrink: 0;
        }

        .user-avatar-placeholder {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            flex-shrink: 0;
        }

        .user-name-cell {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-name {
            font-weight: 600;
            color: #1f2937;
            font-size: 14px;
        }

        .user-email {
            font-size: 13px;
            color: #6B7280;
        }

        .role-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }

        .role-admin {
            background: #EFF6FF;
            color: #1D4ED8;
            border: 1px solid #BFDBFE;
        }

        .role-user {
            background: #F3F4F6;
            color: #4B5563;
            border: 1px solid #E5E7EB;
        }

        .date-cell {
            font-size: 13px;
            color: #6B7280;
            white-space: nowrap;
        }



    </style>
</head>

<body>
    <div class="shell">
        <aside class="sidebar">
            <div class="brand">
                <span class="brand-mark"><i class="bi bi-grid-1x2-fill"></i></span>
                Admin Panel
            </div>
            <nav class="nav">
                <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                    href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
                    href="{{ route('admin.categories.index') }}">
                    <i class="bi bi-tags-fill"></i> Categories
                </a>
                <a class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}"
                    href="{{ route('admin.products.index') }}">
                    <i class="bi bi-box-seam-fill"></i> Products
                </a>
                <a class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"
                    href="{{ route('admin.orders.index') }}">
                    <i class="bi bi-bag-check-fill"></i> Orders
                </a>
                <a class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                    href="{{ route('admin.users.index') }}">
                    <i class="bi bi-people-fill"></i> Users
                </a>
            </nav>

            <div class="sidebar-footer">
                <div class="user-chip">
                    <span class="user-chip-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                    <div>
                        <div class="user-chip-name">{{ auth()->user()->name ?? 'Admin' }}</div>
                        <div class="user-chip-role">Administrator</div>
                    </div>
                </div>
            </div>
        </aside>
        <main class="main">
            <header class="topbar">
                <div>
                    <h1 class="page-title">@yield('title', 'Admin Panel')</h1>
                    <p class="page-subtitle">@yield('subtitle', 'Manage your store from one place.')</p>
                </div>
                <div class="actions">
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button class="btn secondary" type="submit">
                            <i class="bi bi-box-arrow-right"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </header>

            @if (session('success'))
                <div class="alert success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert error"><i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert error"><i class="bi bi-exclamation-circle-fill"></i> {{ $errors->first() }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</body>

</html>
