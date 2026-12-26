{{-- A text to take somewhere else, such as a command or an id, with a button that copies it. --}}
@props(['label', 'value', 'hint' => null])
@php($id = 'copy-'.md5($label))
<flux:field>
    <flux:label for="{{ $id }}">{{ $label }}</flux:label>
    <flux:input :$id :$value readonly copyable class:input="font-mono" x-on:focus="$event.target.select()" {{ $attributes }} />
    @if ($hint)
        <flux:description>{{ $hint }}</flux:description>
    @endif
</flux:field>
