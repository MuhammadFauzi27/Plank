{{--
  <x-boards.card :board="$board" :owned="true">
      <x-slot:menu> ...dropdown ubah/hapus... </x-slot:menu>
  </x-boards.card>

  Seluruh kartu bisa diklik (stretched link di judul) -> boards.show.
  Menu (dropdown) tetap bisa diklik karena z-10.

  $board: model Board dengan columns_count & tasks_count (withCount),
          owner (untuk board dibagikan) dan labels (opsional).
--}}
@props(["board", "owned" => true])
<article {{ $attributes->class("group relative flex flex-col rounded-xl border border-gray-200 bg-white p-4 shadow-sm transition hover:border-indigo-300 hover:shadow-md") }}>
    <div class="mb-3 flex items-center justify-between gap-2">
        @if ($owned)
            <x-ui.badge color="indigo">👤 Pemilik</x-ui.badge>
        @else
            <x-ui.badge color="green">👥 Anggota</x-ui.badge>
            <span class="truncate text-xs text-gray-500" title="Pemilik board">✉ {{ $board->owner?->email }}</span>
        @endif
        @isset($menu)
            <div class="relative z-10 ml-auto">{{ $menu }}</div>
        @endisset
    </div>

    <h3 class="line-clamp-2 text-base font-semibold leading-snug text-gray-900 group-hover:text-indigo-700">
        <a href="{{ route("boards.show", $board) }}"
           class="rounded after:absolute after:inset-0 after:content-[''] focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">{{ $board->name }}</a>
    </h3>
    <p class="mt-1 line-clamp-2 min-h-[2rem] text-xs text-gray-500">{{ $board->description ?: "Belum ada deskripsi." }}</p>

    @if ($board->relationLoaded("labels") && $board->labels->isNotEmpty())
        <div class="mt-3 flex flex-wrap gap-1.5">
            @foreach ($board->labels->take(3) as $label)
                <x-ui.badge color="gray">{{ $label->name }}</x-ui.badge>
            @endforeach
        </div>
    @endif

    <div class="mt-auto flex items-center justify-between gap-2 border-t border-gray-100 pt-3">
        <div class="flex items-center gap-3 text-xs text-gray-500">
            <span title="Jumlah kolom">▦ {{ $board->columns_count ?? 0 }} Kolom</span>
            <span title="Jumlah tugas">☑ {{ $board->tasks_count ?? 0 }} Tugas</span>
        </div>

        @if ($owned)
            <x-ui.button :href="route('boards.show', $board)" class="!py-1 text-xs">Buka Board →</x-ui.button>
        @else
            <x-ui.button :href="route('boards.show', $board)" variant="ghost"
                         class="!py-1 bg-indigo-50 text-xs !text-indigo-700 hover:!bg-indigo-100">Buka Board →</x-ui.button>
        @endif
    </div>
</article>
