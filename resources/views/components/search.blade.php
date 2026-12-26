{{-- The search of a list. Give it wire:model.live.debounce.300ms="search". --}}
@props(['label'])
<div class="w-full max-w-sm">
    <flux:input type="search" icon="magnifying-glass" :$label autocomplete="off" {{ $attributes }} />
</div>
