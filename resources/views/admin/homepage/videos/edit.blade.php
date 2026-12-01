@extends('layouts.admin')

@section('title', 'Edit Video')

@section('page-title', 'Edit Video')

@section('content')

<div class="ppid-page">
    <div class="ppid-header">
        <div>
            <h1 class="ppid-page-title">Edit Video</h1>
            <p class="ppid-page-desc">Perbarui video “{{ $item->title }}”.</p>
        </div>
    </div>

    @include('admin.partials.flash')

    <form method="POST" action="{{ route('admin.homepage.videos.update', $item) }}">
        @csrf
        @method('PUT')

        @include('admin.homepage.videos._form')
    </form>
</div>

@endsection