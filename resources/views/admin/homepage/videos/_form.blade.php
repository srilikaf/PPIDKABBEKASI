<div class="ppid-form-grid">

    <div class="ppid-form-main">
        <section class="ppid-card ppid-fields">
            <div>
                <label for="title" class="ppid-label">Judul Video <span class="text-red-500">*</span></label>
                <input id="title" type="text" name="title" value="{{ old('title', $item?->title) }}" required class="ppid-input">
                @error('title') <p class="ppid-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="youtube_url" class="ppid-label">Link YouTube <span class="text-red-500">*</span></label>
                <input id="youtube_url" type="text" name="youtube_url"
                       value="{{ old('youtube_url', $item?->watch_url) }}" required
                       placeholder="https://www.youtube.com/watch?v=..." class="ppid-input">
                <p class="ppid-hint">Tempel link dari YouTube (youtu.be, watch?v=, atau shorts). ID video diambil otomatis.</p>
                @error('youtube_url') <p class="ppid-error">{{ $message }}</p> @enderror
            </div>

            @if ($item)
                <div>
                    <label class="ppid-label">Pratinjau</label>
                    <img src="{{ $item->thumbnail_url }}" alt="" style="width: 18rem; max-width: 100%; aspect-ratio: 16/9; object-fit: cover; border-radius: 0.5rem; margin-top: 0.5rem">
                </div>
            @endif
        </section>
    </div>

    <div class="ppid-form-side">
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
            <a href="{{ route('admin.homepage.videos.index') }}" class="ppid-btn ppid-btn-outline">Batal</a>
        </div>
    </div>
</div>