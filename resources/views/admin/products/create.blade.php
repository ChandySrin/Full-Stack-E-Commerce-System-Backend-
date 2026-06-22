@extends('admin.layouts.app')

@section('title', 'Create Product')

@section('content')
    <section class="panel">
        <form class="form" action="{{ route('admin.products.store') }}" method="POST">
            @include('admin.products._form')
        </form>
    </section>
@endsection
