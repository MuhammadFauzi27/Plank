<x-plank-layout :title="$board['title'] . ' - Plank'">
    <x-kanban.board-header
        :title="$board['title']"
        :owner="$board['owner']"
        :owner-is-you="$board['owner_is_you']"
        :sprint="$board['sprint']"
        :members="$board['members']"
        :add-member-url="route('members.show', $boardModel) . '#undang'"
        :breadcrumbs="['Home' => '/', 'Boards' => route('boards.index'), $board['name'] => null]">
        <x-slot:actions>
            <x-ui.button :href="route('members.show', $boardModel) . '#labels'" variant="outline" class="text-xs">Pengaturan Label</x-ui.button>
            <x-ui.button :href="route('members.show', $boardModel)" variant="outline" class="text-xs">Kelola Anggota</x-ui.button>
        </x-slot:actions>
    </x-kanban.board-header>

    <x-kanban.toolbar>
        {{-- filter langsung diterapkan saat dipilih --}}
        <x-ui.select name="priority" placeholder="Prioritas" onchange="this.form.submit()" :options="['urgent'=>'Urgent','high'=>'High','medium'=>'Medium','low'=>'Low']" />
        <x-ui.select name="assignee" placeholder="Penanggung Jawab" onchange="this.form.submit()" :options="$board['assignees']" />
        <x-slot:actions>
            @if ($isOwner)
                <x-ui.button variant="primary" x-data @click="$dispatch('open-modal', 'create-column')">+ Tambah Kolom</x-ui.button>
            @endif
        </x-slot:actions>
    </x-kanban.toolbar>

    <div class="flex items-start gap-4 overflow-x-auto px-6 pb-8">
        @foreach ($board['columns'] as $column)
            <x-kanban.column :title="$column['title']" :color="$column['color']"
                             :count="count($column['cards'])" :column-id="$column['id']"
                             :create-url="route('boards.tasks.create', [$boardModel, 'column' => $column['id']])">
                @if ($isOwner)
                    <x-slot:actions>
                        <x-kanban.column-menu :column-id="$column['id']" :title="$column['title']" />
                    </x-slot:actions>
                @endif

                @foreach ($column['cards'] as $card)
                    <x-kanban.card :card="$card"
                                   :can-prev="! $loop->parent->first"
                                   :can-next="! $loop->parent->last" />
                @endforeach
            </x-kanban.column>
        @endforeach
    </div>

    @if ($isOwner)
        <x-kanban.create-column-modal :board="$boardModel" />
    @endif
</x-plank-layout>
