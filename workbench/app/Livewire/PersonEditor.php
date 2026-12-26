<?php

namespace Workbench\App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Workbench\App\Livewire\Forms\PersonForm;
use Workbench\App\People;

#[Layout('demo::layouts.panel')]
class PersonEditor extends Component
{
    public PersonForm $form;

    /** @var list<string> */
    public array $services = [];

    #[Locked]
    public bool $active = true;

    public function mount(People $people, int $id): void
    {
        $person = $people->find($id);

        $this->form->fill(['id' => $id, 'name' => $person['name'], 'email' => $person['email'], 'role' => $person['role']]);
        $this->services = $person['services'];
        $this->active = $person['active'];
    }

    public function save(People $people): void
    {
        $this->form->validate();
        $people->save($this->form->id, [...$this->form->only(['name', 'email', 'role']), 'services' => array_values(array_intersect(array_keys(People::SERVICES), $this->services))]);

        session()->flash('toast', 'Saved.');
        $this->redirectRoute('people');
    }

    public function delete(People $people): void
    {
        $people->delete($this->form->id);

        session()->flash('toast', "{$this->form->name} was removed.");
        $this->redirectRoute('people');
    }

    public function render()
    {
        return view('demo::livewire.person-editor', ['roles' => People::ROLES, 'options' => People::SERVICES])->title('Person');
    }
}
