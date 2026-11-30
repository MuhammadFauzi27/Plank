@php
    // Semester akademik otomatis: Agustus-Januari = Ganjil, Februari-Juli = Genap
    $bulan = now()->month;
    $tahun = now()->year;
    $semester = ($bulan >= 8 || $bulan === 1) ? "Ganjil" : "Genap";
    $awal     = $bulan >= 8 ? $tahun : $tahun - 1;
    $periode  = $awal . "/" . ($awal + 1);
@endphp

<x-plank-layout title="Boards - Plank">
    <x-slot:sidebar>
        @foreach ($ownedBoards->concat($sharedBoards)->unique("id") as $item)
            <x-sidebar-link :href="route('boards.show', $item)" dot="bg-indigo-500">{{ $item->name }}</x-sidebar-link>
        @endforeach
    </x-slot:sidebar>

    {{-- view = filter tampilan (client-side), edit = data untuk modal ubah board --}}
    <div class="px-6 pb-10 pt-6"
         x-data="{
            view: 'all',
            edit: { action: @js(old('_action', '')), name: @js(old('name', '')), description: @js(old('description', '')) }
         }">

        {{-- HEADER --}}
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="max-w-2xl">
                <p class="text-[11px] font-semibold uppercase tracking-wide text-indigo-600">
                    Ruang Kerja Mahasiswa
                    <span class="font-normal normal-case text-gray-500">• Semester {{ $semester }} {{ $periode }}</span>
                </p>
                <h1 class="mt-1 text-3xl font-bold text-gray-900">Halo, {{ auth()->user()->email }} 👋</h1>
                <p class="mt-2 text-sm text-gray-500">
                    Kelola tugas kelompok perkuliahanmu dengan papan Kanban Plank. Pantau progres sprint,
                    bagi beban kerja, dan tuntaskan target tepat waktu.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <x-dropdown align="right" width="48">
                    <x-slot:trigger>
                        <x-ui.button variant="outline">⚲ Filter</x-ui.button>
                    </x-slot:trigger>
                    <x-slot:content>
                        <button type="button" @click="view = 'all'"    class="block w-full px-4 py-2 text-left text-sm hover:bg-gray-100" :class="view === 'all' && 'font-semibold text-indigo-700'">Semua board</button>
                        <button type="button" @click="view = 'owned'"  class="block w-full px-4 py-2 text-left text-sm hover:bg-gray-100" :class="view === 'owned' && 'font-semibold text-indigo-700'">Milik saya</button>
                        <button type="button" @click="view = 'shared'" class="block w-full px-4 py-2 text-left text-sm hover:bg-gray-100" :class="view === 'shared' && 'font-semibold text-indigo-700'">Dibagikan ke saya</button>
                    </x-slot:content>
                </x-dropdown>

                <x-ui.button @click="$dispatch('open-modal', 'create-board')">+ Buat Board Baru</x-ui.button>
            </div>
        </div>

        @if (request("q"))
            <p class="mt-4 text-sm text-gray-500">
                Hasil pencarian untuk <strong class="text-gray-800">"{{ request("q") }}"</strong> ·
                <a href="{{ route("boards.index") }}" class="text-indigo-600 hover:underline">Hapus pencarian</a>
            </p>
        @endif

        {{-- PAPAN MILIK SAYA --}}
        <div x-show="view === 'all' || view === 'owned'">
            <x-boards.section title="Papan Milik Saya (Owner)" :count="$ownedBoards->count()" bar="bg-indigo-600"
                              hint="Hak penuh: Kelola kartu, undang teman, ubah & hapus papan.">
                @foreach ($ownedBoards as $board)
                    <x-boards.card :board="$board" :owned="true">
                        <x-slot:menu>
                            <x-dropdown align="right" width="40">
                                <x-slot:trigger>
                                    <button type="button" class="rounded p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-600" aria-label="Menu board">⋮</button>
                                </x-slot:trigger>
                                <x-slot:content>
                                    <button type="button"
                                            @click="edit = { action: @js(route('boards.update', $board)), name: @js($board->name), description: @js($board->description ?? '') }; $dispatch('open-modal', 'edit-board')"
                                            class="block w-full px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-100">Ubah</button>
                                    <form method="POST" action="{{ route("boards.destroy", $board) }}"
                                          onsubmit="return confirm('Hapus board ini beserta semua kolom dan tugasnya?')">
                                        @csrf @method("DELETE")
                                        <button class="block w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50">Hapus</button>
                                    </form>
                                </x-slot:content>
                            </x-dropdown>
                        </x-slot:menu>
                    </x-boards.card>
                @endforeach

                {{-- kartu "Tambah Board Baru" --}}
                <button type="button" @click="$dispatch('open-modal', 'create-board')"
                        class="flex min-h-[11rem] flex-col items-center justify-center gap-2 rounded-xl border-2 border-dashed border-gray-300 bg-white/60 p-6 text-center transition hover:border-indigo-400 hover:bg-indigo-50/40">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-indigo-100 text-xl text-indigo-600">+</span>
                    <span class="text-sm font-semibold text-gray-800">Tambah Board Baru</span>
                    <span class="max-w-[14rem] text-xs text-gray-500">Buat papan kerja kelompok baru untuk mata kuliah lain.</span>
                </button>
            </x-boards.section>
        </div>

        {{-- DIBAGIKAN KE SAYA --}}
        <div x-show="view === 'all' || view === 'shared'">
            <x-boards.section title="Dibagikan ke Saya (Anggota)" :count="$sharedBoards->count()" bar="bg-emerald-700"
                              hint="Hak kolaborasi: Geser status tugas, beri komentar, checklist subtask.">
                @forelse ($sharedBoards as $board)
                    <x-boards.card :board="$board" :owned="false" />
                @empty
                    <p class="col-span-full rounded-xl border border-dashed border-gray-300 bg-white/60 p-6 text-center text-sm text-gray-500">
                        Belum ada board yang dibagikan kepadamu.
                    </p>
                @endforelse
            </x-boards.section>
        </div>

        {{-- MODAL UBAH BOARD --}}
        <x-modal name="edit-board" :show="old('_modal') === 'edit-board' && $errors->any()" maxWidth="md">
            <form method="POST" :action="edit.action" class="p-6">
                @csrf @method("PATCH")
                <input type="hidden" name="_modal" value="edit-board">
                <input type="hidden" name="_action" :value="edit.action">

                <h2 class="text-lg font-semibold text-gray-900">Ubah Board</h2>

                <div class="mt-4">
                    <label class="text-sm font-medium text-gray-700">Nama board</label>
                    <input name="name" x-model="edit.name" required maxlength="255"
                           class="mt-1 w-full rounded-md border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @if (old("_modal") === "edit-board") <x-input-error :messages="$errors->get('name')" class="mt-1" /> @endif
                </div>

                <div class="mt-4">
                    <label class="text-sm font-medium text-gray-700">Deskripsi</label>
                    <textarea name="description" x-model="edit.description" rows="3" maxlength="1000"
                              class="mt-1 w-full rounded-md border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>

                <div class="mt-6 flex justify-end gap-2">
                    <x-ui.button variant="outline" x-on:click="$dispatch('close')">Batal</x-ui.button>
                    <x-ui.button type="submit">Simpan</x-ui.button>
                </div>
            </form>
        </x-modal>
    </div>
</x-plank-layout>
