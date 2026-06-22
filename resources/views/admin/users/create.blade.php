@extends('admin.layouts.app')

@section('title', 'Create User')

@section('content')
    <section class="panel">
        <form class="form" action="{{ route('admin.users.store') }}" method="POST">
            @include('admin.users._form')
        </form>
    </section>
@endsection
