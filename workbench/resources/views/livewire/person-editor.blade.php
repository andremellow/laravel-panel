<form wire:submit="save">
    <x-panel::page-bar :back="route('people')" back-label="All people">
        <x-slot:actions>
            <x-panel::confirm label="Remove person" title="Remove {{ $form->name }}?" action="delete" danger>They lose access right away.</x-panel::confirm>
        </x-slot:actions>
    </x-panel::page-bar>

    @unless ($active)
        <x-panel::notice variant="warning" class="mb-6">This person was invited and has not signed in yet.</x-panel::notice>
    @endunless

    <div class="grid items-start gap-6 xl:grid-cols-2">
        <x-panel::card title="Person">
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2"><x-panel::field label="Name" name="form.name" required autocomplete="off" /></div>
                <x-panel::field label="Email" name="form.email" type="email" required autocomplete="off" />
                <x-panel::select label="Role" name="form.role" :options="$roles" />
                <x-panel::value label="ID">{{ $form->id }}</x-panel::value>
            </div>
        </x-panel::card>

        <x-panel::card title="Services" description="What this person can open.">
            <div class="space-y-3">
                @foreach ($options as $value => $label)
                    <x-panel::checkbox :$label :$value description="Uses one seat." wire:model="services" />
                @endforeach
            </div>
        </x-panel::card>
    </div>

    <x-panel::save-bar />
</form>
