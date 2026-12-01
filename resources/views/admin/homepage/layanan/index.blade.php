@extends('layouts.admin')

@section('title', $heading)

@section('page-title', $heading)

@section('content')

<div class="ppid-page">

    <div class="ppid-header">
        <div>
            <h1 class="ppid-page-title">{{ $heading }}</h1>
            <p class="ppid-page-desc">Daftar layanan yang tampil di bagian Layanan Informasi pada beranda. Atur gambar, judul, tautan, dan urutannya.</p>
        </div>

        <a href="{{ route($routeBase . '.create') }}" class="ppid-btn ppid-btn-primary">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Tambah Item
        </a>
    </div>

    @include('admin.partials.flash')

    <section class="ppid-card">
        <div class="ppid-table-wrap">
            <table class="ppid-table">
                <thead>
                    <tr>
                        <th>Urutan</th>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Tautan</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>{{ $item->sort_order }}</td>
                            <td>
                                <img src="{{ $item->image_url }}" alt="" style="width: 3.25rem; height: 3.25rem; object-fit: cover; border-radius: 9999px">
                            </td>
                            <td><p class="ppid-cell-title">{{ $item->title }}</p></td>
                            <td><span class="ppid-cell-sub">{{ $item->url ?: '-' }}</span></td>
                            <td>
                                <span class="ppid-badge {{ $item->is_active ? 'ppid-badge-published' : 'ppid-badge-archived' }}">
                                    {{ $item->is_active ? 'Tampil' : 'Disembunyikan' }}
                                </span>
                            </td>
                            <td>
                                <div class="ppid-actions">
                                    <a href="{{ route($routeBase . '.edit', $item) }}" class="ppid-btn ppid-btn-sm ppid-btn-edit">Edit</a>
                                    <form method="POST" action="{{ route($routeBase . '.destroy', $item) }}" onsubmit="return confirm('Hapus item ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ppid-btn ppid-btn-sm ppid-btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="ppid-empty">Belum ada item. Jalankan: php artisan db:seed --class=HomeItemSeeder</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

@endsection