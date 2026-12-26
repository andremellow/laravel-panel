{{-- Buttons and links side by side. They go to the next line when they don't fit. --}}
<div {{ $attributes->class('flex flex-wrap items-center gap-2') }}>{{ $slot }}</div>
