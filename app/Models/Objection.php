<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Objection extends Model
{
    use HasFactory;

    protected $fillable = [
        'request_id',
        'objection_number',
        'applicant_name',
        'email',
        'phone',
        'reason',
        'description',
        'status',
        'admin_response',
        'submitted_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
    ];

    public function informationRequest(): BelongsTo
    {
        return $this->belongsTo(
            InformationRequest::class,
            'request_id'
        );
    }
}
