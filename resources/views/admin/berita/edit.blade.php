@extends('layouts.admin')

@section('title', 'Edit Berita')

@section('page-title', 'Edit Berita')

@section('content')

<div class="ppid-page">
    <div class="ppid-header">
        <div>
            <h1 class="ppid-page-title">Edit Berita</h1>
            <p class="ppid-page-desc">Perbarui berita “{{ $news->title }}”.</p>
        </div>
    </div>

    @include('admin.partials.flash')

    <form method="POST" action="{{ route('admin.berita.update', $news) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.berita._form', ['news' => $news])
    </form>
</div>

@endsection