<div>
    <form wire:submit="save">
        <div class="grid items-start gap-6 xl:grid-cols-2">
            <x-panel::card title="Service" description="How it appears for the people of the company.">
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-panel::field label="Name" name="name" required />
                    <x-panel::select label="Plan" name="plan" :options="['solo' => 'Solo', 'team' => 'Team']" />
                    <x-panel::field label="Renews on" name="renewsOn" type="date" required />
                    <div class="sm:col-span-2"><x-panel::field label="Notes" name="notes" type="textarea" rows="3" hint="Only administrators see it." /></div>
                </div>
            </x-panel::card>

            <x-panel::card title="Seats" description="Who uses this service.">
                <flux:button size="sm" wire:click="$set('panelOpen', true)" aria-haspopup="dialog">Add people</flux:button>
                <x-panel::notice class="mt-5"><span class="font-semibold">{{ $people->count() }} of 10</span> seats in use.</x-panel::notice>
                <ul class="mt-3 divide-y divide-slate-100">
                    @foreach ($people as $person)
                        <li wire:key="seat-{{ $person['id'] }}" class="py-2.5">
                            <div class="text-sm font-semibold">{{ $person['name'] }}</div>
                            <div class="text-xs text-slate-500">{{ $person['email'] }}</div>
                        </li>
                    @endforeach
                </ul>
            </x-panel::card>
        </div>
        <x-panel::save-bar />
    </form>

    {{-- Outside the form, so Enter in the panel does not save the page. --}}
    <x-panel::side-panel name="seats" wire:model.self="panelOpen" title="Add people" description="Check as many as you need.">
        <livewire:person-picker :key="'pick-'.count($personIds)" :except-ids="$personIds" />
    </x-panel::side-panel>
</div>
