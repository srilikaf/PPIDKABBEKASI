@extends('layouts.public')

@section('title', $judul . ' - PPID Kabupaten Bekasi')

@section('content')

@include('partials.page-hero', ['title' => $judul])

<div class="mx-auto grid max-w-6xl px-4 py-14 sm:px-6 lg:grid-cols-3 lg:px-8" style="column-gap: 4rem; row-gap: 3rem">

    <article class="min-w-0 lg:col-span-2">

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

        <h2 class="mt-8 text-2xl font-semibold text-brand">{{ $judul }}</h2>

        <style>
            .isi-layanan { margin-top: 1rem; line-height: 1.75; color: #475569; overflow-wrap: anywhere; }
            .isi-layanan h1, .isi-layanan h2 { margin: 1.75rem 0 .75rem; font-size: 1.25rem; line-height: 1.35; font-weight: 700; color: var(--brand-dark); }
            .isi-layanan h1:first-child, .isi-layanan h2:first-child { margin-top: .25rem; }
            .isi-layanan div, .isi-layanan p { margin: 0 0 1rem; text-align: justify; }
            .isi-layanan ol, .isi-layanan ul { margin: 0 0 1rem; padding-left: 1.5rem; }
            .isi-layanan ol { list-style: decimal; }
            .isi-layanan ul { list-style: disc; }
            .isi-layanan li { margin-bottom: .75rem; padding-left: .25rem; text-align: justify; }
            .isi-layanan ol > li::marker { font-weight: 600; color: #1e293b; }
            .isi-layanan strong { color: #1e293b; }
            .isi-layanan a { color: var(--brand); text-decoration: underline; }
            .isi-layanan blockquote { margin: 0 0 1rem; padding: .75rem 1rem; border-left: 4px solid var(--brand); background: var(--brand-soft); }
        </style>

        @if (! empty($halaman?->content))
            <div class="isi-layanan">{!! $halaman->content !!}</div>
        @else
            <p class="mt-6 text-slate-500">Informasi pada halaman ini sedang disiapkan.</p>
        @endif

        @if (! empty($aksi))
            <div class="mt-8 flex flex-wrap" style="gap: 0.75rem">
                @foreach ($aksi as $i => [$label, $href])
                    <a href="{{ $href }}"
                       class="{{ $i === 0 ? 'hover-bg-brand-dark bg-brand text-white' : 'hover-border-brand hover-text-brand border border-slate-300 text-slate-700' }} inline-flex h-11 items-center rounded-md px-5 text-sm font-semibold transition">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        @endif
    </article>

    <div>@include('partials.sidebar-informasi')</div>
</div>

@endsection