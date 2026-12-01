<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeItem extends Model
{
    protected $fillable = ['group', 'key', 'title', 'url', 'image', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    /** Item aktif untuk satu grup, urut sesuai sort_order. */
    public function scopeActive($query, string $group)
    {
        return $query->where('group', $group)->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    /** Gambar unggahan admin; kalau kosong pakai file bawaan; terakhir maskot. */
    public function getImageUrlAttribute(): string
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }

        if ($this->key) {
            foreach (['png', 'webp', 'jpg', 'jpeg'] as $ext) {
                if (file_exists(public_path("images/{$this->group}/{$this->key}.{$ext}"))) {
                    return asset("images/{$this->group}/{$this->key}.{$ext}");
                }
            }
        }

        return asset('images/maskot.png');
    }

    /** Tautan siap pakai: path ("/berita"), URL penuh, atau "#". */
    public function getLinkAttribute(): string
    {
        $url = trim((string) $this->url);

        if ($url === '' || $url === '#') {
            return '#';
        }

        return preg_match('#^https?://#i', $url) ? $url : url($url);
    }
}