@extends('admin.layouts.app')

@section('title', 'Edit Product')

@section('content')
    <section class="panel">
        <form class="form" action="{{ route('admin.products.update', $product) }}" method="POST">
            @method('PUT')
            @include('admin.products._form')
        </form>
    </section>
@endsection
