@extends('layouts.public')

@section('title', 'PPID Kabupaten Bekasi')

@section('content')

@php
    $link = fn (string $name) => Route::has($name) ? route($name) : '#';

    $videos     = $videos ?? [];
    $infografis = $infografis ?? [];
    $news       = $news ?? collect();

    $totalSlides = $slides->count();

    $icons = [
        'doc'      => 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z',
        'calendar' => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5',
        'clock'    => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z',
        'bolt'     => 'M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z',
        'lock'     => 'M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z',
        'form'     => 'M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z',
        'chat'     => 'M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z',
        'alert'    => 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z',
        'users'    => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z',
        'search'   => 'M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z',
    ];

    $svg = fn (string $name, string $cls = 'h-6 w-6') =>
        '<svg class="'.$cls.'" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="'.$icons[$name].'"/></svg>';

    /*
     * Gambar tiap jenis informasi: taruh file di public/images/jenis/ dengan nama sesuai slug di bawah
     * (daftar.png, berkala.png, setiap-saat.png, serta-merta.png, dikecualikan.png; boleh .webp/.jpg).
     * Bila file belum ada, dipakai gambar default public/images/maskot.png.
     * Ukuran yang disarankan: persegi, minimal 300 x 300 px.
     */
    $mascotImage = function (string $folder, string $slug): string {
        foreach (['png', 'webp', 'jpg', 'jpeg'] as $ext) {
            if (file_exists(public_path("images/{$folder}/{$slug}.{$ext}"))) {
                return asset("images/{$folder}/{$slug}.{$ext}");
            }
        }
        return asset('images/maskot.png');
    };

    $jenis = [
        ['Daftar Informasi Publik',  'daftar',       $link('informasi.index')],
        ['Informasi Berkala',        'berkala',      $link('informasi.berkala')],
        ['Informasi Setiap Saat',    'setiap-saat',  $link('informasi.setiap-saat')],
        ['Informasi Serta Merta',    'serta-merta',  $link('informasi.serta-merta')],
        ['Informasi Dikecualikan',   'dikecualikan', $link('informasi.dikecualikan')],
    ];

    /*
     * Gambar Layanan Informasi: taruh di public/images/layanan/ dengan nama
     * mekanisme.png, keberatan.png, upaya.png, pelaksana.png (boleh .webp/.jpg).
     * Bila belum ada, dipakai public/images/maskot.png.
     */
    $layananImage = function (string $slug): string {
        foreach (['png', 'webp', 'jpg', 'jpeg'] as $ext) {
            if (file_exists(public_path("images/layanan/{$slug}.{$ext}"))) {
                return asset("images/layanan/{$slug}.{$ext}");
            }
        }
        return asset('images/maskot.png');
    };

    $layanan = [
        ['Mekanisme Pelayanan Informasi Publik', 'mekanisme', $link('standar-layanan')],
        ['Pengajuan Keberatan Informasi',        'keberatan', $link('keberatan.create')],
        ['Upaya Tidak Ditanggapi Atas Keberatan','upaya',     $link('standar-layanan')],
        ['PPID Pelaksana',                       'pelaksana', $link('ppid-pelaksana')],
    ];
@endphp

