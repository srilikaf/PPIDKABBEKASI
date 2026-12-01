@extends('layouts.admin')

@section('title', 'Edit Halaman')

@section('page-title', 'Edit Halaman')

@section('content')

@php $withImage = $withImage ?? true; @endphp

<div class="ppid-page">
    <div class="ppid-header">
        <div>
            <h1 class="ppid-page-title">Edit Halaman</h1>
            <p class="ppid-page-desc">Perbarui halaman “{{ $page->title }}”.</p>
        </div>
    </div>

    @include('admin.partials.flash')

    <form method="POST" action="{{ route('admin.halaman.update', $page) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="ppid-form-grid">
            <div class="ppid-form-main">
                <section class="ppid-card ppid-fields">
                    <div>
                        <label for="title" class="ppid-label">Judul <span class="text-red-500">*</span></label>
                        <input id="title" type="text" name="title" value="{{ old('title', $page->title) }}" required class="ppid-input">
                        <p class="ppid-hint">{{ $withImage ? 'Nama halaman ini di daftar admin. Judul di website tidak ikut berubah.' : 'Tampil sebagai judul halaman di website.' }}</p>
                        @error('title') <p class="ppid-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="ppid-label">{{ $withImage ? 'Teks (opsional)' : 'Isi halaman' }}</label>
                        <input id="content" type="hidden" name="content" value="{{ old('content', $page->content) }}">
                        <trix-editor input="content" class="ppid-input trix-content" style="min-height: 14rem; background: #fff"></trix-editor>
                        <p class="ppid-hint">
                            @if ($withImage)
                                Tampil di bawah gambar. Berguna agar isi gambar juga bisa dibaca sebagai teks dan dicari mesin pencari.
                            @else
                                Tombol <strong>Judul</strong> (huruf besar “T”) membuat subjudul. Tombol kutipan (tanda petik) membuat kotak hijau. Tombol daftar membuat nomor atau poin, dan tombol geser ke kanan membuat poin di dalam nomor.
                            @endif
                        </p>
                        @error('content') <p class="ppid-error">{{ $message }}</p> @enderror
                    </div>
                </section>
            </div>

            <div class="ppid-form-side">
                @if ($withImage)
                <section class="ppid-card ppid-fields">
                    <div>
                        <label class="ppid-label">Gambar</label>

                        @if ($page->image_url)
                            <img src="{{ $page->image_url }}" alt="" class="mt-2 w-full rounded-lg object-cover">
                            <label class="ppid-check-row mt-2">
                                <input type="checkbox" name="remove_image" value="1" class="ppid-check">
                                Hapus gambar (kembali ke gambar bawaan)
                            </label>
                        @else
                            <p class="ppid-hint">Saat ini memakai gambar bawaan di folder public/images.</p>
                        @endif

                        <input type="file" name="image" accept="image/*" class="ppid-file mt-2">
                        <p class="ppid-hint">JPG, PNG, atau WebP. Maks. 5 MB. Pakai gambar beresolusi tinggi supaya teks di dalamnya terbaca.</p>
                        @error('image') <p class="ppid-error">{{ $message }}</p> @enderror
                    </div>
                </section>
                @endif

                <div class="ppid-form-actions">
                    <button type="submit" class="ppid-btn ppid-btn-primary">Simpan</button>
                    <a href="{{ route('admin.halaman.index') }}" class="ppid-btn ppid-btn-outline">Batal</a>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/trix/1.3.1/trix.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/trix/1.3.1/trix.min.js"></script>
    <script>document.addEventListener('trix-file-accept', e => e.preventDefault());</script>
@endpush

@endsection