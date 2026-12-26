{{--
    The first line of a page: a way back, a short text or a search on the left, and the
    buttons (the slot "actions") on the right.
--}}
@props(['back' => null, 'backLabel' => null, 'actions' => null])
<div {{ $attributes->class(['mb-6 flex flex-wrap justify-between gap-4', $back ? 'items-center' : 'items-end']) }}>
    @if ($back)
        <x-panel::link :href="$back"><span aria-hidden="true">←</span> {{ $backLabel ?? __('Back') }}</x-panel::link>
    @endif
    @if ($slot->isNotEmpty())
        <div class="w-full max-w-2xl min-w-0 flex-1 basis-72 text-sm text-slate-600">{{ $slot }}</div>
    @endif
    @if ($actions)
        <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
    @endif
</div>
