<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Dasar pengelolaan satu bagian beranda (teks + gambar + tombol).
 * Turunannya cukup mengisi $key, $routeBase, $heading, dan $viewBase.
 */
abstract class HomeSectionController extends Controller
{
    protected string $key;        // mengenai | cta
    protected string $routeBase;  // admin.homepage.mengenai
    protected string $heading;
    protected string $viewBase;   // admin.homepage.mengenai

    private const ALLOWED_TAGS = '<p><br><strong><b><em><i><u><a><ul><ol><li><h3><h4><blockquote><div><span>';

    public function edit()
    {
        return view($this->viewBase . '.edit', [
            'section'   => $this->section(),
            'heading'   => $this->heading,
            'routeBase' => $this->routeBase,
        ]);
    }

    public function update(Request $request)
    {
        $section = $this->section();

        $data = $request->validate([
            'eyebrow'      => ['nullable', 'string', 'max:100'],
            'title'        => ['required', 'string', 'max:150'],
            'body'         => ['nullable', 'string'],
            'button_text'  => ['nullable', 'string', 'max:60'],
            'button_url'   => ['nullable', 'string', 'max:255', 'regex:/^(https?:\/\/|\/|#)/'],
            'image'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'remove_image' => ['nullable', 'boolean'],
        ], [
            'button_url.regex' => 'Tautan harus diawali "/" (halaman sendiri, mis. /profil-ppid), "https://", atau "#".',
        ], [
            'eyebrow' => 'teks kecil', 'title' => 'judul', 'body' => 'isi teks',
            'button_text' => 'teks tombol', 'button_url' => 'tautan tombol', 'image' => 'gambar',
        ]);

        $update = [
            'eyebrow'     => $data['eyebrow'] ?? null,
            'title'       => $data['title'],
            'body'        => isset($data['body']) ? strip_tags($data['body'], self::ALLOWED_TAGS) : null,
            'button_text' => $data['button_text'] ?? null,
            'button_url'  => $data['button_url'] ?? null,
        ];

        if ($request->hasFile('image')) {
            $this->deleteImage($section);
            $update['image'] = $request->file('image')->store('home', 'public');
        } elseif ($request->boolean('remove_image')) {
            $this->deleteImage($section);
            $update['image'] = null;
        }

        $section->update($update);

        return redirect()->route($this->routeBase . '.edit')->with('success', 'Bagian beranda berhasil diperbarui.');
    }

    /** Isi awal bila bagian ini belum pernah disimpan. Turunan boleh menimpa. */
    protected function defaults(): array
    {
        return ['title' => $this->heading];
    }

    private function section(): HomeSection
    {
        return HomeSection::firstOrCreate(['key' => $this->key], $this->defaults());
    }

    private function deleteImage(HomeSection $section): void
    {
        if ($section->image) {
            Storage::disk('public')->delete($section->image);
        }
    }
}