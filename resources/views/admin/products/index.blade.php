@extends('admin.layouts.app')

@section('title', 'Products')

@section('content')
    <section class="panel">
        <div class="topbar" style="margin-bottom: 12px;">
            <h2 style="margin: 0;">Product CRUD</h2>
            <a class="btn primary" href="{{ route('admin.products.create') }}">New Product</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category?->name ?? 'None' }}</td>
                        <td>${{ number_format($product->price, 2) }}</td>
                        <td>{{ $product->stock }}</td>
                        <td><span class="badge {{ $product->status ? 'on' : 'off' }}">{{ $product->status ? 'Active' : 'Inactive' }}</span></td>
                        <td>
                            <div class="actions">
                                <a class="btn secondary" href="{{ route('admin.products.edit', $product) }}">Edit</a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Delete this product?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn danger" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="muted">No products yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $products->links() }}</div>
    </section>
@endsection
