@extends('layouts.admin')

@section('title', 'Edit Informasi Publik')

@section('page-title', 'Edit Informasi Publik')

@section('content')

<div class="ppid-page">
    <div class="ppid-header">
        <div>
            <h1 class="ppid-page-title">Edit Informasi Publik</h1>
            <p class="ppid-page-desc">Perbarui data informasi “{{ $information->title }}”.</p>
        </div>
    </div>

    @include('admin.partials.flash')

    <form method="POST" action="{{ route('admin.informasi.update', $information) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.informasi._form', ['information' => $information])
    </form>
</div>

@endsection