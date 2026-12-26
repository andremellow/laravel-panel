{{-- One horizontal bar of a chart, with its value at the tip. --}}
@props(['value', 'max', 'label', 'color' => 'var(--panel-series-a)'])
<div class="flex items-center gap-2" title="{{ $label }}: {{ number_format($value) }}">
    @if ($value > 0)
        <div class="h-3.5 shrink-0 rounded-r" style="width: calc((100% - 3.5rem) * {{ round($value / max($max, 1), 4) }}); min-width: 2px; background: {{ $color }}"></div>
    @endif
    <span class="text-xs font-semibold tabular-nums"><span class="sr-only">{{ $label }}: </span>{{ number_format($value) }}</span>
</div>
