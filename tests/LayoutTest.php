<?php

use Illuminate\Support\Facades\Vite;
use Workbench\App\Theme;

it('shows every page of the demo', function (string $path, string $text) {
    $this->get($path)->assertOk()->assertSee($text);
})->with([
    ['/sign-in', 'Welcome to Northwind'],
    ['/people', 'Find a person'],
    ['/people/1', 'Ada Moss'],
    ['/services', 'seats in use'],
    ['/components', 'One component, the type decides the field.'],
]);

it('marks the open page in the menu, also on a page below it', function (string $path) {
    $html = $this->get($path)->getContent();

    expect(substr_count($html, 'aria-current="page"'))->toBe(1)
        ->and($html)->toMatch('~is-active" href="'.preg_quote(route('people')).'"\s+aria-current="page"~');
})->with(['/people', '/people/2']);

it('offers to sign out with a form that has the token', function () {
    $this->get('/people')->assertSee('action="'.route('sign-out').'"', false)->assertSee('name="_token"', false);
});

it('puts the nonce of the app on its scripts', function () {
    Vite::useCspNonce('abc123');

    preg_match_all('~<script(?![^>]*\bsrc=)([^>]*)>~', $this->get('/people')->getContent(), $scripts);

    expect($scripts[1])->not->toBeEmpty()->each->toContain('nonce="abc123"');
});

it('changes the colors with a few variables', function () {
    $this->withSession(['theme' => Theme::Ink->value])->get('/people')->assertSee('--panel-brand: #0d0f12;', false);
});

it('has a main color and a highlight that can be read in every theme', function (Theme $theme) {
    $css = file_get_contents(__DIR__.'/../resources/css/panel.css');
    $color = fn (string $name) => $theme->colors()[$name] ?? (preg_match("/--panel-{$name}: (#\w{6});/", $css, $found) ? $found[1] : null);
    $light = function (string $hex) {
        [$r, $g, $b] = array_map(fn (string $part) => ($c = hexdec($part) / 255) <= .04045 ? $c / 12.92 : (($c + .055) / 1.055) ** 2.4, str_split(ltrim($hex, '#'), 2));

        return .2126 * $r + .7152 * $g + .0722 * $b;
    };
    $contrast = fn (string $a, string $b) => (max($light($a), $light($b)) + .05) / (min($light($a), $light($b)) + .05);

    expect($contrast($color('brand'), '#ffffff'))->toBeGreaterThan(4.5)
        ->and($contrast($color('brand'), $color('highlight')))->toBeGreaterThan(4.5)
        ->and($contrast($color('link'), '#ffffff'))->toBeGreaterThan(4.5)
        ->and($contrast($color('muted'), '#ffffff'))->toBeGreaterThan(4.5);
})->with(Theme::cases());
