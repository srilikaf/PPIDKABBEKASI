@extends('layouts.public')

@section('title', $news->title . ' - PPID Kabupaten Bekasi')

@section('content')

@include('partials.page-hero', ['title' => 'Detail Berita'])

<div class="mx-auto grid max-w-6xl px-4 py-14 sm:px-6 lg:grid-cols-3 lg:px-8" style="column-gap: 4rem; row-gap: 3rem">

    <article class="lg:col-span-2">
        <h1 class="text-2xl font-bold leading-snug text-slate-900 sm:text-3xl">{{ $news->title }}</h1>

        <div class="mt-3 flex flex-wrap items-center text-sm text-slate-400" style="column-gap: 0.75rem; row-gap: 0.25rem">
            <span>{{ $news->author }}</span><span>|</span>
            <span>{{ $news->published_at->translatedFormat('d F Y') }}</span><span>|</span>
            <span>{{ $news->published_at->format('H:i') }} WIB</span><span>|</span>
            <span>dilihat {{ number_format($news->views, 0, ',', '.') }} kali</span>
        </div>

        @if ($news->thumbnail_url)
            <img src="{{ $news->thumbnail_url }}" alt="{{ $news->title }}" class="mt-6 w-full object-cover">
        @endif

        {{-- Isi berita dari admin (HTML tepercaya). Jika nanti isi dari input bebas, sanitasi dulu. --}}
        <div class="mt-6 leading-relaxed text-slate-700" style="display: flex; flex-direction: column; gap: 1rem">
            {!! $news->content !!}
        </div>

        <a href="{{ route('berita.index') }}" class="mt-10 inline-flex items-center text-sm font-semibold text-brand hover:underline" style="gap: 0.5rem">
            ← Kembali ke semua berita
        </a>
    </article>

    <div>@include('berita._sidebar')</div>
</div>

@endsection
