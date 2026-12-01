<?php

namespace App\Http\Controllers;
use App\Models\News;
use App\Models\HomepageSlide;
use App\Models\HomeItem;
use App\Models\HomeSection;
use App\Models\HomeVideo;


class HomeController extends Controller
{
    public function index()
    {
        // Konten opsional beranda. Isi nanti bila modulnya sudah ada:
        //   'videos'     => [['title' => '...', 'youtube' => 'ID_VIDEO'], ...]
        //   'infografis' => [['title' => '...', 'desc' => '...', 'image' => '...', 'url' => '#'], ...]
        //   'news'       => koleksi berita (title, slug, thumbnail, published_at)

        
        return view('home', [
            'infografis' => [],
            'news'       => News::berita()->published()->latest('published_at')->limit(3)->get(),
            'slides'     => HomepageSlide::active()->ordered()->get(),
            'informasi' => HomeItem::active('informasi')->get(),
            'layananItems' => HomeItem::active('layanan')->get(),
            'mengenai' => HomeSection::byKey('mengenai'),
            'videos' => HomeVideo::active()->get(),
            'ajakan' => HomeSection::byKey('cta'),
        ]);
    }
}