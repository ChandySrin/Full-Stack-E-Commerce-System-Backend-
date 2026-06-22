@extends('admin.layouts.app')

@section('title', 'Edit Category')

@section('content')
    <section class="panel">
        <form class="form" action="{{ route('admin.categories.update', $category) }}" method="POST">
            @method('PUT')
            @include('admin.categories._form')
        </form>
    </section>
@endsection
