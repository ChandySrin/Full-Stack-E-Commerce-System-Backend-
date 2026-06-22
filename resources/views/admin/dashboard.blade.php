@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <section class="grid stats">
        <div class="stat"><span>Categories</span><strong>{{ $categoryCount }}</strong></div>
        <div class="stat"><span>Products</span><strong>{{ $productCount }}</strong></div>
        <div class="stat"><span>Orders</span><strong>{{ $orderCount }}</strong></div>
        <div class="stat"><span>Users</span><strong>{{ $userCount }}</strong></div>
    </section>

    <section class="panel" style="margin-top: 18px;">
        <h2 style="margin-top: 0;">Latest Orders</h2>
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
                @forelse ($latestOrders as $order)
                    <tr>
                        <td>{{ $order->order_number }}</td>
                        <td>{{ $order->user?->name ?? 'Guest' }}</td>
                        <td>{{ ucfirst($order->status) }}</td>
                        <td>${{ number_format($order->total, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="muted">No orders yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
