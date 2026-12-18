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

## Reports

Create a top-level **Berichtsübersicht** and set it to **Listed** to show it in
the menu. Add **Bericht** pages inside it. Select one listed **Abenteuer** on
each report. You can select the same adventure on any number of reports.

Listed reports appear on the overview, on the selected adventure and on other
reports for that adventure. Each report links back to its adventure. No manual
links are needed on the adventure page.

## Authors

Create a top-level **Autorenübersicht** in the Kirby Panel. Set it to **Listed**
to show it in the menu. Add an **Autor** page for each author. Use the author's
public name as the page title. Optionally add a profile photo (**Profilbild**),
short bio (**Kurzbiografie**) and website URL (**Website**).

Only listed author pages appear in the directory. Unlisted pages are still
accessible by URL. Keep a profile in draft until it is ready to publish.
Profiles do not require Kirby user accounts.

Select an optional **Autor** on a report to show a linked card with the author's
name and profile photo. The adventure overview counts all listed reports and
shows images for up to four different listed authors in each badge. Upload an
**Autogramm** on the author page to use it instead of the profile photo in
badges. Authors without either image still get a name card on their reports.

## Events

Create a top-level **Events** page with the slug `events` and set it to **Listed**.
Add rows with a date, title and optional listed **Bericht**. The page shows the
five most recent events before today, newest first. Events have no detail pages.
The newsletter form is disabled and does not collect email addresses.

## Storage

For Apache, use `public/` as the document root and enable URL rewriting.
PHP needs write access to `data/` and `public/media/`.

- `site/` contains the configuration, blueprints and templates.
- `public/assets/` contains static files.
- `data/storage/` holds site content, accounts, languages and the license. Back up this directory separately.
- `data/runtime/` contains the cache, logs and sessions.
