{{-- Dibuka lewat: $dispatch('open-modal', 'create-board') --}}
@php $reopen = old("_modal") === "create-board"; @endphp
<x-modal name="create-board" :show="$reopen && $errors->any()" maxWidth="md">
    <form method="POST" action="{{ route("boards.store") }}" class="p-6">
        @csrf
        <input type="hidden" name="_modal" value="create-board">

        <h2 class="text-lg font-semibold text-gray-900">Buat Board Baru</h2>
        <p class="mt-1 text-sm text-gray-500">Kolom To Do, In Progress, dan Done dibuat otomatis.</p>

        <div class="mt-4">
            <label for="cb-name" class="text-sm font-medium text-gray-700">Nama board</label>
            <input id="cb-name" name="name" value="{{ $reopen ? old("name") : "" }}" required maxlength="255"
                   class="mt-1 w-full rounded-md border-gray-300 text-sm focus:border-orange
                   -500 focus:ring-orange-500"
                   placeholder="mis. Proyek Sistem Basis Data">
            @if ($reopen) <x-input-error :messages="$errors->get('name')" class="mt-1" /> @endif
        </div>

        <div class="mt-4">
            <label for="cb-desc" class="text-sm font-medium text-gray-700">Deskripsi (opsional)</label>
            <textarea id="cb-desc" name="description" rows="3" maxlength="1000"
                      class="mt-1 w-full rounded-md border-gray-300 text-sm focus:border-orange-500 focus:ring-orange-500">{{ $reopen ? old("description") : "" }}</textarea>
            @if ($reopen) <x-input-error :messages="$errors->get('description')" class="mt-1" /> @endif
        </div>

        <div class="mt-6 flex justify-end gap-2">
            <x-ui.button variant="outline" x-on:click="$dispatch('close')">Batal</x-ui.button>
            <x-ui.button type="submit">Buat Board</x-ui.button>
        </div>
    </form>
</x-modal>
