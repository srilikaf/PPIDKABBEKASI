<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk - PPID Kabupaten Bekasi</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif; background: #f6f7f9; }
    </style>
</head>
<body class="min-h-screen text-slate-700 antialiased">

<div class="flex min-h-screen flex-col items-center justify-center px-4 py-10">

    <!-- Logo -->
    <a href="{{ Route::has('home') ? route('home') : '/' }}" class="mb-8 flex flex-col items-center gap-3 text-center">
        @if (file_exists(public_path('images/logo-ppid.png')))
            <img src="{{ asset('images/logo-ppid.png') }}" alt="Logo PPID" class="h-16 w-16 object-contain">
        @else
            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-600 text-xl font-bold text-white">P</span>
        @endif
        <span class="leading-tight">
            <span class="block text-base font-semibold text-slate-800">PPID Kabupaten Bekasi</span>
            <span class="block text-xs text-slate-400">Panel Administrator</span>
        </span>
    </a>

    <!-- Kartu login -->
    <div class="w-full max-w-sm rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <h1 class="text-xl font-semibold text-slate-900">Masuk</h1>
        <p class="mt-1 text-sm text-slate-500">Gunakan akun administrator Anda.</p>

        @if (session('status'))
            <div class="mt-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5">
            @csrf

            <div>
                <label for="email" class="text-sm font-medium text-slate-700">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       required autofocus autocomplete="username" placeholder="nama@email.com"
                       class="mt-1.5 block w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2
                              {{ $errors->has('email') ? 'border-red-300 focus:border-red-400 focus:ring-red-500/20' : 'border-slate-300 focus:border-blue-500 focus:ring-blue-500/20' }}">
                @error('email')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <div class="flex items-center justify-between">
                    <label for="password" class="text-sm font-medium text-slate-700">Kata Sandi</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs text-blue-600 hover:underline">Lupa kata sandi?</a>
                    @endif
                </div>
                <div class="relative mt-1.5">
                    <input id="password" type="password" name="password"
                           required autocomplete="current-password" placeholder="••••••••"
                           class="block w-full rounded-lg border bg-white py-2.5 pl-3.5 pr-11 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2
                                  {{ $errors->has('password') ? 'border-red-300 focus:border-red-400 focus:ring-red-500/20' : 'border-slate-300 focus:border-blue-500 focus:ring-blue-500/20' }}">
                    <button type="button" id="toggle-pass" aria-label="Tampilkan kata sandi"
                            class="absolute right-2 top-1/2 -translate-y-1/2 rounded-md p-1.5 text-slate-400 hover:text-slate-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <label for="remember_me" class="inline-flex cursor-pointer items-center gap-2">
                <input id="remember_me" type="checkbox" name="remember"
                       class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                <span class="text-sm text-slate-600">Ingat saya</span>
            </label>

            <button type="submit"
                    class="inline-flex h-11 w-full items-center justify-center rounded-lg bg-blue-600 text-sm font-medium text-white transition hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">
                Masuk
            </button>
        </form>
    </div>

    <p class="mt-8 text-xs text-slate-400">&copy; {{ date('Y') }} PPID Kabupaten Bekasi</p>
</div>

<script>
    const pass = document.getElementById('password');
    document.getElementById('toggle-pass').addEventListener('click', () => {
        pass.type = pass.type === 'password' ? 'text' : 'password';
    });
</script>
</body>
</html>