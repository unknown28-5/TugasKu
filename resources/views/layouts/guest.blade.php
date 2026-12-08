<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-base-200 font-sans antialiased">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-12">

        <div class="mb-8 flex items-center gap-2.5">
            <span class="flex size-10 items-center justify-center rounded-xl bg-primary text-primary-content">
                <x-icon name="check-circle" class="size-6" />
            </span>
            <span class="text-2xl font-extrabold tracking-tight">{{ config('app.name') }}</span>
        </div>

        <div class="w-full max-w-sm">
            <div class="mb-6 text-center">
                <h1 class="text-xl font-bold">@yield('heading')</h1>
                <p class="mt-1 text-sm text-base-content/60">@yield('subtitle')</p>
            </div>

            <div class="card border border-base-content/10 shadow-sm">
                <div class="card-body gap-5 p-6 sm:p-8">
                    @yield('content')
                </div>
            </div>

            <p class="mt-6 text-center text-sm text-base-content/60">
                @yield('footer')
            </p>
        </div>
    </div>
</body>
</html>