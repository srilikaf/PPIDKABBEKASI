<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PublicInformationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id'          => ['required', 'exists:information_categories,id'],
            'title'                => ['required', 'string', 'max:255'],
            'summary'              => ['nullable', 'string', 'max:1000'],
            'content'              => ['nullable', 'string'],
            'document_number'      => ['nullable', 'string', 'max:255'],
            'year'                 => ['nullable', 'integer', 'between:1990,' . (date('Y') + 1)],
            'exemption_basis'      => ['nullable', 'string'],
            'status'               => ['required', 'in:draft,published,archived'],
            'is_featured'          => ['nullable', 'boolean'],
            'published_at'         => ['nullable', 'date'],
            'documents'            => ['nullable', 'array', 'max:10'],
            'documents.*'          => ['file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar,jpg,jpeg,png', 'max:10240'],
            'remove_documents'     => ['nullable', 'array'],
            'remove_documents.*'   => ['integer'],
        ];
    }

    public function attributes(): array
    {
        return [
            'category_id'     => 'kategori',
            'title'           => 'judul',
            'summary'         => 'ringkasan',
            'content'         => 'isi informasi',
            'document_number' => 'nomor dokumen',
            'year'            => 'tahun',
            'exemption_basis' => 'dasar pengecualian',
            'status'          => 'status',
            'published_at'    => 'tanggal terbit',
            'documents'       => 'dokumen',
            'documents.*'     => 'dokumen',
        ];
    }
}