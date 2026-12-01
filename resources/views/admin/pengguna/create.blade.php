@extends('layouts.admin')

@section('title', 'Tambah Pengguna')

@section('page-title', 'Tambah Pengguna')

@section('content')

<div class="ppid-page">
    <div class="ppid-header">
        <div>
            <h1 class="ppid-page-title">Tambah Pengguna</h1>
            <p class="ppid-page-desc">Buat akun baru untuk masuk ke panel admin.</p>
        </div>
    </div>

    @include('admin.partials.flash')

    <form method="POST" action="{{ route('admin.pengguna.store') }}">
        @csrf
        @include('admin.pengguna._form')
    </form>
</div>

@endsection