<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /** Membuat daftar halaman yang bisa diedit. Aman dijalankan berulang (data yang sudah ada tidak ditimpa). */
    public function run(): void
    {
        $pages = [
            'visi-misi'           => 'Visi dan Misi',
            'struktur'            => 'Struktur Organisasi',
            'profil-ppid'         => 'Profil PPID',
            'profil-bupati'       => 'Profil Bupati Kabupaten Bekasi',
            'profil-wakil-bupati' => 'Profil Wakil Bupati Kabupaten Bekasi',
            'profil-sekda'        => 'Profil Sekretaris Daerah Kabupaten Bekasi',
            'maklumat-pelayanan'  => 'Maklumat Pelayanan Informasi Publik',
            'standar-layanan'     => 'Standar Layanan Informasi Publik',
        ];

        // Isi awal halaman (teks yang sebelumnya tertulis langsung di file tampilan).
        $content = [
            'profil-ppid' => $this->profilPpid(),
            'visi-misi'   => $this->visiMisi(),
        ];

        foreach ($pages as $slug => $title) {
            $page = Page::firstOrCreate(
                ['slug' => $slug],
                ['title' => $title, 'content' => $content[$slug] ?? null]
            );

            // Halaman yang sudah ada tapi isinya masih kosong diberi isi awal. Isi yang sudah diedit tidak ditimpa.
            if (empty($page->content) && ! empty($content[$slug])) {
                $page->update(['content' => $content[$slug]]);
            }
        }
    }

    /** Visi (kutipan) dan Misi (daftar bernomor, tiap nomor punya poin). */
    private function visiMisi(): string
    {
        $visi = 'Menjadi PPID yang Terpercaya dan Terdepan dalam Menyediakan Informasi Publik yang Berkualitas dan Mudah Diakses';

        $misi = [
            ['Meningkatkan Keterbukaan Informasi', [
                'Melaksanakan amanat Undang-Undang Keterbukaan Informasi Publik dengan menyediakan informasi yang lengkap, akurat, dan terkini.',
                'Meningkatkan partisipasi masyarakat dalam proses pengambilan kebijakan publik.',
            ]],
            ['Mempermudah Akses Informasi', [
                'Menyediakan berbagai kanal informasi yang mudah diakses oleh masyarakat, baik online maupun offline.',
                'Meningkatkan kualitas layanan informasi publik melalui pelatihan dan pengembangan SDM.',
            ]],
            ['Membangun Kepercayaan Masyarakat', [
                'Menjalankan tugas dan fungsi PPID dengan transparan dan akuntabel.',
                'Meningkatkan komunikasi dan edukasi kepada masyarakat tentang hak dan kewajibannya dalam mendapatkan informasi publik.',
            ]],
            ['Meningkatkan Kualitas Layanan Informasi', [
                'Menerapkan standar pelayanan informasi publik yang berkualitas.',
                'Melakukan monitoring dan evaluasi secara berkala terhadap kinerja PPID.',
            ]],
            ['Memanfaatkan Teknologi Informasi', [
                'Memanfaatkan teknologi informasi untuk meningkatkan efisiensi dan efektivitas pengelolaan informasi publik.',
                'Mengembangkan sistem informasi publik yang terintegrasi dan mudah digunakan.',
            ]],
        ];

        $items = implode('', array_map(function ($m) {
            $poin = implode('', array_map(fn ($t) => '<li>'.e($t).'</li>', $m[1]));
            return '<li>'.e($m[0]).'<ul>'.$poin.'</ul></li>';
        }, $misi));

        return '<h1>Visi</h1><blockquote>&ldquo;'.e($visi).'&rdquo;</blockquote><h1>Misi</h1><ol>'.$items.'</ol>';
    }

    /** Bentuk HTML yang sama dengan hasil editor Trix, supaya bisa langsung diedit di admin. */
    private function profilPpid(): string
    {
        $tugas = [
            'Menyusun dan melaksanakan kebijakan layanan informasi publik.',
            'Menyusun laporan pelaksanaan kebijakan layanan informasi publik.',
            'Mengoordinasikan dan mengonsolidasikan proses penyimpanan, pendokumentasian, penyediaan, dan pelayanan informasi publik.',
            'Mengoordinasikan dan mengonsolidasikan pengumpulan dokumen informasi publik dari PPID Pelaksana dan/atau petugas pelayanan informasi di badan publik.',
            'Melakukan verifikasi dan dokumentasi informasi publik.',
            'Menentukan informasi publik yang dapat diakses publik dan layak untuk dipublikasikan.',
            'Melakukan pengujian tentang konsekuensi atas informasi publik yang akan dikecualikan.',
            'Melakukan pengelolaan, pemeliharaan, dan pemutakhiran Daftar Informasi Publik.',
            'Menyediakan informasi publik secara efektif dan efisien agar mudah diakses oleh publik.',
            'Melakukan pembinaan, pengawasan, evaluasi, dan monitoring atas pelaksanaan kebijakan teknis informasi publik yang dilakukan oleh PPID Pelaksana dan/atau petugas pelayanan informasi.',
        ];

        $dasarHukum = [
            'Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik;',
            'Peraturan Pemerintah Nomor 61 Tahun 2010 tentang Pelaksanaan Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik;',
            'Peraturan Menteri Dalam Negeri Nomor 3 Tahun 2017 tentang Pedoman Pengelolaan Pelayanan Informasi dan Dokumentasi di Lingkungan Kementerian Dalam Negeri dan Pemerintahan Daerah;',
            'Peraturan Komisi Informasi Nomor 1 Tahun 2013 tentang Prosedur Penyelesaian Sengketa Informasi Publik;',
            'Peraturan Komisi Informasi Nomor 1 Tahun 2021 tentang Standar Layanan Informasi Publik;',
        ];

        $li = fn (array $items) => implode('', array_map(fn ($t) => '<li>'.e($t).'</li>', $items));

        return implode('', [
            '<h1>Profil</h1>',
            '<div>'
                .'Berdasarkan amanah Pasal 13 Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik, Pemerintah Kabupaten Bekasi sebagai salah satu Badan Publik membentuk Pejabat Pengelola Informasi dan Dokumentasi (PPID) untuk melaksanakan pengelolaan dan pelayanan informasi publik di lingkungan Pemerintah Kabupaten Bekasi.'
                .'<br><br>'
                .'Menurut Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik, informasi adalah keterangan, pernyataan, gagasan, dan tanda-tanda yang mengandung nilai, makna, dan pesan, baik data, fakta maupun penjelasannya yang dapat dilihat, didengar, dan dibaca yang disajikan dalam berbagai kemasan dan format sesuai dengan perkembangan teknologi informasi dan komunikasi secara elektronik ataupun nonelektronik.'
                .'<br><br>'
                .'Informasi merupakan kebutuhan pokok setiap orang. Oleh karena itu, hak memperoleh informasi termasuk hak asasi manusia. Keterbukaan informasi publik merupakan salah satu ciri penting negara demokratis yang menjunjung tinggi kedaulatan rakyat untuk mewujudkan penyelenggaraan negara yang baik, serta menjadi sarana mengoptimalkan pengawasan publik terhadap penyelenggaraan negara dan badan publik lainnya.'
            .'</div>',
            '<h1>Tugas dan Tanggung Jawab PPID</h1>',
            '<ol>'.$li($tugas).'</ol>',
            '<h1>Dasar Hukum</h1>',
            '<ol>'.$li($dasarHukum).'</ol>',
        ]);
    }
}