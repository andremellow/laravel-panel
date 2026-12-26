<?php

namespace Workbench\App;

/** What an app writes in :root to have its own colors. */
enum Theme: string
{
    case Navy = 'navy';
    case Ink = 'ink';
    case Green = 'green';
    case Plum = 'plum';

    public static function current(): self
    {
        return self::tryFrom((string) session('theme')) ?? self::Navy;
    }

    /** @return array<string, string> */
    public function colors(): array
    {
        return match ($this) {
            self::Navy => [],
            self::Ink => ['brand' => '#0d0f12', 'highlight' => '#f5a524', 'link' => '#8a5806'],
            self::Green => ['brand' => '#123c2f', 'highlight' => '#c8e06b', 'link' => '#1d6f55'],
            self::Plum => ['brand' => '#3b1d4a', 'highlight' => '#f2a7c3', 'link' => '#8a3a86'],
        };
    }

    public function css(): string
    {
        return ':root {'.collect($this->colors())->map(fn (string $color, string $name) => "--panel-{$name}: {$color};")->implode('').'}';
    }
}
