{{-- One option of "choices": a large button with a logo or an icon in its slot, and a mark when it is the one chosen. --}}
@props(['label', 'description' => null, 'selected' => false])
<button type="button" {{ $attributes->class('panel-choice') }} aria-pressed="{{ $selected ? 'true' : 'false' }}">
    {{ $slot }}
    <span class="min-w-0 flex-1">
        <span class="block text-sm font-bold">{{ $label }}</span>
        @if ($description)<span class="block text-xs text-panel-muted">{{ $description }}</span>@endif
    </span>
    @if ($selected)<flux:icon name="check-circle" variant="solid" class="size-5 shrink-0" />@endif
</button>
