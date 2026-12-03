@props(["initials" => "?", "size" => "md"])
@php
    $palette = ["bg-orange-600", "bg-emerald-700", "bg-rose-600", "bg-amber-600", "bg-sky-600", "bg-fuchsia-600"];
    $color   = $palette[crc32($initials) % count($palette)];
    $sizes   = ["sm" => "h-6 w-6 text-[10px]", "md" => "h-7 w-7 text-[11px]", "lg" => "h-9 w-9 text-xs"];
@endphp
<span {{ $attributes->class(["inline-flex items-center justify-center rounded-full font-semibold text-white ring-2 ring-white", $color, $sizes[$size] ?? $sizes["md"]]) }}>
    {{ strtoupper($initials) }}
</span>
