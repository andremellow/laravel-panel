<?php

namespace Workbench\App;

use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

/** The demo: an app with invented people that uses every component. */
class WorkbenchServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'demo');
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');

        Livewire::addLocation(classNamespace: 'Workbench\\App\\Livewire');
    }
}
