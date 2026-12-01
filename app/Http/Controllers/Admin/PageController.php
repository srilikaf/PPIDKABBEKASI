<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PageController extends Controller
{
    /** Halaman publik tempat tiap slug tampil (untuk tombol "Lihat"). */
    private const ROUTES = [
        'visi-misi'           => 'visi-misi',
        'struktur'            => 'struktur',
        'profil-ppid'         => 'profil-ppid',
        'profil-bupati'       => 'profil-bupati',
        'profil-wakil-bupati' => 'profil-wakil-bupati',
        'profil-sekda'        => 'profil-sekda',
        'maklumat-pelayanan'  => 'maklumat-pelayanan',
        'standar-layanan'     => 'standar-layanan',
        'layanan-mekanisme'       => 'layanan.mekanisme',
        'layanan-upaya-keberatan' => 'layanan.upaya',
        'layanan-ppid-pelaksana'  => 'layanan.pelaksana',
    ];

    /** Halaman yang hanya berisi teks (tanpa unggah gambar). */
    private const TEXT_ONLY = ['profil-ppid', 'visi-misi', 'layanan-mekanisme', 'layanan-upaya-keberatan', 'layanan-ppid-pelaksana'];

    private const ALLOWED_TAGS = '<p><br><strong><b><em><i><u><a><ul><ol><li><h1><h2><h3><h4><blockquote><div><span>';

    public function index()
    {
        return view('admin.halaman.index', [
            'pages'  => Page::orderBy('id')->get(),
            'routes' => self::ROUTES,
        ]);
    }

    public function edit(Page $page)
    {
        return view('admin.halaman.edit', [
            'page'      => $page,
            'withImage' => ! in_array($page->slug, self::TEXT_ONLY, true),
        ]);
    }

    public function update(Request $request, Page $page)
    {
        $data = $request->validate([
            'title'            => ['required', 'string', 'max:255'],
            'content'          => ['nullable', 'string'],
            'image'            => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_image'     => ['nullable', 'boolean'],
        ], [], [
            'title' => 'judul', 'content' => 'teks', 'image' => 'gambar',
        ]);

        $update = [
            'title'   => $data['title'],
            'content' => isset($data['content']) ? strip_tags($data['content'], self::ALLOWED_TAGS) : null,
        ];

        if ($request->hasFile('image')) {
            $this->deleteImage($page);
            $update['image'] = $request->file('image')->store('pages', 'public');
        } elseif ($request->boolean('remove_image')) {
            $this->deleteImage($page);
            $update['image'] = null;
        }

        $page->update($update);

        // updated_at ikut berubah, jadi tanggal "Diperbarui" di halaman publik otomatis ikut.
        return redirect()->route('admin.halaman.edit', $page)->with('success', 'Halaman berhasil diperbarui.');
    }

    private function deleteImage(Page $page): void
    {
        if ($page->image) {
            Storage::disk('public')->delete($page->image);
        }
    }
}