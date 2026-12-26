@php($searchable = ($grouped ? $options->flatten(1)->count() : $options->count()) > 10)
<flux:select variant="listbox" :empty="__('Nothing found')" :$searchable :$invalid {{ $attributes }}>
    <x-slot:trigger>
        <flux:select.button :$id :placeholder="$empty ?? __('Choose')" :$invalid aria-label="{{ $label }}" />
    </x-slot:trigger>
    <x-slot:search><flux:select.search :placeholder="__('Search')" aria-label="{{ __('Search') }}: {{ $label }}" /></x-slot:search>
    @if ($empty !== null)
        <flux:select.option value="">{{ $empty }}</flux:select.option>
    @endif
    @if ($grouped)
        @foreach ($options as $title => $group)
            <flux:select.group :label="$title">
                @foreach ($group as $value => $text)
                    <flux:select.option :$value :label="$text" wire:key="{{ $value }}">{{ $text }}</flux:select.option>
                @endforeach
            </flux:select.group>
        @endforeach
    @else
        @foreach ($options as $value => $text)
            <flux:select.option :$value :label="$text" wire:key="{{ $value }}">{{ $text }}</flux:select.option>
        @endforeach
    @endif
</flux:select>
