<?php

use Livewire\Livewire;
use Workbench\App\Livewire\PersonEditor;
use Workbench\App\Livewire\PersonList;
use Workbench\App\Livewire\PersonPicker;
use Workbench\App\Livewire\ServiceEditor;
use Workbench\App\People;

it('sorts by a known column, and turns the order around', function () {
    Livewire::test(PersonList::class)
        ->assertSeeInOrder(['Ada Moss', 'Bruno Vale'])
        ->call('sortBy', 'name')->assertSet('descending', true)
        ->assertSee('Paulo Serra')->assertDontSee('Ada Moss');
});

it('ignores a column it does not know', function () {
    $list = Livewire::withQueryParams(['sort' => 'password'])->test(PersonList::class)->assertOk();

    expect($list->instance()->sortColumn())->toBe('name');
});

it('filters, goes back to the first page, and clears', function () {
    Livewire::test(PersonList::class)
        ->call('nextPage')->assertSee('Page 2 of 2')
        ->set('search', 'olga')->assertSee('Olga Brandt')->assertDontSee('Page 2 of 2')->assertSee('Clear filters')
        ->call('clearFilters')->assertSet('search', '')->assertSee('Page 1 of 2')
        ->set('search', 'nobody')->assertSee('No people found.');
});

it('adds one after the other in the side panel', function () {
    Livewire::test(PersonList::class)
        ->call('add')->assertSet('panelOpen', true)
        ->call('save')->assertHasErrors(['form.name', 'form.email'])
        ->set('form.name', 'Zoe New')->set('form.email', 'zoe@example.com')->call('save')
        ->assertHasNoErrors()->assertSet('panelOpen', true)->assertSet('form.name', '')->assertSet('added', ['Zoe New'])
        ->assertDispatched('toast', message: 'Zoe New was added.');
});

it('closes the side panel after a change', function () {
    Livewire::test(PersonList::class)
        ->call('edit', 1)->assertSet('form.name', 'Ada Moss')
        ->set('form.name', 'Ada Hill')->call('save')->assertSet('panelOpen', false)
        ->assertDispatched('toast', message: 'Saved.')->assertSee('Ada Hill')
        ->call('edit', 1)->call('delete')->assertSet('panelOpen', false)
        ->assertDispatched('toast', message: 'Ada Hill was deleted.');

    expect((new People)->all()->pluck('id'))->not->toContain(1);
});

it('picks many at once and tells the page', function () {
    Livewire::test(PersonPicker::class, ['exceptIds' => [1]])
        ->assertDontSee('Ada Moss')
        ->call('pickMatch', 'bruno')->assertSet('picked', [2])->assertSet('search', '')
        ->set('picked', ['2', '5'])->set('search', 'carla')->assertSee('2 not in this list')
        ->call('pick', [3, 5])->call('addPicked')
        ->assertDispatched(PersonPicker::CHOSEN, ids: [2, 5, 3]);
});

it('puts who was picked on the page', function () {
    Livewire::test(ServiceEditor::class)
        ->dispatch(PersonPicker::CHOSEN, ids: [2])
        ->assertSee('Bruno Vale')->assertSet('panelOpen', false);
});

it('saves a page and says so on the next one', function () {
    Livewire::test(PersonEditor::class, ['id' => 2])->set('services', ['reports', 'other'])->call('save')->assertRedirect('/people');

    expect((new People)->find(2)['services'])->toBe(['reports'])
        ->and(session('toast'))->toBe('Saved.');
});
