@extends('layouts.public')

@section('title', 'Profil Wakil Bupati Kabupaten Bekasi - PPID Kabupaten Bekasi')

@section('content')

@php
    // Ganti gambar dengan menimpa file public/images/profil-wakil-bupati.jpg
    // Gambar & teks bisa diubah dari admin (menu Halaman); jika kosong dipakai file bawaan.
    $halaman   = \App\Models\Page::bySlug('profil-wakil-bupati');
    $gambar    = $halaman?->image_url ?: asset('images/profil-wakil-bupati.jpg');
    $updatedAt = $halaman?->updated_at ?? $updatedAt;
    $ada       = $halaman?->image_url || file_exists(public_path('images/profil-wakil-bupati.jpg'));
    $alt    = 'Profil Wakil Bupati Kabupaten Bekasi';
@endphp

@include('partials.page-hero', ['title' => 'Profil Wakil Bupati Kabupaten Bekasi'])

<div class="mx-auto grid max-w-6xl px-4 py-14 sm:px-6 lg:grid-cols-3 lg:px-8" style="column-gap: 4rem; row-gap: 3rem">

    <!-- Artikel -->
    <article class="lg:col-span-2">

        <div class="flex flex-wrap items-center text-sm text-slate-500" style="column-gap: 1rem; row-gap: 0.25rem">
            <span class="inline-flex items-center" style="gap: 0.5rem">
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/></svg>
                Admin PPID
            </span>
            <span style="display: inline-block; width: 1px; height: 1rem; background: #cbd5e1"></span>
            <span class="inline-flex items-center" style="gap: 0.5rem">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                </svg>
                Diperbarui {{ $updatedAt->translatedFormat('d F Y') }}
            </span>
        </div>

        <h2 class="mt-8 text-2xl font-semibold text-brand">Profil Wakil Bupati Kabupaten Bekasi</h2>

        @if ($ada)
        <!-- Gambar profil -->
        <figure class="mt-6" style="max-width: 34rem">
            <a href="{{ $gambar }}" target="_blank" rel="noopener" title="Buka ukuran penuh"
               class="block overflow-hidden border border-slate-200 shadow-sm">
                <img src="{{ $gambar }}" alt="{{ $alt }}" class="block w-full">
            </a>
        </figure>

        <div class="mt-5 flex flex-wrap" style="gap: 0.75rem">
            <a href="{{ $gambar }}" target="_blank" rel="noopener"
               class="hover-border-brand hover-text-brand inline-flex h-10 items-center rounded-md border border-slate-300 px-4 text-sm font-medium text-slate-700 transition">
                Lihat ukuran penuh
            </a>
            <a href="{{ $gambar }}" download="profil-wakil-bupati-kabupaten-bekasi.jpg"
               class="hover-bg-brand-dark inline-flex h-10 items-center rounded-md bg-brand px-4 text-sm font-semibold text-white transition">
                Unduh gambar
            </a>
        </div>
        @else
        <p class="mt-6 border border-dashed border-slate-300 py-14 text-center text-sm text-slate-400">
            Gambar profil belum tersedia.
        </p>
        @endif

        @if ($halaman?->content)
            <div class="mt-8 leading-relaxed text-slate-700" style="display: flex; flex-direction: column; gap: 1rem">
                {!! $halaman->content !!}
            </div>
        @endif

    </article>

    <!-- Sidebar -->
    <div>
        @include('partials.sidebar-informasi')
    </div>
</div>

@endsection