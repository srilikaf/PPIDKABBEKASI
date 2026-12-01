@extends('layouts.admin')

@section('title', 'Edit Pengguna')

@section('page-title', 'Edit Pengguna')

@section('content')

<div class="ppid-page">
    <div class="ppid-header">
        <div>
            <h1 class="ppid-page-title">Edit Pengguna</h1>
            <p class="ppid-page-desc">{{ $user->email }}</p>
        </div>
    </div>

    @include('admin.partials.flash')

    <form method="POST" action="{{ route('admin.pengguna.update', $user) }}">
        @csrf
        @method('PUT')
        @include('admin.pengguna._form')
    </form>
</div>

@endsection