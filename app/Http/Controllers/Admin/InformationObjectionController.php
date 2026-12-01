<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InformationObjection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class InformationObjectionController extends Controller
{
    public function index(Request $request)
    {
        $items = InformationObjection::query()
            ->when($request->filled('q'), function ($q) use ($request) {
                $s = '%' . $request->q . '%';
                $q->where(fn ($w) => $w->where('tracking_code', 'like', $s)
                    ->orWhere('applicant_name', 'like', $s)
                    ->orWhere('email', 'like', $s));
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.keberatan.index', [
            'items'    => $items,
            'statuses' => InformationObjection::STATUSES,
        ]);
    }

    public function show(InformationObjection $keberatan)
    {
        return view('admin.keberatan.show', [
            'p'        => $keberatan,
            'statuses' => InformationObjection::STATUSES,
        ]);
    }

    public function update(Request $request, InformationObjection $keberatan)
    {
        $data = $request->validate([
            'status'        => ['required', Rule::in(array_keys(InformationObjection::STATUSES))],
            'admin_notes'   => ['nullable', 'string', 'max:5000'],
            'response_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,zip', 'max:10240'],
            'remove_file'   => ['nullable', 'boolean'],
        ], [], ['status' => 'status', 'admin_notes' => 'tanggapan', 'response_file' => 'berkas jawaban']);

        unset($data['response_file'], $data['remove_file']);

        if ($request->hasFile('response_file')) {
            if ($keberatan->response_file) {
                Storage::disk('public')->delete($keberatan->response_file);
            }
            $data['response_file'] = $request->file('response_file')->store('keberatan-jawaban', 'public');
        } elseif ($request->boolean('remove_file') && $keberatan->response_file) {
            Storage::disk('public')->delete($keberatan->response_file);
            $data['response_file'] = null;
        }

        $data['completed_at'] = in_array($data['status'], ['completed', 'rejected'], true)
            ? ($keberatan->completed_at ?? now())
            : null;

        $keberatan->update($data);

        return redirect()->route('admin.keberatan.show', $keberatan)->with('success', 'Keberatan berhasil diperbarui.');
    }

    public function destroy(InformationObjection $keberatan)
    {
        if ($keberatan->response_file) {
            Storage::disk('public')->delete($keberatan->response_file);
        }
        $keberatan->delete();

        return redirect()->route('admin.keberatan.index')->with('success', 'Keberatan dihapus.');
    }
}