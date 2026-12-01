<div class="ppid-form-grid">
    <div class="ppid-form-main">
        <section class="ppid-card ppid-fields">
            <div>
                <label for="name" class="ppid-label">Nama <span class="text-red-500">*</span></label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="ppid-input">
                @error('name') <p class="ppid-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="ppid-label">Email <span class="text-red-500">*</span></label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="off" class="ppid-input">
                @error('email') <p class="ppid-error">{{ $message }}</p> @enderror
            </div>

            <div class="grid sm:grid-cols-2" style="gap: 1rem">
                <div>
                    <label for="password" class="ppid-label">
                        Kata Sandi @if (! $user->exists) <span class="text-red-500">*</span> @endif
                    </label>
                    <input id="password" type="password" name="password" autocomplete="new-password" {{ $user->exists ? '' : 'required' }} class="ppid-input">
                    @if ($user->exists)
                        <p class="ppid-hint">Kosongkan jika tidak ingin mengubah kata sandi.</p>
                    @else
                        <p class="ppid-hint">Minimal 8 karakter.</p>
                    @endif
                    @error('password') <p class="ppid-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="ppid-label">Ulangi Kata Sandi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" class="ppid-input">
                </div>
            </div>
        </section>
    </div>

    <div class="ppid-form-side">
        <section class="ppid-card ppid-fields">
            <div>
                <p class="ppid-label">Hak akses</p>

                @php $self = $user->exists && $user->id === auth()->id(); @endphp

                <label class="ppid-check-row" style="margin-top:0.6rem">
                    <input type="checkbox" name="is_admin" value="1" class="ppid-check"
                           @checked(old('is_admin', $user->is_admin)) @disabled($self)>
                    Administrator
                </label>
                @if ($self)
                    <input type="hidden" name="is_admin" value="1">
                    <p class="ppid-hint">Anda tidak bisa mengubah hak akses akun yang sedang dipakai.</p>
                @else
                    <p class="ppid-hint">Hanya administrator yang dapat masuk ke panel admin.</p>
                @endif
                @error('is_admin') <p class="ppid-error">{{ $message }}</p> @enderror
            </div>
        </section>

        <div class="ppid-form-actions">
            <button type="submit" class="ppid-btn ppid-btn-primary">Simpan</button>
            <a href="{{ route('admin.pengguna.index') }}" class="ppid-btn ppid-btn-outline">Batal</a>
        </div>
    </div>
</div>