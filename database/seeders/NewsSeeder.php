<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class NewsSeeder extends Seeder
{
    /** Berita dummy untuk melihat tampilan. Aman dijalankan berulang (tidak menggandakan). */
    public function run(): void
    {
        $items = [
            ['PPID Kabupaten Bekasi Gelar Sosialisasi Layanan Informasi Publik kepada Perangkat Daerah', 'Dinas Komunikasi dan Informatika melalui PPID Kabupaten Bekasi menggelar sosialisasi layanan informasi publik yang diikuti PPID Pelaksana dari seluruh perangkat daerah.', 2026, 10, 28, 342],
            ['Kabupaten Bekasi Siap Ikuti Monitoring dan Evaluasi Keterbukaan Informasi Publik 2026', 'Pemerintah Kabupaten Bekasi menyiapkan dokumen dan bukti dukung untuk mengikuti monitoring dan evaluasi keterbukaan informasi publik tahun 2026.', 2026, 10, 15, 287],
            ['Rapat Koordinasi PPID Bahas Pemutakhiran Daftar Informasi Publik', 'Rapat koordinasi membahas pemutakhiran Daftar Informasi Publik (DIP) serta pengujian konsekuensi untuk informasi yang dikecualikan.', 2026, 9, 30, 198],
            ['Bimtek Pengelolaan Informasi dan Dokumentasi Bagi Admin Website Perangkat Daerah', 'Bimbingan teknis diikuti admin website perangkat daerah agar informasi berkala dapat diunggah tepat waktu dan sesuai standar.', 2026, 9, 12, 156],
            ['Layanan Permohonan Informasi Publik Kini Dapat Diakses Secara Online', 'Masyarakat dapat mengajukan permohonan informasi publik melalui website PPID tanpa harus datang langsung ke kantor.', 2026, 8, 25, 421],
            ['Peringatan Hari Hak untuk Tahu Sedunia, PPID Ajak Masyarakat Aktif Cari Informasi', 'PPID Kabupaten Bekasi mengajak masyarakat memanfaatkan hak memperoleh informasi publik secara bertanggung jawab.', 2026, 8, 3, 133],
            ['Sinergi PPID Utama dan PPID Pelaksana Perkuat Tata Kelola Informasi', 'Penguatan koordinasi antara PPID Utama dan PPID Pelaksana dilakukan untuk mempercepat pelayanan informasi kepada masyarakat.', 2026, 7, 18, 244],
            ['Penyusunan Standar Operasional Prosedur Layanan Informasi Publik Diperbarui', 'SOP layanan informasi publik diperbarui agar sesuai dengan ketentuan terbaru dan memudahkan pemohon informasi.', 2026, 6, 20, 175],
            ['Tim PPID Kunjungi Perangkat Daerah untuk Verifikasi Informasi Berkala', 'Verifikasi dilakukan untuk memastikan informasi berkala, informasi setiap saat, dan informasi serta merta tersedia dan mutakhir.', 2026, 5, 9, 102],
            ['Edukasi Anti Hoaks: Pentingnya Memperoleh Informasi dari Sumber Resmi', 'PPID mengimbau masyarakat memeriksa kebenaran informasi dan merujuk pada kanal resmi pemerintah daerah.', 2026, 4, 14, 89],
            ['PPID Kabupaten Bekasi Terima Kunjungan Studi Tiru Pengelolaan Informasi Publik', 'Kunjungan studi tiru membahas praktik baik pengelolaan website PPID dan pelayanan permohonan informasi.', 2026, 3, 6, 67],
            ['Evaluasi Layanan Informasi Publik Semester I Tahun 2026', 'Evaluasi mencakup jumlah permohonan, waktu penyelesaian, serta tingkat kepuasan pemohon informasi.', 2026, 1, 22, 54],
            ['Laporan Layanan Informasi Publik Tahun 2025 Telah Dipublikasikan', 'Laporan tahunan layanan informasi publik tahun 2025 dapat diakses melalui menu Informasi Berkala.', 2025, 12, 19, 310],
            ['Pelatihan Petugas Layanan Informasi Tingkatkan Kualitas Pelayanan Publik', 'Petugas layanan informasi mengikuti pelatihan komunikasi pelayanan dan penanganan permohonan informasi.', 2025, 11, 5, 120],
        ];

        foreach ($items as $n => [$title, $excerpt, $y, $m, $d, $views]) {
            $slug = Str::slug($title);

            News::updateOrCreate(['slug' => $slug], [
                'title'        => $title,
                'excerpt'      => $excerpt,
                'content'      => "<p>{$excerpt}</p>"
                    . '<p>Kegiatan ini merupakan bagian dari upaya Pemerintah Kabupaten Bekasi mewujudkan pelayanan informasi publik yang cepat, tepat, dan transparan sesuai amanat Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik.</p>'
                    . '<p>Masyarakat yang membutuhkan informasi lebih lanjut dapat menghubungi PPID Kabupaten Bekasi melalui kanal layanan yang tersedia.</p>',
                'thumbnail'    => 'news/berita-' . ($n + 1) . '.jpg',
                'type'         => 'berita',
                'status'       => 'published',
                'views'        => $views,
                'published_at' => now()->setDate($y, $m, $d)->setTime(random_int(8, 16), random_int(0, 59), random_int(0, 59)),
            ]);
        }
    }
}
