<?php

namespace App\Http\Controllers\Admin;

class HomeCtaController extends HomeSectionController
{
    protected string $key       = 'cta';
    protected string $routeBase = 'admin.homepage.permohonan';
    protected string $heading   = 'Ajukan Permohonan (Beranda)';
    protected string $viewBase  = 'admin.homepage.permohonan'; // resources/views/admin/homepage/permohonan/
}