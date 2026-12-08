@extends('layouts.guest')

@section('title', 'Masuk')
@section('heading', 'Selamat datang kembali')
@section('subtitle', 'Masuk untuk melihat tugasmu')

@section('content')
    @if ($errors->any())
        <div class="alert alert-soft alert-error flex items-start gap-3 text-sm" role="alert">
            <x-icon name="warning" class="size-5 shrink-0" />
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="label-text font-semibold">Email</label>
            <div class="input items-center gap-2">
                <x-icon name="envelope" class="my-auto size-5 shrink-0 text-base-content/50" />
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="grow" placeholder="nama@email.com">
            </div>
        </div>

        <div x-data="{ show: false }">
            <label for="password" class="label-text font-semibold">Password</label>
            <div class="input items-center gap-2">
                <x-icon name="lock" class="my-auto size-5 shrink-0 text-base-content/50" />
                <input id="password" name="password" required class="grow"
                       :type="show ? 'text' : 'password'" type="password" placeholder="••••••••">
                <button type="button" @click="show = !show" class="my-auto text-base-content/50 hover:text-primary">
                    <x-icon name="eye" class="size-5" x-show="!show" />
                    <x-icon name="eye-slash" class="size-5" x-show="show" x-cloak />
                </button>
            </div>
        </div>

        <label class="flex items-center gap-2">
            <input type="checkbox" name="remember" class="checkbox checkbox-primary checkbox-sm">
            <span class="label-text">Ingat saya</span>
        </label>

        <button type="submit" class="btn btn-primary btn-block">Masuk</button>
    </form>
@endsection

@section('footer')
    Belum punya akun?
    <a href="{{ route('register') }}" class="font-semibold text-primary hover:underline">Daftar sekarang</a>
@endsection