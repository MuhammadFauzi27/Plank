{{-- Pemakaian: <x-plank-layout title="..."> ...konten... </x-plank-layout> --}}
@props(["title" => "Plank"])
<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>
    @vite(["resources/css/app.css", "resources/js/app.js"])
</head>
<body class="bg-white font-sans text-gray-800 antialiased">
<div class="flex min-h-screen">
    <aside class="hidden w-56 shrink-0 border-r border-gray-200 bg-white p-3 md:block">
        <div class="mb-6 px-3 pt-2 text-lg font-bold">Plank</div>

        <p class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wide text-gray-400">Workspace</p>
        <x-sidebar-link href="#">Boards</x-sidebar-link>
        <x-sidebar-link href="#">Anggota Tim</x-sidebar-link>

        <p class="mt-6 px-3 pb-1 text-[11px] font-semibold uppercase tracking-wide text-gray-400">Board Favorit</p>
        {{ $sidebar ?? "" }}
    </aside>

    <div class="min-w-0 flex-1 bg-gray-50">
        {{ $slot }}
    </div>
</div>
@stack("scripts")
</body>
</html>
