<div {{ $attributes->class("flex items-center gap-1.5 rounded bg-red-50 px-2 py-1.5 text-xs font-medium text-red-700") }}>
    <span>⚠</span> {{ $slot->isEmpty() ? "Lewat Tenggat / Overdue" : $slot }}
</div>
