@extends('layouts.admin')

@section('title', 'Informasi Publik')

@section('page-title', 'Informasi Publik')

@section('content')

<div class="ppid-page">

    <!-- Header -->
    <div class="ppid-header">
        <div>
            <h1 class="ppid-page-title">Informasi Publik</h1>
            <p class="ppid-page-desc">Kelola dokumen dan informasi yang dipublikasikan PPID.</p>
        </div>

        <a href="{{ route('admin.informasi.create') }}" class="ppid-btn ppid-btn-primary">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            Tambah Informasi
        </a>
    </div>

    @include('admin.partials.flash')

    <section class="ppid-card">

        <!-- Filter -->
        <form method="GET" class="ppid-filter">
            <div class="ppid-search-wrap">
                <svg fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                </svg>
                <input type="search" name="q" value="{{ request('q') }}"
                       placeholder="Cari judul / nomor dokumen..." class="ppid-input">
            </div>

            <select name="category" class="ppid-select">
                <option value="">Semua kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>

            <select name="status" class="ppid-select">
                <option value="">Semua status</option>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>

            <button type="submit" class="ppid-btn ppid-btn-soft">Filter</button>

            @if (request()->hasAny(['q', 'category', 'status']))
                <a href="{{ route('admin.informasi.index') }}" class="ppid-btn ppid-btn-outline">Reset</a>
            @endif
        </form>

        <!-- Tabel -->
        <div class="ppid-table-wrap">
            <table class="ppid-table">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Tahun</th>
                        <th>Status</th>
                        <th>Dokumen</th>
                        <th>Dilihat</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>
                                <div class="ppid-title-cell">
                                    <span class="ppid-doc-icon">
                                        <svg fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="ppid-cell-title">
                                            {{ $item->title }}
                                            @if ($item->is_featured)
                                                <span title="Unggulan" class="text-amber-400">★</span>
                                            @endif
                                        </p>
                                        @if ($item->document_number)
                                            <p class="ppid-cell-sub">{{ $item->document_number }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>{{ $item->category?->name ?? '-' }}</td>
                            <td>{{ $item->year ?? '-' }}</td>
                            <td>
                                <span class="ppid-badge ppid-badge-{{ $item->status }}">
                                    {{ $statuses[$item->status] ?? $item->status }}
                                </span>
                            </td>
                            <td>{{ $item->documents_count }}</td>
                            <td>{{ number_format($item->views, 0, ',', '.') }}</td>
                            <td>
                                <div class="ppid-actions">
                                    <a href="{{ route('admin.informasi.edit', $item) }}"
                                       class="ppid-btn ppid-btn-sm ppid-btn-edit">Edit</a>

                                    <form method="POST" action="{{ route('admin.informasi.destroy', $item) }}"
                                          onsubmit="return confirm('Hapus informasi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ppid-btn ppid-btn-sm ppid-btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="ppid-empty">Belum ada informasi publik.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $items->links() }}
        </div>
    </section>
</div>

@endsection