{{-- Pemakaian: <x-plank-layout title="..."> ...konten... </x-plank-layout>
     Slot opsional: sidebar (default: semua board milik/diikuti user)
     Prop opsional: searchRoute (nama route tujuan form pencarian di header) --}}
@props(["title" => "Plank", "searchRoute" => "boards.index"])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>
    @vite(["resources/css/app.css", "resources/js/app.js"])
</head>
<body class="bg-white font-sans text-gray-800 antialiased">
<div class="flex min-h-screen">

    {{-- SIDEBAR --}}
    <aside class="sticky top-0 hidden h-screen w-56 shrink-0 flex-col border-r border-gray-200 bg-white p-3 md:flex">
        <a href="{{ route("boards.index") }}" class="mb-6 px-3 pt-2 text-lg font-bold text-gray-900">Plank</a>

        <div class="flex items-center justify-between px-3 pb-1">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-gray-400">Workspace</p>
            <button type="button" x-data @click="$dispatch('open-modal', 'create-board')"
                    class="text-gray-400 hover:text-orange-600" aria-label="Buat board baru">+</button>
        </div>
        <x-sidebar-link :href="route('boards.index')" :active="request()->routeIs('boards.index')">Boards</x-sidebar-link>
        <x-sidebar-link :href="route('members.index')" :active="request()->routeIs('members.*')">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19v-1a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v1M9 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Zm12 8v-1a4 4 0 0 0-3-3.87M16 4.13a3.5 3.5 0 0 1 0 6.74"/></svg>
            Anggota Tim
        </x-sidebar-link>

        <p class="mt-6 px-3 pb-1 text-[11px] font-semibold uppercase tracking-wide text-gray-400">Board Favorit</p>
        @if (isset($sidebar) && ! $sidebar->isEmpty())
            {{ $sidebar }}
        @else
            @php
                $dots         = ["bg-orange-500", "bg-emerald-400", "bg-amber-500", "bg-rose-500", "bg-sky-500"];
                $currentBoard = request()->route("board");
            @endphp
            @foreach (auth()->user()->allBoards() as $favorite)
                <x-sidebar-link :href="route('boards.show', $favorite)"
                                :active="$currentBoard instanceof \App\Models\Board && $currentBoard->is($favorite)"
                                :dot="$dots[$loop->index % count($dots)]">{{ $favorite->name }}</x-sidebar-link>
            @endforeach
        @endif

        @auth
            <div class="mt-auto border-t border-gray-100 pt-3">
                <div class="flex items-center gap-2 px-2">
                    <x-ui.avatar :initials="\Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 2))" />
                    <div class="min-w-0 text-xs">
                        <p class="truncate font-semibold">{{ auth()->user()->name }}</p>
                        <p class="truncate text-gray-400">{{ auth()->user()->email }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route("logout") }}" class="mt-2">
                    @csrf
                    <button class="w-full rounded-md px-3 py-1.5 text-left text-xs text-gray-500 hover:bg-gray-100">Keluar</button>
                </form>
            </div>
        @endauth
    </aside>

    {{-- AREA UTAMA --}}
    <div class="flex min-w-0 flex-1 flex-col bg-gray-50">
        <header class="flex items-center justify-between gap-3 border-b border-gray-200 bg-white px-6 py-3">
            <form method="GET" action="{{ route($searchRoute) }}" class="w-full max-w-xs">
                <x-ui.search-input name="q" placeholder="Cari tugas atau board..." />
            </form>
            <x-ui.button x-data @click="$dispatch('open-modal', 'create-board')">+ Buat Board Baru</x-ui.button>
        </header>

        @if (session("status"))
            <div class="mx-6 mt-4 rounded-md bg-emerald-50 px-4 py-2 text-sm text-emerald-700">{{ session("status") }}</div>
        @endif

        @if (session("error"))
            <div class="mx-6 mt-4 rounded-md bg-red-50 px-4 py-2 text-sm text-red-700">{{ session("error") }}</div>
        @endif

        <main class="flex-1">{{ $slot }}</main>
    </div>
</div>

@auth <x-boards.create-modal /> @endauth
@stack("scripts")
</body>
</html>
