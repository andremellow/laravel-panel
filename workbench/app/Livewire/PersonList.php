<?php

namespace Workbench\App\Livewire;

use AndreMellow\Panel\Livewire\Concerns\EditsInPanel;
use AndreMellow\Panel\Livewire\Concerns\SortsAndFilters;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Workbench\App\Livewire\Forms\PersonForm;
use Workbench\App\People;

#[Layout('demo::layouts.panel')]
class PersonList extends Component
{
    use EditsInPanel;
    use SortsAndFilters;

    private const array FILTERS = ['search', 'role'];

    private const array SORTS = ['name', 'email'];

    private const int PER_PAGE = 8;

    public PersonForm $form;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $role = '';

    public function edit(People $people, int $id): void
    {
        $person = $people->find($id);

        $this->openPanel();
        $this->form->fill(['id' => $id, 'name' => $person['name'], 'email' => $person['email'], 'role' => $person['role']]);
    }

    public function save(People $people): void
    {
        $this->form->validate();
        $people->save($this->form->id, $this->form->only(['name', 'email', 'role']));

        $this->saved($this->form->name);
    }

    public function delete(People $people): void
    {
        $people->delete($this->form->id);

        $this->deleted($this->form->name);
    }

    public function render(People $people)
    {
        $found = $people->all()
            ->filter(fn (array $person) => str_contains(mb_strtolower($person['name'].' '.$person['email']), mb_strtolower($this->search)))
            ->when($this->role !== '', fn ($rows) => $rows->where('role', $this->role))
            ->sortBy($this->sortColumn(), descending: $this->descending)
            ->values();

        return view('demo::livewire.person-list', [
            'people' => new LengthAwarePaginator($found->forPage($this->getPage(), self::PER_PAGE), $found->count(), self::PER_PAGE, $this->getPage()),
            'roles' => People::ROLES,
            'services' => People::SERVICES,
        ])->title('People');
    }
}
