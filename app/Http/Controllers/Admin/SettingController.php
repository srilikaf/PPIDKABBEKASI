<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        return view('admin.pengaturan.edit', ['s' => Setting::allValues()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'alamat'      => ['required', 'string', 'max:500'],
            'telp'        => ['nullable', 'string', 'max:40'],
            'email'       => ['required', 'email', 'max:150'],
            'whatsapp'    => ['nullable', 'regex:/^62[0-9]{8,13}$/'],
            'jam_singkat' => ['nullable', 'string', 'max:100'],
            'jam_layanan' => ['nullable', 'string', 'max:1000'],
            'facebook'    => ['nullable', 'url', 'max:255'],
            'instagram'   => ['nullable', 'url', 'max:255'],
            'x'           => ['nullable', 'url', 'max:255'],
            'youtube'     => ['nullable', 'url', 'max:255'],
            'footer_teks' => ['nullable', 'string', 'max:300'],
            'hak_cipta'   => ['nullable', 'string', 'max:100'],
        ], [
            'whatsapp.regex' => 'Nomor WhatsApp harus diawali 62 tanpa tanda + atau spasi, contoh 628123456789.',
        ], [
            'telp' => 'telepon', 'jam_singkat' => 'jam layanan singkat', 'jam_layanan' => 'jam layanan',
            'footer_teks' => 'teks footer', 'hak_cipta' => 'hak cipta',
        ]);

        Setting::saveMany($data);

        return redirect()->route('admin.pengaturan')->with('success', 'Pengaturan berhasil disimpan.');
    }
}