@extends('layouts.guest')

@section('title', 'Daftar')
@section('heading', 'Buat akun baru')
@section('subtitle', 'Mulai catat tugas kuliahmu')

@section('content')
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="label-text font-semibold">Username</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                   class="input @error('name') is-invalid @enderror" placeholder="Nama Panggilan">
            @error('name') <span class="helper-text text-error">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="email" class="label-text font-semibold">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                   class="input @error('email') is-invalid @enderror" placeholder="nama@email.com">
            @error('email') <span class="helper-text text-error">{{ $message }}</span> @enderror
        </div>

        <div x-data="{ show: false }">
            <label for="password" class="label-text font-semibold">Password</label>
            <div class="input items-center gap-2 @error('password') is-invalid @enderror">
                <input id="password" name="password" required class="grow"
                       :type="show ? 'text' : 'password'" type="password" placeholder="Minimal 8 karakter">
                <button type="button" @click="show = !show" class="my-auto text-base-content/50 hover:text-primary">
                    <x-icon name="eye" class="size-5" x-show="!show" />
                    <x-icon name="eye-slash" class="size-5" x-show="show" x-cloak />
                </button>
            </div>
            @error('password') <span class="helper-text text-error">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="label-text font-semibold">Ulangi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required
                   class="input" placeholder="Ketik ulang password">
        </div>

        <button type="submit" class="btn btn-primary btn-block">Daftar</button>
    </form>
@endsection

@section('footer')
    Sudah punya akun?
    <a href="{{ route('login') }}" class="font-semibold text-primary hover:underline">Masuk</a>
@endsection