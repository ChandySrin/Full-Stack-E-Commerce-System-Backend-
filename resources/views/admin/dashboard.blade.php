@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')

    <style>
        .stat-card{
            display:flex;
            align-items:center;
            gap:14px;
            padding:18px;
            background:#fff;
            border:1px solid #ECEFF3;
            border-radius:14px;
            transition:.2s ease;
        }

        .stat-card:hover{
            box-shadow:0 8px 20px rgba(15,23,42,.06);
            transform:translateY(-2px);
        }

        .stat-icon{
            width:44px;
            height:44px;
            border-radius:10px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:20px;
            flex-shrink:0;
            color:#fff;
        }

        .stat-icon.teal{ background:#0f766e; }
        .stat-icon.blue{ background:#2563eb; }
        .stat-icon.amber{ background:#d97706; }
        .stat-icon.purple{ background:#7c3aed; }

        .stat-card span{
            display:block;
            font-size:13px;
            color:#6b7280;
            margin-bottom:2px;
        }

        .stat-card strong{
            font-size:22px;
            line-height:1.2;
        }

        .status-pill{
            display:inline-flex;
            align-items:center;
            gap:6px;
            padding:4px 11px;
            border-radius:999px;
            font-size:12px;
            font-weight:600;
        }

        .status-pill::before{
            content:"";
            width:6px;
            height:6px;
            border-radius:50%;
        }

        .status-completed{ background:#ECFDF5; color:#047857; }
        .status-completed::before{ background:#10B981; }

        .status-processing{ background:#EFF6FF; color:#1D4ED8; }
        .status-processing::before{ background:#3B82F6; }

        .status-pending{ background:#FFFBEB; color:#B45309; }
        .status-pending::before{ background:#F59E0B; }

        .status-cancelled{ background:#FEF2F2; color:#B91C1C; }
        .status-cancelled::before{ background:#EF4444; }

        table tbody tr{
            transition:.15s ease;
        }

        table tbody tr:hover{
            background:#FAFBFC;
        }
    </style>

    <section class="panel" style="margin-bottom: 16px;">
        <div class="topbar" style="margin-bottom: 12px;">
            <h2 style="margin: 0;">Dashboard</h2>
            <div class="actions">
                <span class="badge on">Today</span>
            </div>
        </div>
        <p class="muted" style="margin-top: 0;">Welcome back! Here's what's happening today.</p>

        <div class="grid stats" style="margin-top: 18px;">
            <div class="stat-card">
                <div class="stat-icon teal"><i class="bi bi-tags-fill"></i></div>
                <div>
                    <span>Categories</span>
                    <strong>{{ $categoryCount }}</strong>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon blue"><i class="bi bi-box-seam-fill"></i></div>
                <div>
                    <span>Products</span>
                    <strong>{{ $productCount }}</strong>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon amber"><i class="bi bi-bag-check-fill"></i></div>
                <div>
                    <span>Orders</span>
                    <strong>{{ $orderCount }}</strong>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon purple"><i class="bi bi-people-fill"></i></div>
                <div>
                    <span>Users</span>
                    <strong>{{ $userCount }}</strong>
                </div>
            </div>
        </div>
    </section>

    <section class="panel">
        <div class="topbar" style="margin-bottom: 12px;">
            <h2 style="margin: 0;">Latest Orders</h2>
            <span class="muted">Recent customer purchases</span>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Status</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($latestOrders as $order)
                    <tr>
                        <td>#{{ $order->order_number }}</td>
                        <td>{{ $order->user?->name ?? 'Guest' }}</td>
                        <td>
                            <span class="status-pill status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                        </td>
                        <td>${{ number_format($order->total, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="muted" style="text-align: center; padding: 28px 10px;">
                            No orders yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
