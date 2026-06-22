@extends('admin.layouts.app')

@section('title', 'Create Category')

@section('content')
    <section class="panel">
        <form class="form" action="{{ route('admin.categories.store') }}" method="POST">
            @include('admin.categories._form')
        </form>
    </section>
@endsection
