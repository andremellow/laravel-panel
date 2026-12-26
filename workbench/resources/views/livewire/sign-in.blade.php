<form wire:submit="authenticate" class="mt-7 space-y-4">
    <x-panel::field label="Email" name="email" type="email" autocomplete="username" required autofocus />
    <x-panel::field label="Password" name="password" type="password" autocomplete="current-password" required />
    <x-panel::checkbox label="Remember me" wire:model="remember" />
    <x-panel::highlight-button>Sign in</x-panel::highlight-button>
</form>
