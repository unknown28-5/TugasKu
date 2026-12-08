@extends('layouts.app')

@section('title', 'Akun Saya')

@section('content')
    <div class="mx-auto max-w-2xl space-y-6">

        <div>
            <h2 class="text-2xl font-extrabold">Akun Saya</h2>
            <p class="text-sm text-base-content/60">Ubah nama panggilan, email, atau password.</p>
        </div>

        {{-- Profil --}}
        <div class="card">
            <div class="card-body lg:p-8">
                <h3 class="card-title mb-4 text-lg">Profil</h3>

                <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="name" class="label-text font-semibold">Nama Panggilan</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="input @error('name') is-invalid @enderror">
                        <span class="helper-text">Tampil di sapaan dan menu akun.</span>
                        @error('name') <span class="helper-text text-error">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="email" class="label-text font-semibold">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                               class="input @error('email') is-invalid @enderror">
                        <span class="helper-text">Email dipakai untuk login.</span>
                        @error('email') <span class="helper-text text-error">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <x-icon name="check-circle" class="size-5" /> Simpan perubahan
                    </button>
                </form>
            </div>
        </div>

        {{-- Ganti password --}}
        <div class="card">
            <div class="card-body lg:p-8">
                <h3 class="card-title mb-4 text-lg">Ganti Password</h3>

                <form method="POST" action="{{ route('profile.password') }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="label-text font-semibold">Password saat ini</label>
                        <input id="current_password" type="password" name="current_password" required
                               class="input @error('current_password') is-invalid @enderror">
                        @error('current_password') <span class="helper-text text-error">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="password" class="label-text font-semibold">Password baru</label>
                        <input id="password" type="password" name="password" required
                               class="input @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter">
                        @error('password') <span class="helper-text text-error">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="label-text font-semibold">Ulangi password baru</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required class="input">
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <x-icon name="lock" class="size-5" /> Ganti password
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection