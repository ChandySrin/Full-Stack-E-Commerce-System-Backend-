@extends('admin.layouts.app')

@section('title', 'Create Category')

@section('content')
    <section class="panel">
        <div class="form-header">
            <a class="back-circle" href="{{ route('admin.categories.index') }}">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h2>New Category</h2>
                <p class="muted">Add a category to organize your products.</p>
            </div>
        </div>
        <form class="form" action="{{ route('admin.categories.store') }}" method="POST">
            @include('admin.categories._form')
        </form>
    </section>
@endsection
