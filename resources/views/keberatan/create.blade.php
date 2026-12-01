@extends('layouts.public')

@section('title', 'Pengajuan Keberatan - PPID Kabupaten Bekasi')

@section('content')

@include('partials.page-hero', ['title' => 'Pengajuan Keberatan Informasi Publik'])

@php
    $in  = 'mt-1.5 block w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20';
    $lb  = 'text-sm font-semibold text-slate-700';
@endphp

<div class="mx-auto max-w-3xl px-4 py-12 sm:px-6">

    <p class="text-slate-600">Ajukan keberatan apabila permohonan informasi Anda ditolak, tidak ditanggapi, atau tidak dipenuhi sesuai ketentuan. Setelah terkirim, Anda akan mendapat nomor registrasi untuk memantau status keberatan.</p>

    @if ($errors->any())
        <div class="mt-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <p class="font-semibold">Periksa kembali isian Anda:</p>
            <ul class="mt-1 list-disc pl-5">
                @foreach ($errors->all() as $m) <li>{{ $m }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('keberatan.store') }}" class="mt-8" style="display:flex;flex-direction:column;gap:2.5rem">
        @csrf

        {{-- jebakan spam: harus tetap kosong --}}
        <div style="position:absolute;left:-9999px" aria-hidden="true">
            <input type="text" name="website" tabindex="-1" autocomplete="off">
        </div>

        <!-- Data pemohon -->
        <section>
            <h2 class="border-b border-slate-200 pb-2 text-lg font-bold text-brand-dark">Data Pemohon</h2>

            <div class="mt-5 grid sm:grid-cols-2" style="gap:1.25rem">

                <div class="sm:col-span-2">
                    <label for="applicant_name" class="{{ $lb }}">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input id="applicant_name" name="applicant_name" value="{{ old('applicant_name') }}" required class="{{ $in }}">
                </div>

                <div>
                    <label for="phone" class="{{ $lb }}">Nomor Telepon / WhatsApp <span class="text-red-500">*</span></label>
                    <input id="phone" name="phone" value="{{ old('phone') }}" required class="{{ $in }}">
                </div>

                <div>
                    <label for="email" class="{{ $lb }}">Email <span class="text-red-500">*</span></label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required class="{{ $in }}">
                </div>

                <div class="sm:col-span-2">
                    <label for="address" class="{{ $lb }}">Alamat <span class="text-red-500">*</span></label>
                    <textarea id="address" name="address" rows="3" required class="{{ $in }}">{{ old('address') }}</textarea>
                </div>
            </div>
        </section>

        <!-- Keberatan -->
        <section>
            <h2 class="border-b border-slate-200 pb-2 text-lg font-bold text-brand-dark">Data Keberatan</h2>

            <div class="mt-5 grid sm:grid-cols-2" style="gap:1.25rem">
                <div class="sm:col-span-2">
                    <label for="request_code" class="{{ $lb }}">Nomor Registrasi Permohonan</label>
                    <input id="request_code" name="request_code" value="{{ old('request_code', request('permohonan')) }}" placeholder="PI-20261111-XXXXX (jika ada)" class="{{ $in }}">
                    <p class="mt-1.5 text-xs text-slate-400">Isi bila keberatan terkait permohonan yang sudah Anda ajukan lewat website ini.</p>
                </div>

                <div class="sm:col-span-2">
                    <label for="reason" class="{{ $lb }}">Alasan Pengajuan Keberatan <span class="text-red-500">*</span></label>
                    <select id="reason" name="reason" required class="{{ $in }}">
                        <option value="">-- Pilih alasan --</option>
                        @foreach (\App\Models\InformationObjection::REASONS as $v => $l)
                            <option value="{{ $v }}" @selected(old('reason') === $v)>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="details" class="{{ $lb }}">Uraian Keberatan <span class="text-red-500">*</span></label>
                    <textarea id="details" name="details" rows="5" required class="{{ $in }}">{{ old('details') }}</textarea>
                </div>
            </div>
        </section>

        <label class="flex cursor-pointer items-start text-sm text-slate-600" style="gap:0.75rem;margin-top:0.5rem">
            <input type="checkbox" name="agree" value="1" @checked(old('agree')) class="mt-0.5 h-4 w-4 rounded border-slate-300 text-brand focus:ring-brand">
            <span>Saya menyatakan bahwa data yang saya isi benar dan keberatan ini diajukan sesuai ketentuan peraturan perundang-undangan.</span>
        </label>

        <div class="flex flex-wrap items-center" style="gap:1.25rem">
            <button type="submit" class="inline-flex items-center rounded-md bg-brand text-sm font-semibold text-white transition hover:bg-brand-dark" style="height:2.75rem;padding:0 2rem">Kirim Keberatan</button>
            <a href="{{ route('keberatan.cek') }}" class="text-sm font-medium text-brand hover:underline">Sudah mengajukan? Cek status</a>
        </div>
    </form>
</div>

@endsection