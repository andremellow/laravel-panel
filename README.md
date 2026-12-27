# andremellow/laravel-panel

The design system of the web panels: one component for each thing that has to look the
same everywhere, the layouts of a page and of the sign-in, and the colors each service
chooses for itself. It is made of Blade components on top of [Flux](https://fluxui.dev),
for Laravel and Livewire.

It has no logo, no text of a product and no permission: those stay in the app. How such an
app is put together is in [docs/app-structure.md](docs/app-structure.md).

## Requirements

PHP 8.3, Laravel 12 or 13, Livewire 4, Flux 2 and Tailwind 4.

Flux Pro is optional. With it, dates open a calendar and long lists have a search box.
Without it, the same components use the browser's own fields, so an app that others
install can go without the licence.

## Install

```bash
composer config repositories.laravel-panel vcs git@github.com:andremellow/laravel-panel.git
composer require andremellow/laravel-panel
```

The CSS of the app, such as `resources/css/panel.css`:

```css
@import 'tailwindcss';
@import '../../vendor/livewire/flux/dist/flux.css';
@import '../../vendor/andremellow/laravel-panel/resources/css/panel.css';

@source '../views/**/*.blade.php';
@source '../../app/**/*.php';

:root {
    --panel-brand: #0d0f12;
    --panel-highlight: #f5a524;
    --panel-link: #8a5806;
}
```

## Colors

| Variable | What it paints | What to check |
| --- | --- | --- |
| `--panel-brand` | Sidebar, sign-in page, main buttons, checked boxes | Dark: white text goes on it |
| `--panel-highlight` | The open page in the menu, the sign-in button | Light: the brand color is its text |
| `--panel-link` | Text links, the outline of the focus | At least 4.5:1 on white |

The softer tones, the shadows and the backdrops are calculated from these three. The
rest (`--panel-canvas`, `--panel-text`, `--panel-muted`, `--panel-line`, `--panel-track`,
`--panel-series-a`, `--panel-series-b`, `--panel-on-brand`, `--panel-on-highlight`) can be
changed too, and rarely has to. In the pages, use the utilities: `text-panel-muted`,
`border-panel-line`, `bg-panel-brand`.

The font is the one of the system. To use another, load it and set `--font-sans` in `@theme`.

## The layouts

The app has two small files of its own that say who it is, and every page uses them.

`resources/views/layouts/panel.blade.php`:

```blade
<x-panel::layout :$title :sections="App\Support\Navigation::sections()" :home="route('home')"
    :user="auth()->user()" :logout="route('logout')" theme-color="#0d0f12">
    <x-slot:head>@vite('resources/css/panel.css')</x-slot:head>
    <x-slot:brand><img src="{{ asset('logo.svg') }}" alt="My service" class="h-10"></x-slot:brand>
    {{ $slot }}
</x-panel::layout>
```

`resources/views/layouts/guest.blade.php`:

```blade
<x-panel::guest-layout :$title :heading="$heading ?? $title" :description="$description ?? null">
    <x-slot:head>@vite('resources/css/panel.css')</x-slot:head>
    {{ $slot }}
    <x-slot:footer><flux:link :href="route('password.request')">Forgot your password?</flux:link></x-slot:footer>
</x-panel::guest-layout>
```

The menu is a list of `MenuItem` by section. The icon is the name of a
[Heroicon](https://heroicons.com). An item is also marked on the pages below it: `people`
stays marked on `people.edit`.

```php
return [
    'Company' => [
        new MenuItem('Services', route: 'services', icon: 'squares-2x2'),
        new MenuItem('People', route: 'people', icon: 'users'),
    ],
];
```

## Components

Use them as `<x-panel::name>`. The comment at the top of each file says what it receives.

| Component | What it is |
| --- | --- |
| `layout` | The whole page: sidebar, header, content, short messages. Slots `head`, `brand`, `actions` |
| `guest-layout` | Sign in, create an account, forgot password. Slots `head`, `brand`, `footer` |
| `sidebar` | The menu. A rail of icons when it is closed, and over the page on a phone. Part of `layout` |
| `header` | The top of the page. Part of `layout` |
| `toast` | A short message: `$this->dispatch('toast', message: 'Saved.')`, or flash `toast` before a redirect. Part of `layout` |
| `icon` | A Heroicon by its name |
| `page-bar` | The first line of a page: way back or search, and the buttons in the slot `actions` |
| `card` | The white box, with an optional title and description |
| `grid` | Two columns that become one on a phone: cards, or fields with `fields` |
| `wide` | What takes both columns of a `grid` |
| `stack` | One thing below the other: in a card, or the cards of a page with `cards` |
| `buttons` | Buttons and links side by side |
| `list` | A list in a card: filters, table, empty text, pages. Slots `filters`, `columns` |
| `sort-header` | A column that sorts the list |
| `row-link` | The name of a record in a table |
| `pagination` | The pages of a list. Part of `list` |
| `empty` | What a list says when it has nothing. Part of `list` |
| `deleted-list` | Deleted records, each with a button to restore it |
| `field` | A field of a form by `type`: text, email, password, number, date, datetime-local, textarea, file |
| `select` | One choice from a list, as a field of a form |
| `dropdown` | The same without a visible label, for filters |
| `date` | A date that filters a list |
| `search` | The search of a list |
| `checkbox` | A checkbox or a radio button, with its text |
| `copy` | A command or an id, with a button that copies it |
| `code` | Commands on several lines, with a button that copies them, or only an `example` to read |
| `choices` | A few options to pick one from, side by side |
| `choice` | One of the `choices`: a large button with a `label`, a `logo` or an icon in its slot, and `selected` |
| `logo` | The logo of a language or framework by its `name`. For now only `laravel` |
| `steps` | What to do, in order |
| `step` | One of the `steps`, with its number and, if it helps, `state`: `done`, `now` or `later` |
| `value` | Something that cannot be changed, in the place of a field |
| `save-bar` | The end of a form that is a whole page |
| `side-panel` | A panel at the right side, for a form or a long choice |
| `panel-form` | The form inside a side panel that adds or edits a record |
| `panel-foot` | The buttons at the end of a side panel |
| `link-picker` | Search, check many, add them all, inside a side panel |
| `confirm` | A button that asks before it acts |
| `modal-title` | The title of a `flux:modal` |
| `link` | A small bold link, or a button that looks like one |
| `highlight-button` | The button of the sign-in pages |
| `chip` | A short state: `ok`, `missing` or `neutral` |
| `notice` | A box with a message: `info`, `warning` or `danger` |
| `handle` | The handle to drag a row, which also works with the arrow keys |
| `bar` | One horizontal bar of a chart |
| `legend` | The names of the series of a chart |

Buttons are the ones of Flux: `<flux:button variant="primary">`. So are the rows and cells
of a table. They already have the right look.

Three traits hold the state that goes with them, in `AndreMellow\Panel\Livewire\Concerns`:
`SortsAndFilters` with `list`, `EditsInPanel` with `panel-form`, and `PicksLinks` with
`link-picker`. `SortsAndFilters::sortColumn()` returns only a column named in `SORTS`: use it
in the query, never `$this->sort`, which comes from the address of the page.

## See it

```bash
composer install && npm install && composer demo
```

Open http://localhost:8796. It is a small app with invented people; the circles at the top
change the colors. Its code in `workbench/` is the example to copy from.

## Change it

A change to a component changes every service, so it comes with a test and a look at the
demo in two themes and on a phone. Something only one service needs stays in that service.

```bash
composer lint && composer test
```
