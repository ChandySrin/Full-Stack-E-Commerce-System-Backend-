@extends('admin.layouts.app')

@section('title', 'Products')

@section('content')

    <section class="panel">
        <div class="topbar" style="margin-bottom: 12px;">
            <div>
                <h2 style="margin: 0;">Products</h2>
                <p class="muted" style="margin: 4px 0 0;">Manage your catalog, pricing, and stock.</p>
            </div>
            <a class="btn primary" href="{{ route('admin.products.create') }}">
                <i class="bi bi-plus-lg"></i>
                New Product
            </a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>
                            <div class="product-name-cell">
                                @if ($product->image_url)
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="product-thumb">
                                @else
                                    <span class="product-thumb-placeholder">
                                        <i class="bi bi-image"></i>
                                    </span>
                                @endif
                                <div>
                                    <div class="product-name">{{ $product->name }}</div>
                                    @if ($product->sku ?? false)
                                        <div class="product-sku">SKU: {{ $product->sku }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>


                        <td>
                            @if ($product->category)
                                <span class="category-tag">
                                    <i class="bi bi-tag" style="font-size:10px; margin-right:3px;"></i>
                                    {{ $product->category->name }}
                                </span>
                            @else
                                <span class="muted">—</span>
                            @endif
                        </td>


                        <td class="price-cell">${{ number_format($product->price, 2) }}</td>


                        <td>
                            @php
                                $stockClass =
                                    $product->stock <= 0
                                        ? 'stock-out'
                                        : ($product->stock <= 10
                                            ? 'stock-low'
                                            : 'stock-ok');
                            @endphp
                            <span class="stock-cell {{ $stockClass }}">{{ $product->stock }}</span>
                        </td>


                        <td>
                            <span class="status-pill {{ $product->status ? 'status-active' : 'status-inactive' }}">
                                {{ $product->status ? 'Active' : 'Inactive' }}
                            </span>
                        </td>


                        <td>
                            <div class="row-actions">



                                <a class="icon-btn edit" href="{{ route('admin.products.edit', $product) }}"
                                    title="Edit">
                                    <i class="bi bi-pencil"></i>
                                    <span class="material-symbols-outlined">
                                        edit
                                    </span>
                                </a>


                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                    onsubmit="return confirm('Delete {{ addslashes($product->name) }}? This cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="icon-btn delete" type="submit" title="Delete">
                                        <i class="bi bi-trash3"></i>
                                        <span class="material-symbols-outlined">
                                            delete_outline
                                        </span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 48px 10px;">
                            <div style="color: #9CA3AF; font-size: 32px; margin-bottom: 8px;">
                                <i class="bi bi-box-seam"></i>
                            </div>
                            <p class="muted" style="margin: 0 0 8px;">No products yet.</p>
                            <a href="{{ route('admin.products.create') }}" class="btn primary" style="font-size: 13px;">
                                <i class="bi bi-plus-lg"></i> Add your first product
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>


        <div class="custom-pagination">

            @if ($products->onFirstPage())
                <span class="pg-disabled" title="Previous">
                    <i class="bi bi-chevron-left" style="font-size:11px;"></i>
                </span>
            @else
                <a class="pg-nav" href="{{ $products->previousPageUrl() }}" title="Previous">
                    <i class="bi bi-chevron-left" style="font-size:11px;"></i>
                </a>
            @endif

            @php
                $start = max(1, $products->currentPage() - 2);
                $end = min($products->lastPage(), $products->currentPage() + 2);
            @endphp

            @if ($start > 1)
                <a class="pg-num" href="{{ $products->url(1) }}">1</a>
                @if ($start > 2)
                    <span class="pg-disabled" style="border:none; background:none; color:#9CA3AF;">…</span>
                @endif
            @endif

            @foreach ($products->getUrlRange($start, $end) as $page => $url)
                @if ($page == $products->currentPage())
                    <span class="pg-current">{{ $page }}</span>
                @else
                    <a class="pg-num" href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach

            @if ($end < $products->lastPage())
                @if ($end < $products->lastPage() - 1)
                    <span class="pg-disabled" style="border:none; background:none; color:#9CA3AF;">…</span>
                @endif
                <a class="pg-num" href="{{ $products->url($products->lastPage()) }}">{{ $products->lastPage() }}</a>
            @endif


            @if ($products->hasMorePages())
                <a class="pg-nav" href="{{ $products->nextPageUrl() }}" title="Next">
                    <i class="bi bi-chevron-right" style="font-size:11px;"></i>
                </a>
            @else
                <span class="pg-disabled" title="Next">
                    <i class="bi bi-chevron-right" style="font-size:11px;"></i>
                </span>
            @endif
        </div>

        <div class="pagination-info">
            Showing {{ $products->firstItem() }}–{{ $products->lastItem() }} of {{ $products->total() }} products
        </div>
    </section>

@endsection
