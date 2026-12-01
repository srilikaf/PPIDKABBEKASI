<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = ['slug', 'title', 'image', 'content'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }

    /** Ambil halaman berdasarkan slug; null jika belum ada. */
    public static function bySlug(string $slug): ?self
    {
        return static::where('slug', $slug)->first();
    }
}