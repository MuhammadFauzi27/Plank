{{--
  <x-kanban.column title="To Do" color="bg-indigo-500" :count="3" :column-id="1"> ...kartu... </x-kanban.column>
--}}
@props(["title", "count" => 0, "color" => "bg-gray-400", "columnId" => null])

<section data-column-id="{{ $columnId }}"
         {{ $attributes->class("flex w-80 shrink-0 flex-col rounded-xl border border-gray-200 bg-gray-100/70") }}>
    <header class="flex items-center gap-2 px-3 py-3">
        <span class="h-2.5 w-2.5 rounded-full {{ $color }}"></span>
        <h2 class="text-sm font-semibold text-gray-800">{{ $title }}</h2>
        <span class="rounded-full bg-gray-200 px-1.5 text-[11px] font-medium text-gray-600">{{ $count }}</span>
        <div class="ml-auto flex items-center gap-1 text-gray-400">
            {{ $actions ?? "" }}
        </div>
    </header>

    <div class="flex flex-1 flex-col gap-3 px-3 pb-3">
        {{ $slot }}

        <button type="button" x-data @click="$dispatch('card-create', { column: {{ (int) $columnId }} })"
                class="rounded-lg border border-dashed border-gray-300 bg-white py-2 text-sm text-gray-500 hover:border-indigo-400 hover:text-indigo-600">
            + Tambah Kartu Baru
        </button>
    </div>
</section>
