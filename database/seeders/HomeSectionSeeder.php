<?php

namespace Database\Seeders;

use App\Models\HomeSection;
use Illuminate\Database\Seeder;

class HomeSectionSeeder extends Seeder
{
   /** Isi awal bagian-bagian beranda. Aman dijalankan berulang. */
    public function run(): void
    {
        HomeSection::firstOrCreate(['key' => 'mengenai'], [
            'eyebrow'     => 'Informasi Singkat',
            'title'       => 'Mengenai PPID',
            'body'        => '<p>PPID adalah singkatan dari Pejabat Pengelola Informasi dan Dokumentasi, yang berfungsi sebagai pengelola dan penyampai dokumen yang dimiliki oleh badan publik sesuai amanat Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik.</p>',
            'button_text' => 'Baca Selengkapnya',
            'button_url'  => '/profil-ppid',
        ]);
 
        HomeSection::firstOrCreate(['key' => 'cta'], [
            'title'       => 'Belum Menemukan Informasi Yang Anda Butuhkan?',
            'button_text' => 'Ajukan Permohonan Informasi',
            'button_url'  => '#', // ubah dari admin setelah halaman permohonan dibuat
        ]);
    }
}