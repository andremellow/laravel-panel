<?php

namespace AndreMellow\Panel\Livewire\Concerns;

use Livewire\Attributes\Url;
use Livewire\WithPagination;

/**
 * Sorting, filters and pages of a list. The component names its filter properties
 * in a FILTERS constant and the columns that sort it in a SORTS constant, the
 * first one being the default.
 */
trait SortsAndFilters
{
    use WithPagination;

    #[Url(except: '')]
    public string $sort = '';

    #[Url(except: false)]
    public bool $descending = false;

    public function updatedSortsAndFilters(string $property): void
    {
        if (in_array($property, self::FILTERS, true)) {
            $this->resetPage();
        }
    }

    public function sortBy(string $column): void
    {
        $this->descending = $this->sortColumn() === $column && ! $this->descending;
        $this->sort = $column;
        $this->resetPage();
    }

    /** The column to sort by. The address of the page can ask for any text, so only a known one is returned. */
    public function sortColumn(): string
    {
        return in_array($this->sort, self::SORTS, true) ? $this->sort : self::SORTS[0];
    }

    public function clearFilters(): void
    {
        $this->reset(...self::FILTERS);
        $this->resetPage();
    }

    public function isFiltered(): bool
    {
        return array_filter($this->only(self::FILTERS)) !== [];
    }
}
