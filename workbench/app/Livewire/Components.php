<?php

namespace Workbench\App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('demo::layouts.panel')]
class Components extends Component
{
    public string $text = '';

    public string $choice = '';

    public string $day = '';

    /** @var list<string> */
    public array $order = ['First', 'Second', 'Third'];

    public function move(int $id, int $position): void
    {
        $row = array_splice($this->order, $id, 1);
        array_splice($this->order, $position, 0, $row);
    }

    public function nothing(): void
    {
        $this->dispatch('toast', message: 'This is only a demo.');
    }

    public function render()
    {
        $this->addError('wrong', 'Type a valid email.');

        return view('demo::livewire.components')->title('Components');
    }
}
