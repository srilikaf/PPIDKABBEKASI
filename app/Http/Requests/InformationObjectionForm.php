<?php

namespace App\Http\Requests;

use App\Models\InformationObjection;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InformationObjectionForm extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'applicant_name' => ['required', 'string', 'max:150'],
            'email'          => ['required', 'email', 'max:150'],
            'phone'          => ['required', 'string', 'regex:/^[0-9+\-\s()]{6,20}$/'],
            'address'        => ['required', 'string', 'max:500'],
            'request_code'   => ['nullable', 'string', 'max:50'],
            'reason'         => ['required', Rule::in(array_keys(InformationObjection::REASONS))],
            'details'        => ['required', 'string', 'min:10', 'max:3000'],
            'website'        => ['prohibited'], // jebakan spam
            'agree'          => ['accepted'],
        ];
    }

    public function attributes(): array
    {
        return [
            'applicant_name' => 'nama',
            'phone'          => 'nomor telepon',
            'address'        => 'alamat',
            'request_code'   => 'nomor registrasi permohonan',
            'reason'         => 'alasan keberatan',
            'details'        => 'uraian keberatan',
            'agree'          => 'pernyataan persetujuan',
        ];
    }

    public function messages(): array
    {
        return [
            'website.prohibited' => 'Pengajuan ditolak.',
            'agree.accepted'     => 'Anda harus menyetujui pernyataan di bawah formulir.',
        ];
    }
}