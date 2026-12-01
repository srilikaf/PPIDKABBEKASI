<?php

namespace App\Http\Controllers\Admin;

class HomeKeberatanController extends HomeSectionController
{
    protected string $key       = 'keberatan';
    protected string $routeBase = 'admin.homepage.keberatan';
    protected string $heading   = 'Ajakan Keberatan (Beranda)';
    protected string $viewBase  = 'admin.homepage.keberatan'; // resources/views/admin/homepage/keberatan/

    protected function defaults(): array
    {
        return [
            'title'       => 'Keberatan atas Permohonan Informasi?',
            'body'        => 'Ajukan keberatan jika permohonan informasi Anda ditolak, tidak ditanggapi, atau tidak dipenuhi sesuai ketentuan.',
            'button_text' => 'Ajukan Keberatan',
            'button_url'  => '/pengajuan-keberatan',
        ];
    }
}