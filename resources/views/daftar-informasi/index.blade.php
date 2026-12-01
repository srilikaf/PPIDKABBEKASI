@extends('layouts.public')

@section('title', $judul . ' - PPID Kabupaten Bekasi')

@section('content')

@include('partials.page-hero', ['title' => $judul])

<div class="mx-auto grid max-w-6xl px-4 py-14 sm:px-6 lg:grid-cols-3 lg:px-8" style="column-gap: 4rem; row-gap: 3rem">

    <div class="min-w-0 lg:col-span-2">

        <!-- Pilih jenis informasi -->
        @php
            $tab = [['semua', 'Semua', 'informasi.index']];
            foreach ($jenisList as $key => [$label]) {
                $tab[] = [$key, str_replace('Informasi ', '', $label), 'informasi.'.$key];
            }
        @endphp
        <nav aria-label="Jenis informasi" class="flex flex-wrap" style="gap: 0.5rem; margin-bottom: 1.75rem">
            @foreach ($tab as [$key, $label, $rute])
                @if (Route::has($rute))
                    <a href="{{ route($rute) }}"
                       class="{{ $aktif === $key ? 'bg-brand text-white' : 'border border-slate-300 text-slate-600 hover-border-brand hover-text-brand' }} inline-flex h-9 items-center rounded-full px-4 text-sm font-medium transition">
                        {{ $label }}
                    </a>
                @endif
            @endforeach
        </nav>

        <!-- Filter -->
        <form method="GET" action="{{ url()->current() }}">
            <div class="flex flex-wrap items-center" style="gap: 1rem">
                <label for="tahun" class="text-sm text-slate-600" style="min-width: 8rem">Tahun</label>
                <select id="tahun" name="tahun" onchange="this.form.submit()"
                        class="h-11 rounded-md border border-slate-300 bg-white pl-3 pr-10 text-sm text-slate-700 focus:border-brand focus:outline-none" style="min-width: 14rem">
                    <option value="">--- Semua Tahun ---</option>
                    @foreach ($daftarTahun as $t)
                        <option value="{{ $t }}" @selected($tahun == $t)>{{ $t }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mt-5 flex flex-wrap items-center justify-between" style="gap: 1rem">
                <label class="inline-flex items-center text-sm text-slate-600" style="gap: 0.5rem">
                    Show
                    <select name="show" onchange="this.form.submit()"
                            class="h-9 rounded-md border border-slate-300 bg-white pl-2 pr-8 text-sm focus:border-brand focus:outline-none">
                        @foreach ([10, 25, 50] as $n)
                            <option value="{{ $n }}" @selected($show == $n)>{{ $n }}</option>
                        @endforeach
                    </select>
                    entries
                </label>

                <div class="flex flex-1" style="min-width: 15rem; max-width: 30rem">
                    <input type="text" name="q" value="{{ $q }}" placeholder="Judul / nomor dokumen"
                           class="h-10 min-w-0 flex-1 rounded-l-md border border-slate-300 px-3 text-sm focus:border-brand focus:outline-none">
                    <button type="submit" aria-label="Cari"
                            class="inline-flex h-10 w-11 items-center justify-center rounded-r-md border border-l-0 border-slate-300 bg-slate-100 text-slate-600 hover:bg-slate-200">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"/></svg>
                    </button>
                </div>
            </div>
        </form>

        <!-- Daftar -->
        <ol class="mt-8 border-t border-slate-200">
            @forelse ($items as $i => $item)
                <li class="flex items-start border-b border-slate-200 py-5" style="gap: 1rem">
                    <span class="w-8 shrink-0 pt-0.5 text-sm text-slate-400">{{ $items->firstItem() + $i }}.</span>

                    <div class="min-w-0 flex-1">
                        <h2 class="text-lg font-bold leading-snug text-slate-900">
                            <a href="{{ route('informasi.show', $item->slug) }}" class="hover:text-brand">{{ $item->title }}</a>
                        </h2>

                        <div class="mt-2 flex flex-wrap items-center text-xs text-slate-500" style="gap: 0.5rem 0.75rem">
                            @if ($item->category)
                                <span class="rounded-full bg-brand-soft px-2.5 py-0.5 font-medium text-brand-dark">{{ $item->category->name }}</span>
                            @endif
                            @if ($item->year)<span>Tahun {{ $item->year }}</span>@endif
                            @if ($item->document_number)<span>No. {{ $item->document_number }}</span>@endif
                            <span>{{ $item->documents_count }} dokumen</span>
                            <span>dilihat {{ number_format($item->views, 0, ',', '.') }} kali</span>
                        </div>

                        @if ($item->summary)
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ \Illuminate\Support\Str::limit($item->summary, 180) }}</p>
                        @endif
                    </div>

                    <a href="{{ route('informasi.show', $item->slug) }}"
                       class="hover-bg-brand-dark hidden h-9 shrink-0 items-center rounded-md bg-brand px-4 text-sm font-semibold text-white transition sm:inline-flex">
                        Lihat
                    </a>
                </li>
            @empty
                <li class="border-b border-slate-200 py-14 text-center text-sm text-slate-400">
                    {{ ($q !== '' || $tahun) ? 'Tidak ada informasi yang cocok dengan pencarian Anda.' : 'Belum ada informasi yang dipublikasikan pada bagian ini.' }}
                </li>
            @endforelse
        </ol>

        @if ($items->hasPages())
            <div class="mt-10">{{ $items->links() }}</div>
        @endif
    </div>

    <div>@include('partials.sidebar-informasi')</div>
</div>

@endsection