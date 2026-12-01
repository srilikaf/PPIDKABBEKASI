<?php

namespace App\Http\Controllers;

use App\Http\Requests\InformationRequestForm;
use App\Models\InformationRequest;
use Illuminate\Http\Request;

class InformationRequestController extends Controller
{
    public function create()
    {
        return view('permohonan.create');
    }

    public function store(InformationRequestForm $request)
    {
        $data = collect($request->validated())->except(['website', 'agree'])->all();

        $permohonan = InformationRequest::create($data);

        return redirect()
            ->route('permohonan.sukses')
            ->with('ticket', $permohonan->tracking_code)
            ->with('email', $permohonan->email);
    }

    public function sukses()
    {
        abort_unless(session('ticket'), 404);

        return view('permohonan.sukses', [
            'ticket' => session('ticket'),
            'email'  => session('email'),
        ]);
    }

    /** Lacak status: butuh kode pelacakan + email yang sama. */
    public function cek(Request $request)
    {
        $hasil = null;
        $dicari = $request->filled('ticket') && $request->filled('email');

        if ($dicari) {
            $hasil = InformationRequest::where('tracking_code', strtoupper(trim($request->ticket)))
                ->where('email', trim($request->email))
                ->first();
        }

        return view('permohonan.cek', ['hasil' => $hasil, 'dicari' => $dicari]);
    }
}