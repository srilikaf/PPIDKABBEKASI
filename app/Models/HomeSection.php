<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeSection extends Model
{
    protected $fillable = ['key', 'eyebrow', 'title', 'body', 'button_text', 'button_url', 'image'];

    /** Gambar bawaan (di folder public) bila admin belum mengunggah gambar. */
    private const DEFAULT_IMAGES = [
        'mengenai' => 'images/mengenai-ppid.jpg',
    ];

    public static function byKey(string $key): ?self
    {
        return static::where('key', $key)->first();
    }

    public function getImageUrlAttribute(): ?string
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }

        $default = self::DEFAULT_IMAGES[$this->key] ?? null;

        return ($default && file_exists(public_path($default))) ? asset($default) : null;
    }

    public function getButtonLinkAttribute(): string
    {
        $url = trim((string) $this->button_url);

        if ($url === '' || $url === '#') {
            return '#';
        }

        return preg_match('#^https?://#i', $url) ? $url : url($url);
    }
}