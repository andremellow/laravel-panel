<?php

namespace AndreMellow\Panel;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class PanelServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'panel');

        Blade::anonymousComponentPath(__DIR__.'/../resources/views/components', 'panel');
    }
}
