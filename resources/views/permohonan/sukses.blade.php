@extends('layouts.public')

@section('title', 'Permohonan Terkirim - PPID Kabupaten Bekasi')

@section('content')

@include('partials.page-hero', ['title' => 'Permohonan Terkirim'])

<div class="mx-auto max-w-xl px-4 py-14 text-center sm:px-6">
    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-green-100 text-green-600">
        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
    </span>

    <h2 class="mt-5 text-2xl font-bold text-brand-dark">Permohonan Anda telah diterima</h2>
    <p class="mt-2 text-slate-600">Simpan nomor registrasi berikut untuk memantau status permohonan.</p>

    <div class="mt-6 rounded-md border border-slate-200 bg-slate-50 px-6 py-5">
        <p class="text-xs uppercase tracking-wide text-slate-500">Nomor Registrasi</p>
        <p class="mt-1 select-all text-2xl font-bold tracking-wider text-slate-900">{{ $ticket }}</p>
        <p class="mt-3 text-sm text-slate-500">Gunakan email <strong>{{ $email }}</strong> untuk mengecek status.</p>
    </div>

    <div class="mt-8 flex flex-wrap justify-center gap-3">
        <a href="{{ route('permohonan.cek') }}" class="inline-flex items-center rounded-md bg-brand text-sm font-semibold text-white hover:bg-brand-dark" style="height:2.75rem;padding:0 1.5rem">Cek Status</a>
        <a href="{{ route('home') }}" class="inline-flex items-center rounded-md border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50" style="height:2.75rem;padding:0 1.5rem">Kembali ke Beranda</a>
    </div>
</div>

@endsection