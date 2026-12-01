@extends('layouts.admin')

@section('title', 'Tambah Video')

@section('page-title', 'Tambah Video')

@section('content')

<div class="ppid-page">
    <div class="ppid-header">
        <div>
            <h1 class="ppid-page-title">Tambah Video</h1>
            <p class="ppid-page-desc">Tempel link YouTube untuk video yang akan tampil di beranda.</p>
        </div>
    </div>

    @include('admin.partials.flash')

    <form method="POST" action="{{ route('admin.homepage.videos.store') }}">
        @csrf

        @include('admin.homepage.videos._form')
    </form>
</div>

@endsection