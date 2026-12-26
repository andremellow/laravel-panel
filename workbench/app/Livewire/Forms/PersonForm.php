<?php

namespace Workbench\App\Livewire\Forms;

use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Form;
use Workbench\App\People;

class PersonForm extends Form
{
    /** The person being edited. Null for a new one. */
    #[Locked]
    public ?int $id = null;

    public string $name = '';

    public string $email = '';

    public string $role = 'member';

    /** @return array<string, list<mixed>> */
    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email'],
            'role' => ['required', Rule::in(array_keys(People::ROLES))],
        ];
    }
}
