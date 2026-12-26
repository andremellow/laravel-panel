<?php

namespace AndreMellow\Panel\Tests;

use AndreMellow\Panel\PanelServiceProvider;
use Flux\FluxServiceProvider;
use Livewire\LivewireServiceProvider;
use Orchestra\Testbench\TestCase as Testbench;
use Workbench\App\WorkbenchServiceProvider;

abstract class TestCase extends Testbench
{
    protected function getPackageProviders($app): array
    {
        // Flux first, as Laravel discovers them.
        return [FluxServiceProvider::class, LivewireServiceProvider::class, PanelServiceProvider::class, WorkbenchServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set(['app.key' => 'base64:'.base64_encode(str_repeat('k', 32)), 'app.name' => 'Northwind', 'session.driver' => 'array']);
    }
}
