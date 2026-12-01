@extends('layouts.public')

@section('title', 'Kontak Kami - PPID Kabupaten Bekasi')

@section('content')

@include('partials.page-hero', ['title' => 'Kontak Kami'])

<div class="mx-auto grid max-w-6xl px-4 py-14 sm:px-6 lg:grid-cols-2 lg:px-8" style="column-gap: 4rem; row-gap: 3rem">

    <!-- Kontak Kami -->
    <section class="min-w-0">
        <h2 class="text-2xl font-bold text-brand-dark">Kontak Kami</h2>

        <p class="mt-5 font-semibold text-slate-800">Alamat :</p>
        <p class="mt-1 leading-relaxed text-slate-600">{{ $kontak['alamat'] }}</p>

        <div class="mt-5 overflow-x-auto border border-slate-200">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-100 text-center text-slate-800">
                    <tr>
                        <th class="border-b border-r border-slate-200 px-4 py-3 font-bold">Telp</th>
                        <th class="border-b border-r border-slate-200 px-4 py-3 font-bold">Email</th>
                        <th class="border-b border-slate-200 px-4 py-3 font-bold">Sosial Media</th>
                    </tr>
                </thead>
                <tbody class="text-center text-slate-600">
                    <tr>
                        <td class="border-r border-slate-200 px-4 py-5">{{ $kontak['telp'] ?: '-' }}</td>
                        <td class="border-r border-slate-200 px-4 py-5 break-all">
                            <a href="mailto:{{ $kontak['email'] }}" class="hover:text-brand hover:underline">{{ $kontak['email'] }}</a>
                        </td>
                        <td class="px-4 py-5">
                            @php
                                $icons = [
                                    'Facebook'  => 'M22 12a10 10 0 10-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.78-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.44 2.89h-2.34v6.99A10 10 0 0022 12z',
                                    'Instagram' => 'M7.8 2h8.4A5.8 5.8 0 0122 7.8v8.4a5.8 5.8 0 01-5.8 5.8H7.8A5.8 5.8 0 012 16.2V7.8A5.8 5.8 0 017.8 2zm-.2 2A3.6 3.6 0 004 7.6v8.8A3.6 3.6 0 007.6 20h8.8a3.6 3.6 0 003.6-3.6V7.6A3.6 3.6 0 0016.4 4H7.6zm9.65 1.5a1.25 1.25 0 110 2.5 1.25 1.25 0 010-2.5zM12 7a5 5 0 110 10 5 5 0 010-10zm0 2a3 3 0 100 6 3 3 0 000-6z',
                                    'X'         => 'M18.24 2.25h3.31l-7.23 8.26 8.5 11.24h-6.66l-5.21-6.82-5.97 6.82H1.67l7.73-8.84L1.25 2.25h6.83l4.71 6.23 5.45-6.23zm-1.16 17.52h1.83L7.08 4.13H5.12l11.96 15.64z',
                                    'YouTube'   => 'M21.58 7.19a2.5 2.5 0 00-1.76-1.77C18.25 5 12 5 12 5s-6.25 0-7.82.42A2.5 2.5 0 002.42 7.19C2 8.76 2 12 2 12s0 3.24.42 4.81a2.5 2.5 0 001.76 1.77C5.75 19 12 19 12 19s6.25 0 7.82-.42a2.5 2.5 0 001.76-1.77C22 15.24 22 12 22 12s0-3.24-.42-4.81zM10 15V9l5.2 3L10 15z',
                                ];
                                $adaSosmed = collect($kontak['sosmed'])->filter()->isNotEmpty();
                            @endphp

                            @if ($adaSosmed)
                                <div class="flex justify-center" style="gap: 0.5rem">
                                    @foreach ($kontak['sosmed'] as $nama => $url)
                                        @if ($url)
                                            <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $nama }}"
                                               class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-800 text-slate-800 transition hover:border-brand hover:text-brand">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="{{ $icons[$nama] }}"/></svg>
                                            </a>
                                        @endif
                                    @endforeach
                                </div>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Waktu Layanan -->
    <section class="min-w-0">
        <h2 class="text-2xl font-bold text-brand-dark">Waktu Layanan</h2>

        <div class="mt-5 overflow-x-auto border border-slate-200">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-center text-slate-800">
                    <tr>
                        <th class="border-b border-r border-slate-200 px-4 py-3 font-bold">Hari</th>
                        <th class="border-b border-r border-slate-200 px-2 py-3" style="width: 2.5rem"></th>
                        <th class="border-b border-slate-200 px-4 py-3 font-bold">Jam</th>
                    </tr>
                </thead>
                <tbody class="text-slate-600">
                    @foreach ($kontak['waktu'] as [$hari, $jam])
                        <tr class="border-b border-slate-200 last:border-0">
                            <td class="border-r border-slate-200 px-4 py-3">{{ $hari }}</td>
                            <td class="border-r border-slate-200 px-2 py-3 text-center">:</td>
                            <td class="px-4 py-3">{{ $jam }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>

@endsection