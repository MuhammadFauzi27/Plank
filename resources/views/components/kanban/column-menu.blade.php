{{--
  Menu "⋯" di header kolom (hanya pemilik board): ganti nama & hapus kolom.
  <x-kanban.column-menu :column-id="$id" :title="$title" />
--}}
@props(["columnId", "title"])
<details class="relative" x-data @click.outside="$el.removeAttribute('open')">
    <summary class="flex h-6 w-6 cursor-pointer list-none items-center justify-center rounded text-gray-400 hover:bg-gray-200 hover:text-gray-700 [&::-webkit-details-marker]:hidden"
             aria-label="Menu kolom {{ $title }}">⋯</summary>

    <div class="absolute right-0 z-20 mt-1 w-56 rounded-lg border border-gray-200 bg-white p-3 text-left shadow-lg">
        <form method="POST" action="{{ route('columns.update', $columnId) }}">
            @csrf @method('PATCH')
            <label class="text-[11px] font-medium text-gray-500" for="col-name-{{ $columnId }}">Ganti nama kolom</label>
            <input id="col-name-{{ $columnId }}" name="name" value="{{ $title }}" required maxlength="255"
                   class="mt-1 w-full rounded-md border-gray-300 py-1 text-sm focus:border-orange-500 focus:ring-orange-500">
            <x-ui.button type="submit" class="mt-2 w-full !py-1 text-xs">Simpan</x-ui.button>
        </form>

        <form method="POST" action="{{ route('columns.destroy', $columnId) }}" class="mt-2 border-t border-gray-100 pt-2"
              onsubmit="return confirm('Hapus kolom &quot;{{ e($title) }}&quot;? Kolom harus kosong.')">
            @csrf @method('DELETE')
            <button type="submit" class="w-full rounded-md px-2 py-1 text-left text-xs font-medium text-red-600 hover:bg-red-50">Hapus kolom</button>
        </form>
    </div>
</details>
