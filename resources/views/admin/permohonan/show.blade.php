@extends('layouts.admin')

@section('title', 'Detail Permohonan')

@section('page-title', 'Detail Permohonan')

@section('content')

@php
    use App\Models\InformationRequest as IR;
    $row = fn ($label, $value) => '<div class="py-3"><dt class="text-xs text-slate-400">'.e($label).'</dt><dd class="mt-0.5 whitespace-pre-line text-sm text-slate-800">'.e($value ?: '-').'</dd></div>';
@endphp

<div class="ppid-page">

    <div class="ppid-header">
        <div>
            <h1 class="ppid-page-title">{{ $p->tracking_code }}</h1>
            <p class="ppid-page-desc">Diajukan {{ ($p->submitted_at ?? $p->created_at)->format('d-m-Y H:i') }} oleh {{ $p->applicant_name }}</p>
        </div>
        <a href="{{ route('admin.permohonan.index') }}" class="ppid-btn ppid-btn-outline">Kembali</a>
    </div>

    @include('admin.partials.flash')

    <div class="ppid-form-grid">
        <div class="ppid-form-main">

            <section class="ppid-card">
                <h2 class="ppid-card-title">Data Pemohon</h2>
                <dl class="mt-3 divide-y divide-slate-100">
                    {!! $row('Nama', $p->applicant_name) !!}
                    {!! $row('Email', $p->email) !!}
                    {!! $row('Telepon', $p->phone) !!}
                    {!! $row('Alamat', $p->address) !!}
                </dl>
            </section>

            <section class="ppid-card">
                <h2 class="ppid-card-title">Informasi yang Dimohon</h2>
                <dl class="mt-3 divide-y divide-slate-100">
                    {!! $row('Rincian informasi', $p->information_requested) !!}
                    {!! $row('Tujuan penggunaan', $p->purpose) !!}
                    {!! $row('Cara mendapatkan informasi', IR::DELIVERY_METHODS[$p->delivery_method] ?? $p->delivery_method) !!}
                </dl>
            </section>
        </div>

        <div class="ppid-form-side">
            <form method="POST" action="{{ route('admin.permohonan.update', $p) }}" enctype="multipart/form-data" class="ppid-card ppid-fields">
                @csrf
                @method('PUT')
                <h2 class="ppid-card-title">Penanganan</h2>

                <div>
                    <label for="status" class="ppid-label">Status</label>
                    <select id="status" name="status" class="ppid-select">
                        @foreach ($statuses as $v => $l)
                            <option value="{{ $v }}" @selected(old('status', $p->status) === $v)>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="admin_notes" class="ppid-label">Tanggapan</label>
                    <textarea id="admin_notes" name="admin_notes" rows="6" class="ppid-input">{{ old('admin_notes', $p->admin_notes) }}</textarea>
                    <p class="ppid-hint">Tanggapan ini dapat dilihat pemohon di halaman cek status.</p>
                </div>

                <div>
                    <label for="response_file" class="ppid-label">Berkas Jawaban</label>
                    @if ($p->response_file_url)
                        <div class="ppid-doc-list">
                            <div class="ppid-doc-item">
                                <a href="{{ $p->response_file_url }}" target="_blank" class="ppid-link">{{ basename($p->response_file) }}</a>
                                <label class="ppid-remove"><input type="checkbox" name="remove_file" value="1" class="ppid-check"> Hapus</label>
                            </div>
                        </div>
                    @endif
                    <input id="response_file" type="file" name="response_file" class="ppid-file">
                    <p class="ppid-hint">PDF, Word, Excel, gambar, atau ZIP. Maksimal 10 MB.</p>
                </div>

                @if ($p->completed_at)
                    <p class="ppid-hint">Diselesaikan {{ $p->completed_at->format('d-m-Y H:i') }}</p>
                @endif

                <div class="ppid-form-actions">
                    <button type="submit" class="ppid-btn ppid-btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection