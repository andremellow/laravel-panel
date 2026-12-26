<x-panel::link-picker :$picker noun="person" placeholder="Name or email" filters="search, role" note="They get an email.">
    <x-panel::dropdown wire:model.live="role" label="Role" empty="Any role" :options="$roles" />
</x-panel::link-picker>
