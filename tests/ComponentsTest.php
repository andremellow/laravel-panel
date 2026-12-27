<?php

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;

beforeEach(fn () => view()->share('errors', new ViewErrorBag));

it('ties the field to its label, its property and its error', function () {
    view()->share('errors', (new ViewErrorBag)->put('default', new MessageBag(['form.email' => ['Type a valid email.']])));

    expect(Blade::render('<x-panel::field label="Email" name="form.email" type="email" hint="We write to it." />'))
        ->toContain('for="form-email"', 'id="form-email"', 'wire:model="form.email"', 'type="email"', 'Type a valid email.', 'We write to it.', 'aria-invalid="true"');
});

it('saves on every change only when the field is live', function () {
    expect(Blade::render('<x-panel::field label="Name" name="name" live />'))->toContain('wire:model.live="name"')
        ->and(Blade::render('<x-panel::select label="Role" name="role" :options="[1 => \'One\']" live />'))->toContain('wire:model.live="role"');
});

it('lists the options, also in groups', function () {
    expect(Blade::render('<x-panel::dropdown label="Role" empty="Any" :options="[\'a\' => \'A & B\']" />'))
        ->toContain('aria-label="Role"', 'value="a"', 'A &amp; B', 'Any')->not->toContain('optgroup');

    expect(Blade::render('<x-panel::dropdown label="Role" :options="[\'Group\' => [\'a\' => \'One\']]" />'))
        ->toContain('<optgroup label="Group">', 'One');
});

it('is a link with an address and a button without one', function (string $component) {
    expect(trim(Blade::render("<x-panel::{$component} href=\"/a\">Go</x-panel::{$component}>")))->toStartWith('<a')
        ->and(trim(Blade::render("<x-panel::{$component} wire:click=\"go\">Go</x-panel::{$component}>")))->toStartWith('<button type="button"');
})->with(['link', 'row-link']);

it('reads a problem out loud and a note quietly', function () {
    expect(Blade::render('<x-panel::notice variant="danger">No</x-panel::notice>'))->toContain('role="alert"')
        ->and(Blade::render('<x-panel::notice>Yes</x-panel::notice>'))->toContain('role="status"');
});

it('escapes what the app gives it', function (string $blade) {
    expect(Blade::render($blade, ['bad' => '<script>x</script>']))->not->toContain('<script>x');
})->with([
    '<x-panel::card :title="$bad" :description="$bad" />',
    '<x-panel::checkbox :label="$bad" :description="$bad" />',
    '<x-panel::value label="a">{{ $bad }}</x-panel::value>',
    '<x-panel::copy :label="$bad" :value="$bad" :hint="$bad" />',
    '<x-panel::code :label="$bad" :value="$bad" />',
    '<x-panel::choices :label="$bad" />',
    '<x-panel::choice :label="$bad" :description="$bad" />',
    '<x-panel::logo :name="$bad" />',
    '<x-panel::step :number="$bad" :title="$bad">{{ $bad }}</x-panel::step>',
    '<x-panel::confirm :label="$bad" :title="$bad" action="go" />',
    '<x-panel::save-bar :pending="[$bad]" />',
    '<x-panel::bar :label="$bad" :value="1" :max="2" />',
    '<x-panel::legend :items="[$bad => \'red\']" />',
    '<x-panel::handle :id="$bad" :name="$bad" :position="1" action="move" />',
    '<x-panel::dropdown :label="$bad" :options="[$bad => $bad]" />',
]);

it('puts cards and fields in two columns, and what is wide in both', function () {
    expect(Blade::render('<x-panel::grid class="mt-6"><x-panel::wide>a</x-panel::wide></x-panel::grid>'))->toContain('xl:grid-cols-2', 'mt-6', 'col-span-full')
        ->and(Blade::render('<x-panel::grid fields>a</x-panel::grid>'))->toContain('sm:grid-cols-2')->not->toContain('xl:');
});

it('offers to copy a text that cannot be changed', function () {
    expect(Blade::render('<x-panel::copy label="Command" value="run this" hint="Once." />'))
        ->toContain('Command', 'value="run this"', 'readonly', 'Once.', 'clipboard');
});

it('copies several commands exactly as they are, and has nothing to copy in an example', function () {
    expect(Blade::render('<x-panel::code label="Terminal" :value="$value" />', ['value' => "one\ntwo"]))
        ->toContain("<code x-ref=\"code\">one\ntwo</code>", 'clipboard', 'aria-label="Copy: Terminal"')
        ->and(Blade::render('<x-panel::code label="Terminal" value="one" example />'))->toContain('one')->not->toContain('<button', 'x-data');
});

it('says which choice is made, not only with color', function () {
    expect(Blade::render('<x-panel::choices label="Framework"><x-panel::choice label="Laravel" wire:click="choose" selected><x-panel::logo name="laravel" /></x-panel::choice></x-panel::choices>'))
        ->toContain('role="group"', 'aria-label="Framework"', 'aria-pressed="true"', 'wire:click="choose"', '#FF2D20', 'data-flux-icon')
        ->and(Blade::render('<x-panel::choice label="Laravel" />'))->toContain('aria-pressed="false"')->not->toContain('<svg');
});

it('says which step is done and which one is next, not only with color', function () {
    expect(Blade::render('<x-panel::step number="1" title="Create" state="done" />'))->toContain('(done)')->not->toContain('aria-current')
        ->and(Blade::render('<x-panel::step number="2" title="Install" state="now">Run it.</x-panel::step>'))->toContain('aria-current="step"', 'Run it.')
        ->and(Blade::render('<x-panel::step number="3" title="Use" />'))->not->toContain('aria-current', 'is-');
});

it('gives a list a title', function () {
    expect(Blade::render('<x-panel::list title="People" :records="collect()" empty="Nobody yet."><x-slot:columns>a</x-slot:columns></x-panel::list>'))
        ->toContain('<h2 class="text-base font-bold">People</h2>', 'Nobody yet.');
});

it('explains every component at its top, and names it in the README', function () {
    $readme = File::get(__DIR__.'/../README.md');

    foreach (File::files(__DIR__.'/../resources/views/components') as $file) {
        $name = $file->getBasename('.blade.php');

        expect(File::get($file))->toStartWith('{{--')
            ->and($readme)->toContain("`{$name}`");
    }
});
