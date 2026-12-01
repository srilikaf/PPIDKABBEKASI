<div>
    <label class="ppid-label">Judul peraturan <span class="text-red-500">*</span></label>
    <textarea name="title" rows="2" required class="ppid-input" style="height: auto">{{ $doc?->title }}</textarea>
</div>

<div style="display: grid; gap: 1rem; grid-template-columns: 1fr 8rem">
    <div>
        <label class="ppid-label">Tautan unduhan (opsional)</label>
        <input type="url" name="url" value="{{ $doc?->url }}" class="ppid-input" placeholder="https://drive.google.com/file/d/...">
        <p class="ppid-hint">Isi bila dokumen ada di Google Drive atau situs lain.</p>
    </div>
    <div>
        <label class="ppid-label">Urutan</label>
        <input type="number" min="0" name="position" value="{{ $doc?->position }}" class="ppid-input" placeholder="Otomatis">
    </div>
</div>

<div>
    <label class="ppid-label">Atau unggah file (opsional)</label>
    @if ($doc?->file)
        <p class="ppid-hint" style="margin-bottom: .5rem">
            File saat ini: <a href="{{ $doc->download_url }}" target="_blank" class="ppid-link">{{ basename($doc->file) }}</a>
        </p>
        <label class="ppid-check-row" style="margin-bottom: .5rem">
            <input type="checkbox" name="remove_file" value="1" class="ppid-check"> Hapus file ini
        </label>
    @endif
    <input type="file" name="file" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png" class="ppid-file">
    <p class="ppid-hint">PDF, Word, Excel, atau gambar. Maks. 20 MB. Bila file diunggah, tombol Unduh memakai file ini, bukan tautan.</p>
</div>