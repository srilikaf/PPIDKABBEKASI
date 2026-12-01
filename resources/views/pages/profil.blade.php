@extends('layouts.public')

@section('title', (($halaman->title ?? null) ?: 'Profil PPID') . ' - PPID Kabupaten Bekasi')

@section('content')

@php
    $judul = ($halaman->title ?? null) ?: 'Profil PPID';

    $tugas = [
        'Menyusun dan melaksanakan kebijakan layanan informasi publik.',
        'Menyusun laporan pelaksanaan kebijakan layanan informasi publik.',
        'Mengoordinasikan dan mengonsolidasikan proses penyimpanan, pendokumentasian, penyediaan, dan pelayanan informasi publik.',
        'Mengoordinasikan dan mengonsolidasikan pengumpulan dokumen informasi publik dari PPID Pelaksana dan/atau petugas pelayanan informasi di badan publik.',
        'Melakukan verifikasi dan dokumentasi informasi publik.',
        'Menentukan informasi publik yang dapat diakses publik dan layak untuk dipublikasikan.',
        'Melakukan pengujian tentang konsekuensi atas informasi publik yang akan dikecualikan.',
        'Melakukan pengelolaan, pemeliharaan, dan pemutakhiran Daftar Informasi Publik.',
        'Menyediakan informasi publik secara efektif dan efisien agar mudah diakses oleh publik.',
        'Melakukan pembinaan, pengawasan, evaluasi, dan monitoring atas pelaksanaan kebijakan teknis informasi publik yang dilakukan oleh PPID Pelaksana dan/atau petugas pelayanan informasi.',
    ];

    $dasarHukum = [
        'Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik;',
        'Peraturan Pemerintah Nomor 61 Tahun 2010 tentang Pelaksanaan Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik;',
        'Peraturan Menteri Dalam Negeri Nomor 3 Tahun 2017 tentang Pedoman Pengelolaan Pelayanan Informasi dan Dokumentasi di Lingkungan Kementerian Dalam Negeri dan Pemerintahan Daerah;',
        'Peraturan Komisi Informasi Nomor 1 Tahun 2013 tentang Prosedur Penyelesaian Sengketa Informasi Publik;',
        'Peraturan Komisi Informasi Nomor 1 Tahun 2021 tentang Standar Layanan Informasi Publik;',
    ];

    $dasarHukum = array_merge($dasarHukum, $dasarHukumDaerah ?? []);
@endphp

@include('partials.page-hero', ['title' => $judul])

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

        <h2 class="mt-8 text-2xl font-semibold text-brand">{{ $judul }}</h2>

        @if (! empty($halaman?->content))
            {{-- Isi dari admin: Sekilas PPID > Profil PPID --}}
            <style>
                .isi-halaman { margin-top: 1rem; line-height: 1.7; color: #475569; text-align: justify; overflow-wrap: anywhere; }
                .isi-halaman h1 { margin: 1.75rem 0 .75rem; font-size: 1.875rem; line-height: 1.25; font-weight: 700; text-align: center; color: var(--brand-dark); }
                .isi-halaman h1:first-child { margin-top: .5rem; }
                .isi-halaman div, .isi-halaman p { margin: 0 0 1rem; }
                .isi-halaman ol, .isi-halaman ul { margin: 0 0 1rem; padding-left: 1.5rem; }
                .isi-halaman ol { list-style: decimal; }
                .isi-halaman ul { list-style: disc; }
                .isi-halaman li { margin-bottom: .25rem; }
                .isi-halaman a { color: var(--brand); text-decoration: underline; }
                .isi-halaman blockquote { margin: 0 0 1rem; padding-left: 1rem; border-left: 3px solid #cbd5e1; color: #64748b; }
            </style>
            <div class="isi-halaman">{!! $halaman->content !!}</div>
        @else
        <div class="mt-4 space-y-4 text-justify leading-relaxed text-slate-600">

            <h3 class="pt-2 text-center text-3xl font-bold text-brand-dark">Profil</h3>

            <p>
                Berdasarkan amanah Pasal 13 Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik,
                Pemerintah Kabupaten Bekasi sebagai salah satu Badan Publik membentuk Pejabat Pengelola Informasi dan
                Dokumentasi (PPID) untuk melaksanakan pengelolaan dan pelayanan informasi publik di lingkungan
                Pemerintah Kabupaten Bekasi.
            </p>

            <p>
                Menurut Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik, informasi adalah
                keterangan, pernyataan, gagasan, dan tanda-tanda yang mengandung nilai, makna, dan pesan, baik data,
                fakta maupun penjelasannya yang dapat dilihat, didengar, dan dibaca yang disajikan dalam berbagai
                kemasan dan format sesuai dengan perkembangan teknologi informasi dan komunikasi secara elektronik
                ataupun nonelektronik.
            </p>

            <p>
                Informasi merupakan kebutuhan pokok setiap orang. Oleh karena itu, hak memperoleh informasi termasuk
                hak asasi manusia. Keterbukaan informasi publik merupakan salah satu ciri penting negara demokratis
                yang menjunjung tinggi kedaulatan rakyat untuk mewujudkan penyelenggaraan negara yang baik, serta
                menjadi sarana mengoptimalkan pengawasan publik terhadap penyelenggaraan negara dan badan publik
                lainnya.
            </p>

            <h3 class="pt-4 text-center text-3xl font-bold text-brand-dark">Tugas dan Tanggung Jawab PPID</h3>
            <ol class="list-decimal space-y-1 pl-6 marker:text-slate-500">
                @foreach ($tugas as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ol>

            <h3 class="pt-4 text-center text-3xl font-bold text-brand-dark">Dasar Hukum</h3>
            <ol class="list-decimal space-y-1 pl-6 marker:text-slate-500">
                @foreach ($dasarHukum as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ol>
        </div>
        @endif
    </article>

    <!-- Sidebar -->
    <div>
        @include('partials.sidebar-informasi')
    </div>
</div>

@endsection