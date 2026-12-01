<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InformationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class InformationRequestController extends Controller
{
    public function index(Request $request)
    {
        $items = InformationRequest::query()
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

        return view('admin.permohonan.index', [
            'items'    => $items,
            'statuses' => InformationRequest::STATUSES,
        ]);
    }

    public function show(InformationRequest $permohonan)
    {
        return view('admin.permohonan.show', [
            'p'        => $permohonan,
            'statuses' => InformationRequest::STATUSES,
        ]);
    }

    public function update(Request $request, InformationRequest $permohonan)
    {
        $data = $request->validate([
            'status'        => ['required', Rule::in(array_keys(InformationRequest::STATUSES))],
            'admin_notes'   => ['nullable', 'string', 'max:5000'],
            'response_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,zip', 'max:10240'],
            'remove_file'   => ['nullable', 'boolean'],
        ], [], ['status' => 'status', 'admin_notes' => 'tanggapan', 'response_file' => 'berkas jawaban']);

        unset($data['response_file'], $data['remove_file']);

        if ($request->hasFile('response_file')) {
            if ($permohonan->response_file) {
                Storage::disk('public')->delete($permohonan->response_file);
            }
            $data['response_file'] = $request->file('response_file')->store('permohonan-jawaban', 'public');
        } elseif ($request->boolean('remove_file') && $permohonan->response_file) {
            Storage::disk('public')->delete($permohonan->response_file);
            $data['response_file'] = null;
        }

        if (in_array($data['status'], ['completed', 'rejected'], true)) {
            $data['completed_at'] = $permohonan->completed_at ?? now();
        } else {
            $data['completed_at'] = null;
        }

        $permohonan->update($data);

        return redirect()->route('admin.permohonan.show', $permohonan)->with('success', 'Permohonan berhasil diperbarui.');
    }

    public function destroy(InformationRequest $permohonan)
    {
        if ($permohonan->response_file) {
            Storage::disk('public')->delete($permohonan->response_file);
        }
        $permohonan->delete();

        return redirect()->route('admin.permohonan.index')->with('success', 'Permohonan dihapus.');
    }
}