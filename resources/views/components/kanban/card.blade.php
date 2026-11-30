{{--
  <x-kanban.card :card="$card" />

  Struktur $card (array / object):
    id, title, description, priority (urgent|high|medium|low), labels [[text,color]],
    checklist [done,total], attachments, comments, due_date, overdue (bool),
    assignee (inisial), branch (opsional)
--}}
@props(["card", "canPrev" => false, "canNext" => true])
@php
    $c       = fn ($key, $default = null) => data_get($card, $key, $default);
    $overdue = (bool) $c("overdue", false);
    $priority = strtolower($c("priority", ""));
    $priorityColor = ["urgent" => "solid-red", "high" => "red", "medium" => "orange", "low" => "green"][$priority] ?? "gray";
@endphp

<article
    data-card-id="{{ $c("id") }}"
    {{ $attributes->class([
        "rounded-lg border bg-white p-3 shadow-sm transition hover:shadow-md",
        "border-gray-200" => ! $overdue,
        "border-red-300 border-l-4 border-l-red-600" => $overdue,
    ]) }}>

    <div class="mb-2 flex flex-wrap items-center gap-1.5">
        @foreach ($c("labels", []) as $label)
            <x-ui.badge :color="data_get($label, 'color', 'gray')" :hex="data_get($label, 'hex')">{{ data_get($label, 'text') }}</x-ui.badge>
        @endforeach
        @if ($priority)
            <x-ui.badge :color="$priorityColor" class="ml-auto">{{ ucfirst($priority) }}</x-ui.badge>
        @endif
    </div>

    <h3 class="text-sm font-semibold leading-snug text-gray-900">
        <a href="{{ route('tasks.edit', $c('id')) }}" class="hover:text-indigo-600 focus:outline-none focus:underline">{{ $c("title") }}</a>
    </h3>

    @if ($c("description"))
        <p class="mt-1 line-clamp-2 text-xs text-gray-500">{{ $c("description") }}</p>
    @endif

    @if ($c("branch"))
        <p class="mt-2 rounded bg-gray-100 px-2 py-1 font-mono text-[11px] text-gray-600">{{ $c("branch") }}</p>
    @endif

    @if ($overdue)
        <x-kanban.overdue-alert class="mt-2" />
    @endif

    <div class="mt-2 flex items-center gap-3 text-[11px] text-gray-500">
        @if ($c("checklist"))
            <span title="Checklist">✓ {{ data_get($card, "checklist.0") }}/{{ data_get($card, "checklist.1") }}</span>
        @endif
        @if ($c("attachments") !== null)
            <span title="Lampiran">📎 {{ $c("attachments") }}</span>
        @endif
        @if ($c("comments") !== null)
            <span title="Komentar">💬 {{ $c("comments") }}</span>
        @endif
    </div>

    <div class="mt-3 flex items-center justify-between gap-2">
        <span @class([
            "inline-flex items-center gap-1 rounded border px-2 py-0.5 text-[11px]",
            "border-gray-200 text-gray-600" => ! $overdue,
            "border-red-200 text-red-600"   => $overdue,
        ])>
            📅 {{ $c("due_date", "-") }}
        </span>

        <div class="flex items-center gap-1.5">
            @if ($c("assignee"))
                <x-ui.avatar :initials="$c('assignee')" size="md" />
            @endif

            @if ($canPrev)
                <form method="POST" action="{{ route('tasks.move', $c('id')) }}" class="contents">
                    @csrf @method('PATCH')
                    <input type="hidden" name="dir" value="prev">
                    <button type="submit" aria-label="Pindah ke kolom sebelumnya"
                            class="rounded border border-gray-200 px-1.5 py-0.5 text-xs text-gray-500 hover:bg-gray-100">←</button>
                </form>
            @endif
            @if ($canNext)
                <form method="POST" action="{{ route('tasks.move', $c('id')) }}" class="contents">
                    @csrf @method('PATCH')
                    <input type="hidden" name="dir" value="next">
                    <button type="submit" aria-label="Pindah ke kolom berikutnya"
                            class="rounded border border-gray-200 px-1.5 py-0.5 text-xs text-gray-500 hover:bg-gray-100">→</button>
                </form>
            @endif
        </div>
    </div>
</article>
