@extends('layouts.admin')

@section('title', 'Tambah Informasi Publik')

@section('page-title', 'Tambah Informasi Publik')

@section('content')

<div class="ppid-page">
    <div class="ppid-header">
        <div>
            <h1 class="ppid-page-title">Tambah Informasi Publik</h1>
            <p class="ppid-page-desc">Isi data informasi yang akan dipublikasikan.</p>
        </div>
    </div>

    @include('admin.partials.flash')

    <form method="POST" action="{{ route('admin.informasi.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.informasi._form', ['information' => null])
    </form>
</div>

@endsection