@props(["title", "owner" => null, "ownerIsYou" => true, "sprint" => null, "members" => [], "breadcrumbs" => [], "addMemberUrl" => null])

<div {{ $attributes->class("border-b border-gray-200 bg-white px-6 pb-4 pt-3") }}>
    @if ($breadcrumbs)
        <nav class="mb-2 text-xs text-gray-500">
            @foreach ($breadcrumbs as $label => $url)
                @if (! $loop->first) <span class="mx-1">/</span> @endif
                @if ($url) <a href="{{ $url }}" class="hover:text-indigo-600">{{ $label }}</a>
                @else <span class="text-gray-700">{{ $label }}</span> @endif
            @endforeach
        </nav>
    @endif

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $title }}</h1>
            <div class="mt-2 flex flex-wrap gap-2">
                @if ($owner) <x-ui.badge color="blue">{{ $ownerIsYou ? "Pemilik: Anda ({$owner})" : "Pemilik: {$owner}" }}</x-ui.badge> @endif
                @if ($sprint) <x-ui.badge color="indigo">{{ $sprint }}</x-ui.badge> @endif
            </div>
        </div>

        <div class="flex flex-col items-end gap-2">
            <div class="flex items-center gap-2">
                <x-ui.avatar-stack :users="$members" />
                @if ($addMemberUrl)
                    <x-ui.button :href="$addMemberUrl" variant="outline" class="!py-1 text-xs">+ Tambah Anggota</x-ui.button>
                @endif
            </div>
            <div class="flex gap-2">{{ $actions ?? "" }}</div>
        </div>
    </div>
</div>
