{{-- One choice from a list, as a field of a form. See "dropdown" for the options. --}}
@props(['label', 'name', 'options', 'empty' => null, 'hint' => null, 'live' => false])
@php($id = str_replace('.', '-', $name))
<flux:field>
    <flux:label for="{{ $id }}">{{ $label }}</flux:label>
    <x-panel::dropdown :$id :$label :$options :$empty {{ $attributes->merge([$live ? 'wire:model.live' : 'wire:model' => $name]) }} :invalid="$errors->has($name)" />
    <flux:error :$name />
    @if ($hint)
        <flux:description>{{ $hint }}</flux:description>
    @endif
</flux:field>
