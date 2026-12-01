<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->filled('q'), function ($q) use ($request) {
                $s = '%' . $request->q . '%';
                $q->where(fn ($w) => $w->where('name', 'like', $s)->orWhere('email', 'like', $s));
            })
            ->when($request->filled('peran'), fn ($q) => $q->where('is_admin', $request->peran === 'admin'))
            ->orderByDesc('is_admin')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengguna.index', ['users' => $users]);
    }

    public function create()
    {
        return view('admin.pengguna.create', ['user' => new User(['is_admin' => true])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'is_admin' => ['nullable', 'boolean'],
        ], [], ['name' => 'nama', 'email' => 'email', 'password' => 'kata sandi']);

        User::create([
            'name'              => $data['name'],
            'email'             => $data['email'],
            'password'          => $data['password'], // di-hash otomatis oleh cast pada model
            'is_admin'          => $request->boolean('is_admin'),
            'email_verified_at' => now(),
        ]);

        return redirect()->route('admin.pengguna.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('admin.pengguna.edit', ['user' => $user]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'is_admin' => ['nullable', 'boolean'],
        ], [], ['name' => 'nama', 'email' => 'email', 'password' => 'kata sandi']);

        $isAdmin = $request->boolean('is_admin');

        // Akun yang sedang dipakai tidak boleh menurunkan hak admin-nya sendiri.
        if ($user->id === auth()->id()) {
            $isAdmin = true;
        }

        // Jangan sampai tidak ada admin sama sekali.
        if (! $isAdmin && $user->is_admin && User::where('is_admin', true)->count() <= 1) {
            return back()->withInput()->withErrors(['is_admin' => 'Minimal harus ada satu administrator.']);
        }

        $update = [
            'name'     => $data['name'],
            'email'    => $data['email'],
            'is_admin' => $isAdmin,
        ];

        if (! empty($data['password'])) {
            $update['password'] = $data['password'];
        }

        $user->update($update);

        return redirect()->route('admin.pengguna.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['hapus' => 'Anda tidak bisa menghapus akun yang sedang dipakai.']);
        }

        if ($user->is_admin && User::where('is_admin', true)->count() <= 1) {
            return back()->withErrors(['hapus' => 'Administrator terakhir tidak bisa dihapus.']);
        }

        $user->delete();

        return redirect()->route('admin.pengguna.index')->with('success', 'Pengguna dihapus.');
    }
}