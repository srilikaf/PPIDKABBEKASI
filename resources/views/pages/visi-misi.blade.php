@extends('layouts.public')

@section('title', 'Visi dan Misi - PPID Kabupaten Bekasi')

@section('content')

@php
    $halaman   = \App\Models\Page::bySlug('visi-misi');
    $updatedAt = $halaman?->updated_at ?? $updatedAt;
    $judulHalaman = ($halaman->title ?? null) ?: 'Visi dan Misi';

    $visi = 'Menjadi PPID yang Terpercaya dan Terdepan dalam Menyediakan Informasi Publik yang Berkualitas dan Mudah Diakses';

    $misi = [
        [
            'Meningkatkan Keterbukaan Informasi',
            [
                'Melaksanakan amanat Undang-Undang Keterbukaan Informasi Publik dengan menyediakan informasi yang lengkap, akurat, dan terkini.',
                'Meningkatkan partisipasi masyarakat dalam proses pengambilan kebijakan publik.',
            ],
        ],
        [
            'Mempermudah Akses Informasi',
            [
                'Menyediakan berbagai kanal informasi yang mudah diakses oleh masyarakat, baik online maupun offline.',
                'Meningkatkan kualitas layanan informasi publik melalui pelatihan dan pengembangan SDM.',
            ],
        ],
        [
            'Membangun Kepercayaan Masyarakat',
            [
                'Menjalankan tugas dan fungsi PPID dengan transparan dan akuntabel.',
                'Meningkatkan komunikasi dan edukasi kepada masyarakat tentang hak dan kewajibannya dalam mendapatkan informasi publik.',
            ],
        ],
        [
            'Meningkatkan Kualitas Layanan Informasi',
            [
                'Menerapkan standar pelayanan informasi publik yang berkualitas.',
                'Melakukan monitoring dan evaluasi secara berkala terhadap kinerja PPID.',
            ],
        ],
        [
            'Memanfaatkan Teknologi Informasi',
            [
                'Memanfaatkan teknologi informasi untuk meningkatkan efisiensi dan efektivitas pengelolaan informasi publik.',
                'Mengembangkan sistem informasi publik yang terintegrasi dan mudah digunakan.',
            ],
        ],
    ];
@endphp

@include('partials.page-hero', ['title' => $judulHalaman])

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

        <h2 class="mt-8 text-2xl font-semibold text-brand">{{ $judulHalaman }}</h2>

        @if (! empty($halaman?->content))
            {{-- Isi dari admin: Sekilas PPID > Visi dan Misi --}}
            <style>
                .isi-visimisi { margin-top: 1.5rem; line-height: 1.7; color: #475569; overflow-wrap: anywhere; }
                .isi-visimisi h1, .isi-visimisi h2 { display: inline-block; margin: 0 0 1.25rem; font-size: .875rem; line-height: 1.25; font-weight: 700; letter-spacing: .025em; text-transform: uppercase; color: #1e293b; text-decoration: underline; text-underline-offset: 4px; }
                .isi-visimisi h1:not(:first-child), .isi-visimisi h2:not(:first-child) { margin-top: 2.5rem; }
                .isi-visimisi blockquote { margin: 0 0 1rem; padding: 1.5rem; border-left: 4px solid var(--brand); background: var(--brand-soft, #e8f3ec); font-size: 1.5rem; line-height: 1.6; font-style: italic; font-weight: 600; color: var(--brand-dark); }
                .isi-visimisi div, .isi-visimisi p { margin: 0 0 1rem; text-align: justify; }
                .isi-visimisi ol { margin: 0 0 1rem; padding-left: 1.5rem; list-style: decimal; }
                .isi-visimisi ol > li { margin-bottom: 1.5rem; padding-left: .5rem; font-weight: 600; color: #1e293b; }
                .isi-visimisi ol > li::marker { font-weight: 600; color: #1e293b; }
                .isi-visimisi ul { margin: .5rem 0 0; padding-left: 1.25rem; list-style: disc; }
                .isi-visimisi ul > li { margin-bottom: .375rem; font-weight: 400; color: #475569; text-align: justify; }
                .isi-visimisi ul > li::marker { color: #1e293b; }
                .isi-visimisi a { color: var(--brand); text-decoration: underline; }
            </style>
            <div class="isi-visimisi">{!! $halaman->content !!}</div>
        @else
        <!-- Visi -->
        <section class="mt-6">
            <h3 class="text-sm font-bold uppercase tracking-wide text-slate-800 underline underline-offset-4">Visi</h3>

            <blockquote class="mt-5 border-l-4 border-brand bg-brand-soft px-6 py-6">
                <p class="text-xl font-semibold italic leading-relaxed text-brand-dark sm:text-2xl">
                    &ldquo;{{ $visi }}&rdquo;
                </p>
            </blockquote>
        </section>

        <!-- Misi -->
        <section class="mt-10">
            <h3 class="text-sm font-bold uppercase tracking-wide text-slate-800 underline underline-offset-4">Misi</h3>

            <ol class="mt-5 list-decimal pl-6 text-slate-600 marker:font-semibold marker:text-slate-800" style="display: flex; flex-direction: column; gap: 1.5rem">
                @foreach ($misi as [$judul, $poin])
                    <li class="pl-2">
                        <p class="font-semibold text-slate-800">{{ $judul }}</p>
                        <ul class="mt-2 list-disc pl-5 leading-relaxed" style="display: flex; flex-direction: column; gap: 0.375rem">
                            @foreach ($poin as $item)
                                <li class="text-justify">{{ $item }}</li>
                            @endforeach
                        </ul>
                    </li>
                @endforeach
            </ol>
        </section>
        @endif
    </article>

    <!-- Sidebar -->
    <div>
        @include('partials.sidebar-informasi')
    </div>
</div>

@endsection