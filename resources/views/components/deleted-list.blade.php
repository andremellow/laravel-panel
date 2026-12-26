{{-- Deleted records at the end of a page, each with a button that calls restore(id). Each has an id, a name and deleted_at. --}}
@props(['title', 'noun', 'records'])
@if ($records->isNotEmpty())
    <details {{ $attributes->class('panel-card mt-6 p-5') }}>
        <summary class="cursor-pointer text-sm font-bold">{{ $title }} ({{ $records->count() }})</summary>
        <ul class="mt-3 divide-y divide-slate-100">
            @foreach ($records as $record)
                <li wire:key="deleted-{{ $record->id }}" class="flex items-start justify-between gap-3 py-2 text-sm">
                    <span class="min-w-0 [overflow-wrap:anywhere]">{{ $record->name }} <span class="text-xs text-slate-500">{{ __('deleted :date', ['date' => $record->deleted_at->format('M j, Y')]) }}</span></span>
                    <flux:button size="sm" wire:click="restore({{ Js::from($record->id) }})" aria-label="{{ __('Restore') }} {{ $noun }} {{ $record->name }}">{{ __('Restore') }}</flux:button>
                </li>
            @endforeach
        </ul>
    </details>
@endif
