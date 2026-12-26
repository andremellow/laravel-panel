@php($isNew = $form->id === null)
<div>
    <x-panel::page-bar>
        <x-panel::search label="Find a person" placeholder="Name or email" wire:model.live.debounce.300ms="search" />
        <x-slot:actions>
            <flux:button variant="primary" wire:click="add" aria-haspopup="dialog">New person</flux:button>
        </x-slot:actions>
    </x-panel::page-bar>

    <x-panel::list :records="$people" noun="person" empty="No people found." :filtered="$this->isFiltered()" table-class="min-w-[56rem]">
        <x-slot:filters>
            <x-panel::dropdown wire:model.live="role" class="w-56" label="Role" empty="Any role" :options="$roles" />
        </x-slot:filters>
        <x-slot:columns>
            <x-panel::sort-header column="name" :sort="$this->sortColumn()" :$descending>Name</x-panel::sort-header>
            <x-panel::sort-header column="email" :sort="$this->sortColumn()" :$descending class="w-[24%]">Email</x-panel::sort-header>
            <flux:table.column>Role</flux:table.column>
            <flux:table.column>Services</flux:table.column>
            <flux:table.column>State</flux:table.column>
            <flux:table.column align="end"><span class="sr-only">Actions</span></flux:table.column>
        </x-slot:columns>

        @foreach ($people as $person)
            <flux:table.row wire:key="person-{{ $person['id'] }}">
                <flux:table.cell><x-panel::row-link :href="route('people.edit', $person['id'])">{{ $person['name'] }}</x-panel::row-link></flux:table.cell>
                <flux:table.cell>{{ $person['email'] }}</flux:table.cell>
                <flux:table.cell>{{ $roles[$person['role']] }}</flux:table.cell>
                <flux:table.cell>
                    <span class="flex flex-wrap gap-1">
                        @forelse ($person['services'] as $service)<x-panel::chip>{{ $services[$service] }}</x-panel::chip> @empty – @endforelse
                    </span>
                </flux:table.cell>
                <flux:table.cell>@if ($person['active'])<x-panel::chip variant="ok">Active</x-panel::chip> @else<x-panel::chip variant="missing">Invited</x-panel::chip> @endif</flux:table.cell>
                <flux:table.cell align="end"><x-panel::link wire:click="edit({{ $person['id'] }})" aria-haspopup="dialog" aria-label="Edit {{ $person['name'] }}">Edit</x-panel::link></flux:table.cell>
            </flux:table.row>
        @endforeach
    </x-panel::list>

    <x-panel::side-panel name="person" wire:model.self="panelOpen" :title="$isNew ? 'New person' : 'Person'" :description="$isNew ? 'The panel stays open for the next one.' : null">
        <x-panel::panel-form noun="person" :$isNew :$added can-save delete-title="Remove {{ $form->name }}?" :delete-text="$isNew ? null : 'They lose access right away.'">
            <x-panel::field label="Name" name="form.name" required maxlength="255" autocomplete="off" autofocus />
            <x-panel::field label="Email" name="form.email" type="email" required autocomplete="off" hint="The invitation goes to this address." />
            <x-panel::select label="Role" name="form.role" :options="$roles" />
        </x-panel::panel-form>
    </x-panel::side-panel>
</div>
