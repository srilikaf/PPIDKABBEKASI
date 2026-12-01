@php
    $info        = $information ?? null;
    $publishedAt = old('published_at', $info?->published_at?->format('Y-m-d\TH:i'));
@endphp

<div class="ppid-form-grid">

    <!-- Kolom kiri -->
    <div class="ppid-form-main">

        <section class="ppid-card ppid-fields">
            <div>
                <label for="title" class="ppid-label">Judul Informasi <span class="text-red-500">*</span></label>
                <input id="title" type="text" name="title" value="{{ old('title', $info?->title) }}" required
                       placeholder="Contoh: Laporan Layanan Informasi Publik 2025" class="ppid-input">
                @error('title') <p class="ppid-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="summary" class="ppid-label">Ringkasan</label>
                <textarea id="summary" name="summary" rows="3" placeholder="Ringkasan singkat informasi (maks. 1000 karakter)"
                          class="ppid-input">{{ old('summary', $info?->summary) }}</textarea>
                @error('summary') <p class="ppid-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="content" class="ppid-label">Isi Informasi</label>
                <textarea id="content" name="content" rows="10" placeholder="Uraian lengkap informasi"
                          class="ppid-input">{{ old('content', $info?->content) }}</textarea>
                @error('content') <p class="ppid-error">{{ $message }}</p> @enderror
            </div>
        </section>

        <!-- Dokumen -->
        <section class="ppid-card">
            <h3 class="ppid-card-title">Dokumen Lampiran</h3>
            <p class="ppid-card-desc">PDF, Word, Excel, PowerPoint, ZIP/RAR, atau gambar. Maks. 10 MB per file, 10 file sekaligus.</p>

            @if ($info && $info->documents->isNotEmpty())
                <ul class="ppid-doc-list">
                    @foreach ($info->documents as $doc)
                        <li class="ppid-doc-item">
                            <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="ppid-link">
                                📎 {{ $doc->file_name }}
                            </a>
                            <label class="ppid-remove">
                                <input type="checkbox" name="remove_documents[]" value="{{ $doc->id }}" class="ppid-check">
                                Hapus
                            </label>
                        </li>
                    @endforeach
                </ul>
            @endif

            <input type="file" name="documents[]" multiple class="ppid-file">
            @error('documents') <p class="ppid-error">{{ $message }}</p> @enderror
            @error('documents.*') <p class="ppid-error">{{ $message }}</p> @enderror
        </section>
    </div>

    <!-- Kolom kanan -->
    <div class="ppid-form-side">

        <section class="ppid-card ppid-fields">
            <div>
                <label for="category_id" class="ppid-label">Kategori <span class="text-red-500">*</span></label>
                <select id="category_id" name="category_id" required class="ppid-select">
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id', $info?->category_id) == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <p class="ppid-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="document_number" class="ppid-label">Nomor Dokumen</label>
                <input id="document_number" type="text" name="document_number"
                       value="{{ old('document_number', $info?->document_number) }}" class="ppid-input">
                @error('document_number') <p class="ppid-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="year" class="ppid-label">Tahun</label>
                <input id="year" type="number" name="year" min="1990" max="{{ date('Y') + 1 }}"
                       value="{{ old('year', $info?->year) }}" placeholder="{{ date('Y') }}" class="ppid-input">
                @error('year') <p class="ppid-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="exemption_basis" class="ppid-label">Dasar Pengecualian</label>
                <textarea id="exemption_basis" name="exemption_basis" rows="3"
                          placeholder="Isi hanya jika informasi dikecualikan"
                          class="ppid-input">{{ old('exemption_basis', $info?->exemption_basis) }}</textarea>
                @error('exemption_basis') <p class="ppid-error">{{ $message }}</p> @enderror
            </div>
        </section>

        <section class="ppid-card ppid-fields">
            <div>
                <label for="status" class="ppid-label">Status <span class="text-red-500">*</span></label>
                <select id="status" name="status" required class="ppid-select">
                    @foreach ($statuses as $value => $text)
                        <option value="{{ $value }}" @selected(old('status', $info?->status ?? 'draft') === $value)>{{ $text }}</option>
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

            <label for="is_featured" class="ppid-check-row">
                <input type="hidden" name="is_featured" value="0">
                <input id="is_featured" type="checkbox" name="is_featured" value="1"
                       @checked(old('is_featured', $info?->is_featured)) class="ppid-check">
                Tandai sebagai informasi unggulan
            </label>
        </section>

        <div class="ppid-form-actions">
            <button type="submit" class="ppid-btn ppid-btn-primary">Simpan</button>
            <a href="{{ route('admin.informasi.index') }}" class="ppid-btn ppid-btn-outline">Batal</a>
        </div>
    </div>
</div>