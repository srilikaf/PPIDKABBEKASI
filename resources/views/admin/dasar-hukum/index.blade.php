@extends('layouts.admin')

@section('title', 'Dasar Hukum')

@section('page-title', 'Dasar Hukum')

@section('content')

<div class="ppid-page">

    <div class="ppid-header">
        <div>
            <h1 class="ppid-page-title">Dasar Hukum</h1>
            <p class="ppid-page-desc">Kelola daftar peraturan yang tampil di halaman Dasar Hukum. Peraturan dikelompokkan, tiap peraturan bisa diberi tombol unduh.</p>
        </div>
        <button type="button" class="ppid-btn ppid-btn-primary" onclick="toggleBox('form-grup-baru')">+ Tambah Kelompok</button>
    </div>

    @include('admin.partials.flash')

    {{-- Tambah kelompok --}}
    <section id="form-grup-baru" class="ppid-card" hidden style="margin-bottom: 1.5rem">
        <form method="POST" action="{{ route('admin.dasar-hukum.grup.store') }}" style="display: grid; gap: 1rem; grid-template-columns: 1fr 8rem; align-items: end">
            @csrf
            <div>
                <label class="ppid-label" for="grup-baru-nama">Nama kelompok <span class="text-red-500">*</span></label>
                <input id="grup-baru-nama" type="text" name="name" required class="ppid-input" placeholder="mis. Peraturan Daerah">
            </div>
            <div>
                <label class="ppid-label" for="grup-baru-urutan">Urutan</label>
                <input id="grup-baru-urutan" type="number" min="0" name="position" class="ppid-input" placeholder="Otomatis">
            </div>
            <div style="grid-column: 1 / -1; display: flex; gap: .5rem">
                <button type="submit" class="ppid-btn ppid-btn-primary">Simpan kelompok</button>
                <button type="button" class="ppid-btn ppid-btn-outline" onclick="toggleBox('form-grup-baru')">Batal</button>
            </div>
        </form>
    </section>

    @forelse ($groups as $group)
        <section id="grup-{{ $group->id }}" class="ppid-card" style="margin-bottom: 1.5rem; scroll-margin-top: 6rem">

            {{-- Judul kelompok --}}
            <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem">
                <div>
                    <h2 class="ppid-card-title">{{ $group->name }}</h2>
                    <p class="ppid-card-desc">{{ $group->documents->count() }} dokumen &middot; urutan {{ $group->position }}</p>
                </div>
                <div class="ppid-actions">
                    <button type="button" class="ppid-btn ppid-btn-sm ppid-btn-edit" onclick="toggleBox('edit-grup-{{ $group->id }}')">Ubah</button>
                    <form method="POST" action="{{ route('admin.dasar-hukum.grup.destroy', $group) }}"
                          onsubmit="return confirm('Hapus kelompok ini beserta {{ $group->documents->count() }} dokumen di dalamnya?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="ppid-btn ppid-btn-sm ppid-btn-danger">Hapus</button>
                    </form>
                </div>
            </div>

            <form id="edit-grup-{{ $group->id }}" method="POST" action="{{ route('admin.dasar-hukum.grup.update', $group) }}" hidden
                  style="margin-top: 1rem; display: grid; gap: 1rem; grid-template-columns: 1fr 8rem; align-items: end">
                @csrf
                @method('PUT')
                <div>
                    <label class="ppid-label">Nama kelompok</label>
                    <input type="text" name="name" value="{{ $group->name }}" required class="ppid-input">
                </div>
                <div>
                    <label class="ppid-label">Urutan</label>
                    <input type="number" min="0" name="position" value="{{ $group->position }}" class="ppid-input">
                </div>
                <div style="grid-column: 1 / -1; display: flex; gap: .5rem">
                    <button type="submit" class="ppid-btn ppid-btn-primary ppid-btn-sm">Simpan</button>
                    <button type="button" class="ppid-btn ppid-btn-outline ppid-btn-sm" onclick="toggleBox('edit-grup-{{ $group->id }}')">Batal</button>
                </div>
            </form>

            {{-- Daftar dokumen --}}
            <div style="margin-top: 1rem; border-top: 1px solid #f1f5f9">
                @forelse ($group->documents as $doc)
                    <div style="padding: .875rem 0; border-bottom: 1px solid #f1f5f9">
                        <div style="display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 1rem">
                            <div style="min-width: 16rem; flex: 1">
                                <p class="ppid-cell-title" style="white-space: normal">{{ $loop->iteration }}. {{ $doc->title }}</p>
                                <p class="ppid-cell-sub">
                                    @if ($doc->file)
                                        File diunggah &middot; <a href="{{ $doc->download_url }}" target="_blank" class="ppid-link">buka</a>
                                    @elseif ($doc->url)
                                        Tautan &middot; <a href="{{ $doc->url }}" target="_blank" rel="noopener" class="ppid-link">buka</a>
                                    @else
                                        Tanpa tombol unduh
                                    @endif
                                    &middot; urutan {{ $doc->position }}
                                </p>
                            </div>
                            <div class="ppid-actions">
                                <button type="button" class="ppid-btn ppid-btn-sm ppid-btn-edit" onclick="toggleBox('edit-dok-{{ $doc->id }}')">Edit</button>
                                <form method="POST" action="{{ route('admin.dasar-hukum.dokumen.destroy', $doc) }}"
                                      onsubmit="return confirm('Hapus dokumen ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="ppid-btn ppid-btn-sm ppid-btn-danger">Hapus</button>
                                </form>
                            </div>
                        </div>

                        <form id="edit-dok-{{ $doc->id }}" method="POST" action="{{ route('admin.dasar-hukum.dokumen.update', $doc) }}"
                              enctype="multipart/form-data" hidden style="margin-top: 1rem; display: grid; gap: 1rem">
                            @csrf
                            @method('PUT')
                            @include('admin.dasar-hukum._document-fields', ['doc' => $doc])
                            <div style="display: flex; gap: .5rem">
                                <button type="submit" class="ppid-btn ppid-btn-primary ppid-btn-sm">Simpan</button>
                                <button type="button" class="ppid-btn ppid-btn-outline ppid-btn-sm" onclick="toggleBox('edit-dok-{{ $doc->id }}')">Batal</button>
                            </div>
                        </form>
                    </div>
                @empty
                    <p class="ppid-empty" style="padding: 1rem 0">Belum ada dokumen di kelompok ini.</p>
                @endforelse
            </div>

            {{-- Tambah dokumen --}}
            <div style="margin-top: 1rem">
                <button type="button" class="ppid-btn ppid-btn-sm ppid-btn-soft" onclick="toggleBox('tambah-dok-{{ $group->id }}')">+ Tambah dokumen</button>

                <form id="tambah-dok-{{ $group->id }}" method="POST" action="{{ route('admin.dasar-hukum.dokumen.store', $group) }}"
                      enctype="multipart/form-data" hidden style="margin-top: 1rem; display: grid; gap: 1rem">
                    @csrf
                    @include('admin.dasar-hukum._document-fields', ['doc' => null])
                    <div style="display: flex; gap: .5rem">
                        <button type="submit" class="ppid-btn ppid-btn-primary ppid-btn-sm">Simpan dokumen</button>
                        <button type="button" class="ppid-btn ppid-btn-outline ppid-btn-sm" onclick="toggleBox('tambah-dok-{{ $group->id }}')">Batal</button>
                    </div>
                </form>
            </div>
        </section>
    @empty
        <section class="ppid-card">
            <p class="ppid-empty">Belum ada kelompok. Klik “Tambah Kelompok”, atau jalankan: php artisan db:seed --class=LegalBasisSeeder</p>
        </section>
    @endforelse
</div>

<script>
    function toggleBox(id) {
        var el = document.getElementById(id);
        if (!el) return;
        // display grid dipakai pada form, jadi atur lewat atribut hidden saja
        el.hidden = !el.hidden;
    }
</script>

@endsection