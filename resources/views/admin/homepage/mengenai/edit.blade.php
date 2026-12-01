@extends('layouts.admin')

@section('title', $heading)

@section('page-title', $heading)

@section('content')

<div class="ppid-page">
    <div class="ppid-header">
        <div>
            <h1 class="ppid-page-title">{{ $heading }}</h1>
            <p class="ppid-page-desc">Atur gambar, teks, dan tombol pada bagian ini di beranda.</p>
        </div>
        <a href="{{ route('home') }}#mengenai" target="_blank" class="ppid-btn ppid-btn-soft">Lihat di beranda</a>
    </div>

    @include('admin.partials.flash')

    <form method="POST" action="{{ route($routeBase . '.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="ppid-form-grid">
            <div class="ppid-form-main">
                <section class="ppid-card ppid-fields">
                    <div>
                        <label for="eyebrow" class="ppid-label">Teks Kecil (di atas judul)</label>
                        <input id="eyebrow" type="text" name="eyebrow" value="{{ old('eyebrow', $section->eyebrow) }}" class="ppid-input">
                        @error('eyebrow') <p class="ppid-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="title" class="ppid-label">Judul <span class="text-red-500">*</span></label>
                        <input id="title" type="text" name="title" value="{{ old('title', $section->title) }}" required class="ppid-input">
                        @error('title') <p class="ppid-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="ppid-label">Isi Teks</label>
                        <input id="body" type="hidden" name="body" value="{{ old('body', $section->body) }}">
                        <trix-editor input="body" class="ppid-input trix-content" style="min-height: 12rem; background: #fff"></trix-editor>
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
                            <input id="button_url" type="text" name="button_url" value="{{ old('button_url', $section->button_url) }}" placeholder="/profil-ppid" class="ppid-input">
                            @error('button_url') <p class="ppid-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <p class="ppid-hint">Kosongkan teks tombol jika tombol tidak ingin ditampilkan.</p>
                </section>
            </div>

            <div class="ppid-form-side">
                <section class="ppid-card ppid-fields">
                    <div>
                        <label class="ppid-label">Gambar</label>

                        @if ($section->image_url)
                            <img src="{{ $section->image_url }}" alt="" class="mt-2 w-full rounded-lg object-contain" style="max-height: 14rem; background: #f8fafc">
                            @if ($section->image)
                                <label class="ppid-check-row mt-2">
                                    <input type="checkbox" name="remove_image" value="1" class="ppid-check">
                                    Hapus gambar (kembali ke gambar bawaan)
                                </label>
                            @endif
                        @endif

                        <input type="file" name="image" accept="image/*" class="ppid-file mt-2">
                        <p class="ppid-hint">JPG, PNG, atau WebP. Maks. 3 MB.</p>
                        @error('image') <p class="ppid-error">{{ $message }}</p> @enderror
                    </div>
                </section>

                <div class="ppid-form-actions">
                    <button type="submit" class="ppid-btn ppid-btn-primary">Simpan</button>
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