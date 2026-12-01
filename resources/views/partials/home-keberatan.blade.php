@php
    $kb = \App\Models\HomeSection::where('key', 'keberatan')->first();

    $kbTitle = $kb->title ?? 'Keberatan atas Permohonan Informasi?';
    $kbBody  = $kb ? $kb->body : 'Ajukan keberatan jika permohonan informasi Anda ditolak, tidak ditanggapi, atau tidak dipenuhi sesuai ketentuan.';
    $kbText  = $kb ? $kb->button_text : 'Ajukan Keberatan';
    $kbUrl   = ($kb && $kb->button_url) ? $kb->button_url : '/pengajuan-keberatan';
    $kbCek   = Route::has('keberatan.cek') ? route('keberatan.cek') : '#';

    // Gambar: public/images/layanan/keberatan.(png|webp|jpg), bila belum ada dipakai public/images/maskot.png
    $kbImage = asset('images/maskot.png');
    foreach (['png', 'webp', 'jpg', 'jpeg'] as $ext) {
        if (file_exists(public_path("images/layanan/keberatan.{$ext}"))) {
            $kbImage = asset("images/layanan/keberatan.{$ext}");
            break;
        }
    }
@endphp

<section id="keberatan" class="relative overflow-hidden bg-brand-dark text-white" style="margin-top:5rem">
    <div class="bg-batik-dark pointer-events-none absolute inset-0"></div>

    {{-- lingkaran dekoratif --}}
    <div class="pointer-events-none absolute rounded-full" style="right:-5rem;top:-5rem;height:18rem;width:18rem;background:rgba(255,255,255,.07)"></div>
    <div class="pointer-events-none absolute rounded-full" style="left:-4rem;bottom:-6rem;height:15rem;width:15rem;background:rgba(255,255,255,.06)"></div>

    <div class="relative mx-auto grid max-w-5xl items-center px-4 sm:px-6 lg:grid-cols-3 lg:px-8" style="padding-top:3.5rem;padding-bottom:3.5rem;gap:2.5rem">

        <!-- Gambar -->
        <div class="flex justify-center">
            <span class="block overflow-hidden rounded-full bg-white shadow-xl" style="height:11rem;width:11rem;border:6px solid rgba(255,255,255,.35)">
                <img src="{{ $kbImage }}" alt="" loading="lazy" class="h-full w-full object-cover">
            </span>
        </div>

        <!-- Teks + tombol -->
        <div class="text-center lg:col-span-2 lg:text-left">
            <span class="inline-block rounded-full text-xs font-semibold uppercase tracking-widest text-green-100" style="padding:0.3rem 0.9rem;background:rgba(255,255,255,.14)">
                Hak Anda atas Informasi
            </span>

            <h2 class="font-bold" style="margin-top:1rem;font-size:2rem;line-height:1.2">{{ $kbTitle }}</h2>

            @if ($kbBody)
                <div class="text-green-50" style="margin-top:0.75rem;line-height:1.75">{!! $kbBody !!}</div>
            @endif

            <div class="flex flex-wrap items-center justify-center lg:justify-start" style="margin-top:1.75rem;gap:0.75rem">
                @if ($kbText)
                    <a href="{{ $kbUrl }}"
                       class="inline-flex items-center rounded-md bg-white text-sm font-bold uppercase tracking-wide text-brand-dark shadow-md transition hover:bg-green-50"
                       style="height:3rem;padding:0 1.75rem">
                        {{ $kbText }}
                    </a>
                @endif
                <a href="{{ $kbCek }}"
                   class="inline-flex items-center rounded-md text-sm font-semibold text-white transition hover:bg-white/10"
                   style="height:3rem;padding:0 1.5rem;border:1px solid rgba(255,255,255,.6)">
                    Cek Status Keberatan
                </a>
            </div>
        </div>
    </div>
</section>