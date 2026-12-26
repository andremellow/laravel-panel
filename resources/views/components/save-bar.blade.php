{{-- The end of a form that is a whole page. Stays in view while the page scrolls, and says what Save will change. --}}
@props(['pending' => [], 'label' => __('Save')])
<div class="sticky bottom-0 z-20 -mx-5 mt-6 border-t border-slate-200 bg-white/95 px-5 py-3 backdrop-blur sm:-mx-8 sm:px-8">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="text-sm">
            @if ($errors->any())
                <span class="font-semibold text-red-700" role="alert">{{ $errors->first() }}</span>
            @elseif ($pending !== [])
                <span class="font-semibold">{{ __('Not saved yet:') }}</span> <span class="text-slate-600">{{ implode(', ', $pending) }}</span>
            @endif
        </div>
        <div class="flex items-center gap-2">
            {{ $slot }}
            <flux:button type="submit" variant="primary">{{ $label }}</flux:button>
        </div>
    </div>
</div>
