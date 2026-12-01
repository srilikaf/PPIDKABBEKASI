
@extends('layouts.admin')

@section('title', 'Tambah Slider')
@section('page-title', 'Tambah Slider')

@section('content')

<div class="space-y-5">

    {{-- Header --}}
    <div>
        <a href="{{ route('admin.homepage.slides.index') }}"
           class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-blue-600">
            ← Kembali ke Manajemen Slider
        </a>

        <h1 class="mt-3 text-xl font-semibold text-slate-800">
            Tambah Slider
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Tambahkan banner baru untuk ditampilkan pada halaman utama PPID Kabupaten Bekasi.
        </p>
    </div>

    {{-- Form --}}
    <form action="{{ route('admin.homepage.slides.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-5">

        @csrf

        <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-100">

            <h3 class="font-semibold text-slate-800">
                Informasi Slider
            </h3>

            <p class="mt-1 text-sm text-slate-500">
                Lengkapi informasi banner yang akan ditampilkan.
            </p>

            <div class="mt-6 space-y-5">

                {{-- Judul --}}
                <div>
                    <label for="title" class="mb-2 block text-sm font-medium text-slate-700">
                        Judul Slider
                    </label>

                    <input type="text"
                           id="title"
                           name="title"
                           value="{{ old('title') }}"
                           placeholder="Contoh: Selamat Datang di PPID Kabupaten Bekasi"
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">

                    @error('title')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label for="description" class="mb-2 block text-sm font-medium text-slate-700">
                        Deskripsi
                    </label>

                    <textarea id="description"
                              name="description"
                              rows="4"
                              placeholder="Masukkan deskripsi slider..."
                              class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">{{ old('description') }}</textarea>

                    @error('description')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Gambar --}}
                <div>
                    <label for="image" class="mb-2 block text-sm font-medium text-slate-700">
                        Gambar Banner <span class="text-red-500">*</span>
                    </label>

                    <div class="rounded-xl border-2 border-dashed border-slate-200 p-5">

                        <input type="file"
                               id="image"
                               name="image"
                               accept=".jpg,.jpeg,.png,.webp"
                               required
                               class="block w-full text-sm text-slate-500 file:mr-4 file:rounded-lg file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-blue-600 hover:file:bg-blue-100">

                        <p class="mt-3 text-xs text-slate-400">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                        </p>

                        <div id="image-preview-wrapper" class="mt-4 hidden">
                            <p class="mb-2 text-sm font-medium text-slate-700">
                                Preview Banner
                            </p>

                            <img id="image-preview"
                                 src=""
                                 alt="Preview banner"
                                 class="max-h-64 w-full rounded-xl border border-slate-100 object-contain">
                        </div>
                    </div>

                    @error('image')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Link --}}
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                    <div>
                        <label for="link_url" class="mb-2 block text-sm font-medium text-slate-700">
                            Link Tujuan
                        </label>

                        <input type="url"
                               id="link_url"
                               name="link_url"
                               value="{{ old('link_url') }}"
                               placeholder="https://ppid.bekasikab.go.id/..."
                               class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">

                        @error('link_url')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="button_text" class="mb-2 block text-sm font-medium text-slate-700">
                            Teks Tombol
                        </label>

                        <input type="text"
                               id="button_text"
                               name="button_text"
                               value="{{ old('button_text') }}"
                               placeholder="Contoh: Selengkapnya"
                               class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">

                        @error('button_text')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- Urutan --}}
                <div>
                    <label for="sort_order" class="mb-2 block text-sm font-medium text-slate-700">
                        Urutan Tampilan
                    </label>

                    <input type="number"
                           id="sort_order"
                           name="sort_order"
                           value="{{ old('sort_order', 0) }}"
                           min="0"
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">

                    <p class="mt-1 text-xs text-slate-400">
                        Angka lebih kecil akan ditampilkan lebih dahulu.
                    </p>

                    @error('sort_order')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status --}}
                <div class="rounded-xl bg-slate-50 p-4">
                    <label class="flex cursor-pointer items-center gap-3">

                        <input type="checkbox"
                               name="is_active"
                               value="1"
                               {{ old('is_active', '1') == '1' ? 'checked' : '' }}
                               class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">

                        <span>
                            <span class="block text-sm font-medium text-slate-700">
                                Aktifkan Slider
                            </span>

                            <span class="mt-1 block text-xs text-slate-500">
                                Slider aktif dapat ditampilkan pada halaman utama website.
                            </span>
                        </span>

                    </label>
                </div>

            </div>
        </section>

        {{-- Tombol --}}
        <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">

            <a href="{{ route('admin.homepage.slides.index') }}"
               class="rounded-xl border border-slate-200 bg-white px-5 py-3 text-center text-sm font-medium text-slate-600 hover:bg-slate-50">
                Batal
            </a>

            <button type="submit"
                    class="rounded-xl bg-blue-500 px-6 py-3 text-sm font-medium text-white shadow-sm transition hover:bg-blue-600">
                Simpan Slider
            </button>

        </div>

    </form>

</div>

{{-- Preview gambar --}}
<script>
    document.getElementById('image').addEventListener('change', function (event) {
        const file = event.target.files[0];
        const preview = document.getElementById('image-preview');
        const wrapper = document.getElementById('image-preview-wrapper');

        if (file) {
            preview.src = URL.createObjectURL(file);
            wrapper.classList.remove('hidden');
        } else {
            preview.src = '';
            wrapper.classList.add('hidden');
        }
    });
</script>

@endsection
