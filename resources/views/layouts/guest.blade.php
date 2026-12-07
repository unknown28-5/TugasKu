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
<body class="min-h-screen bg-gradient-to-br from-secondary via-secondary to-primary font-sans antialiased">
    <div class="flex min-h-screen items-center justify-center px-4 py-12">
        <div class="w-full max-w-md">

            <div class="mb-8 text-center text-white">
                <div class="mx-auto mb-4 flex size-14 items-center justify-center rounded-2xl bg-white/15 ring-1 ring-white/30">
                    <x-icon name="check-circle" class="size-8" />
                </div>
                <h1 class="text-2xl font-extrabold tracking-tight">TugasKu</h1>
                <p class="mt-1 text-sm text-white/80">@yield('subtitle')</p>
            </div>

            <div class="card shadow-2xl">
                <div class="card-body gap-5 p-8">
                    @yield('content')
                </div>
            </div>

            <p class="mt-6 text-center text-sm text-white/80">
                @yield('footer')
            </p>
        </div>
    </div>
</body>
</html>