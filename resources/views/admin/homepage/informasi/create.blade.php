@extends('layouts.admin')

@section('title', 'Tambah Item')

@section('page-title', 'Tambah Item')

@section('content')

<div class="ppid-page">
    <div class="ppid-header">
        <div>
            <h1 class="ppid-page-title">Tambah Item</h1>
            <p class="ppid-page-desc">{{ $heading }}</p>
        </div>
    </div>

    @include('admin.partials.flash')

    <form method="POST" action="{{ route($routeBase . '.store') }}" enctype="multipart/form-data">
        @csrf

        @include($viewBase . '._form')
    </form>
</div>

@endsection