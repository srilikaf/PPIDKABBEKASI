@extends('layouts.admin')

@section('title', 'Tambah Berita')

@section('page-title', 'Tambah Berita')

@section('content')

<div class="ppid-page">
    <div class="ppid-header">
        <div>
            <h1 class="ppid-page-title">Tambah Berita</h1>
            <p class="ppid-page-desc">Isi data berita yang akan dipublikasikan.</p>
        </div>
    </div>

    @include('admin.partials.flash')

    <form method="POST" action="{{ route('admin.berita.store') }}" enctype="multipart/form-data">
        @csrf

        @include('admin.berita._form', ['news' => null])
    </form>
</div>

@endsection