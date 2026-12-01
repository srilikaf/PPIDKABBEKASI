<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Dasar pengelolaan item beranda (ikon bulat + judul + tautan).
 * Tiap bagian beranda cukup membuat turunan dengan $group, $routeBase, dan $heading.
 */
abstract class HomeItemController extends Controller
{
    protected string $group;      // informasi | layanan
    protected string $routeBase;  // admin.beranda-informasi
    protected string $heading;    // judul halaman admin
    protected string $viewBase = 'admin.beranda'; // folder view (titik = garis miring)

    public function index()
    {
        return view($this->viewBase . '.index', $this->shared() + [
            'items' => HomeItem::where('group', $this->group)->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create()
    {
        return view($this->viewBase . '.create', $this->shared() + ['item' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['group'] = $this->group;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('home', 'public');
        }

        HomeItem::create($data);

        return redirect()->route($this->routeBase . '.index')->with('success', 'Item berhasil ditambahkan.');
    }

    public function edit(HomeItem $item)
    {
        abort_unless($item->group === $this->group, 404);

        return view($this->viewBase . '.edit', $this->shared() + ['item' => $item]);
    }

    public function update(Request $request, HomeItem $item)
    {
        abort_unless($item->group === $this->group, 404);

        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $this->deleteImage($item);
            $data['image'] = $request->file('image')->store('home', 'public');
        } elseif ($request->boolean('remove_image')) {
            $this->deleteImage($item);
            $data['image'] = null;
        }

        $item->update($data);

        return redirect()->route($this->routeBase . '.index')->with('success', 'Item berhasil diperbarui.');
    }

    public function destroy(HomeItem $item)
    {
        abort_unless($item->group === $this->group, 404);

        $this->deleteImage($item);
        $item->delete();

        return redirect()->route($this->routeBase . '.index')->with('success', 'Item berhasil dihapus.');
    }

    /* ---------------------------------------------------------------- */

    private function shared(): array
    {
        return ['heading' => $this->heading, 'routeBase' => $this->routeBase, 'viewBase' => $this->viewBase];
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title'        => ['required', 'string', 'max:120'],
            'url'          => ['nullable', 'string', 'max:255', 'regex:/^(https?:\/\/|\/|#)/'],
            'sort_order'   => ['nullable', 'integer', 'between:0,999'],
            'is_active'    => ['nullable', 'boolean'],
            'image'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
        ], [
            'url.regex' => 'Tautan harus diawali "/" (halaman sendiri, mis. /berita), "https://", atau "#".',
        ], [
            'title' => 'judul', 'url' => 'tautan', 'sort_order' => 'urutan', 'image' => 'gambar',
        ]);

        return [
            'title'      => $data['title'],
            'url'        => $data['url'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active'  => $request->boolean('is_active'),
        ];
    }

    private function deleteImage(HomeItem $item): void
    {
        if ($item->image) {
            Storage::disk('public')->delete($item->image);
        }
    }
}