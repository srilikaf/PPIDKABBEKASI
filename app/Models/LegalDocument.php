<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LegalDocument extends Model
{
    protected $fillable = ['legal_group_id', 'title', 'url', 'file', 'position'];

    public function group()
    {
        return $this->belongsTo(LegalGroup::class, 'legal_group_id');
    }

    /** Tautan unduhan: file yang diunggah lebih diutamakan daripada tautan luar. */
    public function getDownloadUrlAttribute(): ?string
    {
        return $this->file ? asset('storage/'.$this->file) : ($this->url ?: null);
    }
}