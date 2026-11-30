@props(["name" => "q", "placeholder" => "Cari..."])
<div {{ $attributes->class("relative") }}>
    <svg class="pointer-events-none absolute left-2.5 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
    <input type="search" name="{{ $name }}" value="{{ request($name) }}" placeholder="{{ $placeholder }}"
           class="w-full rounded-md border-gray-300 bg-white py-1.5 pl-9 pr-3 text-sm placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500">
</div>
