<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Plank') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-800 antialiased">
<div class="flex min-h-screen flex-col items-center justify-center bg-orange-50/60 px-4 py-10">
    <a href="{{ route('login') }}" class="mb-6 flex items-center gap-2.5">
        <span class="grid h-9 w-9 place-items-center rounded-lg bg-orange-600 text-lg font-bold text-white">P</span>
        <span class="text-xl font-bold text-gray-900">Plank</span>
    </a>

    <div class="w-full max-w-md rounded-xl border border-orange-100 bg-white px-7 py-7 shadow-sm">
        {{ $slot }}
    </div>

    <p class="mt-6 text-xs text-gray-400">Kelola tugas tim dengan papan kanban</p>
</div>
</body>
</html>
