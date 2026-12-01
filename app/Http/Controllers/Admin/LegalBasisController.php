<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LegalDocument;
use App\Models\LegalGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LegalBasisController extends Controller
{
    public function index()
    {
        return view('admin.dasar-hukum.index', [
            'groups' => LegalGroup::with('documents')->orderBy('position')->orderBy('id')->get(),
        ]);
    }

    /* ---------- Kelompok ---------- */

    public function storeGroup(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'position' => ['nullable', 'integer', 'min:0'],
        ], [], ['name' => 'nama kelompok', 'position' => 'urutan']);

        $group = LegalGroup::create([
            'name'     => $data['name'],
            'position' => $data['position'] ?? ((int) LegalGroup::max('position') + 1),
        ]);

        return $this->back($group->id, 'Kelompok berhasil ditambahkan.');
    }

    public function updateGroup(Request $request, LegalGroup $group)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'position' => ['nullable', 'integer', 'min:0'],
        ], [], ['name' => 'nama kelompok', 'position' => 'urutan']);

        $group->update([
            'name'     => $data['name'],
            'position' => $data['position'] ?? $group->position,
        ]);

        return $this->back($group->id, 'Kelompok berhasil diperbarui.');
    }

    public function destroyGroup(LegalGroup $group)
    {
        foreach ($group->documents as $document) {
            $this->deleteFile($document);
        }
        $group->delete(); // dokumen ikut terhapus (cascade)

        return $this->back(null, 'Kelompok dan seluruh dokumennya berhasil dihapus.');
    }

    /* ---------- Dokumen ---------- */

    public function storeDocument(Request $request, LegalGroup $group)
    {
        $data = $this->validateDocument($request);

        $document = $group->documents()->create([
            'title'    => $data['title'],
            'url'      => $data['url'] ?? null,
            'file'     => $request->hasFile('file') ? $request->file('file')->store('dasar-hukum', 'public') : null,
            'position' => $data['position'] ?? ((int) $group->documents()->max('position') + 1),
        ]);

        return $this->back($group->id, 'Dokumen berhasil ditambahkan.');
    }

    public function updateDocument(Request $request, LegalDocument $document)
    {
        $data = $this->validateDocument($request);

        $update = [
            'title'    => $data['title'],
            'url'      => $data['url'] ?? null,
            'position' => $data['position'] ?? $document->position,
        ];

        if ($request->hasFile('file')) {
            $this->deleteFile($document);
            $update['file'] = $request->file('file')->store('dasar-hukum', 'public');
        } elseif ($request->boolean('remove_file')) {
            $this->deleteFile($document);
            $update['file'] = null;
        }

        $document->update($update);

        return $this->back($document->legal_group_id, 'Dokumen berhasil diperbarui.');
    }

    public function destroyDocument(LegalDocument $document)
    {
        $groupId = $document->legal_group_id;
        $this->deleteFile($document);
        $document->delete();

        return $this->back($groupId, 'Dokumen berhasil dihapus.');
    }

    /* ---------- Bantuan ---------- */

    private function validateDocument(Request $request): array
    {
        return $request->validate([
            'title'        => ['required', 'string', 'max:1000'],
            'url'          => ['nullable', 'url', 'max:2048'],
            'file'         => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png', 'max:20480'],
            'position'     => ['nullable', 'integer', 'min:0'],
            'remove_file'  => ['nullable', 'boolean'],
        ], [], [
            'title' => 'judul dokumen', 'url' => 'tautan', 'file' => 'file', 'position' => 'urutan',
        ]);
    }

    private function deleteFile(LegalDocument $document): void
    {
        if ($document->file) {
            Storage::disk('public')->delete($document->file);
        }
    }

    private function back(?int $groupId, string $message)
    {
        $url = route('admin.dasar-hukum.index').($groupId ? '#grup-'.$groupId : '');

        return redirect($url)->with('success', $message);
    }
}