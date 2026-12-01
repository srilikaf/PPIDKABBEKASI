<?php

namespace App\Http\Controllers;
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->integer('tahun') ?: null;
        $q     = trim((string) $request->query('q', ''));
        $show  = in_array((int) $request->query('show'), [10, 25, 50], true) ? (int) $request->query('show') : 10;

        $berita = News::berita()->published()
            ->when($tahun, fn ($x) => $x->whereYear('published_at', $tahun))
            ->when($q !== '', fn ($x) => $x->where('title', 'like', "%{$q}%"))
            ->orderByDesc('published_at')
            ->paginate($show)
            ->withQueryString();

        return view('berita.index', [
            'berita'    => $berita,
            'populer'   => $this->populer(),
            'daftarTahun' => $this->daftarTahun(),
            'tahun'     => $tahun,
            'q'         => $q,
            'show'      => $show,
        ]);
    }

    public function show(News $news)
    {
        abort_unless(
            $news->type === 'berita' && $news->status === 'published'
            && $news->published_at && $news->published_at->isPast(),
            404
        );

        $news->increment('views');

        return view('berita.show', [
            'news'    => $news,
            'populer' => $this->populer($news->id),
        ]);
    }

    private function populer(?int $exceptId = null)
    {
        return News::berita()->published()
            ->when($exceptId, fn ($x) => $x->where('id', '!=', $exceptId))
            ->orderByDesc('views')
            ->orderByDesc('published_at')
            ->limit(5)
            ->get();
    }

    private function daftarTahun()
    {
        return News::berita()->published()
            ->selectRaw('YEAR(published_at) as tahun')
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun');
    }
}
