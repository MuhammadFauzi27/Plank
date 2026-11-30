@props(["color" => "gray"])
@php
    $colors = [
        "gray"   => "bg-gray-100 text-gray-700",
        "indigo" => "bg-indigo-100 text-indigo-700",
        "blue"   => "bg-blue-100 text-blue-700",
        "green"  => "bg-emerald-100 text-emerald-700",
        "red"    => "bg-red-100 text-red-700",
        "orange" => "bg-orange-100 text-orange-700",
        "yellow" => "bg-yellow-100 text-yellow-800",
        "purple" => "bg-purple-100 text-purple-700",
        "solid-red" => "bg-red-600 text-white",
    ];
@endphp
<span {{ $attributes->class(["inline-flex items-center rounded px-2 py-0.5 text-[11px] font-medium leading-4", $colors[$color] ?? $colors["gray"]]) }}>
    {{ $slot }}
</span>
