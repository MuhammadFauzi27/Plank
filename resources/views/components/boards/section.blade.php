{{-- <x-boards.section title="Papan Milik Saya (Owner)" :count="2" bar="bg-indigo-600" hint="..."> grid kartu </x-boards.section> --}}
@props(["title", "count" => 0, "bar" => "bg-orange-600", "hint" => null])
<section {{ $attributes->class("mt-8") }}>
    <div class="mb-3 flex flex-wrap items-center gap-x-3 gap-y-1">
        <span class="h-5 w-1.5 rounded-full {{ $bar }}"></span>
        <h2 class="text-lg font-bold text-gray-900">{{ $title }}</h2>
        <x-ui.badge color="gray">{{ $count }} Board</x-ui.badge>
        @if ($hint)
            <p class="ml-auto text-xs text-gray-500">{{ $hint }}</p>
        @endif
    </div>
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        {{ $slot }}
    </div>
</section>
