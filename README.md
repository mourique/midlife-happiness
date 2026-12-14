# Midlife Happiness

Kirby 6 with Composer. Use PHP 8.3–8.6.

```sh
composer install
composer start
```

Open http://localhost:8000. The home page is blank until the default template has content.

For Apache, use `public/` as the document root and enable URL rewriting.
PHP needs write access to `data/` and `public/media/`.

- `site/` contains the configuration, blueprints and templates.
- `public/assets/` contains static files.
- `data/storage/` holds site content, accounts, languages and the license. Back up this directory separately.
- `data/runtime/` contains the cache, logs and sessions.
