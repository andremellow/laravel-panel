{{--
    A field of a form: its label, the field for the type, what is wrong with it, and a hint.
    "name" is the property of the component. The other attributes go to the field.
--}}
@props(['label', 'name', 'type' => 'text', 'hint' => null, 'live' => false])
@php
    $id = str_replace('.', '-', $name);
    $attributes = $attributes->merge([$live ? 'wire:model.live' : 'wire:model' => $name, 'id' => $id]);
@endphp
<flux:field>
    <flux:label for="{{ $id }}">{{ $label }}</flux:label>
    @if (in_array($type, ['date', 'datetime-local'], true) && Flux::pro())
        @include('panel::components.pro.'.($type === 'date' ? 'date' : 'datetime'))
    @elseif ($type === 'textarea')
        <flux:textarea {{ $attributes }} />
    @else
        <flux:input :$type {{ $attributes }} />
    @endif
    <flux:error :$name />
    @if ($hint)
        <flux:description>{{ $hint }}</flux:description>
    @endif
</flux:field>
