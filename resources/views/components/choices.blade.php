{{-- A few options to pick one from, side by side, each a "choice". The label says what is being chosen. --}}
@props(['label'])
<div {{ $attributes->class('grid grid-cols-[repeat(auto-fill,minmax(min(100%,13rem),1fr))] gap-3') }} role="group" aria-label="{{ $label }}">{{ $slot }}</div>
