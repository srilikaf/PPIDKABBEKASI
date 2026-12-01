<?php

namespace Database\Seeders;

use App\Models\HomeItem;
use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Route;

class LayananInformasiSeeder extends Seeder
{
    /**
     * Membuat 3 halaman "Layanan Informasi" (isi bisa diedit dari admin) dan mengarahkan ikon beranda ke sana.
     * Aman dijalankan berulang: isi yang sudah diedit dan tautan yang sudah diatur sendiri tidak ditimpa.
     */
    public function run(): void
    {
        $pages = [
            'layanan-mekanisme'       => ['Mekanisme Pelayanan Informasi Publik', $this->mekanisme()],
            'layanan-upaya-keberatan' => ['Upaya Tidak Ditanggapi Atas Keberatan', $this->upaya()],
            'layanan-ppid-pelaksana'  => ['PPID Pelaksana', $this->pelaksana()],
        ];

        foreach ($pages as $slug => [$title, $content]) {
            $page = Page::firstOrCreate(['slug' => $slug], ['title' => $title, 'content' => $content]);

            if (empty($page->content)) {
                $page->update(['content' => $content]);
            }
        }

        // Arahkan ikon di beranda. Hanya tautan yang masih kosong, "#", atau tautan lama yang diganti.
        $keberatan = Route::has('keberatan.create') ? route('keberatan.create', [], false) : '/pengajuan-keberatan';

        $links = [
            'mekanisme' => '/layanan-informasi/mekanisme',
            'keberatan' => $keberatan,
            'upaya'     => '/layanan-informasi/upaya-keberatan',
            'pelaksana' => '/layanan-informasi/ppid-pelaksana',
        ];

        foreach ($links as $key => $url) {
            HomeItem::where('group', 'layanan')
                ->where('key', $key)
                ->where(function ($q) {
                    $q->whereNull('url')->orWhereIn('url', ['', '#', '/standar-layanan-informasi-publik']);
                })
                ->update(['url' => $url]);
        }
    }

    private function li(array $items): string
    {
        return implode('', array_map(fn ($t) => '<li>'.$t.'</li>', $items));
    }

    private function mekanisme(): string
    {
        return implode('', [
            '<h1>Tahapan permohonan informasi</h1>',
            '<ol>'.$this->li([
                '<strong>Ajukan permohonan.</strong> Gunakan formulir online di website ini, datang langsung ke sekretariat PPID, atau kirim surat atau email ke ppid@bekasikab.go.id. Sebutkan identitas Anda, informasi yang diminta, dan tujuan penggunaan informasi.',
                '<strong>Simpan kode permohonan.</strong> Setelah formulir online terkirim, Anda mendapat kode permohonan. Gunakan kode itu di halaman Cek Status untuk melihat perkembangan permohonan.',
                '<strong>Tunggu tanggapan PPID.</strong> PPID memberikan pemberitahuan tertulis paling lambat 10 hari kerja sejak permohonan diterima. Bila diperlukan, waktu dapat diperpanjang paling lama 7 hari kerja berikutnya disertai alasan tertulis (Undang-Undang Nomor 14 Tahun 2008, Pasal 22).',
                '<strong>Terima informasi.</strong> Informasi diberikan sesuai cara yang Anda pilih. Jika permohonan ditolak, misalnya karena informasi termasuk yang dikecualikan, PPID menyampaikan alasannya secara tertulis.',
                '<strong>Ajukan keberatan bila perlu.</strong> Jika permohonan ditolak, tidak ditanggapi, atau Anda tidak puas dengan jawabannya, Anda dapat mengajukan keberatan. Tahapannya ada di halaman Upaya Tidak Ditanggapi Atas Keberatan.',
            ]).'</ol>',
            '<h1>Alamat sekretariat dan jam layanan</h1>',
            '<p>Alamat sekretariat PPID dan jam layanan tersedia di halaman Kontak.</p>',
        ]);
    }

    private function upaya(): string
    {
        return implode('', [
            '<p>Halaman ini menjelaskan langkah yang dapat Anda tempuh bila permohonan informasi ditolak, tidak ditanggapi, atau jawabannya tidak memuaskan. Tahapan dan batas waktu mengacu pada Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik.</p>',
            '<h1>Tahapan keberatan</h1>',
            '<ol>'.$this->li([
                '<strong>Ajukan keberatan tertulis kepada atasan PPID.</strong> Keberatan diajukan paling lambat 30 hari kerja setelah Anda menemukan alasan keberatan, misalnya permohonan ditolak, tidak ditanggapi, atau dijawab melebihi batas waktu. Anda dapat memakai formulir Pengajuan Keberatan di website ini.',
                '<strong>Tunggu tanggapan atasan PPID.</strong> Atasan PPID wajib memberikan tanggapan tertulis paling lambat 30 hari kerja sejak keberatan diterima.',
                '<strong>Ajukan penyelesaian sengketa ke Komisi Informasi.</strong> Jika tanggapan atasan PPID tidak memuaskan, atau keberatan tidak ditanggapi, Anda dapat mengajukan permohonan penyelesaian sengketa informasi publik kepada Komisi Informasi paling lambat 14 hari kerja setelah menerima tanggapan tertulis atasan PPID (Pasal 37).',
            ]).'</ol>',
            '<p>PPID Kabupaten Bekasi berkomitmen memberikan pelayanan informasi publik yang terbaik, sehingga sengketa diharapkan dapat diselesaikan lebih dulu pada tahap keberatan.</p>',
        ]);
    }

    private function pelaksana(): string
    {
        return implode('', [
            '<p>PPID Pelaksana adalah pejabat di perangkat daerah yang membantu PPID Kabupaten Bekasi mengumpulkan, mendokumentasikan, dan melayani informasi publik yang dikuasai perangkat daerahnya.</p>',
            '<p>Anda dapat mengajukan permohonan informasi melalui PPID Kabupaten Bekasi. Permohonan akan diteruskan kepada PPID Pelaksana yang menguasai informasi yang Anda minta.</p>',
        ]);
    }
}