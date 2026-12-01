@extends('layouts.admin')

@section('title', 'Pengaturan')

@section('page-title', 'Pengaturan')

@section('content')

@php
    $field = fn ($k) => old($k, $s[$k] ?? '');
@endphp

<div class="ppid-page">
    <div class="ppid-header">
        <div>
            <h1 class="ppid-page-title">Pengaturan Situs</h1>
            <p class="ppid-page-desc">Kontak, jam layanan, dan sosial media yang tampil di website.</p>
        </div>
    </div>

    @include('admin.partials.flash')

    <form method="POST" action="{{ route('admin.pengaturan.update') }}">
        @csrf
        @method('PUT')

        <div class="ppid-form-grid">
            <div class="ppid-form-main">

                <section class="ppid-card ppid-fields">
                    <div>
                        <h2 class="ppid-card-title">Kontak</h2>
                        <p class="ppid-card-desc">Tampil di halaman Kontak dan footer.</p>
                    </div>

                    <div>
                        <label for="alamat" class="ppid-label">Alamat <span class="text-red-500">*</span></label>
                        <textarea id="alamat" name="alamat" rows="3" required class="ppid-input">{{ $field('alamat') }}</textarea>
                        @error('alamat') <p class="ppid-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid sm:grid-cols-2" style="gap: 1rem">
                        <div>
                            <label for="email" class="ppid-label">Email <span class="text-red-500">*</span></label>
                            <input id="email" type="email" name="email" value="{{ $field('email') }}" required class="ppid-input">
                            @error('email') <p class="ppid-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="telp" class="ppid-label">Telepon</label>
                            <input id="telp" type="text" name="telp" value="{{ $field('telp') }}" placeholder="(021) 8900xxx" class="ppid-input">
                            @error('telp') <p class="ppid-error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="whatsapp" class="ppid-label">Nomor WhatsApp</label>
                        <input id="whatsapp" type="text" name="whatsapp" value="{{ $field('whatsapp') }}" placeholder="628123456789" class="ppid-input">
                        <p class="ppid-hint">Diawali 62, tanpa + atau spasi. Kosongkan untuk menyembunyikan tombol WhatsApp.</p>
                        @error('whatsapp') <p class="ppid-error">{{ $message }}</p> @enderror
                    </div>
                </section>

                <section class="ppid-card ppid-fields">
                    <div>
                        <h2 class="ppid-card-title">Jam Layanan</h2>
                    </div>

                    <div>
                        <label for="jam_singkat" class="ppid-label">Ringkasan (bilah atas dan footer)</label>
                        <input id="jam_singkat" type="text" name="jam_singkat" value="{{ $field('jam_singkat') }}" class="ppid-input">
                        @error('jam_singkat') <p class="ppid-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="jam_layanan" class="ppid-label">Rincian (halaman Kontak)</label>
                        <textarea id="jam_layanan" name="jam_layanan" rows="4" class="ppid-input" style="font-family: ui-monospace, monospace">{{ $field('jam_layanan') }}</textarea>
                        <p class="ppid-hint">Satu baris satu jadwal, dengan format <strong>Hari | Jam</strong>. Contoh: Senin - Kamis | 08.00 - 16.00 WIB</p>
                        @error('jam_layanan') <p class="ppid-error">{{ $message }}</p> @enderror
                    </div>
                </section>

                <section class="ppid-card ppid-fields">
                    <div>
                        <h2 class="ppid-card-title">Sosial Media</h2>
                        <p class="ppid-card-desc">Isi alamat lengkap akun (https://...). Yang dikosongkan tidak ditampilkan.</p>
                    </div>

                    @foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'x' => 'X', 'youtube' => 'YouTube'] as $k => $label)
                        <div>
                            <label for="{{ $k }}" class="ppid-label">{{ $label }}</label>
                            <input id="{{ $k }}" type="url" name="{{ $k }}" value="{{ $field($k) }}" placeholder="https://" class="ppid-input">
                            @error($k) <p class="ppid-error">{{ $message }}</p> @enderror
                        </div>
                    @endforeach
                </section>

                <section class="ppid-card ppid-fields">
                    <div>
                        <h2 class="ppid-card-title">Footer</h2>
                    </div>

                    <div>
                        <label for="footer_teks" class="ppid-label">Keterangan di footer</label>
                        <textarea id="footer_teks" name="footer_teks" rows="2" class="ppid-input">{{ $field('footer_teks') }}</textarea>
                        @error('footer_teks') <p class="ppid-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="hak_cipta" class="ppid-label">Nama pemilik hak cipta</label>
                        <input id="hak_cipta" type="text" name="hak_cipta" value="{{ $field('hak_cipta') }}" class="ppid-input">
                        <p class="ppid-hint">Tampil sebagai "© tahun [nama]".</p>
                        @error('hak_cipta') <p class="ppid-error">{{ $message }}</p> @enderror
                    </div>
                </section>
            </div>

            <div class="ppid-form-side">
                <div class="ppid-form-actions">
                    <button type="submit" class="ppid-btn ppid-btn-primary">Simpan Pengaturan</button>
                </div>
            </div>
        </div>
    </form>
</div>

@endsection