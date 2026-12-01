<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@ppid.bekasikab.go.id'],
            [
                'name' => 'Administrator PPID',
                'password' => Hash::make('GantiPasswordKuat123!'),
                'is_admin' => true,
            ]
        );
    }
}