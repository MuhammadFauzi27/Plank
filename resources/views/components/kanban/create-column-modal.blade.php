{{-- Dibuka lewat: $dispatch('open-modal', 'create-column') --}}
@props(["board"])
@php $reopen = old("_modal") === "create-column"; @endphp
<x-modal name="create-column" :show="$reopen && $errors->any()" maxWidth="md">
    <form method="POST" action="{{ route('boards.columns.store', $board) }}" class="p-6">
        @csrf
        <input type="hidden" name="_modal" value="create-column">

        <h2 class="text-lg font-semibold text-gray-900">Tambah Kolom</h2>
        <p class="mt-1 text-sm text-gray-500">Kolom baru muncul sebelum kolom terakhir (kolom "Done").</p>

        <div class="mt-4">
            <label for="cc-name" class="text-sm font-medium text-gray-700">Nama kolom</label>
            <input id="cc-name" name="name" value="{{ $reopen ? old('name') : '' }}" required maxlength="255"
                   class="mt-1 w-full rounded-md border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                   placeholder="mis. Code Review">
            @if ($reopen) <x-input-error :messages="$errors->get('name')" class="mt-1" /> @endif
        </div>

        <div class="mt-6 flex justify-end gap-2">
            <x-ui.button variant="outline" x-on:click="$dispatch('close')">Batal</x-ui.button>
            <x-ui.button type="submit">Tambah Kolom</x-ui.button>
        </div>
    </form>
</x-modal>
