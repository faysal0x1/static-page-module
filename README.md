# Static Page Module

Static page management module (repository + migrations + Inertia pages) for Laravel.

## Installation

```
composer require nwidart/laravel-modules
composer require joshbrw/laravel-module-installer
composer require faysal0x1/static-page-module
php artisan module:enable StaticPage
php artisan migrate
php artisan vendor:publish --tag=static-page-views --force
php artisan optimize:clear
```

## Features
- Repository binding (`modules.static-page.repository`)
- JSX admin pages published via `static-page-views`
- Migrations for static pages + related tables

## License
MIT
