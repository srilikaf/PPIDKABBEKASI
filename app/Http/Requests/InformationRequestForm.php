<?php

namespace App\Http\Requests;

use App\Models\InformationRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InformationRequestForm extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'applicant_name'        => ['required', 'string', 'max:150'],
            'email'                 => ['required', 'email', 'max:150'],
            'phone'                 => ['required', 'string', 'regex:/^[0-9+\-\s()]{6,20}$/'],
            'address'               => ['required', 'string', 'max:500'],
            'information_requested' => ['required', 'string', 'min:10', 'max:2000'],
            'purpose'               => ['required', 'string', 'min:5', 'max:1000'],
            'delivery_method'       => ['required', Rule::in(array_keys(InformationRequest::DELIVERY_METHODS))],
            'website'               => ['prohibited'], // jebakan spam, harus kosong
            'agree'                 => ['accepted'],
        ];
    }

    public function attributes(): array
    {
        return [
            'applicant_name'        => 'nama',
            'phone'                 => 'nomor telepon',
            'address'               => 'alamat',
            'information_requested' => 'rincian informasi yang dibutuhkan',
            'purpose'               => 'tujuan penggunaan informasi',
            'delivery_method'       => 'cara mendapatkan informasi',
            'agree'                 => 'pernyataan persetujuan',
        ];
    }

    public function messages(): array
    {
        return [
            'website.prohibited' => 'Permohonan ditolak.',
            'agree.accepted'     => 'Anda harus menyetujui pernyataan di bawah formulir.',
        ];
    }
}