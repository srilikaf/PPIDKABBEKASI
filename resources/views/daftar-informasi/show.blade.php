@extends('layouts.public')

@section('title', $info->title . ' - PPID Kabupaten Bekasi')

@section('content')

@include('partials.page-hero', ['title' => 'Detail Informasi'])

@php
    $ukuran = function ($bytes) {
        if (! $bytes) return '';
        return $bytes >= 1048576 ? number_format($bytes / 1048576, 1, ',', '.') . ' MB' : number_format($bytes / 1024, 0, ',', '.') . ' KB';
    };
@endphp

<div class="mx-auto grid max-w-6xl px-4 py-14 sm:px-6 lg:grid-cols-3 lg:px-8" style="column-gap: 4rem; row-gap: 3rem">

    <article class="min-w-0 lg:col-span-2">
        <h1 class="text-2xl font-bold leading-snug text-slate-900 sm:text-3xl">{{ $info->title }}</h1>

        <dl class="mt-6 grid text-sm sm:grid-cols-2" style="gap: 0.75rem 2rem">
            @if ($info->category)
                <div><dt class="text-xs uppercase tracking-wide text-slate-400">Kategori</dt><dd class="text-slate-700">{{ $info->category->name }}</dd></div>
            @endif
            @if ($info->year)
                <div><dt class="text-xs uppercase tracking-wide text-slate-400">Tahun</dt><dd class="text-slate-700">{{ $info->year }}</dd></div>
            @endif
            @if ($info->document_number)
                <div><dt class="text-xs uppercase tracking-wide text-slate-400">Nomor Dokumen</dt><dd class="text-slate-700">{{ $info->document_number }}</dd></div>
            @endif
            @if ($info->published_at)
                <div><dt class="text-xs uppercase tracking-wide text-slate-400">Diterbitkan</dt><dd class="text-slate-700">{{ $info->published_at->translatedFormat('d F Y') }}</dd></div>
            @endif
            <div><dt class="text-xs uppercase tracking-wide text-slate-400">Dilihat</dt><dd class="text-slate-700">{{ number_format($info->views, 0, ',', '.') }} kali</dd></div>
        </dl>

        @if ($info->summary)
            <p class="mt-6 leading-relaxed text-slate-600">{{ $info->summary }}</p>
        @endif

        @if ($info->content)
            <div class="mt-6 leading-relaxed text-slate-700" style="white-space: pre-line">{{ $info->content }}</div>
        @endif

        @if ($dikecualikan)
            <div class="mt-8 border-l-4 border-amber-400 bg-amber-50 p-4 text-sm text-slate-700">
                <p class="font-semibold">Informasi yang dikecualikan</p>
                <p class="mt-1">{{ $info->exemption_basis ?: 'Informasi ini dikecualikan sesuai ketentuan peraturan perundang-undangan.' }}</p>
            </div>
        @elseif ($info->documents->isNotEmpty())
            <h2 class="mt-10 border-b-2 border-brand pb-2 text-lg font-bold text-brand-dark">Dokumen</h2>
            <ul>
                @foreach ($info->documents as $doc)
                    <li class="flex flex-wrap items-center justify-between border-b border-slate-100 py-3" style="gap: 0.75rem">
                        <div class="min-w-0" style="min-width: 14rem">
                            <p class="break-words text-slate-700">{{ $doc->file_name }}</p>
                            @if ($ukuran($doc->file_size))<p class="text-xs text-slate-400">{{ $ukuran($doc->file_size) }}</p>@endif
                        </div>
                        <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" rel="noopener" download
                           class="hover-bg-brand-dark inline-flex h-9 shrink-0 items-center rounded-md bg-brand px-4 text-sm font-semibold text-white transition" style="gap: 0.5rem">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                            Unduh
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif

        <a href="{{ route('informasi.index') }}" class="mt-10 inline-flex items-center text-sm font-semibold text-brand hover:underline">← Kembali ke daftar informasi</a>
    </article>

    <div>@include('partials.sidebar-informasi')</div>
</div>

@endsection