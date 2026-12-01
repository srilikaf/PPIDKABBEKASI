
@extends('layouts.public')

@section('title', 'Standar Layanan Informasi Publik - PPID Kabupaten Bekasi')

@section('content')

@include('partials.page-hero', [
    'title' => 'Standar Layanan Informasi Publik'
])

<div class="mx-auto grid max-w-6xl grid-cols-1 gap-10 px-4 py-12 sm:px-6 lg:grid-cols-3 lg:gap-12 lg:px-8">

    {{-- Konten utama --}}
    <article class="min-w-0 lg:col-span-2">

        {{-- Informasi artikel --}}
        <div class="mb-8 flex flex-wrap items-center gap-x-3 gap-y-2 text-sm text-slate-500">

            <span class="inline-flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-4 w-4"
                     viewBox="0 0 24 24"
                     fill="currentColor"
                     aria-hidden="true">
                    <path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10Zm0 2c-4.42 0-8 2.24-8 5v1h16v-1c0-2.76-3.58-5-8-5Z"/>
                </svg>
                Admin PPID
            </span>

            <span class="hidden text-slate-300 sm:inline">|</span>

            <span class="inline-flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-4 w-4"
                     viewBox="0 0 24 24"
                     fill="currentColor"
                     aria-hidden="true">
                    <path d="M19 4h-1V2h-2v2H8V2H6v2H5a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Zm0 15H5V9h14v10Z"/>
                </svg>
                {{ $updatedAt->translatedFormat('d-m-Y') }}
            </span>

        </div>

        {{-- Judul --}}
        <h1 class="mb-6 text-2xl font-semibold text-brand sm:text-3xl">
            Standar Layanan Informasi Publik
        </h1>

        {{-- Pengantar --}}
        <div class="space-y-4 text-base leading-7 text-slate-600">
            {{-- <p>
                Standar Layanan Informasi Publik PPID Kabupaten Bekasi
                menjadi acuan dalam penyelenggaraan pelayanan informasi
                publik kepada masyarakat.
            </p> --}}

            <p>
                Berikut daftar Standar Operasional Prosedur (SOP) yang
                berkaitan dengan pengelolaan dan pelayanan informasi publik.
            </p>
        </div>

        {{-- Daftar SOP --}}
        <div class="mt-6 space-y-0">

            @foreach ($sop as $item)
                <div class="border-b border-slate-100 py-3">

                    @if (!empty($item['url']))
                        <a
                            href="{{ $item['url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-start gap-2 text-sm font-medium leading-6 text-sky-600 transition hover:text-sky-800 hover:underline sm:text-base"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="mt-1 h-4 w-4 shrink-0"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="2"
                                 aria-hidden="true">
                                <path d="M14 3h7v7"/>
                                <path d="M10 14 21 3"/>
                                <path d="M19 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h6"/>
                            </svg>

                            {{ $item['title'] }}
                        </a>
                    @else
                        <span class="inline-flex items-start gap-2 text-sm leading-6 text-sky-600 sm:text-base">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="mt-1 h-4 w-4 shrink-0"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="2"
                                 aria-hidden="true">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                <path d="M14 2v6h6"/>
                                <path d="M8 13h8M8 17h8"/>
                            </svg>

                            {{ $item['title'] }}
                        </span>
                    @endif

                </div>
            @endforeach

        </div>

    </article>

    {{-- Sidebar --}}
    <aside class="min-w-0">
        @include('partials.sidebar-informasi')
    </aside>

</div>

@endsection
