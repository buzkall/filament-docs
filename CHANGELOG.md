# Changelog

## 1.2.3 - 2026-11-30

- A screen nested under another in the navigation (`$navigationParentItem`) keeps its doc: the sidebar lists it right
  after its parent. Filament moves such an item into its parent's child items, so its doc used to vanish from the
  sidebar, the search, the pager and the exports, and answered 404.

## 1.2.2 - 2026-11-23

- Filament 5.12: `docs:screenshot --panel` with an unknown panel id fails with "Unknown panel" instead of an error on
  null, now that `Filament::getPanel()` returns null for it rather than throwing.

## 1.2.1 - 2026-11-23

- `SECURITY.md`: report vulnerabilities privately through GitHub's private vulnerability reporting.
- The GitHub Actions workflows pin every action to a commit SHA.
- Dependabot keeps the actions and the Composer dependencies up to date, with a 7-day cooldown on new releases.

## 1.2.0 - 2026-11-20

- Markdown export: the "Export" menu (formerly "Export PDF") downloads the whole manual as a zip of the reader's docs,
  their screenshots under `images/` and a `README.md` index. Turn it off with `->markdownExport(false)`.
- `docs:screenshot` never shoots an error page: a page that answers 400 or above fails and keeps its old image. A view
  or edit shot refused with a 403 or 404 first tries the next records, up to ten and in primary key order, so a resource
  that refuses some records is shot with one it allows, and every run picks the same one.

## 1.1.1 - 2026-10-26

- The search highlight no longer marks a word inside another, nor short words such as "de" or "a" on their own: it
  marks the whole phrase as one, then each word where a word starts. Searching "copia de seguridad" used to mark every
  "de" in the doc, "descargarlos" included.

## 1.1.0 - 2026-10-26

- Docs in several panels: `->path()` and `->concepts()` on the plugin give a panel its own markdown folder and concept
  docs, and each panel keeps only the `screens` it registers, so a screen of another panel no longer breaks the sidebar.
  `docs:screenshot --panel` reads and writes that panel's folder and image URL.
- A panel without an `index` doc opens on the first doc of its sidebar.
- `->preprocessMarkdown()` rewrites a doc's markdown before it is rendered, searched or exported.
- A concept may have its own sidebar icon: `['label' => …, 'icon' => …]`.
- Catalan translations.
- The render cache is keyed by panel and file instead of slug.
- Fix: a screen whose navigation item links elsewhere than its index (`getNavigationUrl()`, e.g. a single-record
  resource opening its edit page) lost its doc. The sidebar and the "open in the panel" link now use that URL.

## 1.0.1 - 2026-10-19

- Fix the PDF export on PHP 8.4: it read `Dom\Element::$children`, which only exists in PHP 8.5.
- PHPStan checks against PHP 8.4, the lowest supported version.

## 1.0.0 - 2026-10-16

- First version, extracted from the docs page of a Filament app: the plugin, the page, the screenshot route and the
  `docs:screenshot` command.
- `filament-docs:install` and `filament-docs:uninstall`.
- Config merged deeply, so an app that overrides one screenshot setting keeps the other defaults.
- PDF export of the open doc and of the whole manual (`barryvdh/laravel-dompdf`), with `pdfExport()` and `pdfLogo()` on the plugin; the manual's contents list shows the page of each doc.
