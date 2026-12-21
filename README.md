# Kinetic Vets

Website for a veterinary specialty practice.

## How it was built

Hand-coded HTML, CSS and UIkit, then converted to a custom WordPress theme where every page is assembled from ACF Pro flexible-content sections that can be added, swapped and reordered in the editor.

**Tech:** WordPress, PHP, ACF Pro, HTML, CSS, UIkit, JavaScript

## What's here

| Path | What it is |
|---|---|
| `wp-theme/kineticvets` | WordPress theme (ACF Pro sections) |
| `Kineticvets-PHP-DEV` | earlier WordPress theme, kept for reference |
| `html-version` | static HTML version (open `index.html`) |

## Run it

**Static version:** open the HTML page listed above in a browser. There is no build step.

**WordPress theme:** Copy `wp-theme/kineticvets` into `wp-content/themes/` of a WordPress install, install and activate **Advanced Custom Fields PRO** (paid, not included), activate the theme, then run **Tools > Import Site Content**. That adds the pages, sections, images, header and footer. Edit pages under Pages, and the header, footer and form email under Site Settings.

## Notes

- Lorem ipsum text and images marked "Placeholder" stand in for client content that is not included here.
- Form entries are saved in WordPress under Form Entries and emailed. Sending email needs a working mail setup on the server.
- The earlier theme: built on Frankel Agency's WordPress base theme (derived from HTML5 Blank, MIT; see the theme's LICENSE.md).
