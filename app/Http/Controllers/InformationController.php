<?php

namespace App\Http\Controllers;

use App\Models\PublicInformation;
use Illuminate\Http\Request;

class InformationController extends Controller
{
    /**
     * Jenis informasi => [judul halaman, kata kunci nama kategori].
     * Dicocokkan ke kolom `name` di tabel kategori (mis. "Informasi Berkala").
     */
    public const JENIS = [
        'berkala'      => ['Informasi Berkala', 'Berkala'],
        'setiap-saat'  => ['Informasi Setiap Saat', 'Setiap Saat'],
        'serta-merta'  => ['Informasi Serta Merta', 'Serta Merta'],
        'dikecualikan' => ['Informasi Dikecualikan', 'Dikecualikan'],
    ];

    public function index(Request $request)
    {
        return $this->listing($request, 'Daftar Informasi Publik', null, 'semua');
    }

    public function berkala(Request $request)      { return $this->jenis($request, 'berkala'); }
    public function setiapSaat(Request $request)   { return $this->jenis($request, 'setiap-saat'); }
    public function sertaMerta(Request $request)   { return $this->jenis($request, 'serta-merta'); }
    public function dikecualikan(Request $request) { return $this->jenis($request, 'dikecualikan'); }

    public function show(string $slug)
    {
        $info = $this->published()
            ->with(['category', 'documents'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Tambah hitungan dilihat tanpa mengubah tanggal diperbarui.
        PublicInformation::whereKey($info->id)->increment('views');
        $info->views = (int) $info->views + 1;

        return view('daftar-informasi.show', [
            'info'         => $info,
            'dikecualikan' => $this->isDikecualikan($info),
        ]);
    }

    /* ---------------------------------------------------------------- */

    /** Hanya informasi berstatus terbit (dan tanggal terbitnya sudah lewat, bila diisi). */
    private function published()
    {
        return PublicInformation::query()
            ->where('status', 'published')
            ->where(function ($q) {
                $q->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }

    private function jenis(Request $request, string $key)
    {
        [$judul, $kataKunci] = self::JENIS[$key];

        return $this->listing($request, $judul, $kataKunci, $key);
    }

    private function listing(Request $request, string $judul, ?string $kataKunci, string $aktif)
    {
        $q     = trim((string) $request->query('q', ''));
        $tahun = $request->integer('tahun') ?: null;
        $show  = in_array((int) $request->query('show'), [10, 25, 50], true) ? (int) $request->query('show') : 10;

        $base = $this->published()
            ->when($kataKunci, fn ($x) => $x->whereHas('category', fn ($c) => $c->where('name', 'like', "%{$kataKunci}%")));

        $daftarTahun = (clone $base)->whereNotNull('year')->distinct()->orderByDesc('year')->pluck('year');

        $items = $base->with(['category'])
            ->withCount('documents')
            ->when($tahun, fn ($x) => $x->where('year', $tahun))
            ->when($q !== '', function ($x) use ($q) {
                $x->where(function ($w) use ($q) {
                    $w->where('title', 'like', "%{$q}%")
                      ->orWhere('document_number', 'like', "%{$q}%");
                });
            })
            ->orderByDesc('year')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate($show)
            ->withQueryString();

        return view('daftar-informasi.index', [
            'judul'       => $judul,
            'items'       => $items,
            'daftarTahun' => $daftarTahun,
            'tahun'       => $tahun,
            'q'           => $q,
            'show'        => $show,
            'aktif'       => $aktif,
            'jenisList'   => self::JENIS,
        ]);
    }

    private function isDikecualikan(PublicInformation $info): bool
    {
        return stripos((string) $info->category?->name, 'dikecualikan') !== false;
    }
}