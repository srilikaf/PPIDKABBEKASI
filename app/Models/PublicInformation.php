<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PublicInformation extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'public_information';

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'summary',
        'content',
        'document_number',
        'year',
        'exemption_basis',
        'status',
        'is_featured',
        'views',
        'published_at',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'views' => 'integer',
        'published_at' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(
            InformationCategory::class,
            'category_id'
        );
    }

    public function documents(): HasMany
    {
        return $this->hasMany(
            InformationDocument::class,
            'information_id'
        );
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->where(function ($q) {
                $q->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }
}
