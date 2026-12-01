<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NewsRequest;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public const STATUSES = [
        'draft'     => 'Draf',
        'published' => 'Terbit',
        'archived'  => 'Arsip',
    ];

    /** Tag HTML yang boleh tersimpan dari editor (sisanya dibuang). */
    private const ALLOWED_TAGS = '<p><br><strong><b><em><i><u><a><ul><ol><li><h1><h2><h3><h4><blockquote><div><img><figure><figcaption><span>';

    public function index(Request $request)
    {
        $items = News::berita()
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%' . $request->q . '%'))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.berita.index', [
            'items'    => $items,
            'statuses' => self::STATUSES,
        ]);
    }

    public function create()
    {
        return view('admin.berita.create', ['statuses' => self::STATUSES]);
    }

    public function store(NewsRequest $request)
    {
        $data = $this->payload($request);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('news', 'public');
        }

        News::create($data);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news)
    {
        return view('admin.berita.edit', [
            'news'     => $news,
            'statuses' => self::STATUSES,
        ]);
    }

    public function update(NewsRequest $request, News $news)
    {
        // Slug tidak diubah saat judul berubah, supaya link berita lama tetap berlaku.
        $data = $this->payload($request);

        if ($request->hasFile('thumbnail')) {
            $this->deleteThumbnail($news);
            $data['thumbnail'] = $request->file('thumbnail')->store('news', 'public');
        } elseif ($request->boolean('remove_thumbnail')) {
            $this->deleteThumbnail($news);
            $data['thumbnail'] = null;
        }

        $news->update($data);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news)
    {
        // Soft delete: data dan gambar tetap tersimpan.
        $news->delete();

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dihapus.');
    }

    /* ---------------------------------------------------------------- */

    private function payload(NewsRequest $request): array
    {
        $data = collect($request->validated())->except(['thumbnail', 'remove_thumbnail'])->all();

        $data['content'] = strip_tags($data['content'], self::ALLOWED_TAGS);
        $data['type']    = 'berita';

        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        return $data;
    }

    private function deleteThumbnail(News $news): void
    {
        // Jangan hapus file milik data lain (mis. gambar dummy bersama).
        if ($news->thumbnail && News::withTrashed()->where('thumbnail', $news->thumbnail)->where('id', '!=', $news->id)->doesntExist()) {
            Storage::disk('public')->delete($news->thumbnail);
        }
    }
}