@extends('layouts.admin')

@section('title', 'Edit Item')

@section('page-title', 'Edit Item')

@section('content')

<div class="ppid-page">
    <div class="ppid-header">
        <div>
            <h1 class="ppid-page-title">Edit Item</h1>
            <p class="ppid-page-desc">{{ $heading }}</p>
        </div>
    </div>

    @include('admin.partials.flash')

    <form method="POST" action="{{ route($routeBase . '.update', $item) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include($viewBase . '._form')
    </form>
</div>

@endsection