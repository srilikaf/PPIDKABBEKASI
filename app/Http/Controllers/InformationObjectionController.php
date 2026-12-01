<?php

namespace App\Http\Controllers;

use App\Http\Requests\InformationObjectionForm;
use App\Models\InformationObjection;
use Illuminate\Http\Request;

class InformationObjectionController extends Controller
{
    public function create()
    {
        return view('keberatan.create');
    }

    public function store(InformationObjectionForm $request)
    {
        $data = collect($request->validated())->except(['website', 'agree'])->all();

        $keberatan = InformationObjection::create($data);

        return redirect()
            ->route('keberatan.sukses')
            ->with('ticket', $keberatan->tracking_code)
            ->with('email', $keberatan->email);
    }

    public function sukses()
    {
        abort_unless(session('ticket'), 404);

        return view('keberatan.sukses', [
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
            $hasil = InformationObjection::where('tracking_code', strtoupper(trim($request->ticket)))
                ->where('email', trim($request->email))
                ->first();
        }

        return view('keberatan.cek', ['hasil' => $hasil, 'dicari' => $dicari]);
    }
}