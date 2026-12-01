<a href="{{ route('berita.show', $n) }}" class="group flex items-start" style="gap: 1rem">
    @if ($n->thumbnail_url)
        <img src="{{ $n->thumbnail_url }}" alt="" loading="lazy" class="h-20 w-28 shrink-0 object-cover">
    @else
        <div class="h-20 w-28 shrink-0 bg-brand-soft"></div>
    @endif
    <div class="min-w-0">
        <h3 class="text-sm font-bold leading-snug text-slate-900 group-hover:text-brand">{{ $n->title }}</h3>
        <p class="mt-1 text-xs text-slate-400">dilihat <strong class="text-slate-500">{{ number_format($n->views, 0, ',', '.') }}</strong> kali</p>
    </div>
</a>
