<?php

namespace Workbench\App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;
use Workbench\App\People;

#[Layout('demo::layouts.panel')]
class ServiceEditor extends Component
{
    public string $name = 'Billing';

    public string $plan = 'team';

    public string $renewsOn = '2027-03-01';

    public string $notes = '';

    /** @var list<int> */
    #[Locked]
    public array $personIds = [1, 3, 4];

    public bool $panelOpen = false;

    #[On(PersonPicker::CHOSEN)]
    public function addPeople(array $ids): void
    {
        $this->personIds = [...$this->personIds, ...$ids];
        $this->panelOpen = false;
        $this->dispatch('toast', message: count($ids).' added.');
    }

    public function save(): void
    {
        $this->validate(['name' => ['required'], 'renewsOn' => ['required', 'date']]);
        $this->dispatch('toast', message: 'Saved.');
    }

    public function render(People $people)
    {
        return view('demo::livewire.service-editor', ['people' => $people->all()->whereIn('id', $this->personIds)])->title('Service');
    }
}
