@php
    $n           = $news ?? null;
    $publishedAt = old('published_at', $n?->published_at?->format('Y-m-d\TH:i'));
@endphp

<div class="ppid-form-grid">

    <div class="ppid-form-main">
        <section class="ppid-card ppid-fields">
            <div>
                <label for="title" class="ppid-label">Judul Berita <span class="text-red-500">*</span></label>
                <input id="title" type="text" name="title" value="{{ old('title', $n?->title) }}" required
                       placeholder="Judul berita" class="ppid-input">
                @error('title') <p class="ppid-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="excerpt" class="ppid-label">Ringkasan</label>
                <textarea id="excerpt" name="excerpt" rows="3" placeholder="Ringkasan singkat (maks. 500 karakter). Kosongkan untuk diambil otomatis dari isi."
                          class="ppid-input">{{ old('excerpt', $n?->excerpt) }}</textarea>
                @error('excerpt') <p class="ppid-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="content" class="ppid-label">Isi Berita <span class="text-red-500">*</span></label>
                <input id="content" type="hidden" name="content" value="{{ old('content', $n?->content) }}">
                <trix-editor input="content" class="ppid-input trix-content" style="min-height: 16rem; background: #fff"></trix-editor>
                @error('content') <p class="ppid-error">{{ $message }}</p> @enderror
            </div>
        </section>
    </div>

    <div class="ppid-form-side">

        <section class="ppid-card ppid-fields">
            <div>
                <label class="ppid-label">Gambar Utama</label>

                @if ($n?->thumbnail_url)
                    <img src="{{ $n->thumbnail_url }}" alt="" class="mt-2 w-full rounded-lg object-cover" style="aspect-ratio: 5/3">
                    <label class="ppid-check-row mt-2">
                        <input type="checkbox" name="remove_thumbnail" value="1" class="ppid-check">
                        Hapus gambar
                    </label>
                @endif

                <input type="file" name="thumbnail" accept="image/*" class="ppid-file mt-2">
                <p class="ppid-hint">JPG, PNG, atau WebP. Maks. 2 MB. Rasio 5:3 (mis. 1000×600 px) paling pas.</p>
                @error('thumbnail') <p class="ppid-error">{{ $message }}</p> @enderror
            </div>
        </section>

        <section class="ppid-card ppid-fields">
            <div>
                <label for="status" class="ppid-label">Status <span class="text-red-500">*</span></label>
                <select id="status" name="status" required class="ppid-select">
                    @foreach ($statuses as $value => $text)
                        <option value="{{ $value }}" @selected(old('status', $n?->status ?? 'draft') === $value)>{{ $text }}</option>
                    @endforeach
                </select>
                @error('status') <p class="ppid-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="published_at" class="ppid-label">Tanggal Terbit</label>
                <input id="published_at" type="datetime-local" name="published_at" value="{{ $publishedAt }}" class="ppid-input">
                <p class="ppid-hint">Kosongkan untuk memakai waktu saat ini saat status Terbit.</p>
                @error('published_at') <p class="ppid-error">{{ $message }}</p> @enderror
            </div>
        </section>

        <div class="ppid-form-actions">
            <button type="submit" class="ppid-btn ppid-btn-primary">Simpan</button>
            <a href="{{ route('admin.berita.index') }}" class="ppid-btn ppid-btn-outline">Batal</a>
        </div>
    </div>
</div>

@push('scripts')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/trix/1.3.1/trix.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/trix/1.3.1/trix.min.js"></script>
    <script>
        // Nonaktifkan unggah gambar langsung di editor (gambar utama diunggah lewat kolom di samping).
        document.addEventListener('trix-file-accept', e => e.preventDefault());
    </script>
@endpush