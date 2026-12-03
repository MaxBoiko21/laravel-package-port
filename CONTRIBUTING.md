# Contributing

Thanks for helping track the Laravel ecosystem beyond PHP! All of the data on the site lives in flat JSON files in [`data/`](data). There's no database, so most contributions are a one-file pull request you can make right in GitHub's web editor.

## Reporting a port

Found (or built) a Rust or Go port of a package? Open its file in `data/packages/{vendor}/{package}.json` (or click **Edit** on its row on the site) and add an entry to `ports`, keyed by the language:

```json
{
    "$schema": "../../schema/package.schema.json",
    "name": "spatie/laravel-permission",
    "description": "Permission handling for Laravel 12 and up",
    "repository": "https://github.com/spatie/laravel-permission",
    "first_party": false,
    "ports": {
        "rust": {
            "status": "ported",
            "name": "laravel-permission-rust",
            "url": "https://github.com/spatie/laravel-permission-rust",
            "official": true,
            "notes": "Roles and permissions; no wildcard permissions yet."
        },
        "go": {
            "status": "in-progress",
            "url": "https://github.com/someone/go-permission"
        }
    }
}
```

Any language you leave out of `ports` shows as **Needs port**.

### Official and community ports

Set `"official": true` when the package's original author made the port: the same person or organization that owns the package's repository or Composer vendor (for example `spatie/laravel-csp-rust` for `spatie/laravel-csp`, or `barryvdh/go-laravel-debugbar` for `barryvdh/laravel-debugbar`). Leave it out for ports by anyone else, which the site labels as community ports (for example `rivervo/laravel-cashier`, a port of `laravel/cashier` that isn't by the Laravel team). Only `ported` and `in-progress` entries are labeled; both kinds count the same in every total.

`official` works on entries under `alternatives` too.

### Statuses

| Status           | Use it when…                                                                 | `url` required? |
|------------------|------------------------------------------------------------------------------|-----------------|
| `ported`         | A usable port exists.                                                        | Yes             |
| `in-progress`    | Someone is actively building one. Link to the repo, issue, or PR.            | Yes             |
| `built-in`       | The framework in that language already covers it, so no package is needed.  | No, but add `notes` |
| `not-applicable` | The package only makes sense in PHP (e.g. a PHP static analyzer).            | No, but add `notes` |
| `needs-port`     | Nothing exists yet. This is the default, so you rarely need to write it.     | No              |

### More than one port

If a package has several ports, list the extras under `alternatives`. When the original author has a port, it is always the main entry, even if a community port is more complete. Otherwise, use the most complete port:

```json
"rust": {
    "status": "ported",
    "name": "spatie-laravel-permission",
    "url": "https://github.com/spatie/laravel-permission-rust",
    "official": true,
    "alternatives": [
        { "name": "laravel-permission", "url": "https://github.com/rivervo/laravel-permission" }
    ]
}
```

Be picky about the main entry. It should be the original author's port, or a port that covers the vast majority (roughly 75% or more) of the package's features, including its Laravel integration. A package that is only similar, covers part of the package (one provider, one country, no Laravel integration), ports a different package, or is a general-purpose library goes under `alternatives` instead, even when there is no main entry. Keep the status as `needs-port` (or `built-in` / `not-applicable`) and explain the gap in `notes`:

```json
"go": {
    "status": "needs-port",
    "notes": "No Laravel port yet. `github.com/yeqown/go-qrcode/v2` is a general-purpose library, not a Laravel package.",
    "alternatives": [
        { "name": "github.com/yeqown/go-qrcode/v2", "url": "https://github.com/yeqown/go-qrcode" }
    ]
}
```

## Adding a package

Create `data/packages/{vendor}/{package}.json`. The file path must match the Composer package name. Copy an existing file as a starting point and fill in:

- `name`: the Composer package name
- `description`: a one-line description (the Packagist description is fine)
- `repository`: the source repository URL
- `first_party`: `true` for packages maintained by the Laravel team
- `abandoned`: `true` if Packagist marks it abandoned (optional)
- `ports`: `{}` if you don't know of any ports

Leave download and star counts alone. They're pulled from Packagist automatically into `data/stats.json`.

We're aiming for packages people actually use in Laravel apps. Low-download packages or packages that aren't Laravel-specific may not be accepted.

## Adding a language

Add an entry to [`data/languages.json`](data/languages.json):

```json
{
    "key": "elixir",
    "name": "Elixir",
    "framework": "The Laravel-style framework's name",
    "framework_url": "https://..."
}
```

A new column will appear on the site, with every package marked **Needs port**.

## Checking your change

Your editor should autocomplete and validate package files using the JSON schema at [`data/schema/package.schema.json`](data/schema/package.schema.json). CI runs the full validation on every pull request. To run it locally:

```bash
composer install
php artisan test --filter=CatalogData
```

Failures say exactly which file is wrong and why.

## Working on the site itself

```bash
composer setup     # install, build assets
composer dev       # run the dev server
php artisan test   # run the tests
php artisan ports:refresh-stats   # re-pull download/star counts from Packagist
```
