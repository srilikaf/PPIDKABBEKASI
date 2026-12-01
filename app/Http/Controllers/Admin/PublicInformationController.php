<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PublicInformationRequest;
use App\Models\InformationCategory;
use App\Models\PublicInformation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PublicInformationController extends Controller
{
    public const STATUSES = [
        'draft'     => 'Draf',
        'published' => 'Terbit',
        'archived'  => 'Arsip',
    ];

    public function index(Request $request)
    {
        $items = PublicInformation::with('category')
            ->withCount('documents')
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = '%' . $request->q . '%';
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', $search)
                      ->orWhere('document_number', 'like', $search);
                });
            })
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->category))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = InformationCategory::orderBy('name')->get();
        $statuses   = self::STATUSES;

        return view('admin.informasi.index', compact('items', 'categories', 'statuses'));
    }

    public function create()
    {
        return view('admin.informasi.create', [
            'categories' => InformationCategory::orderBy('name')->get(),
            'statuses'   => self::STATUSES,
        ]);
    }

    public function store(PublicInformationRequest $request)
    {
        $data         = $this->payload($request);
        $data['slug'] = $this->uniqueSlug($data['title']);

        $information = PublicInformation::create($data);
        $this->storeDocuments($request, $information);

        return redirect()
            ->route('admin.informasi.index')
            ->with('success', 'Informasi publik berhasil ditambahkan.');
    }

    public function edit(PublicInformation $information)
    {
        $information->load('documents');

        return view('admin.informasi.edit', [
            'information' => $information,
            'categories'  => InformationCategory::orderBy('name')->get(),
            'statuses'    => self::STATUSES,
        ]);
    }

    public function update(PublicInformationRequest $request, PublicInformation $information)
    {
        $data = $this->payload($request);

        if ($information->title !== $data['title']) {
            $data['slug'] = $this->uniqueSlug($data['title'], $information->id);
        }

        $information->update($data);
        $this->removeDocuments($request, $information);
        $this->storeDocuments($request, $information);

        return redirect()
            ->route('admin.informasi.index')
            ->with('success', 'Informasi publik berhasil diperbarui.');
    }

    public function destroy(PublicInformation $information)
    {
        // Soft delete: data dan file dokumen tetap tersimpan.
        $information->delete();

        return redirect()
            ->route('admin.informasi.index')
            ->with('success', 'Informasi publik berhasil dihapus.');
    }

    /* ---------------------------------------------------------------- */

    private function payload(PublicInformationRequest $request): array
    {
        $data = collect($request->validated())
            ->except(['documents', 'remove_documents'])
            ->all();

        $data['is_featured'] = $request->boolean('is_featured');

        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        return $data;
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'informasi';
        $slug = $base;
        $i    = 2;

        // withTrashed: kolom slug unique juga berlaku untuk data yang sudah di-soft delete.
        while (
            PublicInformation::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    private function storeDocuments(Request $request, PublicInformation $information): void
    {
        foreach ($request->file('documents', []) as $file) {
            $originalName = $file->getClientOriginalName();
            $size         = $file->getSize();
            $mime         = $file->getClientMimeType();
            $path         = $file->store('information-documents', 'public');

            $information->documents()->create([
                'title'     => pathinfo($originalName, PATHINFO_FILENAME),
                'file_name' => $originalName,
                'file_path' => $path,
                'file_size' => $size,
                'mime_type' => $mime,
            ]);
        }
    }

    private function removeDocuments(Request $request, PublicInformation $information): void
    {
        $ids = $request->input('remove_documents', []);

        if (empty($ids)) {
            return;
        }

        $information->documents()->whereIn('id', $ids)->get()->each(function ($doc) {
            Storage::disk('public')->delete($doc->file_path);
            $doc->delete();
        });
    }
}