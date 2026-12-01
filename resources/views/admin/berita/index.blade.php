@extends('layouts.admin')

@section('title', 'Berita')

@section('page-title', 'Berita')

@section('content')

<div class="ppid-page">

    <div class="ppid-header">
        <div>
            <h1 class="ppid-page-title">Berita</h1>
            <p class="ppid-page-desc">Kelola berita yang tampil di website PPID.</p>
        </div>

        <a href="{{ route('admin.berita.create') }}" class="ppid-btn ppid-btn-primary">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            Tambah Berita
        </a>
    </div>

    @include('admin.partials.flash')

    <section class="ppid-card">

        <form method="GET" class="ppid-filter">
            <div class="ppid-search-wrap">
                <svg fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                </svg>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul berita..." class="ppid-input">
            </div>

            <select name="status" class="ppid-select">
                <option value="">Semua status</option>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>

            <button type="submit" class="ppid-btn ppid-btn-soft">Filter</button>

            @if (request()->hasAny(['q', 'status']))
                <a href="{{ route('admin.berita.index') }}" class="ppid-btn ppid-btn-outline">Reset</a>
            @endif
        </form>

        <div class="ppid-table-wrap">
            <table class="ppid-table">
                <thead>
                    <tr>
                        <th>Berita</th>
                        <th>Status</th>
                        <th>Tanggal Terbit</th>
                        <th>Dilihat</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>
                                <div class="ppid-title-cell">
                                    @if ($item->thumbnail_url)
                                        <img src="{{ $item->thumbnail_url }}" alt="" style="width: 4rem; height: 2.75rem; object-fit: cover; border-radius: 0.5rem; flex-shrink: 0">
                                    @else
                                        <span class="ppid-doc-icon">
                                            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5"/></svg>
                                        </span>
                                    @endif
                                    <div>
                                        <p class="ppid-cell-title">{{ $item->title }}</p>
                                        <p class="ppid-cell-sub">/berita/{{ $item->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="ppid-badge ppid-badge-{{ $item->status }}">{{ $statuses[$item->status] ?? $item->status }}</span>
                            </td>
                            <td>{{ $item->published_at?->format('d-m-Y H:i') ?? '-' }}</td>
                            <td>{{ number_format($item->views, 0, ',', '.') }}</td>
                            <td>
                                <div class="ppid-actions">
                                    @if ($item->status === 'published')
                                        <a href="{{ route('berita.show', $item) }}" target="_blank" class="ppid-btn ppid-btn-sm ppid-btn-soft">Lihat</a>
                                    @endif
                                    <a href="{{ route('admin.berita.edit', $item) }}" class="ppid-btn ppid-btn-sm ppid-btn-edit">Edit</a>
                                    <form method="POST" action="{{ route('admin.berita.destroy', $item) }}" onsubmit="return confirm('Hapus berita ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ppid-btn ppid-btn-sm ppid-btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="ppid-empty">Belum ada berita.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $items->links() }}</div>
    </section>
</div>

@endsection