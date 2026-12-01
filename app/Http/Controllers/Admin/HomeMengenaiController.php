<?php

namespace App\Http\Controllers\Admin;

class HomeMengenaiController extends HomeSectionController
{
    protected string $key       = 'mengenai';
    protected string $routeBase = 'admin.homepage.mengenai';
    protected string $heading   = 'Mengenai PPID';
    protected string $viewBase  = 'admin.homepage.mengenai'; // resources/views/admin/homepage/mengenai/
}