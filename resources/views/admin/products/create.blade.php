@extends('admin.layouts.app')

@section('title', 'Create Product')

@section('content')
    <section class="panel">
        <div class="form-header">
            <a class="back-circle" href="{{ route('admin.products.index') }}">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h2>New Product</h2>
                <p class="muted">Add a product to your catalog.</p>
            </div>
        </div>
        <form class="form" action="{{ route('admin.products.store') }}" method="POST">
            @include('admin.products._form')
        </form>
    </section>
@endsection
