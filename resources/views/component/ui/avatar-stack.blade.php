@props(["users" => [], "max" => 3, "size" => "md"])
<div {{ $attributes->class("flex -space-x-2") }}>
    @foreach (array_slice($users, 0, $max) as $initials)
        <x-ui.avatar :initials="$initials" :size="$size" />
    @endforeach
    @if (count($users) > $max)
        <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-gray-200 text-[11px] font-semibold text-gray-600 ring-2 ring-white">
            +{{ count($users) - $max }}
        </span>
    @endif
</div>
