<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - PPID Kabupaten Bekasi</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon-16.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif; background: #f6f7f9; }
        .nav-scroll { scrollbar-width: thin; scrollbar-color: #e2e8f0 transparent; }
        details > summary { list-style: none; }
        details > summary::-webkit-details-marker { display: none; }
        details[open] .chev { transform: rotate(90deg); }
    </style>
</head>
<body class="min-h-screen text-slate-700 antialiased">

@php
    $icons = [
        'dashboard' => 'M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z',
        'photo'     => 'M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z',
        'folder'    => 'M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z',
        'clipboard' => 'M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z',
        'info'      => 'M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z',
        'play'      => 'M21 12a9 9 0 11-18 0 9 9 0 0118 0zM15.91 11.672a.375.375 0 010 .656l-5.603 3.113a.375.375 0 01-.557-.328V8.887c0-.286.307-.466.557-.327l5.603 3.112z',
        'send'      => 'M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5',
        'shield'    => 'M12 9v3.75m0-10.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.75c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285zm0 13.036h.008v.008H12v-.008z',
        'cursor'    => 'M15.042 21.672L13.684 16.6m0 0l-2.51 2.225.569-9.47 5.227 7.917-3.286-.672zM12 2.25V4.5m5.834.166l-1.591 1.591M20.25 10.5H18M7.757 14.743l-1.59 1.59M6 10.5H3.75m4.007-4.243l-1.59-1.59',
        'mail'      => 'M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75',
        'news'      => 'M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5M6 7.5h3v3H6v-3z',
        'page'      => 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z',
        'users'     => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z',
        'cog'       => 'M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281zM15 12a3 3 0 11-6 0 3 3 0 016 0z',
        'user' => 'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z',
        'userCircle' => 'M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z',
        'identification' => 'M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0zm1.294 6.336a6.721 6.721 0 01-3.17.789 6.721 6.721 0 01-3.168-.789 3.376 3.376 0 016.338 0z',
        'home' => 'M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25',
        'flag' => 'M3 3v1.5M3 21v-6m0 0l2.77-.693a9 9 0 016.208.682l.108.054a9 9 0 006.086.71l3.114-.732a48.524 48.524 0 01-.005-10.499l-3.11.732a9 9 0 01-6.085-.711l-.108-.054a9 9 0 00-6.208-.682L3 4.5M3 15V4.5',
        'building' => 'M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21',
        'megaphone' => 'M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 110-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 01-1.44-4.282m3.102.069a18.03 18.03 0 01-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 018.835 2.535M10.34 6.66a23.847 23.847 0 008.835-2.535m0 0A23.74 23.74 0 0018.795 3m.38 1.125a23.91 23.91 0 011.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 001.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 010 3.46',
        'globe' => 'M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418',
        'scale' => 'M12 3v17.25m0 0c-1.472 0-2.882.265-4.185.75M12 20.25c1.472 0 2.882.265 4.185.75M18.75 4.97A48.416 48.416 0 0012 4.5c-2.291 0-4.545.16-6.75.47m13.5 0c1.01.143 2.01.317 3 .52m-3-.52l2.62 10.726c.122.499-.106 1.028-.589 1.202a5.988 5.988 0 01-2.031.352 5.988 5.988 0 01-2.031-.352c-.483-.174-.711-.703-.59-1.202L18.75 4.971zm-16.5.52c.99-.203 1.99-.377 3-.52m0 0l2.62 10.726c.122.499-.106 1.028-.589 1.202a5.989 5.989 0 01-2.031.352 5.989 5.989 0 01-2.031-.352c-.483-.174-.711-.703-.59-1.202L5.25 4.971z',
        'warning' => 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z',
        'list' => 'M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z',
        'clock' => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z',
        'briefcase' => 'M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z',
        'logout'    => 'M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75',
        'external'  => 'M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25',
        'menu'      => 'M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5',
        'chevron'   => 'M8.25 4.5l7.5 7.5-7.5 7.5',
        'close'     => 'M6 18L18 6M6 6l12 12',
    ];

    /*
     * Struktur menu. 'hide' => true: item disembunyikan bila route belum ada.
     * Item lain yang route-nya belum ada tampil redup dengan label "Segera".
     */
    $groups = [
        [
            'label' => null,
            'items' => [
                ['Dashboard', 'dashboard', 'dashboard', 'dashboard'],
            ],
        ],
        [
            'label' => 'Beranda',
            'items' => [
                ['Slider',            'photo',  'admin.homepage.slides.index',     'admin.homepage.slides.*'],
                ['Ikon Informasi',    'folder', 'admin.homepage.informasi.index',  'admin.homepage.informasi.*'],
                ['Ikon Layanan',      'clipboard', 'admin.homepage.layanan.index', 'admin.homepage.layanan.*'],
                ['Mengenai PPID',     'info',   'admin.homepage.mengenai.edit',    'admin.homepage.mengenai.*'],
                ['Video Layanan',     'play',   'admin.homepage.videos.index',     'admin.homepage.videos.*'],
                ['Ajakan Permohonan', 'send', 'admin.homepage.permohonan.edit',  'admin.homepage.permohonan.*'],
                ['Ajakan Keberatan',  'shield', 'admin.homepage.keberatan.edit',   'admin.homepage.keberatan.*'],
            ],
        ],
        [
            'label' => 'Profil PPID',
            'items' => [
                ['Profil Bupati',        'user', 'admin.halaman.edit', 'admin.halaman.edit', 'hide' => true, 'params' => ['page' => 'profil-bupati']],
                ['Profil Wakil Bupati',  'userCircle', 'admin.halaman.edit', 'admin.halaman.edit', 'hide' => true, 'params' => ['page' => 'profil-wakil-bupati']],
                ['Profil Sekda',         'identification', 'admin.halaman.edit', 'admin.halaman.edit', 'hide' => true, 'params' => ['page' => 'profil-sekda']],
            ],
        ],
        [
            'label' => 'Sekilas PPID',
            'items' => [
                ['Profil PPID', 'home', 'admin.halaman.edit', 'admin.halaman.edit', 'hide' => true, 'params' => ['page' => 'profil-ppid']],
                ['Visi dan Misi', 'flag', 'admin.halaman.edit', 'admin.halaman.edit', 'hide' => true, 'params' => ['page' => 'visi-misi']],
                ['Struktur Organisasi', 'building', 'admin.halaman.edit', 'admin.halaman.edit', 'hide' => true, 'params' => ['page' => 'struktur']],
                ['Dasar Hukum',      'scale',  'admin.dasar-hukum.index', 'admin.dasar-hukum.*'],
            ],
        ],
        [
            'label' => 'Standar Layanan',
            'items' => [
                ['Maklumat Pelayanan', 'megaphone', 'admin.halaman.edit', 'admin.halaman.edit', 'hide' => true, 'params' => ['page' => 'maklumat-pelayanan']],
            ],
        ],
        [
            'label' => 'Layanan Informasi',
            'items' => [
                ['Mekanisme Pelayanan', 'list',      'admin.halaman.edit', 'admin.halaman.edit', 'hide' => true, 'params' => ['page' => 'layanan-mekanisme']],
                ['Upaya Keberatan',     'clock',     'admin.halaman.edit', 'admin.halaman.edit', 'hide' => true, 'params' => ['page' => 'layanan-upaya-keberatan']],
                ['PPID Pelaksana',      'briefcase', 'admin.halaman.edit', 'admin.halaman.edit', 'hide' => true, 'params' => ['page' => 'layanan-ppid-pelaksana']],
            ],
        ],
        [
            'label' => 'Informasi Publik',
            'items' => [
                ['Informasi Publik', 'globe', 'admin.informasi.index', 'admin.informasi.*'],
            ],
        ],
        [
            'label' => 'Konten',
            'items' => [
                ['Berita',           'news',   'admin.berita.index',   'admin.berita.*'],
            ],
        ],
        [
            'label' => 'Layanan',
            'items' => [
                ['Permohonan', 'mail',      'admin.permohonan.index', 'admin.permohonan.*'],
                ['Keberatan',  'warning', 'admin.keberatan.index',  'admin.keberatan.*'],
            ],
        ],
        [
            'label' => 'Sistem',
            'items' => [
                ['Pengguna',   'users', 'admin.pengguna.index', 'admin.pengguna.*'],
                ['Pengaturan', 'cog',   'admin.pengaturan',     'admin.pengaturan*'],
            ],
        ],
    ];

    $svg = fn (string $name, string $cls = 'h-[18px] w-[18px]') =>
        '<svg class="'.$cls.' shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="'.$icons[$name].'"/></svg>';

    $user     = auth()->user();
    $initial  = strtoupper(mb_substr($user->name ?? 'A', 0, 1));
@endphp

<div id="overlay" class="fixed inset-0 z-30 hidden bg-slate-900/40 lg:hidden"></div>

<!-- Sidebar -->
<aside id="sidebar"
       class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col border-r border-slate-200 bg-white transition-transform lg:translate-x-0">

    <div class="flex h-16 shrink-0 items-center justify-between border-b border-slate-100 px-5">
        <a href="{{ Route::has('dashboard') ? route('dashboard') : '#' }}" class="flex items-center gap-2.5">
            @if (file_exists(public_path('images/logo-ppid.png')))
                <img src="{{ asset('images/logo-ppid.png') }}" alt="Logo PPID" class="h-9 w-9 object-contain">
            @else
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-600 text-sm font-bold text-white">P</span>
            @endif
            <span class="leading-tight">
                <span class="block text-sm font-semibold text-slate-800">PPID Admin</span>
                <span class="block text-[11px] text-slate-400">Kabupaten Bekasi</span>
            </span>
        </a>
        <button id="close-btn" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 lg:hidden" aria-label="Tutup menu">
            {!! $svg('close', 'h-5 w-5') !!}
        </button>
    </div>

    <nav class="nav-scroll flex-1 overflow-y-auto px-3 py-4">
        @foreach ($groups as $group)
            @php
                $groupActive = collect($group['items'])->contains(function ($i) {
                    if (! request()->routeIs($i[3])) {
                        return false;
                    }
                    if (! empty($i['params'])) {
                        $cur = request()->route('page');
                        $cur = is_object($cur) ? $cur->slug : $cur;
                        return $cur === ($i['params']['page'] ?? null);
                    }
                    return true;
                });
            @endphp

            <div class="{{ $loop->first ? '' : 'mt-5' }}">

                @if (! empty($group['collapsible']))
                    <details {{ $groupActive ? 'open' : '' }}>
                        <summary class="flex cursor-pointer select-none items-center justify-between px-3 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400 hover:text-slate-600">
                            {{ $group['label'] }}
                            <svg class="chev h-3.5 w-3.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons['chevron'] }}"/></svg>
                        </summary>
                        <div class="space-y-0.5">
                @elseif ($group['label'])
                    <p class="px-3 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400">{{ $group['label'] }}</p>
                    <div class="space-y-0.5">
                @else
                    <div class="space-y-0.5">
                @endif

                @foreach ($group['items'] as $item)
                    @php
                        [$label, $icon, $route, $pattern] = $item;
                        $params = $item['params'] ?? [];
                        $exists = Route::has($route);
                        $active = $exists && request()->routeIs($pattern);
                        if ($active && $params) {
                            $current = request()->route('page');
                            $current = is_object($current) ? $current->slug : $current;
                            $active  = $current === ($params['page'] ?? null);
                        }
                    @endphp

                    @if (! $exists && ! empty($item['hide']))
                        @continue
                    @endif

                    @if ($exists)
                        <a href="{{ route($route, $params) }}"
                           class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition
                                  {{ $active ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            {!! $svg($icon) !!}
                            <span class="truncate">{{ $label }}</span>
                        </a>
                    @else
                        <div class="flex cursor-not-allowed items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-slate-300" title="Belum tersedia">
                            {!! $svg($icon) !!}
                            <span class="truncate">{{ $label }}</span>
                            <span class="ml-auto rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-medium text-slate-400">Segera</span>
                        </div>
                    @endif
                @endforeach

                </div>
                @if (! empty($group['collapsible']))
                    </details>
                @endif
            </div>
        @endforeach
    </nav>

    <!-- Pengguna + keluar -->
    <div class="shrink-0 border-t border-slate-100 p-3">
        <div class="flex items-center gap-3 rounded-lg px-2 py-1.5">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-600 text-sm font-semibold text-white">{{ $initial }}</span>
            <div class="min-w-0 flex-1 leading-tight">
                <p class="truncate text-sm font-medium text-slate-800">{{ $user->name }}</p>
                <p class="text-xs text-slate-400">Administrator</p>
            </div>
            <form method="POST" action="{{ Route::has('logout') ? route('logout') : '#' }}">
                @csrf
                <button type="submit" title="Keluar" aria-label="Keluar"
                        class="rounded-lg p-2 text-slate-400 transition hover:bg-red-50 hover:text-red-600">
                    {!! $svg('logout', 'h-5 w-5') !!}
                </button>
            </form>
        </div>
    </div>
</aside>

<!-- Konten -->
<div class="lg:pl-64">

    <header class="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-slate-200 bg-white/95 px-4 backdrop-blur sm:px-8">
        <button id="menu-btn" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 lg:hidden" aria-label="Buka menu">
            {!! $svg('menu', 'h-6 w-6') !!}
        </button>

        <nav class="flex min-w-0 items-center gap-2 text-sm" aria-label="Breadcrumb">
            <span class="hidden text-slate-400 sm:inline">Adminn</span>
            <span class="hidden text-slate-300 sm:inline">/</span>
            <span class="truncate font-medium text-slate-700">@yield('page-title', 'Dashboard')</span>
        </nav>

        <a href="{{ Route::has('home') ? route('home') : '/' }}" target="_blank" rel="noopener"
           class="ml-auto inline-flex h-9 items-center gap-2 rounded-lg border border-slate-200 bg-white px-3.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50">
            Lihat Website
            {!! $svg('external', 'h-4 w-4') !!}
        </a>
    </header>

    <main class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-8 sm:py-8">
        @yield('content')
    </main>
</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const toggle = (open) => {
        sidebar.classList.toggle('-translate-x-full', !open);
        overlay.classList.toggle('hidden', !open);
    };
    document.getElementById('menu-btn').addEventListener('click', () => toggle(true));
    document.getElementById('close-btn').addEventListener('click', () => toggle(false));
    overlay.addEventListener('click', () => toggle(false));
</script>
@stack('scripts')
</body>
</html>