{{-- One step of "steps", with its number. The state is "done", "now" or "later"; without one, the steps only explain. --}}
@props(['number', 'title', 'state' => null])
<li {{ $attributes->class('flex gap-4')->merge(['aria-current' => $state === 'now' ? 'step' : null]) }}>
    <span aria-hidden="true" @class(['panel-step', "is-$state" => $state !== null])>
        @if ($state === 'done')<flux:icon name="check" variant="micro" />@else{{ $number }}@endif
    </span>
    <div class="min-w-0 flex-1">
        <h3 @class(['pt-1 text-sm font-bold', 'text-panel-muted' => $state === 'later'])>{{ $title }}@if ($state === 'done')<span class="sr-only"> ({{ __('done') }})</span>@endif</h3>
        @if ($slot->isNotEmpty())
            <div class="mt-1 space-y-4 text-sm text-panel-muted">{{ $slot }}</div>
        @endif
    </div>
</li>
