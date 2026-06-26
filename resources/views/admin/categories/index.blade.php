@extends('admin.layouts.app')

@section('title', 'Categories')

@section('content')
    <section class="panel">
        <div class="topbar" style="margin-bottom: 12px;">
            <h2 style="margin: 0;">Category CRUD</h2>
            <a class="btn primary" href="{{ route('admin.categories.create') }}">New Category</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $category->name }}</td>
                        <td>{{ str($category->description)->limit(80) }}</td>
                        <td><span
                                class="badge {{ $category->status ? 'on' : 'off' }}">{{ $category->status ? 'Active' : 'Inactive' }}</span>
                        </td>
                        <td>
                            <div class="actions">
                                <a class="btn secondary" href="{{ route('admin.categories.edit', $category) }}"><span
                                        class="material-symbols-outlined">
                                        edit
                                    </span></a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                    onsubmit="return confirm('Delete this category?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn danger" type="submit"><span class="material-symbols-outlined">
                                            delete_outline
                                        </span></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="muted">No categories yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $categories->links() }}</div>
    </section>
@endsection
