<x-panel::grid>
    <x-panel::card title="Fields" description="One component, the type decides the field.">
        <x-panel::grid fields>
            <x-panel::field label="Text" name="text" placeholder="Type here" />
            <x-panel::field label="With an error" name="wrong" type="email" value="ana@" />
            <x-panel::field label="Password" name="text" type="password" viewable hint="At least 12 characters." />
            <x-panel::field label="Date" name="day" type="date" />
            <x-panel::select label="List" name="choice" empty="No choice" :options="['a' => 'First option', 'b' => 'Second option']" />
            <x-panel::field label="Disabled" name="text" disabled />
            <x-panel::wide><x-panel::field label="Long text" name="text" type="textarea" rows="2" /></x-panel::wide>
        </x-panel::grid>
    </x-panel::card>

    <x-panel::card title="Buttons and links">
        <x-panel::buttons>
            <flux:button variant="primary" wire:click="nothing">Main</flux:button>
            <flux:button>Normal</flux:button>
            <flux:button size="sm">Small</flux:button>
            <flux:button disabled>Disabled</flux:button>
            <x-panel::confirm label="Delete" title="Delete this?" action="nothing" danger>This cannot be undone.</x-panel::confirm>
            <x-panel::link wire:click="nothing">Link</x-panel::link>
        </x-panel::buttons>
        <div class="mt-4 max-w-60"><x-panel::highlight-button wire:click="nothing">Highlight</x-panel::highlight-button></div>
    </x-panel::card>

    <x-panel::card title="States">
        <div class="flex flex-wrap gap-2"><x-panel::chip variant="ok">Active</x-panel::chip><x-panel::chip variant="missing">Invited</x-panel::chip><x-panel::chip>Neutral</x-panel::chip></div>
        <div class="mt-4 space-y-3">
            <x-panel::notice>Something to know.</x-panel::notice>
            <x-panel::notice variant="warning">Something to look at.</x-panel::notice>
            <x-panel::notice variant="danger">Something went wrong.</x-panel::notice>
        </div>
    </x-panel::card>

    <x-panel::card title="Choices">
        <div class="space-y-3">
            <x-panel::checkbox label="A checkbox" checked />
            <x-panel::checkbox label="With a description" description="It explains what happens." />
            <x-panel::checkbox type="radio" name="demo" label="One" checked />
            <x-panel::checkbox type="radio" name="demo" label="Other" />
        </div>
    </x-panel::card>

    <x-panel::card title="Something to copy">
        <x-panel::stack>
            <x-panel::copy label="Command" value="php artisan example:install abc123" hint="It works once." />
            <x-panel::copy label="ID" value="svc-example" />
        </x-panel::stack>
    </x-panel::card>

    <x-panel::card title="Choices">
        <x-panel::choices label="Framework">
            <x-panel::choice label="Laravel" description="PHP" selected><x-panel::logo name="laravel" /></x-panel::choice>
            <x-panel::choice label="Laravel" description="Not chosen"><x-panel::logo name="laravel" /></x-panel::choice>
        </x-panel::choices>
    </x-panel::card>

    <x-panel::card title="Steps">
        <x-panel::steps>
            <x-panel::step number="1" title="Create it" state="done" />
            <x-panel::step number="2" title="Install it" state="now">
                <p>Run these in your project.</p>
                <x-panel::code label="Terminal" :value="'composer require example/package\nphp artisan example:install svc-0123456789abcdef.a-long-code-that-goes-on-to-the-next-line'" />
            </x-panel::step>
            <x-panel::step number="3" title="Use it" state="later">After installing.</x-panel::step>
        </x-panel::steps>
    </x-panel::card>

    <x-panel::card title="Bars">
        <x-panel::legend :items="['This year' => 'var(--panel-series-a)', 'Last year' => 'var(--panel-series-b)']" />
        <div class="space-y-1.5">
            <x-panel::bar :value="820" :max="820" label="This year" />
            <x-panel::bar :value="610" :max="820" label="Last year" color="var(--panel-series-b)" />
        </div>
    </x-panel::card>

    <x-panel::card title="Order" description="Drag, or use the arrow keys.">
        <ul class="divide-y divide-slate-100" wire:sort="move">
            @foreach ($order as $position => $name)
                <li wire:key="order-{{ $name }}" wire:sort:item="{{ $position }}" class="flex items-center gap-2 bg-white py-1.5 text-sm font-semibold">
                    <x-panel::handle :id="$position" :$position :$name action="move" />{{ $name }}
                </li>
            @endforeach
        </ul>
    </x-panel::card>

    <x-panel::deleted-list class="xl:col-span-2" title="Deleted" noun="person" :records="collect([(object) ['id' => 1, 'name' => 'Old record', 'deleted_at' => now()]])" />
</x-panel::grid>
