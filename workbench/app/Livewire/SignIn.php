<?php

namespace Workbench\App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('demo::layouts.guest')]
class SignIn extends Component
{
    public string $email = '';

    public string $password = '';

    public bool $remember = false;

    /** The demo has no accounts: anything that is filled in opens it. */
    public function authenticate(): void
    {
        $this->validate(['email' => ['required', 'email'], 'password' => ['required']]);

        $this->redirectRoute('people');
    }

    public function render()
    {
        return view('demo::livewire.sign-in')->title('Sign in')->layoutData([
            'heading' => 'Welcome to Northwind',
            'description' => 'Sign in with your account.',
        ]);
    }
}
