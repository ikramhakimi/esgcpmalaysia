# ESGCP Malaysia

A PHP and Tailwind starter with a shared component library.

## Local development

Use MAMP with PHP 7.4 or newer. With the default document root and Apache rewrite enabled, open
`http://localhost/esgcpmalaysia/` and `http://localhost/esgcpmalaysia/design`.

The PHP router renders pages from `views/pages/`. The design reference registry is in `includes/design-sections.php`.
See [Design Reference](docs/design-reference.md) for component usage.

## CSS

Run `npm ci` to install the dependencies from `package-lock.json`. Use `npm run watch:css` for local CSS changes or
`npm run build:css` for a minified `assets/build/app.css`. Follow the build and verification rules in `AGENTS.md`.

## Static preview

For static hosting, `npm run export:static` renders the pages and copies assets to `dist/`. The command replaces the
contents of `dist/` on each run. `vercel.json` points Vercel at that output. Exported pages expect to be served from the
site root.
