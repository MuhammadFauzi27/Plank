<x-plank-layout :title="$board['title'] . ' - Plank'">
    <x-kanban.board-header
        :title="$board['title']"
        :owner="$board['owner']"
        :sprint="$board['sprint']"
        :members="$board['members']"
        :breadcrumbs="['Home' => '/', 'Boards' => route('boards.index'), $board['name'] => null]">
        <x-slot:actions>
            <x-ui.button variant="outline" class="text-xs">Pengaturan Label</x-ui.button>
            <x-ui.button variant="outline" class="text-xs">Kelola Anggota</x-ui.button>
        </x-slot:actions>
    </x-kanban.board-header>

    <x-kanban.toolbar>
        <x-ui.select name="priority" placeholder="Prioritas" :options="['urgent'=>'Urgent','high'=>'High','medium'=>'Medium','low'=>'Low']" />
        <x-ui.select name="assignee" placeholder="Penanggung Jawab" :options="$board['assignees']" />
        <x-slot:actions>
            <x-ui.button variant="primary">+ Tambah Kolom</x-ui.button>
        </x-slot:actions>
    </x-kanban.toolbar>

    <div class="flex items-start gap-4 overflow-x-auto px-6 pb-8"
         x-data
         @card-move.window="console.log('pindah kartu', $event.detail)"
         @card-create.window="console.log('kartu baru di kolom', $event.detail)">
        @foreach ($board['columns'] as $column)
            <x-kanban.column :title="$column['title']" :color="$column['color']"
                             :count="count($column['cards'])" :column-id="$column['id']">
                @foreach ($column['cards'] as $card)
                    <x-kanban.card :card="$card"
                                   :can-prev="! $loop->parent->first"
                                   :can-next="! $loop->parent->last" />
                @endforeach
            </x-kanban.column>
        @endforeach
    </div>
</x-plank-layout>
