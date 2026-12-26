<?php

use Illuminate\Support\Facades\Route;
use Workbench\App\Livewire\Components;
use Workbench\App\Livewire\PersonEditor;
use Workbench\App\Livewire\PersonList;
use Workbench\App\Livewire\ServiceEditor;
use Workbench\App\Livewire\SignIn;
use Workbench\App\Theme;

Route::middleware('web')->group(function () {
    Route::redirect('/', '/people');
    Route::get('sign-in', SignIn::class)->name('sign-in');
    Route::post('sign-out', fn () => redirect()->route('sign-in'))->name('sign-out');
    Route::get('people', PersonList::class)->name('people');
    Route::get('people/{id}', PersonEditor::class)->name('people.edit')->whereNumber('id');
    Route::get('services', ServiceEditor::class)->name('services');
    Route::get('components', Components::class)->name('components');
    Route::get('theme/{theme}', function (Theme $theme) {
        session(['theme' => $theme->value]);

        return back();
    })->name('theme');
});

Route::get('demo.css', fn () => response()->file(dirname(__DIR__).'/public/build/demo.css', ['Content-Type' => 'text/css']));
