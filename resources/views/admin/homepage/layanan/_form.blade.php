<div class="ppid-form-grid">

    <div class="ppid-form-main">
        <section class="ppid-card ppid-fields">
            <div>
                <label for="title" class="ppid-label">Judul <span class="text-red-500">*</span></label>
                <input id="title" type="text" name="title" value="{{ old('title', $item?->title) }}" required class="ppid-input">
                @error('title') <p class="ppid-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="url" class="ppid-label">Tautan</label>
                <input id="url" type="text" name="url" value="{{ old('url', $item?->url) }}" placeholder="/informasi-publik/berkala" class="ppid-input">
                <p class="ppid-hint">Halaman sendiri diawali "/" (mis. /berita), situs lain diawali https://. Kosongkan jika tidak ada.</p>
                @error('url') <p class="ppid-error">{{ $message }}</p> @enderror
            </div>
        </section>
    </div>

    <div class="ppid-form-side">
        <section class="ppid-card ppid-fields">
            <div>
                <label class="ppid-label">Gambar</label>

                @if ($item)
                    <img src="{{ $item->image_url }}" alt="" style="width: 7rem; height: 7rem; object-fit: cover; border-radius: 9999px; margin-top: 0.5rem">
                    @if ($item->image)
                        <label class="ppid-check-row mt-2">
                            <input type="checkbox" name="remove_image" value="1" class="ppid-check">
                            Hapus gambar (kembali ke gambar bawaan)
                        </label>
                    @endif
                @endif

                <input type="file" name="image" accept="image/*" class="ppid-file mt-2">
                <p class="ppid-hint">JPG, PNG, atau WebP. Maks. 2 MB. Gambar persegi (min. 300×300 px) paling pas karena ditampilkan bulat.</p>
                @error('image') <p class="ppid-error">{{ $message }}</p> @enderror
            </div>
        </section>

        <section class="ppid-card ppid-fields">
            <div>
                <label for="sort_order" class="ppid-label">Urutan</label>
                <input id="sort_order" type="number" name="sort_order" min="0" max="999" value="{{ old('sort_order', $item?->sort_order ?? 0) }}" class="ppid-input">
                <p class="ppid-hint">Angka kecil tampil lebih dulu.</p>
                @error('sort_order') <p class="ppid-error">{{ $message }}</p> @enderror
            </div>

            <label for="is_active" class="ppid-check-row">
                <input type="hidden" name="is_active" value="0">
                <input id="is_active" type="checkbox" name="is_active" value="1" @checked(old('is_active', $item?->is_active ?? true)) class="ppid-check">
                Tampilkan di beranda
            </label>
        </section>

        <div class="ppid-form-actions">
            <button type="submit" class="ppid-btn ppid-btn-primary">Simpan</button>
            <a href="{{ route($routeBase . '.index') }}" class="ppid-btn ppid-btn-outline">Batal</a>
        </div>
    </div>
</div>