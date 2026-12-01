@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('page-title', 'Dashboard')

@section('content')

@php
    /*
     * Data di bawah adalah fallback. Kirim dari controller untuk data asli, contoh:
     * return view('admin.dashboard', compact('stats', 'chart', 'permohonanTerbaru', 'informasiTerbaru'));
     *
     * $stats = [
     *   ['label' => 'Informasi Publik', 'value' => 120, 'change' => 12],  // change = % vs bulan lalu
     *   ...
     * ];
     * $chart = ['labels' => ['Sen','Sel',...], 'values' => [3,5,2,...]];
     */
    $stats = $stats ?? [
        ['label' => 'Informasi Publik', 'value' => 0, 'change' => 0],
        ['label' => 'Permohonan',       'value' => 0, 'change' => 0],
        ['label' => 'Keberatan',        'value' => 0, 'change' => 0],
        ['label' => 'Berita',           'value' => 0, 'change' => 0],
        ['label' => 'Pengunjung',       'value' => 0, 'change' => 0],
    ];

    $chart = $chart ?? [
        'labels' => ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
        'values' => [0, 0, 0, 0, 0, 0, 0],
    ];
    $max = max(max($chart['values']), 1);
    $peak = array_search(max($chart['values']), $chart['values']);

    $permohonanTerbaru = $permohonanTerbaru ?? collect();
    $informasiTerbaru  = $informasiTerbaru ?? collect();

    $statusStyle = [
        'submitted' => 'text-blue-500',
        'pending'   => 'text-orange-500',
        'diproses'  => 'text-amber-500',
        'processing'=> 'text-amber-500',
        'selesai'   => 'text-green-600',
        'completed' => 'text-green-600',
        'ditolak'   => 'text-red-500',
        'rejected'  => 'text-red-500',
    ];
@endphp

<div class="space-y-4">

    <!-- Welcome -->
    <div class="px-1">
        <h1 class="text-xl font-semibold text-slate-800">Selamat Datang, {{ auth()->user()->name }}!</h1>
        <p class="mt-1 text-sm text-slate-500">Berikut ringkasan pengelolaan PPID Kabupaten Bekasi.</p>
    </div>

    <!-- Statistik -->
    
<!-- Statistik -->
<section class="rounded-2xl bg-white/90 p-2 shadow-sm ring-1 ring-slate-100">

    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-2">

        @foreach ($stats as $s)

            @php
                $up = $s['change'] >= 0;

                $colors = [
                    'Informasi Publik' => [
                        'bg' => 'bg-red-50',
                        'icon' => 'text-red-600',
                        'number' => 'text-red-700',
                        'label' => 'text-red-600',
                        'badge' => 'bg-red-100 text-red-600 ring-red-200',
                        'icon_name' => 'fa-file-alt',
                    ],

                    'Permohonan' => [
                        'bg' => 'bg-amber-50',
                        'icon' => 'text-amber-600',
                        'number' => 'text-amber-700',
                        'label' => 'text-amber-600',
                        'badge' => 'bg-amber-100 text-amber-700 ring-amber-200',
                        'icon_name' => 'fa-envelope',
                    ],

                    'Keberatan' => [
                        'bg' => 'bg-purple-50',
                        'icon' => 'text-purple-600',
                        'number' => 'text-purple-700',
                        'label' => 'text-purple-600',
                        'badge' => 'bg-purple-100 text-purple-700 ring-purple-200',
                        'icon_name' => 'fa-file-signature',
                    ],

                    'Berita' => [
                        'bg' => 'bg-blue-50',
                        'icon' => 'text-blue-600',
                        'number' => 'text-blue-700',
                        'label' => 'text-blue-600',
                        'badge' => 'bg-blue-100 text-blue-700 ring-blue-200',
                        'icon_name' => 'fa-newspaper',
                    ],

                    'Total Dilihat' => [
                        'bg' => 'bg-emerald-50',
                        'icon' => 'text-emerald-600',
                        'number' => 'text-emerald-700',
                        'label' => 'text-emerald-600',
                        'badge' => 'bg-emerald-100 text-emerald-700 ring-emerald-200',
                        'icon_name' => 'fa-eye',
                    ],
                ];

                $color = $colors[$s['label']] ?? [
                    'bg' => 'bg-slate-50',
                    'icon' => 'text-slate-500',
                    'number' => 'text-slate-800',
                    'label' => 'text-slate-500',
                    'badge' => 'bg-slate-100 text-slate-600 ring-slate-200',
                    'icon_name' => 'fa-chart-bar',
                ];
            @endphp

            <div class="{{ $color['bg'] }} rounded-xl p-5 transition duration-300 hover:shadow-md">

                <div class="flex items-center justify-between gap-2">

                    <p class="text-xs font-medium {{ $color['label'] }}">
                        {{ $s['label'] }}
                    </p>

                    <i class="fas {{ $color['icon_name'] }} {{ $color['icon'] }} text-lg"></i>

                </div>

                <p class="mt-3 text-3xl font-bold {{ $color['number'] }}">
                    {{ number_format($s['value'], 0, ',', '.') }}
                </p>

                <div class="mt-3 flex items-center gap-2 text-xs {{ $color['label'] }}">

                    Bulan lalu

                    <span class="rounded-full px-2 py-1 text-[10px] font-semibold ring-1
                        {{ $color['badge'] }}">
                        {{ $up ? '+' : '' }}{{ $s['change'] }}%
                    </span>

                </div>

            </div>

        @endforeach

    </div>
