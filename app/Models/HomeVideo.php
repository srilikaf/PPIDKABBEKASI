<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeVideo extends Model
{
    protected $fillable = ['title', 'youtube_id', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Ambil ID video dari link YouTube (youtu.be, watch?v=, embed, shorts)
     * atau dari ID polos 11 karakter. Mengembalikan null jika tidak valid.
     */
    public static function extractId(?string $input): ?string
    {
        $input = trim((string) $input);

        if ($input === '') {
            return null;
        }

        if (preg_match('/^[A-Za-z0-9_-]{11}$/', $input)) {
            return $input;
        }

        if (preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/|v/))([A-Za-z0-9_-]{11})~i', $input, $m)) {
            return $m[1];
        }

        return null;
    }

    /** Dipakai di beranda lama: $v['youtube'] tetap berfungsi. */
    public function getYoutubeAttribute(): string
    {
        return $this->youtube_id;
    }

    public function getThumbnailUrlAttribute(): string
    {
        return "https://img.youtube.com/vi/{$this->youtube_id}/mqdefault.jpg";
    }

    public function getWatchUrlAttribute(): string
    {
        return "https://youtu.be/{$this->youtube_id}";
    }
}