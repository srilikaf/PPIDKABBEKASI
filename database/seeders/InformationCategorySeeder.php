<?php

namespace Database\Seeders;

use App\Models\InformationCategory;
use Illuminate\Database\Seeder;

class InformationCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Informasi Berkala',
                'slug' => 'informasi-berkala',
                'description' => 'Informasi yang wajib disediakan dan diumumkan secara berkala.',
                'icon' => 'calendar',
            ],
            [
                'name' => 'Informasi Serta Merta',
                'slug' => 'informasi-serta-merta',
                'description' => 'Informasi yang wajib diumumkan secara serta-merta.',
                'icon' => 'alert-circle',
            ],
            [
                'name' => 'Informasi Setiap Saat',
                'slug' => 'informasi-setiap-saat',
                'description' => 'Informasi yang wajib tersedia setiap saat.',
                'icon' => 'file-text',
            ],
            [
                'name' => 'Informasi Dikecualikan',
                'slug' => 'informasi-dikecualikan',
                'description' => 'Informasi yang dikecualikan berdasarkan ketentuan peraturan perundang-undangan.',
                'icon' => 'lock',
            ],
        ];

        foreach ($categories as $category) {
            InformationCategory::updateOrCreate(
                ['slug' => $category['slug']],
                array_merge($category, ['is_active' => true])
            );
        }
    }
}
