@extends('layouts.admin')

@section('title', 'Manajemen Slider')
@section('page-title', 'Manajemen Slider')

@section('content')

<div class="space-y-5">

    {{-- Header halaman --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold text-slate-800">
                Manajemen Slider
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Kelola banner yang ditampilkan pada halaman utama website PPID Kabupaten Bekasi.
            </p>
        </div>

        <a href="{{ route('admin.homepage.slides.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-500 px-5 py-3 text-sm font-medium text-white shadow-sm transition hover:bg-blue-600">
            <span class="text-lg leading-none">+</span>
            Tambah Slider
        </a>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="rounded-xl border border-green-100 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- Ringkasan --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-100">
            <p class="text-sm text-slate-500">Total Slider</p>
            <p class="mt-2 text-2xl font-semibold text-slate-800">
                {{ $slides->count() }}
            </p>
        </div>

        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-100">
            <p class="text-sm text-slate-500">Slider Aktif</p>
            <p class="mt-2 text-2xl font-semibold text-green-600">
                {{ $slides->where('is_active', true)->count() }}
            </p>
        </div>

        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-100">
            <p class="text-sm text-slate-500">Slider Tidak Aktif</p>
            <p class="mt-2 text-2xl font-semibold text-slate-500">
                {{ $slides->where('is_active', false)->count() }}
            </p>
        </div>

    </div>

    {{-- Tabel slider --}}
    <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-100">

        <div class="mb-5">
            <h3 class="font-semibold text-slate-800">
                Daftar Slider Website
            </h3>
            <p class="mt-1 text-sm text-slate-500">
                Daftar banner yang dapat ditampilkan pada halaman beranda.
            </p>
        </div>

        <div class="overflow-x-auto rounded-xl border border-slate-100">

            <table class="w-full min-w-[800px] text-left text-sm">

                <thead class="bg-slate-50">
                    <tr class="text-xs text-slate-500">
                        <th class="px-4 py-4 font-medium">No.</th>
                        <th class="px-4 py-4 font-medium">Gambar Banner</th>
                        <th class="px-4 py-4 font-medium">Informasi Slider</th>
                        <th class="px-4 py-4 font-medium">Urutan</th>
                        <th class="px-4 py-4 font-medium">Status</th>
                        <th class="px-4 py-4 text-right font-medium">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 bg-white">

                    @forelse ($slides as $slide)

                        <tr class="transition hover:bg-slate-50/70">

                            <td class="px-4 py-4 text-slate-500">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-4 py-4">
                                <img
                                    src="{{ asset('storage/' . $slide->image) }}"
                                    alt="{{ $slide->title ?? 'Banner PPID' }}"
                                    class="h-16 w-28 rounded-lg border border-slate-100 object-cover"
                                >
                            </td>

                            <td class="px-4 py-4">
                                <p class="font-medium text-slate-800">
                                    {{ $slide->title ?: 'Tanpa Judul' }}
                                </p>

                                <p class="mt-1 max-w-xs truncate text-xs text-slate-500">
                                    {{ $slide->description ?: 'Tidak ada deskripsi' }}
                                </p>

                                @if ($slide->link_url)
                                    <p class="mt-1 text-xs text-blue-500">
                                        {{ $slide->link_url }}
                                    </p>
                                @endif
                            </td>

                            <td class="px-4 py-4 text-slate-600">
                                {{ $slide->sort_order }}
                            </td>

                            <td class="px-4 py-4">
                                @if ($slide->is_active)
                                    <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-600 ring-1 ring-green-100">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-500 ring-1 ring-slate-200">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 py-4">
                                <div class="flex items-center justify-end gap-2">

                                    <a href="{{ route('admin.homepage.slides.edit', $slide) }}"
                                       class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-medium text-blue-600 transition hover:bg-blue-100">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.homepage.slides.destroy', $slide) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus slider ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="rounded-lg bg-red-50 px-3 py-2 text-xs font-medium text-red-500 transition hover:bg-red-100">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-4 py-16 text-center">

                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-2xl">
                                    🖼️
                                </div>

                                <p class="mt-4 font-medium text-slate-700">
                                    Belum Ada Slider
                                </p>

                                <p class="mt-1 text-sm text-slate-400">
                                    Silakan tambahkan banner untuk ditampilkan di halaman utama.
                                </p>

                                <a href="{{ route('admin.homepage.slides.create') }}"
                                   class="mt-4 inline-flex rounded-lg bg-blue-500 px-4 py-2 text-xs font-medium text-white hover:bg-blue-600">
                                    + Tambah Slider Pertama
                                </a>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <p class="mt-4 text-xs text-slate-400">
            Menampilkan {{ $slides->count() }} slider.
        </p>

    </section>

</div>

@endsection