<style>
    .hero-slide { opacity: 0; visibility: hidden; transition: opacity .6s ease, visibility .6s; }
    .hero-slide.is-active { opacity: 1; visibility: visible; }
    .hero-dot { height: 10px; width: 10px; border-radius: 9999px; background: rgba(255,255,255,.4); transition: all .3s; }
    .hero-dot.is-active { width: 28px; background: #fff; }
    @media (prefers-reduced-motion: reduce) { .hero-slide { transition: none; } }
</style>

<!-- Banner slider -->
<section id="hero-slider" class="relative overflow-hidden bg-brand-dark text-white" aria-roledescription="carousel" aria-label="Banner PPID">

    <div class="bg-batik-dark pointer-events-none absolute inset-0"></div>

    <div class="relative grid" style="min-height: 560px">

        {{-- <!-- Slide 1: Selamat datang -->
        <div data-slide class="hero-slide col-start-1 row-start-1">
            <div class="mx-auto grid h-full max-w-6xl items-center gap-10 px-4 pb-44 pt-12 sm:px-6 lg:grid-cols-5 lg:px-8 lg:pt-16">
                <div class="lg:col-span-3">
                    <p class="text-sm font-semibold tracking-widest text-green-100">PEMERINTAH KABUPATEN BEKASI</p>
                    <h1 class="mt-2 text-7xl font-bold leading-none sm:text-8xl lg:text-[9rem]">PPID</h1>
                    <p class="mt-3 text-2xl font-light tracking-[0.2em] sm:text-3xl lg:text-4xl">KABUPATEN BEKASI</p>

                    <div class="mt-8 max-w-xl rounded-xl border-2 border-white/80 p-5 text-center text-sm font-semibold uppercase leading-relaxed sm:text-base">
                        Gedung DISKOMINFOSANTIK<br>
                        Komplek Pemerintah Kabupaten Bekasi<br>
                        Desa Sukamahi, Kec. Cikarang Pusat
                    </div>

                    <div class="mt-5 inline-flex flex-wrap items-center gap-x-6 gap-y-2 rounded-md bg-white px-5 py-3 text-sm font-medium text-slate-800">
                        <span>ppid@bekasikab.go.id</span>
                        <span>www.ppid.bekasikab.go.id</span>
                    </div>
                </div>

                <div class="hidden lg:col-span-2 lg:block">
                    <div class="rounded-2xl bg-white p-10">
                        <img src="{{ asset('images/logo-ppid.png') }}" alt="PPID Kabupaten Bekasi" class="mx-auto w-full max-w-xs">
                    </div>
                </div>
            </div>
        </div>
        <!-- Slide 2: Maklumat pelayanan (ganti isinya dengan maklumat resmi) -->
        <div data-slide class="hero-slide col-start-1 row-start-1" aria-hidden="true">
            <div class="mx-auto flex h-full max-w-5xl items-center px-4 pb-44 pt-12 sm:px-6 lg:px-8">
                <div class="w-full rounded-3xl bg-white p-6 text-slate-800 sm:p-9">
                    <h2 class="text-xl font-bold uppercase leading-snug text-brand-dark sm:text-2xl">
                        Maklumat Pelayanan Informasi Publik
                    </h2>
                    <p class="mt-2 font-semibold">Pemerintah Kabupaten Bekasi berkomitmen untuk:</p>
                    <ol class="mt-4 list-decimal space-y-2 pl-5 text-sm leading-relaxed sm:text-base">
                        <li>Memberikan pelayanan informasi dan dokumentasi publik yang cepat, tepat waktu, akurat, serta benar sesuai peraturan yang berlaku.</li>
                        <li>Menyediakan Daftar Informasi Publik yang wajib disediakan dan diumumkan dengan memanfaatkan teknologi informasi.</li>
                        <li>Memberikan pelayanan secara ramah, santun, dan transparan serta tanpa biaya.</li>
                        <li>Merespons dengan cepat permintaan informasi dan keberatan informasi publik yang disampaikan baik langsung maupun secara elektronik.</li>
                        <li>Menyediakan aksesibilitas informasi bagi penyandang disabilitas.</li>
                        <li>Melakukan pengawasan internal dan evaluasi kinerja pelaksanaan layanan informasi publik.</li>
                    </ol>
                </div>
            </div>
        </div>
        <!-- Slide 3: Pemohon informasi -->
        <div data-slide class="hero-slide col-start-1 row-start-1" aria-hidden="true">
            <div class="mx-auto flex h-full max-w-4xl flex-col items-center justify-center px-4 pb-44 pt-12 text-center sm:px-6 lg:px-8">
                <h2 class="text-4xl font-bold uppercase tracking-wide sm:text-6xl">Pemohon Informasi</h2>
                <p class="mt-6 max-w-3xl text-lg leading-relaxed text-green-50 sm:text-2xl">
                    Dapat mengajukan permohonan informasi secara langsung ke Kantor DISKOMINFOSANTIK Kabupaten Bekasi atau secara elektronik melalui kanal informasi.
                </p>

                <div class="mt-8 inline-flex flex-wrap items-center justify-center gap-x-6 gap-y-2 rounded-md bg-white px-5 py-3 text-sm font-medium text-slate-800">
                    <span>ppid@bekasikab.go.id</span>
                    <span>www.ppid.bekasikab.go.id</span>
                </div>

                <a href="{{ $link('permohonan.create') }}"
                   class="mt-6 inline-flex h-11 items-center rounded-md border border-white/60 px-6 text-sm font-semibold transition hover:bg-white/10">
                    Ajukan Permohonan
                </a>
            </div>
        </div> --}}

        <!-- Slide gambar otomatis dari public/images/banners -->
       @foreach ($slides as $slide)
    <div data-slide class="hero-slide col-start-1 row-start-1" aria-hidden="true">

        @if ($slide->link_url)
            <a href="{{ $slide->link_url }}" class="block h-full w-full">
        @endif

        <img
            src="{{ asset('storage/' . $slide->image) }}"
            alt="{{ $slide->title ?? 'Banner PPID Kabupaten Bekasi' }}"
            class="absolute inset-0 h-full w-full object-cover"
            @if (! $loop->first) loading="lazy" @endif
        >

        @if ($slide->link_url)
            </a>
        @endif

    </div>
@endforeach
    </div>

    @if ($totalSlides > 1)
        <!-- Panah -->
        <button type="button" data-prev aria-label="Slide sebelumnya"
                class="absolute left-3 top-[38%] z-20 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-black/30 text-white transition hover:bg-black/50 sm:left-6">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
        </button>
        <button type="button" data-next aria-label="Slide berikutnya"
                class="absolute right-3 top-[38%] z-20 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-black/30 text-white transition hover:bg-black/50 sm:right-6">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
        </button>

        <!-- Titik -->
        <div class="absolute bottom-40 left-1/2 z-20 flex -translate-x-1/2 items-center gap-2">
            @for ($d = 0; $d < $totalSlides; $d++)
                <button type="button" data-dot aria-label="Slide {{ $d + 1 }}" class="hero-dot"></button>
            @endfor
        </div>
    @endif
</section>

<!-- Kartu informasi + layanan -->
<section class="relative z-10 mx-auto -mt-16 max-w-5xl px-4 sm:px-6 lg:px-8">
    <div class="bg-batik rounded-3xl p-6 shadow-xl ring-1 ring-black/5 sm:p-10">

        <h2 class="text-center text-2xl font-bold text-brand-dark">Informasi Publik</h2>

        <form action="{{ $link('informasi.index') }}" method="GET" class="mx-auto mt-5 flex max-w-md">
            <input type="search" name="q" placeholder="Cari informasi"
                   class="h-11 min-w-0 flex-1 border border-slate-300 bg-white px-4 text-sm text-slate-800 placeholder-slate-400 focus:border-brand focus:outline-none">
            <button type="submit" aria-label="Cari" class="flex h-11 w-12 items-center justify-center bg-brand text-white hover-bg-brand-dark">
                {!! $svg('search', 'h-5 w-5') !!}
            </button>
        </form>

        <div class="mt-8 grid grid-cols-2 gap-6 sm:grid-cols-3 lg:grid-cols-5">
            @foreach ($informasi as $item)
                <a href="{{ $item->link }}" class="group flex flex-col items-center text-center">
                    <span class="block h-24 w-24 overflow-hidden rounded-full bg-slate-200 shadow-md ring-4 ring-white transition group-hover:scale-105">
                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy" class="h-full w-full object-cover">
                    </span>
                    <span class="mt-3 text-sm font-semibold text-slate-800 group-hover:text-brand">{{ $item->title }}</span>
                </a>
            @endforeach
        </div>

        <hr class="my-8 border-slate-300">

        <h2 class="text-center text-2xl font-bold text-brand-dark">Layanan Informasi</h2>

        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($layananItems as $item)
                <a href="{{ $item->link }}" class="group flex items-center gap-4">
                    <span class="block h-20 w-20 shrink-0 overflow-hidden rounded-full bg-slate-200 shadow-md ring-4 ring-white transition group-hover:scale-105">
                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy" class="h-full w-full object-cover">
                    </span>
                    <span class="text-sm font-semibold leading-snug text-slate-800 group-hover:text-brand">{{ $item->title }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Mengenai PPID -->
@if ($mengenai)
<section id="mengenai" class="mx-auto mt-20 max-w-5xl px-4 sm:px-6 lg:px-8">
    <div class="grid items-center gap-10 lg:grid-cols-2">
        @if ($mengenai->image_url)
            <div class="flex items-center justify-center">
                <img src="{{ $mengenai->image_url }}" alt="{{ $mengenai->title }}" loading="lazy" class="w-full max-w-md">
            </div>
        @endif

        <div>
            @if ($mengenai->eyebrow)
                <p class="text-sm font-medium text-brand">{{ $mengenai->eyebrow }}</p>
            @endif
            <h2 class="mt-1 text-4xl font-bold text-brand-dark">{{ $mengenai->title }}</h2>

            @if ($mengenai->body)
                <div class="mt-5 text-justify leading-relaxed text-slate-600" style="display: flex; flex-direction: column; gap: 0.75rem">
                    {!! $mengenai->body !!}
                </div>
            @endif

            @if ($mengenai->button_text)
                <a href="{{ $mengenai->button_link }}"
                   class="hover-bg-brand-dark mt-6 inline-flex h-11 items-center rounded-md bg-brand px-6 text-sm font-semibold text-white transition">
                    {{ $mengenai->button_text }}
                </a>
            @endif
        </div>
    </div>
</section>
@endif

<!-- Video -->
@if (count($videos))
<section class="mx-auto mt-20 max-w-5xl px-4 sm:px-6 lg:px-8">
    <h2 class="text-center text-2xl font-bold text-brand-dark">Video Layanan</h2>
    <div class="mt-8 grid gap-8 md:grid-cols-2">
        @foreach ($videos as $v)
            <figure>
                <div class="aspect-video overflow-hidden bg-slate-200">
                    <iframe class="h-full w-full" loading="lazy"
                            src="https://www.youtube.com/embed/{{ $v['youtube'] }}"
                            title="{{ $v['title'] }}" allowfullscreen></iframe>
                </div>
                <figcaption class="mt-3 text-center text-sm font-semibold text-brand-dark">{{ $v['title'] }}</figcaption>
            </figure>
        @endforeach
    </div>
</section>
@endif

<!-- Ajakan (Ajukan Permohonan) -->
@if ($ajakan)
<section id="ajakan" class="mx-auto mt-20 max-w-5xl px-4 sm:px-6 lg:px-8">
    <div class="grid overflow-hidden rounded-2xl bg-white shadow-lg ring-1 ring-black/5 {{ $ajakan->image_url ? 'md:grid-cols-2' : '' }}">

        <div class="flex flex-col justify-center" style="padding:2.5rem 2.25rem">
            <h2 class="font-bold text-brand-dark" style="font-size:2rem;line-height:1.2">{{ $ajakan->title }}</h2>

            <p class="text-slate-600" style="margin-top:0.9rem;line-height:1.7;max-width:26rem">
                Isi formulir secara online tanpa biaya. Petugas menanggapi paling lambat 10 hari kerja.
            </p>

            @if ($ajakan->button_text)
                <div>
                    <a href="{{ $ajakan->button_link }}"
                       class="inline-flex items-center rounded-md bg-brand text-sm font-semibold text-white transition hover:bg-brand-dark"
                       style="margin-top:1.75rem;height:3rem;padding:0 1.75rem">
                        {{ $ajakan->button_text }}
                    </a>
                </div>
            @endif
        </div>

        @if ($ajakan->image_url)
            <div style="min-height:16rem">
                <img src="{{ $ajakan->image_url }}" alt="" loading="lazy" class="h-full w-full object-cover" style="min-height:16rem">
            </div>
        @endif
    </div>
</section>
@endif


<!-- Infografis -->
        @if (count($infografis))
        <section class="mx-auto mt-20 max-w-5xl px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-brand-dark">Infografis</h2>
            <div class="mt-6 grid gap-6 md:grid-cols-3">
                @foreach ($infografis as $g)
                    <a href="{{ $g['url'] ?? '#' }}" class="group block">
                        <img src="{{ $g['image'] }}" alt="{{ $g['title'] }}" loading="lazy" class="aspect-[4/3] w-full object-cover">
                        <h3 class="mt-3 font-semibold leading-snug text-brand-dark group-hover:underline">{{ $g['title'] }}</h3>
                        @if (!empty($g['desc']))
                            <p class="mt-1 text-sm text-slate-500">{{ $g['desc'] }}</p>
                        @endif
                    </a>
                @endforeach
            </div>
        </section>
        @endif

<!-- Berita -->
<section class="mx-auto mt-20 max-w-5xl px-4 sm:px-6 lg:px-8">
    <h2 class="text-center text-2xl font-bold text-brand-dark">Berita Terkini</h2>

    @if ($news->isNotEmpty())
        <div class="mt-8 grid gap-6 md:grid-cols-3">
            @foreach ($news->take(3) as $n)
                <a href="{{ Route::has('berita.show') ? route('berita.show', $n) : '#' }}"
                   class="group block overflow-hidden border border-slate-200 bg-white transition hover:shadow-md">
                    @if (!empty($n->thumbnail))
                        <img src="{{ asset('storage/' . $n->thumbnail) }}" alt="{{ $n->title }}" loading="lazy" class="aspect-[16/10] w-full object-cover">
                    @endif
                    <div class="p-4">
                        <p class="text-xs text-slate-400">{{ optional($n->published_at)->translatedFormat('d F Y') }}</p>
                        <h3 class="mt-1 font-semibold leading-snug text-slate-900 group-hover:text-brand">{{ $n->title }}</h3>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <p class="mt-8 border border-dashed border-slate-300 py-10 text-center text-sm text-slate-400">Belum ada berita.</p>
    @endif
</section>


<!-- Ajakan Keberatan (diatur dari admin: Beranda > Ajakan Keberatan) -->
@include('partials.home-keberatan')

@endsection

@push('scripts')
<script>
    (function () {
        const root = document.getElementById('hero-slider');
        if (!root) return;

        const slides = Array.from(root.querySelectorAll('[data-slide]'));
        const dots   = Array.from(root.querySelectorAll('[data-dot]'));
        // Jika tidak ada slider aktif, hentikan proses carousel.
        if (slides.length === 0) return;
        const DELAY  = 5000; // pindah otomatis tiap 5 detik
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let index = 0, timer = null;

        function show(n) {
            index = (n + slides.length) % slides.length;
            slides.forEach((s, k) => {
                s.classList.toggle('is-active', k === index);
                s.setAttribute('aria-hidden', k === index ? 'false' : 'true');
            });
            dots.forEach((d, k) => d.classList.toggle('is-active', k === index));
        }
        function stop()  { clearInterval(timer); timer = null; }
        function start() {
            stop();
            if (slides.length > 1 && !reduce) timer = setInterval(() => show(index + 1), DELAY);
        }
        function go(n) { show(n); start(); }

        const prev = root.querySelector('[data-prev]');
        const next = root.querySelector('[data-next]');
        if (prev) prev.addEventListener('click', () => go(index - 1));
        if (next) next.addEventListener('click', () => go(index + 1));
        dots.forEach((d, k) => d.addEventListener('click', () => go(k)));

        // Berhenti saat kursor di atas banner atau fokus keyboard di dalamnya.
        root.addEventListener('mouseenter', stop);
        root.addEventListener('mouseleave', start);
        root.addEventListener('focusin', stop);
        root.addEventListener('focusout', start);

        // Geser di layar sentuh.
        let startX = null;
        root.addEventListener('touchstart', e => { startX = e.touches[0].clientX; }, { passive: true });
        root.addEventListener('touchend', e => {
            if (startX === null) return;
            const diff = e.changedTouches[0].clientX - startX;
            if (Math.abs(diff) > 50) go(index + (diff < 0 ? 1 : -1));
            startX = null;
        });

        show(0);
        start();
    })();
</script>
@endpush