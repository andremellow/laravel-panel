# Laravel Panel (andremellow/laravel-panel)

The screens of this app use the components of this package. Read `vendor/andremellow/laravel-panel/README.md` for the list.

- Before writing markup, look for the component: `x-panel::field` for a field, `x-panel::card` for a box, `x-panel::list` for a table, `x-panel::side-panel` for a panel. Buttons are `flux:button`.
- Never copy the markup or the `panel-*` classes of a component into a page. If something is missing for every app, propose it in the package; if only this app needs it, make a component here from the ones of the package.
- Colors come from `--panel-brand`, `--panel-highlight` and `--panel-link`, set once in the CSS of the app. In pages use utilities such as `text-panel-muted`, not hex colors.
- Lists use the trait `SortsAndFilters` and pass `sortColumn()` to the query, never `$sort`. Forms in a side panel use `EditsInPanel`. Choosing many records uses `PicksLinks`.
- A `MenuItem` that is hidden is not protected: the route and the Action check the permission too.
