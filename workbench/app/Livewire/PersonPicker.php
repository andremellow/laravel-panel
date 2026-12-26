<?php

namespace Workbench\App\Livewire;

use AndreMellow\Panel\Livewire\Concerns\PicksLinks;
use Illuminate\Support\Collection;
use Livewire\Component;
use Workbench\App\People;

class PersonPicker extends Component
{
    use PicksLinks;

    public const string CHOSEN = 'people-chosen';

    private const array FILTERS = ['search', 'role'];

    public string $role = '';

    protected function choices(array $exceptIds): Collection
    {
        return (new People)->all()
            ->whereNotIn('id', $exceptIds)
            ->when($this->role !== '', fn ($people) => $people->where('role', $this->role))
            ->filter(fn (array $person) => str_contains(mb_strtolower($person['name'].' '.$person['email']), mb_strtolower($this->search)))
            ->map(fn (array $person) => ['id' => $person['id'], 'name' => $person['name'], 'detail' => $person['email']])
            ->values();
    }

    public function render()
    {
        return view('demo::livewire.person-picker', ['picker' => $this->picker(), 'roles' => People::ROLES]);
    }
}
