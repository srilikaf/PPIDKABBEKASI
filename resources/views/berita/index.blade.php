@extends('layouts.public')

@section('title', 'Semua Berita - PPID Kabupaten Bekasi')

@section('content')

@include('partials.page-hero', ['title' => 'Semua Berita'])

<div class="mx-auto grid max-w-6xl px-4 py-14 sm:px-6 lg:grid-cols-3 lg:px-8" style="column-gap: 4rem; row-gap: 3rem">

    <div class="lg:col-span-2">

        <!-- Filter -->
        <form method="GET" action="{{ route('berita.index') }}" id="filter-berita">
            <div class="flex flex-wrap items-center" style="gap: 1rem">
                <label for="tahun" class="text-sm text-slate-600" style="min-width: 8rem">Tahun Berita</label>
                <select id="tahun" name="tahun" onchange="this.form.submit()"
                        class="h-11 rounded-md border border-slate-300 bg-white pl-3 pr-10 text-sm text-slate-700 focus:border-brand focus:outline-none" style="min-width: 14rem">
                    <option value="">--- Semua Tahun ---</option>
                    @foreach ($daftarTahun as $t)
                        <option value="{{ $t }}" @selected($tahun == $t)>{{ $t }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mt-5 flex flex-wrap items-center justify-between" style="gap: 1rem">
                <label class="inline-flex items-center text-sm text-slate-600" style="gap: 0.5rem">
                    Show
                    <select name="show" onchange="this.form.submit()"
                            class="h-9 rounded-md border border-slate-300 bg-white pl-2 pr-8 text-sm focus:border-brand focus:outline-none">
                        @foreach ([10, 25, 50] as $n)
                            <option value="{{ $n }}" @selected($show == $n)>{{ $n }}</option>
                        @endforeach
                    </select>
                    entries
                </label>

                <div class="flex flex-1" style="min-width: 15rem; max-width: 30rem">
                    <input type="text" name="q" value="{{ $q }}" placeholder="Judul"
                           class="h-10 min-w-0 flex-1 rounded-l-md border border-slate-300 px-3 text-sm focus:border-brand focus:outline-none">
                    <button type="submit" aria-label="Cari"
                            class="inline-flex h-10 w-11 items-center justify-center rounded-r-md border border-l-0 border-slate-300 bg-slate-100 text-slate-600 hover:bg-slate-200">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"/></svg>
                    </button>
                </div>
            </div>
        </form>

        <!-- Daftar -->
        <div class="mt-8" style="display: flex; flex-direction: column; gap: 2.5rem">
            @forelse ($berita as $item)
                <article class="flex flex-col sm:flex-row" style="gap: 1.5rem">
                    <a href="{{ route('berita.show', $item) }}" class="block shrink-0 sm:w-80">
                        @if ($item->thumbnail_url)
                            <img src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}" loading="lazy" class="aspect-[5/3] w-full object-cover">
                        @else
                            <div class="aspect-[5/3] w-full bg-brand-soft"></div>
                        @endif
                    </a>

                    <div class="min-w-0 flex-1">
                        <h2 class="text-xl font-bold leading-snug text-slate-900">
                            <a href="{{ route('berita.show', $item) }}" class="hover:text-brand">{{ $item->title }}</a>
                        </h2>

                        <div class="mt-2 flex flex-wrap items-center text-xs text-slate-400" style="column-gap: 0.75rem; row-gap: 0.25rem">
                            <span class="inline-flex items-center whitespace-nowrap" style="gap: 0.35rem">
                                <svg class="h-3.5 w-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/></svg>
                                {{ $item->author }}
                            </span>
                            <span>|</span>
                            <span>{{ $item->published_at->format('d-m-Y') }}</span>
                            <span>|</span>
                            <span>{{ $item->published_at->format('H:i:s') }} WIB</span>
                            <span>|</span>
                            <span class="inline-flex items-center" style="gap: 0.35rem">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.04 12.32a1 1 0 010-.64C3.42 7.51 7.36 4.5 12 4.5s8.58 3.01 9.96 7.18a1 1 0 010 .64C20.58 16.49 16.64 19.5 12 19.5s-8.58-3.01-9.96-7.18z"/><circle cx="12" cy="12" r="3"/></svg>
                                {{ number_format($item->views, 0, ',', '.') }}
                            </span>
                        </div>

                        <p class="mt-3 leading-relaxed text-slate-600">{{ $item->summary }}</p>
                    </div>
                </article>
            @empty
                <p class="border border-dashed border-slate-300 py-14 text-center text-sm text-slate-400">
                    Tidak ada berita yang ditemukan.
                </p>
            @endforelse
        </div>

        <!-- Paginasi -->
        @if ($berita->hasPages())
            <div class="mt-12">{{ $berita->links() }}</div>
        @endif
    </div>

    <!-- Sidebar -->
    <div>@include('berita._sidebar')</div>
</div>

@endsection
