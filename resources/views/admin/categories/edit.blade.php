@extends('admin.layouts.app')

@section('title', 'Edit Category')

@section('content')
    <section class="panel">
        <div class="form-header">
            <a class="back-circle" href="{{ route('admin.categories.index') }}">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h2>Edit Category</h2>
                <p class="muted">Update this category's details.</p>
            </div>
        </div>
        <form class="form" action="{{ route('admin.categories.update', $category) }}" method="POST">
            @method('PUT')
            @include('admin.categories._form')
        </form>
    </section>
@endsection
