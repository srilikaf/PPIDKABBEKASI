@once
@if (session('success'))
    <div id="flash-success" class="ppid-alert ppid-alert-success flex items-center justify-between gap-4 transition-opacity duration-500">
        <span>{{ session('success') }}</span>
        <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup"
                class="shrink-0 text-lg leading-none text-green-700/60 hover:text-green-800">&times;</button>
    </div>
    <script>
        setTimeout(function () {
            var el = document.getElementById('flash-success');
            if (!el) return;
            el.style.opacity = '0';
            setTimeout(function () { el.remove(); }, 500);
        }, 4000);
    </script>
@endif

@if ($errors->any())
    <div class="ppid-alert ppid-alert-error">
        <p>Periksa kembali isian formulir, ada {{ $errors->count() }} kesalahan:</p>
        <ul style="margin-top: 0.4rem; padding-left: 1.25rem; list-style: disc">
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif
@endonce