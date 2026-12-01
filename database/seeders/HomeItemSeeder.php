<?php

namespace Database\Seeders;

use App\Models\HomeItem;
use Illuminate\Database\Seeder;

class HomeItemSeeder extends Seeder
{
    /** Isi awal ikon bulat di beranda. Aman dijalankan berulang (tidak menggandakan). */
    public function run(): void
    {
        $data = [
            'informasi' => [
                ['daftar',       'Daftar Informasi Publik', '/informasi-publik'],
                ['berkala',      'Informasi Berkala',       '/informasi-publik/berkala'],
                ['setiap-saat',  'Informasi Setiap Saat',   '/informasi-publik/setiap-saat'],
                ['serta-merta',  'Informasi Serta Merta',   '/informasi-publik/serta-merta'],
                ['dikecualikan', 'Informasi Dikecualikan',  '/informasi-publik/dikecualikan'],
            ],
            'layanan' => [
                // Tautan "#" = belum ada halamannya; ubah dari admin setelah halamannya dibuat.
                ['mekanisme', 'Mekanisme Pelayanan Informasi Publik',  '/standar-layanan-informasi-publik'],
                ['keberatan', 'Pengajuan Keberatan Informasi',         '#'],
                ['upaya',     'Upaya Tidak Ditanggapi Atas Keberatan', '/standar-layanan-informasi-publik'],
                ['pelaksana', 'PPID Pelaksana',                        '#'],
            ],
        ];

        foreach ($data as $group => $items) {
            foreach ($items as $i => [$key, $title, $url]) {
                HomeItem::firstOrCreate(
                    ['group' => $group, 'key' => $key],
                    ['title' => $title, 'url' => $url, 'sort_order' => $i + 1]
                );
            }
        }
    }
}