{{-- A column that sorts the list, for the trait SortsAndFilters. "sort" is what sortColumn() returns. --}}
@props(['column', 'sort', 'descending', 'align' => 'start'])
<flux:table.column sortable :$align :sorted="$sort === $column" :direction="$descending ? 'desc' : 'asc'" wire:click="sortBy('{{ $column }}')"
    aria-sort="{{ $sort !== $column ? 'none' : ($descending ? 'descending' : 'ascending') }}" {{ $attributes }}>{{ $slot }}</flux:table.column>
