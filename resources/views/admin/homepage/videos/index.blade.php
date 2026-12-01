@extends('layouts.admin')

@section('title', 'Video Layanan')

@section('page-title', 'Video Layanan')

@section('content')

<div class="ppid-page">

    <div class="ppid-header">
        <div>
            <h1 class="ppid-page-title">Video Layanan</h1>
            <p class="ppid-page-desc">Video YouTube yang tampil di beranda. Cukup tempel link videonya.</p>
        </div>

        <a href="{{ route('admin.homepage.videos.create') }}" class="ppid-btn ppid-btn-primary">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Tambah Video
        </a>
    </div>

    @include('admin.partials.flash')

    <section class="ppid-card">
        <div class="ppid-table-wrap">
            <table class="ppid-table">
                <thead>
                    <tr>
                        <th>Urutan</th>
                        <th>Video</th>
                        <th>Judul</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>{{ $item->sort_order }}</td>
                            <td>
                                <a href="{{ $item->watch_url }}" target="_blank" rel="noopener" title="Buka di YouTube">
                                    <img src="{{ $item->thumbnail_url }}" alt="" style="width: 7rem; aspect-ratio: 16/9; object-fit: cover; border-radius: 0.5rem">
                                </a>
                            </td>
                            <td>
                                <p class="ppid-cell-title">{{ $item->title }}</p>
                                <p class="ppid-cell-sub">{{ $item->watch_url }}</p>
                            </td>
                            <td>
                                <span class="ppid-badge {{ $item->is_active ? 'ppid-badge-published' : 'ppid-badge-archived' }}">
                                    {{ $item->is_active ? 'Tampil' : 'Disembunyikan' }}
                                </span>
                            </td>
                            <td>
                                <div class="ppid-actions">
                                    <a href="{{ route('admin.homepage.videos.edit', $item) }}" class="ppid-btn ppid-btn-sm ppid-btn-edit">Edit</a>
                                    <form method="POST" action="{{ route('admin.homepage.videos.destroy', $item) }}" onsubmit="return confirm('Hapus video ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ppid-btn ppid-btn-sm ppid-btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="ppid-empty">Belum ada video. Klik "Tambah Video".</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

@endsection