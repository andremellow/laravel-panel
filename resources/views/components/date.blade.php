{{-- A date that filters a list. The label is only for screen readers when "hidden" is given. --}}
@props(['label', 'hidden' => false])
<flux:field class="w-52">
    <flux:label :sr-only="$hidden">{{ $label }}</flux:label>
    @if (Flux::pro())
        @include('panel::components.pro.date', ['attributes' => $attributes->merge(['clearable' => true, 'placeholder' => __('Any date')])])
    @else
        <flux:input type="date" {{ $attributes }} />
    @endif
</flux:field>
