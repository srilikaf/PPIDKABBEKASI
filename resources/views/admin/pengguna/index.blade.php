@extends('layouts.admin')

@section('title', 'Pengguna')

@section('page-title', 'Pengguna')

@section('content')

<div class="ppid-page">

    <div class="ppid-header">
        <div>
            <h1 class="ppid-page-title">Pengguna</h1>
            <p class="ppid-page-desc">Akun yang dapat masuk ke panel admin.</p>
        </div>

        <a href="{{ route('admin.pengguna.create') }}" class="ppid-btn ppid-btn-primary">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Tambah Pengguna
        </a>
    </div>

    @include('admin.partials.flash')

    <section class="ppid-card">
        <form method="GET" class="ppid-filter">
            <div class="ppid-search-wrap">
                <svg fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email..." class="ppid-input">
            </div>

            <select name="peran" class="ppid-select">
                <option value="">Semua peran</option>
                <option value="admin" @selected(request('peran') === 'admin')>Administrator</option>
                <option value="biasa" @selected(request('peran') === 'biasa')>Pengguna biasa</option>
            </select>

            <button type="submit" class="ppid-btn ppid-btn-soft">Filter</button>
            @if (request()->hasAny(['q', 'peran']))
                <a href="{{ route('admin.pengguna.index') }}" class="ppid-btn ppid-btn-outline">Reset</a>
            @endif
        </form>

        <div class="ppid-table-wrap">
            <table class="ppid-table">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Peran</th>
                        <th>Dibuat</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $u)
                        <tr>
                            <td>
                                <div class="ppid-title-cell">
                                    <span class="flex shrink-0 items-center justify-center rounded-full bg-blue-600 font-semibold text-white" style="height:2.25rem;width:2.25rem;font-size:0.85rem">{{ strtoupper(mb_substr($u->name, 0, 1)) }}</span>
                                    <div>
                                        <p class="ppid-cell-title">
                                            {{ $u->name }}
                                            @if ($u->id === auth()->id())
                                                <span class="ppid-cell-sub">(Anda)</span>
                                            @endif
                                        </p>
                                        <p class="ppid-cell-sub">{{ $u->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="ppid-badge {{ $u->is_admin ? 'bg-blue-50 text-blue-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $u->is_admin ? 'Administrator' : 'Pengguna biasa' }}
                                </span>
                            </td>
                            <td>{{ $u->created_at?->format('d-m-Y') ?? '-' }}</td>
                            <td>
                                <div class="ppid-actions">
                                    <a href="{{ route('admin.pengguna.edit', $u) }}" class="ppid-btn ppid-btn-sm ppid-btn-edit">Edit</a>
                                    @if ($u->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.pengguna.destroy', $u) }}" onsubmit="return confirm('Hapus pengguna ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="ppid-btn ppid-btn-sm ppid-btn-danger">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="ppid-empty">Belum ada pengguna.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $users->links() }}</div>
    </section>
</div>

@endsection