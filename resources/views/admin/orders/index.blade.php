@extends('admin.layouts.app')

@section('title', 'Orders')

@section('content')

    <section class="panel">
        <div class="topbar" style="margin-bottom: 12px;">
            <div>
                <h2 style="margin: 0;">Orders</h2>
                <p class="muted" style="margin: 4px 0 0;">Track and manage customer orders.</p>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td>
                            <div class="order-number">
                                <i class="bi bi-receipt" style="color:#9CA3AF; margin-right:5px;"></i>
                                #{{ $order->order_number }}
                            </div>
                        </td>


                        <td>
                            <div class="customer-cell">
                                @if ($order->user)
                                    <span class="customer-avatar">
                                        {{ strtoupper(substr($order->user->name, 0, 1)) }}
                                    </span>
                                    <span class="customer-name">{{ $order->user->name }}</span>
                                @else
                                    <span class="customer-avatar guest">
                                        <i class="bi bi-person" style="font-size:14px;"></i>
                                    </span>
                                    <span class="customer-name" style="color:#9CA3AF;">Guest</span>
                                @endif
                            </div>
                        </td>


                        <td class="total-cell">${{ number_format($order->total, 2) }}</td>


                        <td>
                            <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <select name="status" class="status-select s-{{ $order->status }}"
                                    onchange="this.form.submit()">
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status }}" @selected($order->status === $status)>
                                            {{ ucfirst($status) }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        </td>


                        <td>
                            <div style="font-size:13px; color:#374151; white-space:nowrap;">
                                <i class="bi bi-calendar3" style="color:#9CA3AF; margin-right:4px;"></i>
                                {{ $order->created_at?->format('M d, Y') }}
                            </div>
                            <div style="font-size:11px; color:#9CA3AF; margin-top:2px;">
                                {{ $order->created_at?->format('h:i A') }}
                            </div>
                        </td>

                        <td>
                            <div class="row-actions">
                                @if (Route::has('admin.orders.show'))
                                    <a class="icon-btn view" href="{{ route('admin.orders.show', $order) }}">
                                        <i class="bi bi-eye"></i>
                                        View
                                    </a>
                                @endif

                                <form action="{{ route('admin.orders.destroy', $order) }}" method="POST"
                                    onsubmit="return confirm('Delete order #{{ $order->order_number }}? This cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="icon-btn delete" type="submit">
                                        <i class="bi bi-trash3"></i>
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 48px 10px;">
                            <div style="color: #9CA3AF; font-size: 32px; margin-bottom: 8px;">
                                <i class="bi bi-bag-x"></i>
                            </div>
                            <p class="muted" style="margin: 0;">No orders yet. Orders will appear here after checkout is
                                connected.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="custom-pagination">
            @if ($orders->onFirstPage())
                <span class="pg-disabled"><i class="bi bi-chevron-left" style="font-size:11px;"></i></span>
            @else
                <a class="pg-nav" href="{{ $orders->previousPageUrl() }}"><i class="bi bi-chevron-left"
                        style="font-size:11px;"></i></a>
            @endif

            @php
                $start = max(1, $orders->currentPage() - 2);
                $end = min($orders->lastPage(), $orders->currentPage() + 2);
            @endphp

            @if ($start > 1)
                <a class="pg-num" href="{{ $orders->url(1) }}">1</a>
                @if ($start > 2)
                    <span class="pg-disabled" style="border:none; background:none; color:#9CA3AF;">…</span>
                @endif
            @endif

            @foreach ($orders->getUrlRange($start, $end) as $page => $url)
                @if ($page == $orders->currentPage())
                    <span class="pg-current">{{ $page }}</span>
                @else
                    <a class="pg-num" href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach

            @if ($end < $orders->lastPage())
                @if ($end < $orders->lastPage() - 1)
                    <span class="pg-disabled" style="border:none; background:none; color:#9CA3AF;">…</span>
                @endif
                <a class="pg-num" href="{{ $orders->url($orders->lastPage()) }}">{{ $orders->lastPage() }}</a>
            @endif

            @if ($orders->hasMorePages())
                <a class="pg-nav" href="{{ $orders->nextPageUrl() }}"><i class="bi bi-chevron-right"
                        style="font-size:11px;"></i></a>
            @else
                <span class="pg-disabled"><i class="bi bi-chevron-right" style="font-size:11px;"></i></span>
            @endif
        </div>

        <div class="pagination-info">
            Showing {{ $orders->firstItem() }}–{{ $orders->lastItem() }} of {{ $orders->total() }} orders
        </div>
    </section>

@endsection
