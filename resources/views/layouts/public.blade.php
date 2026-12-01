<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PPID Kabupaten Bekasi')</title>
    <meta name="description" content="@yield('description', 'Layanan informasi publik Pemerintah Kabupaten Bekasi.')">
    <link rel="icon" href="{{ asset('images/logo-kab-bekasi.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif; }

        /*
         * Warna utama situs publik. Ubah di sini untuk mengganti seluruh tema.
         * Contoh biru: --brand:#1565c0; --brand-dark:#0d3c78; --brand-soft:#e3eefb;
         */
        :root {
            --brand: #1f8a3d;
            --brand-dark: #14532d;
            --brand-soft: #e6f4ea;
        }
        .bg-brand { background-color: var(--brand); }
        .bg-brand-dark { background-color: var(--brand-dark); }
        .bg-brand-soft { background-color: var(--brand-soft); }
        .text-brand { color: var(--brand); }
        .text-brand-dark { color: var(--brand-dark); }
        .border-brand { border-color: var(--brand); }
        .hover-bg-brand-dark:hover { background-color: var(--brand-dark); }
        .hover-text-brand:hover { color: var(--brand); }
        .hover-border-brand:hover { border-color: var(--brand); }

        /* Motif halus untuk header dan kartu */
        .bg-batik {
            background-color: #f3f4f2;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 48 48'%3E%3Cpath d='M24 4 44 24 24 44 4 24Z' fill='none' stroke='%23000' stroke-opacity='.06' stroke-width='1.5'/%3E%3Ccircle cx='24' cy='24' r='3' fill='%23000' fill-opacity='.05'/%3E%3C/svg%3E");
        }
        .bg-batik-dark {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 48 48'%3E%3Cpath d='M24 4 44 24 24 44 4 24Z' fill='none' stroke='%23fff' stroke-opacity='.07' stroke-width='1.5'/%3E%3Ccircle cx='24' cy='24' r='3' fill='%23fff' fill-opacity='.05'/%3E%3C/svg%3E");
        }
    </style>
</head>
<body id="top" class="bg-white text-slate-700 antialiased">

@php
    // Link otomatis menjadi "#" bila route belum dibuat.
    $link = fn (string $name) => Route::has($name) ? route($name) : '#';

    // Mengambil seluruh pengaturan dari database.
    $settings = \App\Models\Setting::allValues();

    // Nomor WhatsApp.
    $whatsapp = $settings['whatsapp'] ?? '';

    // Sosial media.
    $social = [
        'Facebook'  => $settings['facebook'] ?? '',
        'Instagram' => $settings['instagram'] ?? '',
        'X'         => $settings['x'] ?? '',
        'YouTube'   => $settings['youtube'] ?? '',
    ];

    $nav = [
        ['Beranda', route('home'), []],
        ['Profil PPID', '#', [
            ['Profil Bupati Kabupaten Bekasi',          $link('profil-bupati')],
            ['Profil Wakil Bupati Kabupaten Bekasi',        $link('profil-wakil-bupati')],
            ['Profil Sekretaris Daerah Kabupaten Bekasi',  $link('profil-sekda')],
        ]],
        ['Sekilas PPID', '#', [
            ['Profil PPID',          $link('profil')],
            ['Visi dan Misi',        $link('visi-misi')],
            ['Struktur Organisasi',  $link('struktur')],
            ['Dasar Hukum',          $link('dasar-hukum')],
        ]],
        // ['Informasi Publik', $link('informasi.index'), [
        //     ['Daftar Informasi Publik',    $link('informasi.index')],
        //     ['Informasi Berkala',          $link('informasi.berkala')],
        //     ['Informasi Setiap Saat',      $link('informasi.setiap-saat')],
        //     ['Informasi Serta Merta',      $link('informasi.serta-merta')],
        //     ['Informasi Dikecualikan',     $link('informasi.dikecualikan')],
        // ]],
        ['Standar Layanan', '#', [
            ['Maklumat Pelayanan', $link('maklumat-pelayanan')],
            ['Standar Layanan Informasi Publik',           $link('standar-layanan')],
        ]],
        ['Berita', $link('berita.index'), []],
        // ['FAQ', $link('faq'), []],
        ['Kontak',  $link('kontak'), []],
    ];
@endphp

<!-- Top bar -->
<div class="bg-brand-dark text-sm text-white">
    <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-x-6 gap-y-1 px-4 py-2.5 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center gap-x-6 gap-y-1">
            <span>{{ $settings['email'] }}</span>
            @if (!empty($settings['jam_singkat']))
                <span class="hidden sm:inline">
                    {{ $settings['jam_singkat'] }}
                </span>
            @endif
        </div>
        <div class="flex items-center gap-4">
            @foreach (array_filter($social) as $name => $url)
                <a href="{{ $url }}" target="_blank" rel="noopener" class="hover:underline">{{ $name }}</a>
            @endforeach
        </div>
    </div>
</div>

