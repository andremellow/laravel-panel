{{--
    Inside a side panel, for a component with the trait PicksLinks: a search, filters
    (the slot), a list to check, and one button that adds them all. "picker" is what
    picker() returns. "filters" names the filter properties, to dim the list while it changes.
--}}
@props(['picker', 'noun', 'placeholder', 'filters' => 'search', 'columns' => '', 'note' => null])
@php
    ['choices' => $choices, 'pickedIds' => $pickedIds, 'hidden' => $hidden, 'isFiltered' => $isFiltered] = $picker;
    $nouns = Str::plural($noun);
@endphp
<div>
    <flux:input type="search" icon="magnifying-glass" :label="__('Find a :noun', ['noun' => $noun])" autocomplete="off" :placeholder="__(':fields, then Enter to check it', ['fields' => $placeholder])"
               wire:model.live.debounce.250ms="search"
               x-on:keydown.enter.prevent="if ($el.value.trim() !== '') $wire.pickMatch($el.value)" />
    @if ($slot->isNotEmpty())
        <div class="mt-3 grid gap-2 {{ $columns }}">{{ $slot }}</div>
    @endif

    <div class="mt-4 flex flex-wrap items-center justify-between gap-x-4 gap-y-2 text-sm">
        <div role="status">
            <span class="font-semibold">{{ __(':picked of :total checked', ['picked' => count($pickedIds), 'total' => $choices->count() + $hidden]) }}</span>
            @if ($hidden > 0)
                <span class="text-slate-500">({{ __(':count not in this list', ['count' => $hidden]) }})</span>
            @endif
        </div>
        <div class="flex flex-wrap gap-3">
            @if ($isFiltered)
                <x-panel::link wire:click="clearFilters">{{ __('Clear filters') }}</x-panel::link>
            @endif
            @if ($pickedIds !== [])
                <x-panel::link wire:click="clearPicked">{{ __('Uncheck all') }}</x-panel::link>
            @endif
            @if ($choices->count() > 1)
                <x-panel::link wire:click="pick({{ Js::from($choices->pluck('id')) }})">{{ __('Check all :count in this list', ['count' => $choices->count()]) }}</x-panel::link>
            @endif
        </div>
    </div>
    <ul class="mt-2 divide-y divide-slate-100 overflow-y-auto rounded-xl border border-slate-200 transition-opacity" wire:loading.class="opacity-60" wire:target="{{ $filters }}" aria-label="{{ Str::ucfirst($nouns) }}" tabindex="0">
        @forelse ($choices as $choice)
            <li wire:key="choice-{{ $choice['id'] }}" class="px-3 py-2 hover:bg-slate-50">
                <x-panel::checkbox :label="$choice['name']" :description="$choice['detail']" value="{{ $choice['id'] }}" wire:model.live="picked" />
            </li>
        @empty
            <li class="px-3 py-2.5 text-sm text-slate-500">{{ __('No other :noun found.', ['noun' => $noun]) }}</li>
        @endforelse
    </ul>

    <x-panel::panel-foot class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-xs text-slate-500">{{ $note }}</p>
        <flux:button variant="primary" wire:click="addPicked" :disabled="$pickedIds === []">
            {{ $pickedIds === [] ? __('Add :noun', ['noun' => $nouns]) : __('Add :count :noun', ['count' => count($pickedIds), 'noun' => Str::plural($noun, count($pickedIds))]) }}
        </flux:button>
    </x-panel::panel-foot>
</div>
