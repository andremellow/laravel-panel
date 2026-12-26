{{--
    A list of records in a card: filters, the table, what it says when it is empty, and
    the pages. "records" is a collection or a paginator. Slots: filters, columns and the
    rows. With "filtered" it offers to clear the filters, for the trait SortsAndFilters.
    A table with many columns gets a minimum width with "table-class".
--}}
@props(['records', 'empty', 'noun' => null, 'filtered' => false, 'tableClass' => null, 'filters' => null, 'columns'])
<x-panel::card {{ $attributes }}>
    @if ($filters)
        <div class="mb-4 flex flex-wrap items-center gap-2">
            {{ $filters }}
            @if ($filtered)
                <x-panel::link wire:click="clearFilters">{{ __('Clear filters') }}</x-panel::link>
            @endif
        </div>
    @endif

    @if ($records->isEmpty())
        <x-panel::empty>{{ $empty }}</x-panel::empty>
    @else
        <div class="transition-opacity" wire:loading.class="opacity-50">
            <flux:table :class="$tableClass">
                <flux:table.columns>{{ $columns }}</flux:table.columns>
                <flux:table.rows>{{ $slot }}</flux:table.rows>
            </flux:table>
        </div>
        @if ($records instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator)
            <x-panel::pagination :page="$records" :noun="$noun ?? 'record'" />
        @endif
    @endif
</x-panel::card>
