<?php

namespace AndreMellow\Panel;

/** A page in the sidebar. The icon is the name of a Heroicon, as in flux:icon. */
final readonly class MenuItem
{
    /** @param  array<string, mixed>  $parameters  Of the route. */
    public function __construct(
        public string $label,
        public string $route,
        public string $icon,
        public array $parameters = [],
    ) {}

    public function url(): string
    {
        return route($this->route, $this->parameters);
    }

    /** Also when one of the pages below it is open, such as "people.edit" below "people". */
    public function isCurrent(): bool
    {
        return request()->routeIs($this->route, "{$this->route}.*");
    }
}
