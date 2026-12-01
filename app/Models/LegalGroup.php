<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LegalGroup extends Model
{
    protected $fillable = ['name', 'position'];

    public function documents()
    {
        return $this->hasMany(LegalDocument::class)->orderBy('position')->orderBy('id');
    }
}