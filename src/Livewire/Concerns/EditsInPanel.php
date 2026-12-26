<?php

namespace AndreMellow\Panel\Livewire\Concerns;

use Livewire\Attributes\Locked;

/**
 * A short list whose records are added and edited in the side panel, on the same
 * page. The component has a $form with an id, null for a new record. The view uses
 * the component "panel-form". After adding, the panel stays open for the next one.
 */
trait EditsInPanel
{
    public bool $panelOpen = false;

    /** @var list<string> The records added since the panel was opened. */
    #[Locked]
    public array $added = [];

    public function add(): void
    {
        $this->openPanel();
    }

    /** Empties the form and shows it. The caller fills it to edit a record. */
    private function openPanel(): void
    {
        $this->form->reset();
        $this->resetErrorBag();
        $this->added = [];
        $this->panelOpen = true;
    }

    /** After the form was saved. */
    private function saved(string $name): void
    {
        if ($this->form->id !== null) {
            $this->panelOpen = false;
            $this->dispatch('toast', message: __('Saved.'));

            return;
        }

        $this->form->reset();
        $this->added[] = $name;
        $this->dispatch('toast', message: __(':name was added.', ['name' => $name]));
        $this->js("document.querySelector('[data-panel-form] input:not([type=hidden]), [data-panel-form] select')?.focus()");
    }

    private function deleted(string $name): void
    {
        $this->panelOpen = false;
        $this->dispatch('toast', message: __(':name was deleted.', ['name' => $name]));
    }
}
