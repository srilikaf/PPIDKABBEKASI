{{-- Banner judul halaman dalam. Pemakaian: @include('partials.page-hero', ['title' => 'Profil PPID']) --}}
<section class="relative overflow-hidden bg-brand-dark text-white">
    <div class="bg-batik-dark pointer-events-none absolute inset-0"></div>

    <div class="relative mx-auto max-w-6xl px-4 py-14 text-center sm:px-6 sm:py-16 lg:px-8">
        <h1 class="text-3xl font-bold sm:text-4xl">{{ $title }}</h1>

        <nav aria-label="Breadcrumb" class="mt-4 flex items-center justify-center gap-2 text-sm">
            <a href="{{ route('home') }}" class="text-green-200 hover:underline">Beranda</a>
            <span class="text-white/50">/</span>
            <span>{{ $title }}</span>
        </nav>
    </div>
</section>