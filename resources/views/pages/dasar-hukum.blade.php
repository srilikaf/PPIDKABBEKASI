@extends('layouts.public')

@section('title', 'Dasar Hukum - PPID Kabupaten Bekasi')

@section('content')

@include('partials.page-hero', ['title' => 'Dasar Hukum'])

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

        <h2 class="mt-8 text-2xl font-semibold text-brand">Dasar Hukum PPID</h2>

        <div class="mt-6" style="display: flex; flex-direction: column; gap: 2.5rem">
            @foreach ($groups as [$judul, $dokumen])
                <section>
                    <h3 class="border-b-2 border-brand pb-2 text-lg font-bold text-brand-dark">
                        {{ $judul }}
                        <span class="font-medium text-slate-400">({{ count($dokumen) }})</span>
                    </h3>

                    <ol class="mt-1 list-decimal pl-6 text-slate-600 marker:text-slate-500">
                        @foreach ($dokumen as $dok)
                            <li class="border-b border-slate-100 py-3 pl-2 last:border-0">
                                <div class="flex flex-wrap items-start justify-between" style="gap: 0.75rem">
                                    <p class="min-w-0 flex-1 leading-relaxed" style="min-width: 16rem">{{ $dok['title'] }}</p>

                                    @if (!empty($dok['url']))
                                        <a href="{{ $dok['url'] }}" target="_blank" rel="noopener"
                                           class="hover-bg-brand-dark inline-flex h-9 shrink-0 items-center rounded-md bg-brand px-4 text-sm font-semibold text-white transition"
                                           style="gap: 0.5rem">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                                            </svg>
                                            Unduh
                                        </a>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </section>
            @endforeach
        </div>
    </article>

    <!-- Sidebar -->
    <div>
        @include('partials.sidebar-informasi')
    </div>
</div>

@endsection