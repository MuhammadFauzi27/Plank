<form method="GET" {{ $attributes->class("flex flex-wrap items-center gap-2 px-6 py-3") }}>
    <x-ui.search-input name="q" placeholder="Cari judul tugas di board ini..." class="w-72" />
    {{ $slot }}
    <div class="ml-auto">{{ $actions ?? "" }}</div>
</form>
