@extends('layouts.admin')

@section('title', 'Keberatan')

@section('page-title', 'Keberatan')

@section('content')

@php
    $badge = [
        'submitted'  => 'bg-amber-50 text-amber-700',
        'processing' => 'bg-blue-50 text-blue-700',
        'completed'  => 'bg-green-50 text-green-700',
        'rejected'   => 'bg-red-50 text-red-700',
    ];
@endphp

<div class="ppid-page">

    <div class="ppid-header">
        <div>
            <h1 class="ppid-page-title">Keberatan Informasi</h1>
            <p class="ppid-page-desc">Pengajuan keberatan atas permohonan informasi publik.</p>
        </div>
    </div>

    @include('admin.partials.flash')

    <section class="ppid-card">
        <form method="GET" class="ppid-filter">
            <div class="ppid-search-wrap">
                <svg fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nomor, nama, email..." class="ppid-input">
            </div>

            <select name="status" class="ppid-select">
                <option value="">Semua status</option>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>

            <button type="submit" class="ppid-btn ppid-btn-soft">Filter</button>
            @if (request()->hasAny(['q', 'status']))
                <a href="{{ route('admin.keberatan.index') }}" class="ppid-btn ppid-btn-outline">Reset</a>
            @endif
        </form>

        <div class="ppid-table-wrap">
            <table class="ppid-table">
                <thead>
                    <tr>
                        <th>No. Registrasi</th>
                        <th>Pengaju</th>
                        <th>Alasan</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td><span class="ppid-cell-title">{{ $item->tracking_code }}</span></td>
                            <td>
                                <p class="ppid-cell-title">{{ $item->applicant_name }}</p>
                                <p class="ppid-cell-sub">{{ $item->email }}</p>
                            </td>
                            <td class="ppid-cell-sub" style="max-width:16rem">{{ $item->reason_label }}</td>
                            <td><span class="ppid-badge {{ $badge[$item->status] ?? 'bg-slate-100 text-slate-600' }}">{{ $item->status_label }}</span></td>
                            <td>{{ $item->created_at->format('d-m-Y H:i') }}</td>
                            <td>
                                <div class="ppid-actions">
                                    <a href="{{ route('admin.keberatan.show', $item) }}" class="ppid-btn ppid-btn-sm ppid-btn-edit">Detail</a>
                                    <form method="POST" action="{{ route('admin.keberatan.destroy', $item) }}" onsubmit="return confirm('Hapus keberatan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ppid-btn ppid-btn-sm ppid-btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="ppid-empty">Belum ada keberatan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $items->links() }}</div>
    </section>
</div>

@endsection