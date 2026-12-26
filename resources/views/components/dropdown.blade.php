{{--
    One choice from a list, without a visible label, such as a filter. "options" is text
    by value, or, for a list in groups, options by title. "empty" is the text of no choice.
    The other attributes, such as wire:model, go to the field. With Flux Pro a long list
    has a search box.
--}}
@props(['label', 'options', 'empty' => null, 'id' => null, 'invalid' => false])
@php
    $options = collect($options);
    $grouped = is_iterable($options->first());
@endphp
@include(Flux::pro() ? 'panel::components.pro.dropdown' : 'panel::components.free.dropdown')
