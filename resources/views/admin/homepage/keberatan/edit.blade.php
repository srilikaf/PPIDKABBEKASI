@extends('layouts.admin')

@section('title', $heading)

@section('page-title', $heading)

@section('content')

<div class="ppid-page">
    <div class="ppid-header">
        <div>
            <h1 class="ppid-page-title">{{ $heading }}</h1>
            <p class="ppid-page-desc">Bagian ajakan mengajukan keberatan di beranda: judul, keterangan, dan tombolnya.</p>
        </div>
        <a href="{{ route('home') }}#keberatan" target="_blank" class="ppid-btn ppid-btn-soft">Lihat di beranda</a>
    </div>

    @include('admin.partials.flash')

    <form method="POST" action="{{ route($routeBase . '.update') }}">
        @csrf
        @method('PUT')

        <div class="ppid-form-grid">
            <div class="ppid-form-main">
                <section class="ppid-card ppid-fields">
                    <div>
                        <label for="title" class="ppid-label">Judul <span class="text-red-500">*</span></label>
                        <input id="title" type="text" name="title" value="{{ old('title', $section->title) }}" required class="ppid-input">
                        @error('title') <p class="ppid-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="body" class="ppid-label">Keterangan</label>
                        <textarea id="body" name="body" rows="3" class="ppid-input">{{ old('body', strip_tags($section->body ?? '')) }}</textarea>
                        @error('body') <p class="ppid-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid sm:grid-cols-2" style="gap: 1rem">
                        <div>
                            <label for="button_text" class="ppid-label">Teks Tombol</label>
                            <input id="button_text" type="text" name="button_text" value="{{ old('button_text', $section->button_text) }}" class="ppid-input">
                            @error('button_text') <p class="ppid-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="button_url" class="ppid-label">Tautan Tombol</label>
                            <input id="button_url" type="text" name="button_url" value="{{ old('button_url', $section->button_url) }}" placeholder="/pengajuan-keberatan" class="ppid-input">
                            <p class="ppid-hint">Halaman sendiri diawali "/", situs lain diawali https://.</p>
                            @error('button_url') <p class="ppid-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <p class="ppid-hint">Kosongkan teks tombol jika tombol tidak ingin ditampilkan.</p>
                </section>
            </div>

            <div class="ppid-form-side">
                <div class="ppid-form-actions">
                    <button type="submit" class="ppid-btn ppid-btn-primary">Simpan</button>
                </div>
            </div>
        </div>
    </form>
</div>

@endsection