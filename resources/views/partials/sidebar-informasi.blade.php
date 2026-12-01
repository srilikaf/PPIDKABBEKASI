@php
    $link = fn (string $name) => Route::has($name) ? route($name) : '#';

    $items = [
        ['Informasi Berkala',       $link('informasi.berkala')],
        ['Informasi Setiap Saat',   $link('informasi.setiap-saat')],
        ['Informasi Serta Merta',   $link('informasi.serta-merta')],
        ['Informasi Dikecualikan',  $link('informasi.dikecualikan')],
    ];
@endphp

<aside>
    <h2 class="text-2xl font-bold text-brand-dark">Daftar Informasi</h2>

    <div class="mt-4 rounded-2xl bg-brand-dark px-6 py-3 text-white shadow-lg">
        <ul class="divide-y divide-white/20">
            @foreach ($items as [$label, $href])
                <li>
                    <a href="{{ $href }}" class="block py-3.5 text-sm font-semibold transition hover:text-green-200">{{ $label }}</a>
                </li>
            @endforeach
        </ul>
    </div>
</aside>
