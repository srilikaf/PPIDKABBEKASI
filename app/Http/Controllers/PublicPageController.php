<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Support\Carbon;

class PublicPageController extends Controller
{
    public function profil()
    {
        $halaman = Page::bySlug('profil-ppid');

        return view('pages.profil', [
            // Isi dari admin (Sekilas PPID > Profil PPID). Jika kosong, tampil isi bawaan di file tampilan.
            'halaman'   => $halaman,
            // Tanggal yang tampil di bawah judul artikel; ikut berubah saat admin menyimpan.
            'updatedAt' => $halaman?->updated_at ?? Carbon::create(2026, 11, 4),

            /*
             * Dasar hukum daerah. Isi dengan dokumen resmi Pemkab Bekasi, contoh:
             *   'Keputusan Bupati Bekasi Nomor ... Tahun ... tentang Pembentukan PPID;'
             * Dibiarkan kosong agar tidak menampilkan nomor yang belum diverifikasi.
             */
            'dasarHukumDaerah' => [],
        ]);
    }

    public function profilBupati()
    {
        return view('pages.profil-bupati', [
            // Tanggal yang tampil di bawah judul artikel. Ubah saat gambar profil diperbarui.
            'updatedAt' => Carbon::create(2026, 11, 4),
        ]);
    }

    public function profilWakilBupati()
    {
        return view('pages.profil-wakil-bupati', [
            // Tanggal yang tampil di bawah judul artikel. Ubah saat gambar profil diperbarui.
            'updatedAt' => Carbon::create(2026, 11, 5),
        ]);
    }

    public function profilSekda()
    {
        return view('pages.profil-sekda', [
            // Tanggal yang tampil di bawah judul artikel. Ubah saat gambar profil diperbarui.
            'updatedAt' => Carbon::create(2026, 11, 4),
        ]);
    }

    public function maklumatPelayanan()
        {
            return view('pages.maklumat-pelayanan', [
                'updatedAt' => Carbon::create(2026, 11, 4),
            ]);
        }

    public function standarLayanan()
        {
            $sop = [
                [
                    'title' => 'SOP PPID Kabupaten Bekasi',
                    'url' => "https://drive.google.com/file/d/1lv632iRF3LhFr4tvGWl14lB8mFKBipLh/view",
                ],
                [
                    'title' => 'SOP Pengumuman Informasi Publik',
                    'url' => "https://drive.google.com/file/d/1Zke1I5pFsxovmo7V1HzDBYw3RC9xAFz0/view",
                ],
                [
                    'title' => 'SOP Permohonan Informasi Publik',
                    'url' => "https://drive.google.com/file/d/15EQYll71aC3n-GK-NApCj_BKnb4NOrdO/view",
                ],
                [
                    'title' => 'SOP Pengajuan Keberatan Informasi Publik',
                    'url' => "https://drive.google.com/file/d/1v_U5jQNFPM0CryxjnBsYUnqlDmLRJS87/view",
                ],
                [
                    'title' => 'SOP Penetapan dan Pemutakhiran Daftar Informasi Publik (DIP)',
                    'url' => "https://drive.google.com/file/d/1YABjWhQCA1qhOyu1SrwIblzMAeoiIQyw/view",
                ],
                [
                    'title' => 'SOP Pendokumentasian Informasi Publik',
                    'url' => "https://drive.google.com/file/d/1NyYJEJifgHvc4XKm8LZQ2J4ZXKD9WFS9/view",
                ],
                [
                    'title' => 'SOP Maklumat Pelayanan Informasi Publik',
                    'url' => "https://drive.google.com/file/d/1eje6YVD6nEj9Tf402hjaFjaPjmJog6-1/view",
                ],
                [
                    'title' => 'SOP Pengujian Konsekuensi Informasi Publik secara aktif',
                    'url' => "https://drive.google.com/file/d/1UvJ5Q6wKfLRXH5Q0BAga8Yj0IqWsjFng/view",
                ],
                                [
                    'title' => 'SOP Pengujian Konsekuensi Informasi Publik secara aktif',
                    'url' => "https://drive.google.com/file/d/1UvJ5Q6wKfLRXH5Q0BAga8Yj0IqWsjFng/view",
                ],
                                [
                    'title' => 'SOP Pengujian Konsekuensi Informasi Publik secara aktif',
                    'url' => "https://drive.google.com/file/d/1UvJ5Q6wKfLRXH5Q0BAga8Yj0IqWsjFng/view",
                ],
                                [
                    'title' => 'SOP Pengujian Konsekuensi Informasi Publik secara aktif',
                    'url' => "https://drive.google.com/file/d/1UvJ5Q6wKfLRXH5Q0BAga8Yj0IqWsjFng/view",
                ],
                                [
                    'title' => 'SOP Pengujian Konsekuensi Informasi Publik secara aktif',
                    'url' => "https://drive.google.com/file/d/1UvJ5Q6wKfLRXH5Q0BAga8Yj0IqWsjFng/view",
                ],
            ];
            

            return view('pages.standar-layanan', [
                'updatedAt' => Carbon::create(2026, 11, 4),
                'sop' => $sop,
            ]);
        }

    public function dasarHukum()
    {
        // Daftar peraturan diatur dari admin: menu Konten > Dasar Hukum.
        $kelompok = \App\Models\LegalGroup::with('documents')->orderBy('position')->orderBy('id')->get();

        $groups = $kelompok
            ->filter(fn ($g) => $g->documents->isNotEmpty())
            ->map(fn ($g) => [
                $g->name,
                $g->documents->map(fn ($d) => ['title' => $d->title, 'url' => $d->download_url])->all(),
            ])
            ->values()
            ->all();

        $terakhir = $kelompok->flatMap(fn ($g) => $g->documents->pluck('updated_at')->push($g->updated_at))->max();

        return view('pages.dasar-hukum', [
            // Tanggal "Diperbarui" mengikuti perubahan terakhir di admin.
            'updatedAt' => $terakhir ?? Carbon::create(2026, 11, 4),
            'groups'    => $groups,
        ]);
    }

    public function struktur()
    {
        return view('pages.struktur', [
            // Tanggal yang tampil di bawah judul artikel. Ubah saat gambar struktur diperbarui.
            'updatedAt' => Carbon::create(2026, 11, 4),
        ]);
    }

    public function visiMisi()
    {
        return view('pages.visi-misi', [
            // Tanggal yang tampil di bawah judul artikel. Ubah saat isi halaman diperbarui.
            'updatedAt' => Carbon::create(2026, 11, 4),
        ]);
    }

    public function kontak()
    {
        // Alamat, telepon, email, sosial media, dan jam layanan diatur dari admin: menu Pengaturan.
        return view('pages.kontak', [
            'kontak' => \App\Models\Setting::kontak(),
        ]);
    }
}