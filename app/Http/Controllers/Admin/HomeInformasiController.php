<?php

namespace App\Http\Controllers\Admin;

class HomeInformasiController extends HomeItemController
{
    protected string $group     = 'informasi';
    protected string $routeBase = 'admin.homepage.informasi';
    protected string $heading   = 'Informasi Publik (Beranda)';
    protected string $viewBase  = 'admin.homepage.informasi'; // resources/views/admin/homepage/informasi/
}