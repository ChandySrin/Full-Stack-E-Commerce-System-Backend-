@extends('admin.layouts.app')

@section('title', 'Categories')
@section('subtitle', 'Organize your products into groups.')

@section('content')
    <section class="panel">
        <div class="topbar" style="margin-bottom: 12px;">
            <div>
                <h2 style="margin: 0;">Categories</h2>
                <p class="muted" style="margin: 4px 0 0;">Manage the categories used across your catalog.</p>
            </div>
            <a class="btn primary" href="{{ route('admin.categories.create') }}">
                <i class="bi bi-plus-lg"></i>
                New Category
            </a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td class="product-name">{{ $category->name }}</td>
                        <td class="muted">{{ str($category->description)->limit(80) }}</td>
                        <td>
                            <span class="status-pill {{ $category->status ? 'status-active' : 'status-inactive' }}">
                                {{ $category->status ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <div class="row-actions">
                                <a class="icon-btn edit" href="{{ route('admin.categories.edit', $category) }}">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                    onsubmit="return confirm('Delete this category?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="icon-btn delete" type="submit">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="muted" style="text-align: center; padding: 32px 10px;">
                            No categories yet. <a href="{{ route('admin.categories.create') }}">Add your first one.</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">{{ $categories->links() }}</div>
    </section>
@endsection
