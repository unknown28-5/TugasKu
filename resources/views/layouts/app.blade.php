<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') - {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-base-200 font-sans antialiased">

@php
    // Daftar menu: [nama route, label]
    $menus = [
        ['dashboard', 'Beranda'],
        ['assignments.index', 'Daftar Tugas'],
    ];
@endphp

{{-- ================= NAVBAR ================= --}}
<header x-data="{ menuOpen: false }" class="sticky top-0 z-30 border-b border-base-content/10 bg-base-100/90 backdrop-blur">
    <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4">

        <div class="flex items-center gap-6">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                <span class="flex size-8 items-center justify-center rounded-lg bg-primary text-primary-content">
                    <x-icon name="check-circle" class="size-5" />
                </span>
                <span class="text-lg font-extrabold tracking-tight">{{ config('app.name') }}</span>
            </a>

            {{-- Menu (layar besar) --}}
            <nav class="hidden items-center gap-1 md:flex">
                @foreach ($menus as [$route, $label])
                    @php $active = request()->routeIs(str_replace('.index', '.*', $route)); @endphp
                    <a href="{{ route($route) }}"
                       class="rounded-lg px-3 py-2 text-sm font-semibold transition {{ $active ? 'bg-primary/10 text-primary' : 'text-base-content/70 hover:bg-base-200 hover:text-base-content' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
        </div>

        <div class="flex items-center gap-1">

            {{-- Dropdown akun --}}
            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open" class="btn btn-text btn-sm gap-2 px-2">
                    <span class="avatar avatar-placeholder">
                        <span class="bg-primary/15 text-primary size-8 rounded-full text-sm font-bold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                    </span>
                    <span class="hidden text-sm font-semibold sm:block">{{ auth()->user()->name }}</span>
                    <x-icon name="chevron-down" class="size-4 opacity-60" />
                </button>

                <div x-show="open" x-cloak @click.outside="open = false" x-transition
                     class="card absolute right-0 mt-2 w-56 border border-base-content/10 shadow-lg">
                    <ul class="menu w-full">
                        <li class="menu-title text-xs">{{ auth()->user()->email }}</li>
                        <li>
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-2">
                                <x-icon name="user" class="size-4" /> Akun saya
                            </a>
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-error flex w-full items-center gap-2">
                                    <x-icon name="logout" class="size-4" /> Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Tombol menu (HP) --}}
            <button @click="menuOpen = !menuOpen" class="btn btn-text btn-square btn-sm md:hidden" aria-label="Menu">
                <x-icon name="menu" class="size-6" x-show="!menuOpen" />
                <x-icon name="x-mark" class="size-6" x-show="menuOpen" x-cloak />
            </button>
        </div>
    </div>

    {{-- Menu (HP) --}}
    <nav x-show="menuOpen" x-cloak x-transition class="border-t border-base-content/10 px-4 py-2 md:hidden">
        @foreach ($menus as [$route, $label])
            @php $active = request()->routeIs(str_replace('.index', '.*', $route)); @endphp
            <a href="{{ route($route) }}"
               class="block rounded-lg px-3 py-2.5 text-sm font-semibold {{ $active ? 'bg-primary/10 text-primary' : 'text-base-content/70' }}">
                {{ $label }}
            </a>
        @endforeach
    </nav>
</header>

{{-- ================= KONTEN ================= --}}
<main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8">
    @if (session('success') || session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition
             class="alert alert-soft mb-6 flex items-center gap-3 {{ session('success') ? 'alert-success' : 'alert-error' }}" role="alert">
            <x-icon :name="session('success') ? 'check-circle' : 'warning'" class="size-5" />
            <span class="grow">{{ session('success') ?? session('error') }}</span>
            <button @click="show = false" aria-label="Tutup"><x-icon name="x-mark" class="size-4" /></button>
        </div>
    @endif

    @yield('content')
</main>

</body>
</html>