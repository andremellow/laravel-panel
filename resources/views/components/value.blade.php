{{-- Something of the record that cannot be changed, in the place of a field. --}}
@props(['label'])
<div {{ $attributes }}>
    <span class="mb-3 block text-sm font-medium">{{ $label }}</span>
    <span class="block py-1.5 text-sm [overflow-wrap:anywhere]">{{ $slot }}</span>
</div>
