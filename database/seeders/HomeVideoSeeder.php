<?php

namespace Database\Seeders;

use App\Models\HomeVideo;
use Illuminate\Database\Seeder;

class HomeVideoSeeder extends Seeder
{
    /** Video awal beranda. Aman dijalankan berulang. */
    public function run(): void
    {
        $videos = [
            ['zoJWeA4EmlY', 'Video Layanan PPID Kabupaten Bekasi'],
            ['860QGu-liM0', 'FORUM PEMBAURAN KEBANGSAAN KAB BEKASI'],
        ];

        foreach ($videos as $i => [$id, $title]) {
            HomeVideo::firstOrCreate(
                ['youtube_id' => $id],
                ['title' => $title, 'sort_order' => $i + 1]
            );
        }
    }
}