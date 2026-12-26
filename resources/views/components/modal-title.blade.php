{{-- The title of a flux:modal, which is also the name screen readers say for it. "for" is the name of the modal. --}}
@props(['for', 'level' => 2])
<flux:heading :$level size="lg" id="title-{{ $for }}" x-data x-init="$el.closest('dialog').setAttribute('aria-labelledby', $el.id)" {{ $attributes->class('font-bold!') }}>{{ $slot }}</flux:heading>
