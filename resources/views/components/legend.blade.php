{{-- The names of the series of a chart, by color. --}}
@props(['items'])
<ul class="mb-4 flex flex-wrap gap-x-5 gap-y-1 text-xs text-slate-600">
    @foreach ($items as $label => $color)
        <li class="flex items-center gap-2"><span class="panel-swatch" style="background: {{ $color }}"></span>{{ $label }}</li>
    @endforeach
</ul>
