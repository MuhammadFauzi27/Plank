{{--
  Anggota & label satu board (design/membersByIdBoard.png)
  Variabel dari MemberController@show:
    $board, $isOwner, $members[], $membersCount, $labels[]
--}}
<x-plank-layout :title="'Anggota - ' . $board->name . ' - Plank'" search-route="members.index">
    @php
        $labelFormErrors = old('_form') === 'label-create' && $errors->hasAny(['name', 'color']);
    @endphp

    <div class="px-6 pb-10 pt-4">

        {{-- HEADER BOARD --}}
        <nav class="text-[11px] text-gray-500">
            <a href="{{ route('members.index') }}" class="hover:text-indigo-600">Anggota Tim</a>
            <span class="mx-1">›</span>
            <span class="text-gray-700">{{ $board->name }}</span>
        </nav>

        <div class="mt-2 flex flex-wrap items-start justify-between gap-4">
            <div class="min-w-0 max-w-3xl">
                <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">{{ $board->name }}</h1>
                <p class="mt-1 text-sm text-gray-500">{{ $board->description ?: 'Belum ada deskripsi.' }}</p>
            </div>

            <div class="flex shrink-0 items-center divide-x divide-gray-200 rounded-lg bg-indigo-50 px-1 py-1.5 text-xs">
                <div class="px-3">
                    <p class="text-[10px] font-semibold uppercase tracking-wide text-gray-500">Anggota</p>
                    <p class="font-bold text-gray-900">{{ $membersCount }} Mahasiswa</p>
                </div>
                <div class="px-3">
                    <p class="text-[10px] font-semibold uppercase tracking-wide text-gray-500">Izin Akses</p>
                    <p class="font-bold text-gray-900">{{ $isOwner ? 'Pemilik (Owner)' : 'Kolaborator' }}</p>
                </div>
            </div>
        </div>

        {{-- TAB --}}
        <nav class="mt-4 flex flex-wrap gap-1 border-b border-gray-200 text-sm">
            <a href="{{ route('boards.show', $board) }}" class="rounded-t-md px-3 py-2 text-gray-500 hover:text-indigo-600">Papan Kanban</a>
            <a href="#anggota" class="rounded-t-md border-b-2 border-indigo-600 bg-indigo-50 px-3 py-2 font-semibold text-indigo-700">
                Daftar Anggota &amp; Hak Akses
                <span class="ml-1 rounded-full bg-indigo-600 px-1.5 text-[11px] text-white">{{ $membersCount }}</span>
            </a>
            <a href="#labels" class="rounded-t-md px-3 py-2 text-gray-500 hover:text-indigo-600">Manajemen Label</a>
            @if ($isOwner)
                <a href="#danger-zone" class="rounded-t-md px-3 py-2 text-gray-500 hover:text-indigo-600">Pengaturan Board</a>
            @endif
        </nav>

        @if ($errors->has('member'))
            <div class="mt-4 rounded-md bg-red-50 px-4 py-2 text-sm text-red-700">{{ $errors->first('member') }}</div>
        @endif

        {{-- UNDANG ANGGOTA BARU --}}
        <section id="undang" class="mt-6 scroll-mt-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <h2 class="flex items-center gap-2 text-base font-bold text-gray-900">
                <svg class="h-4 w-4 text-indigo-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19v-1a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v1M9 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Zm9-3v6m3-3h-6"/></svg>
                Undang Anggota Baru
            </h2>
            <p class="mt-1 text-sm text-gray-500">Tambahkan mahasiswa sejawat ke dalam board proyek tugas ini.</p>

            @if ($isOwner)
                <form method="POST" action="{{ route('members.store', $board) }}"
                      class="mt-4 grid items-end gap-3 rounded-lg bg-indigo-50/60 p-4 sm:grid-cols-[1fr_200px_auto]">
                    @csrf
                    <div>
                        <label for="invite-email" class="text-xs font-semibold text-gray-700">Email Mahasiswa / User Terdaftar <span class="text-red-500">*</span></label>
                        <input id="invite-email" type="email" name="email" value="{{ old('email') }}" required maxlength="255"
                               placeholder="contoh: mahasiswa@kampus.ac.id"
                               class="mt-1 w-full rounded-md border-gray-200 bg-white text-sm placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('email') border-red-400 @enderror">
                    </div>
                    <div>
                        <label for="invite-role" class="text-xs font-semibold text-gray-700">Peran (Role Akses)</label>
                        {{-- belum ada kolom role di board_members: semua undangan masuk sebagai anggota --}}
                        <select id="invite-role" disabled class="mt-1 w-full rounded-md border-gray-200 bg-white text-sm text-gray-700">
                            <option>Anggota (Member)</option>
                        </select>
                    </div>
                    <x-ui.button type="submit" class="!px-5 !py-2.5">Kirim Undangan</x-ui.button>

                    @error('email')
                        <p class="text-xs text-red-600 sm:col-span-3">{{ $message }}</p>
                    @enderror
                </form>
            @else
                <p class="mt-4 rounded-lg bg-gray-50 px-4 py-3 text-sm text-gray-500">Hanya pemilik board yang dapat mengundang anggota baru.</p>
            @endif

            <p class="mt-3 text-xs text-gray-500">
                <span class="font-semibold text-gray-700">Catatan peran:</span>
                Hanya <strong>Pemilik Board</strong> yang dapat mengelola pengaturan umum, anggota, dan menghapus board.
            </p>
        </section>

        {{-- DAFTAR ANGGOTA --}}
        <section id="anggota" class="mt-6 scroll-mt-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="flex items-center gap-2 text-base font-bold text-gray-900">
                    Daftar Anggota Board
                    <x-ui.badge color="indigo" class="!rounded-full !px-2.5">{{ $membersCount }} Orang</x-ui.badge>
                </h2>
                <span class="rounded-md bg-gray-100 px-2 py-1 text-[11px] text-gray-500">Urutkan: Peran Utama</span>
            </div>
            <p class="mt-1 text-sm text-gray-500">Daftar pengguna terdaftar yang memiliki hak akses kolaborasi pada kanban board ini.</p>

            <div class="mt-4 overflow-x-auto rounded-lg">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead class="bg-indigo-50 text-[11px] font-semibold uppercase tracking-wide text-gray-600">
                        <tr>
                            <th class="px-4 py-2.5">Pengguna</th>
                            <th class="px-4 py-2.5">Hak Akses (Role)</th>
                            <th class="px-4 py-2.5">Status Akun</th>
                            <th class="px-4 py-2.5">Tugas Aktif</th>
                            <th class="px-4 py-2.5 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($members as $member)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <x-ui.avatar :initials="$member['initials']" size="lg" />
                                        <div class="min-w-0">
                                            <p class="truncate font-semibold text-gray-900">
                                                {{ $member['name'] }}
                                                @if ($member['is_self']) <span class="text-xs font-normal text-gray-400">(Anda)</span> @endif
                                            </p>
                                            <p class="truncate text-xs text-gray-500">{{ $member['email'] }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    @if ($member['is_owner'])
                                        <span class="inline-flex items-center gap-1 rounded-full bg-indigo-700 px-2.5 py-1 text-[11px] font-medium text-white">Pemilik Board (Owner)</span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-full bg-gray-100 px-2.5 py-1 text-[11px] font-medium text-gray-700">Anggota (Member)</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span> Aktif
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-1 text-[11px] font-medium text-gray-700">
                                        {{ $member['active_tasks'] }} Tugas Ditugaskan
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    @if ($member['is_owner'])
                                        <span class="inline-flex items-center gap-1 rounded-md bg-gray-100 px-2.5 py-1.5 text-[11px] text-gray-500">
                                            🔒 Pemilik Utama (Tidak dapat dihapus)
                                        </span>
                                    @elseif ($member['can_remove'])
                                        <form method="POST" action="{{ route('members.destroy', [$board, $member['id']]) }}"
                                              onsubmit="return confirm('{{ $member['is_self'] ? 'Keluar dari board ini?' : 'Keluarkan ' . e($member['name']) . ' dari board ini? Tugas yang ditugaskan padanya akan dilepas.' }}')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="rounded-md bg-red-50 px-2.5 py-1.5 text-[11px] font-semibold text-red-600 hover:bg-red-100">
                                                {{ $member['is_self'] ? 'Keluar dari Board' : 'Keluarkan dari Board' }}
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        {{-- MANAJEMEN LABEL --}}
        <section id="labels" class="mt-6 scroll-mt-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm"
                 x-data="{ creating: {{ $labelFormErrors ? 'true' : 'false' }}, color: '{{ $labelFormErrors ? e(old('color', '#4f46e5')) : '#4f46e5' }}' }">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-gray-900">Manajemen Label Berwarna Board</h2>
                    <p class="mt-1 text-sm text-gray-500">Kategorikan tugas pada kanban board menggunakan tag warna dinamis.</p>
                </div>
                @if ($isOwner)
                    <x-ui.button type="button" @click="creating = true" x-show="!creating">+ Tambah Label Baru</x-ui.button>
                @endif
            </div>

            {{-- form label baru --}}
            @if ($isOwner)
                <form x-show="creating" x-cloak method="POST" action="{{ route('boards.labels.store', $board) }}"
                      class="mt-4 rounded-lg bg-indigo-50/60 p-4">
                    @csrf
                    <input type="hidden" name="_form" value="label-create">
                    <p class="text-xs font-semibold text-gray-700">Buat Label Baru untuk Proyek Ini</p>
                    <div class="mt-2 flex flex-wrap items-center gap-2">
                        <input name="name" value="{{ $labelFormErrors ? old('name') : '' }}" required maxlength="50"
                               placeholder="Nama Label (contoh: Testing QA / Refactor)..."
                               class="min-w-[220px] flex-1 rounded-md border-gray-200 bg-white text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <label class="flex items-center gap-2 rounded-md border border-gray-200 bg-white px-2 py-1">
                            <input type="color" name="color" x-model="color" class="h-7 w-9 cursor-pointer rounded border-0 bg-transparent p-0">
                            <span class="w-16 font-mono text-xs uppercase text-gray-700" x-text="color"></span>
                        </label>
                        <x-ui.button type="submit" class="!bg-emerald-700 hover:!bg-emerald-800">Simpan Label</x-ui.button>
                        <button type="button" @click="creating = false" class="px-2 text-gray-500 hover:text-gray-800" aria-label="Batal">✕</button>
                    </div>
                    @if ($labelFormErrors)
                        <x-input-error :messages="array_merge($errors->get('name'), $errors->get('color'))" class="mt-2" />
                    @endif
                </form>
            @endif

            {{-- daftar label --}}
            <div class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                @forelse ($labels as $label)
                    @php $editErrors = old('_form') === 'label-' . $label['id'] && $errors->hasAny(['name', 'color']); @endphp
                    <div class="rounded-lg bg-indigo-50/60 p-4"
                         x-data="{ editing: {{ $editErrors ? 'true' : 'false' }}, color: '{{ $editErrors ? e(old('color')) : $label['color'] }}' }">

                        <div x-show="!editing">
                            <div class="flex items-center justify-between gap-2">
                                <span class="flex min-w-0 items-center gap-2 text-sm font-semibold text-gray-900">
                                    <span class="h-3 w-3 shrink-0 rounded-full" style="background-color: {{ $label['color'] }}"></span>
                                    <span class="truncate">{{ $label['name'] }}</span>
                                </span>
                                <span class="rounded bg-white px-1.5 py-0.5 font-mono text-[10px] uppercase text-gray-500">{{ $label['color'] }}</span>
                            </div>
                            <p class="mt-2 text-xs text-gray-500">
                                {{ $label['tasks_count'] > 0 ? "Digunakan pada {$label['tasks_count']} kartu tugas." : 'Belum dipakai di tugas mana pun.' }}
                            </p>

                            @if ($isOwner)
                                <div class="mt-3 flex items-center justify-between text-xs font-semibold">
                                    <button type="button" @click="editing = true" class="text-indigo-600 hover:underline">✎ Edit</button>
                                    <form method="POST" action="{{ route('labels.destroy', $label['id']) }}"
                                          onsubmit="return confirm('Hapus label &quot;{{ e($label['name']) }}&quot;? Label akan dilepas dari semua tugas.')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">🗑 Hapus</button>
                                    </form>
                                </div>
                            @endif
                        </div>

                        @if ($isOwner)
                            <form x-show="editing" x-cloak method="POST" action="{{ route('labels.update', $label['id']) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="_form" value="label-{{ $label['id'] }}">
                                <input name="name" value="{{ $editErrors ? old('name') : $label['name'] }}" required maxlength="50"
                                       class="w-full rounded-md border-gray-200 bg-white py-1 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <div class="mt-2 flex items-center gap-2">
                                    <input type="color" name="color" x-model="color" class="h-7 w-9 cursor-pointer rounded border-0 bg-transparent p-0">
                                    <span class="font-mono text-xs uppercase text-gray-600" x-text="color"></span>
                                </div>
                                @if ($editErrors)
                                    <x-input-error :messages="array_merge($errors->get('name'), $errors->get('color'))" class="mt-1" />
                                @endif
                                <div class="mt-3 flex items-center gap-2">
                                    <x-ui.button type="submit" class="!px-3 !py-1 text-xs">Simpan</x-ui.button>
                                    <button type="button" @click="editing = false" class="text-xs text-gray-500 hover:text-gray-800">Batal</button>
                                </div>
                            </form>
                        @endif
                    </div>
                @empty
                    <p class="col-span-full rounded-lg border border-dashed border-gray-300 p-6 text-center text-sm text-gray-500">
                        Belum ada label di board ini.{{ $isOwner ? ' Klik "+ Tambah Label Baru" untuk membuatnya.' : '' }}
                    </p>
                @endforelse
            </div>
        </section>

        {{-- DANGER ZONE (khusus owner) --}}
        @if ($isOwner)
            <section id="danger-zone" class="mt-6 scroll-mt-4 rounded-xl border border-red-100 bg-red-50/60 p-5">
                <h2 class="flex items-center gap-2 text-base font-bold text-red-700">⚠ Zona Bahaya (Danger Zone – Khusus Owner)</h2>
                <p class="mt-1 text-xs text-gray-500">Tindakan di bagian ini bersifat permanen dan tidak dapat dibatalkan kembali.</p>

                <div class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-lg bg-white px-5 py-4">
                    <p class="text-sm font-semibold text-gray-900">Hapus Board Ini Secara Permanen</p>
                    <form method="POST" action="{{ route('boards.destroy', $board) }}"
                          onsubmit="return confirm('Hapus board &quot;{{ e($board->name) }}&quot; beserta semua kolom, tugas, dan labelnya? Tindakan ini tidak bisa dibatalkan.')">
                        @csrf @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-2 rounded-md bg-red-700 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-1">
                            🗑 Hapus Board Ini
                        </button>
                    </form>
                </div>
            </section>
        @endif
    </div>
</x-plank-layout>