</section>


    <!-- Grafik + Permohonan Terbaru -->
    <div class="grid grid-cols-1 gap-4 xl:grid-cols-5">

        <!-- Grafik -->
        <section class="rounded-2xl bg-white/90 p-6 shadow-sm ring-1 ring-slate-100 xl:col-span-2">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <h3 class="font-semibold text-slate-800">Aktivitas Permohonan</h3>
                <span class="rounded-lg bg-slate-50 px-3 py-1.5 text-xs text-slate-500">Minggu ini</span>
            </div>

            <div class="mt-6 flex h-64 items-end gap-3">
                @foreach ($chart['values'] as $i => $v)
                    @php $h = max(($v / $max) * 100, 4); $isPeak = $i === $peak && $v > 0; @endphp
                    <div class="group relative flex h-full flex-1 flex-col items-center justify-end">
                        <span class="mb-1 rounded-md bg-blue-50 px-1.5 py-0.5 text-[10px] font-medium text-blue-500
                                     {{ $isPeak ? '' : 'invisible group-hover:visible' }}">{{ $v }}</span>
                        <div class="w-full rounded-lg transition-all {{ $isPeak ? 'bg-gradient-to-b from-blue-400 to-blue-500' : 'bg-slate-200 group-hover:bg-blue-200' }}"
                             style="height: {{ $h }}%"></div>
                    </div>
                @endforeach
            </div>
            <div class="mt-3 flex gap-3">
                @foreach ($chart['labels'] as $l)
                    <span class="flex-1 text-center text-[10px] font-medium uppercase text-slate-400">{{ $l }}</span>
                @endforeach
            </div>

            @if (array_sum($chart['values']) === 0)
                <p class="mt-4 text-center text-xs text-slate-400">Belum ada data permohonan minggu ini.</p>
            @endif
        </section>

        <!-- Permohonan Terbaru -->
        <section class="rounded-2xl bg-white/90 p-6 shadow-sm ring-1 ring-slate-100 xl:col-span-3">
            <div class="flex items-center justify-between">
                <h3 class="font-semibold text-slate-800">Permohonan Terbaru</h3>
                <a href="{{ Route::has('admin.permohonan.index') ? route('admin.permohonan.index') : '#' }}"
                   class="rounded-lg bg-slate-50 px-3 py-1.5 text-xs text-slate-500 hover:bg-blue-50 hover:text-blue-600">Lihat semua</a>
            </div>

            <div class="mt-4 overflow-x-auto rounded-xl bg-slate-50/70">
                <table class="w-full min-w-[520px] text-left text-sm">
                    <thead>
                        <tr class="text-xs text-slate-400">
                            <th class="px-4 py-3 font-medium">No. Registrasi</th>
                            <th class="px-4 py-3 font-medium">Pemohon</th>
                            <th class="px-4 py-3 font-medium">Tanggal</th>
                            <th class="px-4 py-3 font-medium">Status</th>
                            <th class="px-4 py-3 text-right font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($permohonanTerbaru as $p)
                            @php $st = strtolower($p->status ?? 'pending'); @endphp
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-4 py-3.5 font-medium text-slate-700">{{ $p->no_registrasi ?? '#'.$p->id }}</td>
                                <td class="px-4 py-3.5 text-slate-600">{{ $p->nama ?? '-' }}</td>
                                <td class="px-4 py-3.5 text-slate-500">{{ optional($p->created_at)->translatedFormat('d M Y, H:i') }}</td>
                                <td class="px-4 py-3.5 font-medium capitalize {{ $statusStyle[$st] ?? 'text-slate-500' }}">{{ $p->status }}</td>
                                <td class="px-4 py-3.5 text-right">
                                    <a href="#" class="text-xs text-blue-500 hover:underline">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-12 text-center text-sm text-slate-400">Belum ada data permohonan informasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Informasi Publik + Akses Cepat -->
    <div class="grid grid-cols-1 gap-4 xl:grid-cols-3">

        <section class="rounded-2xl bg-white/90 p-6 shadow-sm ring-1 ring-slate-100 xl:col-span-2">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h3 class="font-semibold text-slate-800">Informasi Publik Terbaru</h3>
                <div class="flex items-center gap-2">
                    <input type="search" placeholder="Cari informasi..."
                           class="w-44 rounded-lg border-0 bg-slate-50 px-3 py-2 text-xs ring-1 ring-slate-100 focus:ring-2 focus:ring-blue-300 focus:outline-none">
                    <button class="rounded-lg bg-blue-700 px-3 py-2 text-xs text-white hover:bg-blue-800">Filter</button>
                </div>
            </div>

            <div class="mt-4 overflow-x-auto rounded-xl bg-slate-50/70">
                <table class="w-full min-w-[560px] text-left text-sm">
                    <thead>
                        <tr class="text-xs text-slate-400">
                            <th class="px-4 py-3 font-medium">Judul Informasi</th>
                            <th class="px-4 py-3 font-medium">Kategori</th>
                            <th class="px-4 py-3 font-medium">Tanggal</th>
                            <th class="px-4 py-3 font-medium">Unduhan</th>
                            <th class="px-4 py-3 text-right font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($informasiTerbaru as $i)
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-4 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-lg">📄</span>
                                        <span class="font-medium text-slate-700">{{ $i->judul }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 text-slate-500">{{ $i->kategori ?? '-' }}</td>
                                <td class="px-4 py-3.5 text-slate-500">{{ optional($i->created_at)->translatedFormat('d M Y') }}</td>
                                <td class="px-4 py-3.5 text-slate-500">{{ number_format($i->unduhan ?? 0, 0, ',', '.') }}</td>
                                <td class="px-4 py-3.5 text-right">
                                    <a href="#" class="rounded-lg bg-slate-50 px-3 py-1.5 text-xs text-slate-500 hover:bg-blue-50 hover:text-blue-600">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-12 text-center text-sm text-slate-400">Belum ada informasi publik.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="rounded-2xl bg-white/90 p-6 shadow-sm ring-1 ring-slate-100">
            <h3 class="font-semibold text-slate-800">Akses Cepat</h3>
            <p class="mt-1 text-sm text-slate-500">Menu pengelolaan website.</p>

            <div class="mt-5 space-y-3">
                <a href="#" class="block rounded-xl bg-slate-50 p-4 transition hover:bg-blue-50">
                    <p class="text-sm font-medium text-slate-800">+ Tambah Informasi Publik</p>
                    <p class="mt-1 text-xs text-slate-500">Kelola dokumen informasi</p>
                </a>
                <a href="#" class="block rounded-xl bg-slate-50 p-4 transition hover:bg-blue-50">
                    <p class="text-sm font-medium text-slate-800">+ Tambah Berita</p>
                    <p class="mt-1 text-xs text-slate-500">Publikasikan berita terbaru</p>
                </a>
                <a href="#" class="block rounded-xl bg-slate-50 p-4 transition hover:bg-blue-50">
                    <p class="text-sm font-medium text-slate-800">Lihat Permohonan</p>
                    <p class="mt-1 text-xs text-slate-500">Periksa permohonan masyarakat</p>
                </a>
            </div>
        </section>
    </div>

</div>

@endsection