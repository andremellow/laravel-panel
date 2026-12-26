<?php

namespace AndreMellow\Panel\Livewire\Concerns;

use Illuminate\Support\Collection;
use Livewire\Attributes\Locked;

/**
 * A side panel that links many records to the page at once: filter, check, add.
 * It writes nothing. The page listens for the event named in the CHOSEN constant,
 * with the ids, and saves them. FILTERS names the filter properties, "search"
 * included. The view is the component "link-picker".
 */
trait PicksLinks
{
    /** @var list<int|string> Records the page already has. */
    #[Locked]
    public array $exceptIds = [];

    public string $search = '';

    /** @var array<int, int|string> */
    public array $picked = [];

    /**
     * The records for the filters, in the order of the page.
     *
     * @param  list<int|string>  $exceptIds
     * @return Collection<int, array{id: int|string, name: string, detail: string}>
     */
    abstract protected function choices(array $exceptIds): Collection;

    /** Enter in the search box: checks the first record found that is not checked yet, and is ready for the next. */
    public function pickMatch(string $text): void
    {
        $this->search = $text;
        $match = $this->choices([...$this->exceptIds, ...$this->pickedIds()])->first();

        if (trim($text) !== '' && $match !== null) {
            $this->pick([$match['id']]);
            $this->search = '';
        }
    }

    /** @param  list<int|string>  $ids  The records that were on the screen, whatever the filters became meanwhile. */
    public function pick(array $ids): void
    {
        $this->picked = [...$this->picked, ...$ids];
        $this->picked = $this->pickedIds();
    }

    public function clearPicked(): void
    {
        $this->picked = [];
    }

    public function addPicked(): void
    {
        $this->dispatch(self::CHOSEN, ids: $this->pickedIds());
    }

    public function clearFilters(): void
    {
        $this->reset(...self::FILTERS);
    }

    /** @return array<string, mixed> What the component "link-picker" shows. */
    protected function picker(): array
    {
        $picked = $this->pickedIds();
        $choices = $this->choices($this->exceptIds);

        return [
            'choices' => $choices,
            'pickedIds' => $picked,
            'hidden' => count(array_diff($picked, $choices->pluck('id')->all())),
            'isFiltered' => array_filter($this->only(self::FILTERS)) !== [],
        ];
    }

    /**
     * Checkboxes send their ids as text.
     *
     * @return list<int|string>
     */
    private function pickedIds(): array
    {
        return array_values(array_unique(array_map(
            fn (int|string $id) => ctype_digit((string) $id) ? (int) $id : $id,
            $this->picked,
        )));
    }
}
