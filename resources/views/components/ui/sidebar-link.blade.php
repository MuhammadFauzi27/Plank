@props(["href" => "#", "active" => false, "dot" => null])
<a href="{{ $href }}"
   {{ $attributes->class([
        "flex items-center gap-2 rounded-md px-3 py-2 text-sm transition",
        "bg-orange-50 font-semibold text-orange-700" => $active,
        "text-gray-600 hover:bg-gray-100" => ! $active,
   ]) }}>
    @if ($dot) <span class="h-2 w-2 rounded-full {{ $dot }}"></span> @endif
    {{ $slot }}
</a>
