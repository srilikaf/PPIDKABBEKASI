<?php

namespace App\Http\Controllers\Admin;

class HomeLayananController extends HomeItemController
{
    protected string $group     = 'layanan';
    protected string $routeBase = 'admin.homepage.layanan';
    protected string $heading   = 'Layanan Informasi (Beranda)';

    // Memakai view yang sama dengan bagian Informasi Publik (admin/homepage/informasi).
    protected string $viewBase = 'admin.homepage.layanan';
}