@php
    // "Versi Laravel: 12.x Breeze Auth" diambil dari versi framework yang terpasang
    $laravelMajor = explode('.', app()->version())[0];
@endphp

<x-plank-layout title="Anggota Tim - Plank" search-route="members.index">
    <div class="px-6 pb-10 pt-6">

        {{-- HERO --}}
        <section class="relative overflow-hidden rounded-2xl border border-gray-200 bg-white px-8 py-7 shadow-sm">
            <div class="pointer-events-none absolute -right-16 top-0 h-full w-96 bg-gradient-to-l from-orange-50 via-orange-50/40 to-transparent"></div>

            <div class="relative flex flex-wrap items-center justify-between gap-6">
                <div class="max-w-2xl">
                    <p class="flex flex-wrap items-center gap-2 text-[11px]">
                        <span class="rounded-full bg-orange-100 px-2.5 py-0.5 font-medium text-orange-700">Tabel Pivot: users • board_members • boards</span>
                        <span class="text-gray-500">Versi Laravel: {{ $laravelMajor }}.x Breeze Auth</span>
                    </p>
                    <h1 class="mt-2 text-4xl font-bold tracking-tight text-gray-900">Direktori Tim &amp; Kolaborasi Board</h1>
                    <p class="mt-3 text-sm leading-relaxed text-gray-500">
                        Pantau seluruh mahasiswa yang terhubung dalam tim proyek perkuliahan, distribusi hak akses,
                        serta pilih board spesifik untuk mengelola delegasi anggota dan label Kanban secara terisolasi.
                    </p>
                </div>

                {{-- ke form undangan di board milik user (kalau belum punya, buat board dulu) --}}
                @php $ownedBoard = $boards->firstWhere('is_owner', true); @endphp
                <x-ui.button class="!px-5 !py-3 shadow-sm"
                             :href="$ownedBoard ? route('members.show', $ownedBoard['id']) . '#undang' : null"
                             x-data="{}" @click="{{ $ownedBoard ? '' : '$dispatch(\'open-modal\', \'create-board\')' }}">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19v-1a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v1M9 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Zm9-3v6m3-3h-6"/></svg>
                    + Undang Mahasiswa ke Proyek
                </x-ui.button>
            </div>
        </section>

        {{-- JUDUL SECTION + URUTKAN --}}
        <div class="mt-8 flex flex-wrap items-end justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-lg font-bold text-gray-900">Pilih Board untuk Kelola Anggota &amp; Hak Akses</h2>
                    <x-ui.badge color="orange" class="!rounded-full !px-2.5">{{ $boards->count() }} Boards</x-ui.badge>
                </div>
                <p class="mt-1 text-sm text-gray-500">Setiap board memiliki isolasi daftar anggota, izin modifikasi kartu, dan palet label tersendiri.</p>
            </div>

            <form method="GET" action="{{ route('members.index') }}" class="flex items-center gap-2 text-xs text-gray-500">
                @if (request('q')) <input type="hidden" name="q" value="{{ request('q') }}"> @endif
                <label for="sort">Urutkan:</label>
                <select id="sort" name="sort" onchange="this.form.submit()"
                        class="rounded-md border-0 bg-white py-1.5 pl-3 pr-8 text-xs font-medium text-gray-800 shadow-sm focus:ring-2 focus:ring-orange-500">
                    @foreach ($sorts as $value => $label)
                        <option value="{{ $value }}" @selected($sort === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        @if (request('q'))
            <p class="mt-3 text-sm text-gray-500">
                Hasil pencarian untuk <strong class="text-gray-800">"{{ request('q') }}"</strong> ·
                <a href="{{ route('members.index') }}" class="text-orange-600 hover:underline">Hapus pencarian</a>
            </p>
        @endif

        {{-- GRID CARD BOARD --}}
        <div class="mt-4 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
            @forelse ($boards as $board)
                <article class="flex flex-col rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:shadow-md">
                    {{-- peran user di board ini --}}
                    @if ($board['is_owner'])
                        <span class="inline-flex w-fit items-center gap-1.5 rounded-full bg-orange-100 px-3 py-1.5 text-[11px] font-medium leading-tight text-orange-700">
                            <svg class="h-3 w-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3 5 6v5c0 4.5 3 8 7 10 4-2 7-5.5 7-10V6l-7-3Z"/></svg>
                            Anda: Pemilik (Owner)
                        </span>
                    @else
                        <span class="inline-flex w-fit items-center gap-1.5 rounded-full bg-blue-100 px-3 py-1.5 text-[11px] font-medium leading-tight text-blue-700">
                            <svg class="h-3 w-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 19v-1a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v1M10 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Z"/></svg>
                            Anda: Kolaborator
                        </span>
                    @endif

                    <h3 class="mt-4 line-clamp-2 text-base font-semibold leading-snug text-gray-900">{{ $board['name'] }}</h3>
                    <p class="mt-1.5 line-clamp-2 min-h-[2.25rem] text-xs leading-relaxed text-gray-500">
                        {{ $board['description'] ?: 'Belum ada deskripsi.' }}
                    </p>

                    {{-- anggota --}}
                    <div class="mt-4 flex items-center justify-between gap-3">
                        <x-ui.avatar-stack :users="$board['people']" :max="4" />
                        <span class="text-xs text-gray-500">{{ $board['people_count'] }} Mahasiswa</span>
                    </div>

                    {{-- statistik --}}
                    <div class="mt-4 flex items-center justify-center gap-2 rounded-lg bg-gray-50 px-3 py-2 text-[11px] font-medium text-gray-600">
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="h-3.5 w-3.5 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M9 4v16M15 4v16"/></svg>
                            {{ $board['columns_count'] }} Kolom Kanban
                        </span>
                        <span class="text-gray-300">•</span>
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="h-3.5 w-3.5 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="m8.5 12.5 2.5 2.5 4.5-5"/></svg>
                            {{ $board['ongoing_tasks'] }} Tugas Berjalan
                        </span>
                    </div>

                    <a href="{{ route('members.show', $board['id']) }}"
                       @class([
                           'mt-4 inline-flex items-center justify-center gap-1 rounded-md px-4 py-2.5 text-xs font-semibold transition focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-1',
                           'bg-orange-600 text-white hover:bg-orange-700' => $board['is_owner'],
                           'bg-orange-50 text-gray-800 hover:bg-orange-100' => ! $board['is_owner'],
                       ])>
                        Kelola Anggota &amp; Label <span aria-hidden="true">→</span>
                    </a>
                </article>
            @empty
                <p class="col-span-full rounded-xl border border-dashed border-gray-300 bg-white/60 p-8 text-center text-sm text-gray-500">
                    @if (request('q'))
                        Tidak ada board yang cocok dengan pencarianmu.
                    @else
                        Kamu belum tergabung di board mana pun.
                        <a href="{{ route('boards.index') }}" class="font-medium text-orange-600 hover:underline">Buat board pertamamu</a>.
                    @endif
                </p>
            @endforelse
        </div>
    </div>
</x-plank-layout>
