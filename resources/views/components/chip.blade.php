{{-- A short state: "ok", "missing" (something still has to be done) or "neutral". --}}
@props(['variant' => 'neutral'])
<span {{ $attributes->class(['panel-chip', match ($variant) { 'ok' => 'is-ok', 'missing' => 'is-missing', 'neutral' => 'is-neutral' }]) }}>{{ $slot }}</span>
