@extends('layouts.public')

@section('title', 'Cek Status Permohonan - PPID Kabupaten Bekasi')

@section('content')

@include('partials.page-hero', ['title' => 'Cek Status Permohonan'])

@php
    $in = 'mt-1.5 block w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20';
@endphp

<div class="mx-auto max-w-xl px-4 py-12 sm:px-6">

    <form method="GET" action="{{ route('permohonan.cek') }}" style="display:flex;flex-direction:column;gap:1.25rem">
        <div>
            <label for="ticket" class="text-sm font-semibold text-slate-700">Nomor Registrasi</label>
            <input id="ticket" name="ticket" value="{{ request('ticket') }}" placeholder="PI-20261105-XXXXX" required class="{{ $in }}">
        </div>
        <div>
            <label for="email" class="text-sm font-semibold text-slate-700">Email Pemohon</label>
            <input id="email" type="email" name="email" value="{{ request('email') }}" required class="{{ $in }}">
        </div>
        <button type="submit" class="inline-flex items-center rounded-md bg-brand text-sm font-semibold text-white hover:bg-brand-dark" style="height:2.75rem;padding:0 2rem;align-self:flex-start">Cek Status</button>
    </form>

    @if ($dicari && ! $hasil && request()->filled('ticket') && request()->filled('email'))
        <div class="mt-8 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            Permohonan tidak ditemukan. Pastikan nomor registrasi dan email sesuai.
        </div>
    @endif

    @if ($hasil)
        <div class="mt-8 overflow-hidden rounded-md border border-slate-200">
            <div class="flex items-center justify-between gap-3 bg-slate-50 px-5 py-3">
                <p class="font-semibold text-slate-900">{{ $hasil->tracking_code }}</p>
                <span class="rounded bg-brand/10 px-2.5 py-1 text-xs font-semibold text-brand-dark">{{ $hasil->status_label }}</span>
            </div>
            <dl class="divide-y divide-slate-100 text-sm">
                <div class="px-5 py-3"><dt class="text-xs text-slate-400">Diajukan</dt><dd class="text-slate-700">{{ $hasil->submitted_at ?? $hasil->created_at->translatedFormat('d F Y, H:i') }} WIB</dd></div>
                <div class="px-5 py-3"><dt class="text-xs text-slate-400">Informasi yang dimohon</dt><dd class="whitespace-pre-line text-slate-700">{{ $hasil->information_requested }}</dd></div>
                @if ($hasil->admin_notes)
                    <div class="px-5 py-3"><dt class="text-xs text-slate-400">Tanggapan petugas</dt><dd class="whitespace-pre-line text-slate-700">{{ $hasil->admin_notes }}</dd></div>
                @endif
                @if ($hasil->response_file_url)
                    <div class="px-5 py-3"><dt class="text-xs text-slate-400">Berkas jawaban</dt><dd><a href="{{ $hasil->response_file_url }}" target="_blank" class="text-sm font-medium text-brand hover:underline">Unduh berkas</a></dd></div>
                @endif
            </dl>
        </div>
    @endif
</div>

@endsection