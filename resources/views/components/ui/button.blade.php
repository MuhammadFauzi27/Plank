@props(["variant" => "primary", "href" => null, "type" => "button"])
@php
    $variants = [
        "primary" => "bg-orange-600 text-white hover:bg-orange-700",
        "outline" => "border border-gray-300 bg-white text-gray-700 hover:bg-gray-50",
        "ghost"   => "text-gray-500 hover:bg-gray-100",
    ];
    $class = "inline-flex items-center justify-center gap-1.5 rounded-md px-3 py-1.5 text-sm font-medium transition focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-1 "
           . ($variants[$variant] ?? $variants["primary"]);
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($class) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class($class) }}>{{ $slot }}</button>
@endif
