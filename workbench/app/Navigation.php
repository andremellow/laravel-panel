<?php

namespace Workbench\App;

use AndreMellow\Panel\MenuItem;

final class Navigation
{
    /** @return array<string, list<MenuItem>> */
    public static function sections(): array
    {
        return [
            'Company' => [
                new MenuItem('Services', 'services', 'squares-2x2'),
                new MenuItem('People', 'people', 'users'),
            ],
            'Design system' => [
                new MenuItem('Components', 'components', 'swatch'),
            ],
        ];
    }
}
