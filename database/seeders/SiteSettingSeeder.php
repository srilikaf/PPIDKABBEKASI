<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'site_name' => 'PPID Kabupaten Bekasi',
            'site_description' => 'Pejabat Pengelola Informasi dan Dokumentasi Kabupaten Bekasi',
            'office_address' => '',
            'office_phone' => '',
            'office_email' => '',
            'logo' => '',
            'favicon' => '',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::updateOrCreate(
                ['setting_key' => $key],
                ['setting_value' => $value]
            );
        }
    }
}
