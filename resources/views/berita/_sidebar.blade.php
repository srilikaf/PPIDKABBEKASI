<div style="display: flex; flex-direction: column; gap: 2.5rem">
    @include('partials.sidebar-informasi')

    <aside>
        <h2 class="text-2xl font-bold text-brand-dark">Berita Terpopuler</h2>
        <div class="mt-4 rounded-2xl bg-slate-50 p-5" style="display: flex; flex-direction: column; gap: 1.25rem">
            @forelse ($populer as $n)
                @include('berita._item-populer', ['n' => $n])
            @empty
                <p class="text-sm text-slate-400">Belum ada berita.</p>
            @endforelse
        </div>
    </aside>
</div>
