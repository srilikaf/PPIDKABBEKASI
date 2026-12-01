<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class InformationObjection extends Model
{
    public const STATUSES = [
        'submitted'  => 'Baru diterima',
        'processing' => 'Sedang diproses',
        'completed'  => 'Selesai',
        'rejected'   => 'Ditolak',
    ];

    /** Alasan keberatan menurut UU No. 14 Tahun 2008 (KIP) Pasal 35. */
    public const REASONS = [
        'ditolak'        => 'Permohonan informasi ditolak',
        'berkala'        => 'Informasi berkala tidak disediakan',
        'tidak_ditanggapi' => 'Permohonan tidak ditanggapi',
        'tidak_sesuai'   => 'Permohonan ditanggapi tidak sebagaimana yang diminta',
        'tidak_dipenuhi' => 'Permohonan tidak dipenuhi',
        'biaya'          => 'Biaya yang dikenakan tidak wajar',
        'terlambat'      => 'Informasi disampaikan melebihi waktu yang ditentukan',
    ];

    protected $fillable = [
        'tracking_code', 'applicant_name', 'email', 'phone', 'address',
        'request_code', 'reason', 'details', 'status',
        'admin_notes', 'response_file', 'submitted_at', 'completed_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (InformationObjection $r) {
            if (empty($r->tracking_code)) {
                do {
                    $code = 'KB-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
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

    public function getReasonLabelAttribute(): string
    {
        return self::REASONS[$this->reason] ?? $this->reason;
    }

    public function getResponseFileUrlAttribute(): ?string
    {
        return $this->response_file ? Storage::disk('public')->url($this->response_file) : null;
    }
}