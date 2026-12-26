# How an app with this panel is put together

This is the structure of the app the design system came from. A new app follows it, so the
code of one is easy to find in the other. The rules themselves are in
`andremellow/laravel-standard`; this page only shows how they fit with the panel.

## Stack

| Part | What |
| --- | --- |
| Base | PHP 8.3, Laravel 13 |
| Pages | Livewire 4 with class components, Flux 2, this package. No Volt, no Inertia |
| Assets | Vite 8 and Tailwind 4 through `@tailwindcss/vite`. One CSS file for the panel. JavaScript only for what Alpine cannot do in the page |
| Rules | `andremellow/laravel-standard` with `architecture: domains`, Laravel Boost |
| Tests | Pest 4 on SQLite in memory, the architecture tests of the standard, Playwright for whole journeys |

## Folders

```
app/
├── Domain/<Name>/              one folder for each subject, such as People, Services, Access
│   ├── Livewire/               the pages, and Livewire/Forms with their fields and rules
│   ├── Actions/                one class for each thing that changes something
│   ├── Services/               every query
│   ├── Data/                   what goes between them, such as PersonFilters
│   ├── Models/  Enums/  Policies/
│   ├── routes/web.php
│   ├── resources/views/        used as view('people::person-list')
│   ├── database/migrations/
│   └── <Name>ServiceProvider.php
├── Enums/Permission.php        every permission, each one a Gate
├── Models/User.php
└── Support/
    ├── DomainServiceProvider.php   the one of the standard, plus the Livewire classes
    └── Navigation.php              the menu
resources/
├── css/panel.css               imports, and the colors of the service
└── views/layouts/              panel.blade.php and guest.blade.php, see the README
tests/Feature/<Name>/           the same names as the domains
```

The providers of the domains are listed in `bootstrap/providers.php`. The base one adds
the Livewire classes, because the standard does not do it alone:

```php
abstract class DomainServiceProvider extends StandardDomainServiceProvider
{
    protected function bootDomain(): void
    {
        parent::bootDomain();

        if (is_dir($this->domainPath('Livewire'))) {
            Livewire::addLocation(classNamespace: $this->domainNamespace().'\\Livewire');
        }
    }
}
```

## From a click to the database

1. The **route** names the page and asks for the permission.
2. The **Livewire class** holds what is on the screen, checks the permission again in
   `boot()`, validates with its Form, and calls one Action. It never queries.
3. The **Action** checks the permission for the person, opens the transaction and applies
   the rules. A rule that needs the database fails with a `ValidationException`; the key
   `panel` shows it at the foot of a side panel.
4. The **Service** reads and writes.
5. The page says what happened with `$this->dispatch('toast', message: ...)`, or flashes
   `toast` when it goes to another page.

`boot()` matters: Livewire runs it on every update, so a page that was already open stops
when the access is taken away. For the same reason the middleware that guards the panel
goes in `Livewire::addPersistentMiddleware()`.

## The three kinds of page

Pick one of these before inventing another.

| Page | When | Made of | Example in `workbench/` |
| --- | --- | --- | --- |
| List | Many records to find | `page-bar`, `search`, `list`, `SortsAndFilters` | `PersonList` |
| List with a side panel | Few fields for each record | The same, with `side-panel`, `panel-form`, `EditsInPanel` | `PersonList` |
| Page of a record | Many fields, or links to others | `page-bar` with the way back, `card` in two columns, `save-bar` | `PersonEditor`, `ServiceEditor` |

To link many records at once, such as people to a service, a second Livewire component with
`PicksLinks` goes in a side panel. It only says what was chosen; the page saves it. It
stays outside the form of the page, so Enter in the search does not save.

The routes follow the pages: `people`, `people.create`, `people.edit`. The menu marks
`people` on all three. A button that somebody may not use is not shown, and its Action
still refuses.

## Signing in

The domain `Access` has the pages (`Login`, `ForgotPassword`, `ResetPassword`), one Action
for each, and a `LogoutController` that receives a POST. They use the guest layout, with
`field` and `highlight-button`. What to keep:

- Five attempts for an email and an IP, then a wait, with `RateLimiter` in the Action.
- A new session after signing in, and `redirectIntended()`.
- The session ended and a new token after signing out.
- The same answer whether an email has an account or not, when asking for a new password.

Creating an account did not exist there, so it is new work: the same guest layout, an
Action of its own, the email confirmed before the account can do anything, and the same
answer when the email is already in use.

## What stayed in the first app

These were tied to its subject or used once, so they are not in the package: scores and
their bands, the comparison of two periods, the boxes of permissions, and the lists that
say which links are missing. If a second app needs one, that is when it moves here.
