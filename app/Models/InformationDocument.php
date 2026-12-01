<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InformationDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'information_id',
        'file_name',
        'file_path',
        'file_type',
        'file_size',
        'downloads',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'downloads' => 'integer',
    ];

    public function information(): BelongsTo
    {
        return $this->belongsTo(
            PublicInformation::class,
            'information_id'
        );
    }
}
