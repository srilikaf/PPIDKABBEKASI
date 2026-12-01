<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;

class LayananInformasiController extends Controller
{
    /**
     * Tiga halaman di bagian "Layanan Informasi" beranda.
     * Isinya diatur dari admin: menu Layanan Informasi.
     * Format: kunci => [slug halaman di tabel pages, judul bawaan, tombol aksi [label, nama route]].
     */
    private const HALAMAN = [
        'mekanisme' => [
            'layanan-mekanisme', 'Mekanisme Pelayanan Informasi Publik',
            [['Ajukan permohonan', 'permohonan.create'], ['Cek status permohonan', 'permohonan.cek']],
        ],
        'upaya' => [
            'layanan-upaya-keberatan', 'Upaya Tidak Ditanggapi Atas Keberatan',
            [['Ajukan keberatan', 'keberatan.create'], ['Cek status keberatan', 'keberatan.cek']],
        ],
        'pelaksana' => [
            'layanan-ppid-pelaksana', 'PPID Pelaksana',
            [],
        ],
    ];

    public function mekanisme()  { return $this->tampil('mekanisme'); }
    public function upaya()      { return $this->tampil('upaya'); }
    public function pelaksana()  { return $this->tampil('pelaksana'); }

    private function tampil(string $kunci)
    {
        [$slug, $judulBawaan, $tombol] = self::HALAMAN[$kunci];

        $halaman = Page::bySlug($slug);

        // Hanya tombol yang route-nya ada yang ditampilkan.
        $aksi = collect($tombol)
            ->filter(fn ($t) => Route::has($t[1]))
            ->map(fn ($t) => [$t[0], route($t[1])])
            ->values()
            ->all();

        return view('pages.layanan', [
            'halaman'   => $halaman,
            'judul'     => ($halaman->title ?? null) ?: $judulBawaan,
            'updatedAt' => $halaman?->updated_at ?? Carbon::now(),
            'aksi'      => $aksi,
        ]);
    }
}