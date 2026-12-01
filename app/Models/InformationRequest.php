<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class InformationRequest extends Model
{
    public const STATUSES = [
        'submitted'  => 'Baru diterima',
        'processing' => 'Sedang diproses',
        'completed'  => 'Selesai',
        'rejected'   => 'Ditolak',
    ];

    public const DELIVERY_METHODS = [
        'email'    => 'Email',
        'langsung' => 'Diambil langsung',
        'pos'      => 'Pos / kurir',
    ];

    protected $fillable = [
        'tracking_code', 'applicant_name', 'email', 'phone', 'address',
        'information_requested', 'purpose', 'delivery_method', 'status',
        'admin_notes', 'response_file', 'submitted_at', 'completed_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (InformationRequest $r) {
            if (empty($r->tracking_code)) {
                do {
                    $code = 'PI-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
                } while (static::where('tracking_code', $code)->exists());

                $r->tracking_code = $code;
            }

            $r->submitted_at ??= now();
        });
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getResponseFileUrlAttribute(): ?string
    {
        return $this->response_file ? Storage::disk('public')->url($this->response_file) : null;
    }
}