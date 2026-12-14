# Midlife Happiness

Kirby 6 with Composer. Use PHP 8.3–8.6.

```sh
composer install
composer start
```

Open http://localhost:8000. The home page is blank until the default template has content.

## Adventures

Content is not in Git. In the Kirby Panel, create a top-level **Abenteuerübersicht**
with the slug `adventures` and set its status to **Listed** to show it in the menu.
Add **Abenteuer** pages inside it. Only listed adventures appear on the overview.

## Storage

For Apache, use `public/` as the document root and enable URL rewriting.
PHP needs write access to `data/` and `public/media/`.

- `site/` contains the configuration, blueprints and templates.
- `public/assets/` contains static files.
- `data/storage/` holds site content, accounts, languages and the license. Back up this directory separately.
- `data/runtime/` contains the cache, logs and sessions.