<!-- Header -->
<header class="bg-batik sticky top-0 z-40 border-b border-slate-300">
    <div class="mx-auto flex h-20 max-w-6xl items-center justify-between gap-6 px-4 sm:px-6 lg:px-8">

        <a href="{{ route('home') }}" class="shrink-0">
            <img src="{{ asset('images/logo-ppid.png') }}" alt="PPID Kabupaten Bekasi" class="h-12 w-auto sm:h-14">
        </a>

        <nav class="hidden items-center gap-1 lg:flex">
            @foreach ($nav as [$label, $href, $children])
                <div class="group relative">
                    <a href="{{ $href }}"
                       class="flex items-center gap-1 px-3 py-7 text-sm font-semibold transition hover-text-brand
                              {{ $label === 'Beranda' && url()->current() === $href ? 'text-brand' : 'text-slate-800' }}">
                        {{ $label }}
                        @if ($children)
                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                            </svg>
                        @endif
                    </a>

                    @if ($children)
                        <div class="invisible absolute left-0 top-full z-50 w-64 border border-slate-200 bg-white opacity-0 shadow-lg transition group-hover:visible group-hover:opacity-100">
                            @foreach ($children as [$childLabel, $childHref])
                                <a href="{{ $childHref }}"
                                   class="block border-b border-slate-100 px-4 py-3 text-sm text-slate-700 last:border-0 hover:bg-brand-soft hover-text-brand">
                                    {{ $childLabel }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            @auth
                <a href="{{ $link('dashboard') }}"
                   class="hidden h-10 items-center rounded-md border border-slate-400 bg-white px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50 sm:inline-flex">Dashboard</a>
            @else
                <a href="{{ $link('login') }}"
                   class="hidden h-10 items-center rounded-md bg-brand px-5 text-sm font-semibold text-white transition hover-bg-brand-dark sm:inline-flex">Masuk</a>
            @endauth

            <button id="nav-toggle" class="p-2 text-slate-700 lg:hidden" aria-label="Menu">
                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Menu mobile -->
    <div id="nav-mobile" class="hidden max-h-[70vh] overflow-y-auto border-t border-slate-300 bg-white px-4 py-2 lg:hidden">
        @foreach ($nav as [$label, $href, $children])
            @if ($children)
                <details class="border-b border-slate-100">
                    <summary class="cursor-pointer list-none py-3 text-sm font-semibold text-slate-800">{{ $label }} <span class="text-slate-400">▾</span></summary>
                    <div class="pb-2 pl-4">
                        @foreach ($children as [$childLabel, $childHref])
                            <a href="{{ $childHref }}" class="block py-2 text-sm text-slate-600">{{ $childLabel }}</a>
                        @endforeach
                    </div>
                </details>
            @else
                <a href="{{ $href }}" class="block border-b border-slate-100 py-3 text-sm font-semibold text-slate-800">{{ $label }}</a>
            @endif
        @endforeach
        <a href="{{ $link('login') }}" class="block py-3 text-sm font-semibold text-brand">Masuk</a>
    </div>
</header>

<main>
    @yield('content')
</main>

<!-- Footer -->
<footer id="kontak" class="mt-20 scroll-mt-24 border-t-4 border-brand bg-slate-100">
    <div class="mx-auto grid max-w-6xl gap-10 px-4 py-12 sm:px-6 md:grid-cols-3 lg:px-8">

        <div>
            <img src="{{ asset('images/logo-ppid.png') }}" alt="PPID Kabupaten Bekasi" class="h-14 w-auto">
            <p class="mt-4 text-sm leading-relaxed text-slate-600">
                {{ $settings['footer_teks'] }}
            </p>
        </div>

        <div class="text-sm">
            <h4 class="font-semibold text-slate-900">Kontak</h4>
            <dl class="mt-4 space-y-3 text-slate-600">

                <div>
                    <dt class="text-xs uppercase tracking-wide text-slate-400">
                        Alamat
                    </dt>
                    <dd>{{ $settings['alamat'] }}</dd>
                </div>

                @if (!empty($settings['telp']))
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-slate-400">
                            Telepon
                        </dt>
                        <dd>{{ $settings['telp'] }}</dd>
                    </div>
                @endif

                <div>
                    <dt class="text-xs uppercase tracking-wide text-slate-400">
                        Email
                    </dt>
                    <dd>
                        <a href="mailto:{{ $settings['email'] }}" class="hover-text-brand">
                            {{ $settings['email'] }}
                        </a>
                    </dd>
                </div>

                @if (!empty($settings['jam_singkat']))
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-slate-400">
                            Jam pelayanan
                        </dt>
                        <dd>{{ $settings['jam_singkat'] }}</dd>
                    </div>
                @endif

            </dl>
        </div>

        <div class="text-sm">
            <h4 class="font-semibold text-slate-900">Tautan</h4>
            <ul class="mt-4 space-y-2 text-slate-600">
                @foreach ($nav as [$label, $href, $children])
                    <li><a href="{{ $href }}" class="hover-text-brand hover:underline">{{ $label }}</a></li>
                @endforeach
            </ul>
        </div>
    </div>
    <div class="border-t border-slate-200 py-4 text-center text-xs text-slate-500">
        &copy; {{ date('Y') }} {{ $settings['hak_cipta'] }}
    </div>
</footer>

<!-- Tombol mengambang -->
<div class="fixed bottom-6 right-4 z-50 flex flex-col gap-3">
    @if (!empty($whatsapp))
        <a href="https://wa.me/{{ $whatsapp }}"
        target="_blank"
        rel="noopener"
        aria-label="WhatsApp"
        class="flex h-12 w-12 items-center justify-center rounded-full bg-green-500 text-white shadow-lg hover:bg-green-600">

            <svg class="h-6 w-6"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="1.8"
                stroke="currentColor">

                <path stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/>

            </svg>
        </a>
    @endif
    <a href="#top" aria-label="Kembali ke atas"
       class="flex h-12 w-12 items-center justify-center rounded-full bg-brand text-white shadow-lg hover-bg-brand-dark">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5"/>
        </svg>
    </a>
</div>

<script>
    document.getElementById('nav-toggle').addEventListener('click', () => {
        document.getElementById('nav-mobile').classList.toggle('hidden');
    });
</script>
@stack('scripts')
</body>
</html>