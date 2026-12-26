{{-- A Heroicon by its name, or "sidebar", which Heroicons does not have. --}}
@props(['name'])
@if ($name === 'sidebar')
    <svg {{ $attributes->class('size-5 shrink-0') }} xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.5h16.5v15H3.75zM9 4.5v15" />
    </svg>
@else
    <flux:icon :$name {{ $attributes->class('size-5!') }} />
@endif
