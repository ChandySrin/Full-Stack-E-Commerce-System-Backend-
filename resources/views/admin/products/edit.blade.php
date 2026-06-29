@extends('admin.layouts.app')

@section('title', 'Edit Product')

@section('content')
    <section class="panel">
        <div class="form-header">
            <a class="back-circle" href="{{ route('admin.products.index') }}">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h2>Edit Product</h2>
                <p class="muted">Update this product's details.</p>
            </div>
        </div>
        <form class="form" action="{{ route('admin.products.update', $product) }}" method="POST">
            @method('PUT')
            @include('admin.products._form')
        </form>
    </section>
@endsection
