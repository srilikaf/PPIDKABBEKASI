<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeVideo;
use Illuminate\Http\Request;

class HomeVideoController extends Controller
{
    public function index()
    {
        return view('admin.homepage.videos.index', [
            'items' => HomeVideo::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.homepage.videos.create', ['item' => null]);
    }

    public function store(Request $request)
    {
        HomeVideo::create($this->validated($request));

        return redirect()->route('admin.homepage.videos.index')->with('success', 'Video berhasil ditambahkan.');
    }

    public function edit(HomeVideo $video)
    {
        return view('admin.homepage.videos.edit', ['item' => $video]);
    }

    public function update(Request $request, HomeVideo $video)
    {
        $video->update($this->validated($request));

        return redirect()->route('admin.homepage.videos.index')->with('success', 'Video berhasil diperbarui.');
    }

    public function destroy(HomeVideo $video)
    {
        $video->delete();

        return redirect()->route('admin.homepage.videos.index')->with('success', 'Video berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:200'],
            'youtube_url' => ['required', 'string', 'max:255', function ($attr, $value, $fail) {
                if (! HomeVideo::extractId($value)) {
                    $fail('Link YouTube tidak dikenali. Tempel link seperti https://youtu.be/xxxxxxxxxxx atau https://www.youtube.com/watch?v=xxxxxxxxxxx.');
                }
            }],
            'sort_order'  => ['nullable', 'integer', 'between:0,999'],
            'is_active'   => ['nullable', 'boolean'],
        ], [], ['title' => 'judul', 'youtube_url' => 'link YouTube', 'sort_order' => 'urutan']);

        return [
            'title'      => $data['title'],
            'youtube_id' => HomeVideo::extractId($data['youtube_url']),
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active'  => $request->boolean('is_active'),
        ];
    }
}