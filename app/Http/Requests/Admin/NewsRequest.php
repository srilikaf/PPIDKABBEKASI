<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class NewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'            => ['required', 'string', 'max:255'],
            'excerpt'          => ['nullable', 'string', 'max:500'],
            'content'          => ['required', 'string'],
            'thumbnail'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_thumbnail' => ['nullable', 'boolean'],
            'status'           => ['required', 'in:draft,published,archived'],
            'published_at'     => ['nullable', 'date'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title'        => 'judul',
            'excerpt'      => 'ringkasan',
            'content'      => 'isi berita',
            'thumbnail'    => 'gambar',
            'status'       => 'status',
            'published_at' => 'tanggal terbit',
        ];
    }
}