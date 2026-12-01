<?php

namespace Database\Seeders;

use App\Models\LegalGroup;
use Illuminate\Database\Seeder;

class LegalBasisSeeder extends Seeder
{
    /** Mengisi daftar awal (sama dengan yang tampil sekarang). Dilewati bila sudah ada data. */
    public function run(): void
    {
        if (LegalGroup::exists()) {
            return;
        }

        $data = [
            ['Undang-Undang Republik Indonesia', [
                ['Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik', null],
                ['Undang-Undang Nomor 25 Tahun 2009 tentang Pelayanan Publik', null],
            ]],
            ['Peraturan Pemerintah', [
                ['Peraturan Pemerintah Nomor 61 Tahun 2010 tentang Pelaksanaan Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik', null],
            ]],
            ['Peraturan Komisi Informasi', [
                ['Peraturan Komisi Informasi Pusat Republik Indonesia Nomor 1 Tahun 2013 tentang Prosedur Penyelesaian Sengketa Informasi Publik', null],
                ['Peraturan Komisi Informasi Pusat Republik Indonesia Nomor 1 Tahun 2021 tentang Standar Layanan Informasi Publik', null],
            ]],
            ['Peraturan Menteri Dalam Negeri Republik Indonesia', [
                ['Peraturan Menteri Dalam Negeri Nomor 2 Tahun 2026 tentang Pengelolaan Layanan Informasi Publik di Kementerian Dalam Negeri, Pemerintah Daerah, dan Pemerintah Desa', null],
            ]],
            ['Peraturan Pemerintah Kabupaten Bekasi', [
                ['Peraturan Bupati Bekasi Nomor 210 Tahun 2022 tentang Standar Operasional Prosedur Pelayanan Informasi Publik dan Tata Kerja Pejabat Pengelola Informasi dan Dokumentasi di Lingkungan Pemerintah Kabupaten Bekasi', null],
                ['Keputusan Bupati Bekasi Nomor Hk.02.02/kep.225-diskominfo/2023 tentang Pejabat Pengelola Informasi dan Dokumentasi di Lingkungan Pemerintah Daerah Kabupaten Bekasi', 'https://drive.google.com/file/d/1ZowagqO7QDBcSX7IzrqU3IhhaX2JyXnN/view?usp=sharing'],
                ['Draft Keputusan Bupati Bekasi tentang Pejabat Pengelola Informasi dan Dokumentasi di Lingkungan Pemerintah Kabupaten Bekasi', 'https://drive.google.com/file/d/1QA56IwdwVqLu9ljjLBi6SnD_LpVymKk3/view?usp=sharing'],
            ]],
        ];

        foreach ($data as $i => [$name, $docs]) {
            $group = LegalGroup::create(['name' => $name, 'position' => $i + 1]);
            foreach ($docs as $j => [$title, $url]) {
                $group->documents()->create(['title' => $title, 'url' => $url, 'position' => $j + 1]);
            }
        }
    }
}