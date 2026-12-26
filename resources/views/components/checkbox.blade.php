{{-- A checkbox, or a radio button with type="radio", with its text. The attributes go to the input. --}}
@props(['label', 'description' => null, 'type' => 'checkbox'])
<label class="flex items-start gap-2.5 text-sm">
    <input type="{{ $type }}" {{ $attributes->class('panel-check mt-px') }}>
    <span class="min-w-0">
        <span @class(['font-semibold' => $description])>{{ $label }}</span>
        @if ($description)
            <span class="block text-xs text-slate-500 [overflow-wrap:anywhere]">{{ $description }}</span>
        @endif
    </span>
</label>
