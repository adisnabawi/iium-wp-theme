# IIUM 2021 WordPress Theme

The first WordPress theme for IIUM, built to keep IIUM websites consistent with the university design. The design is by OCAP (Office of Communication and Publications). Development is overseen by Adis Nabawi (adis@iium.edu.my / adisazizan@gmail.com).

| | |
|---|---|
| Version | 1.4.1 |
| Requires WordPress | 6.5+ (tested up to 7.1) |
| Requires PHP | 7.4+ (PHP 8.4 is the default and recommended version) |
| Text domain | `iium2021` |
| License | GPL-2.0-or-later |

## Features

- Bootstrap 4 layout, loaded from a CDN with Subresource Integrity (SRI).
- **Large navigation**: multi-level dropdowns, side flyouts and mega menus. On small screens the menu collapses into an animated hamburger with accordion submenus.
- Keyboard and screen-reader friendly: skip link, ARIA `aria-expanded` toggles, <kbd>Esc</kbd> to close, focus outlines and reduced-motion support.
- IIUM footer with four link columns (Students & Parents, Researchers/Lecturers/Alumni, Business & Government, Others).
- Custom logo, featured images and block styles.
- Public read-only REST endpoints used by the **List of Sites** plugin.

## Installation

### From a zip (production)

1. Build the zip on your machine (see [Building](#building)) or zip the `iium-wp-theme` folder.
2. In WordPress go to **Appearance → Themes → Add New → Upload Theme**, upload `iium-wp-theme.zip`, then click **Activate**.

### Manually (FTP/SSH)

1. Copy the `iium-wp-theme` folder to `wp-content/themes/`.
2. Activate it in **Appearance → Themes**.

Do not upload `node_modules/`, `.git/`, `package.json` or `style.scss` to the server. They are listed in `.distignore`.

## Setup after activation

1. **Logo**: go to **Appearance → Customize → Site Identity** and upload the IIUM logo. It is used in both the header and the footer.
2. **Menus**: go to **Appearance → Menus** and assign menus to these locations:

   | Location | Used for |
   |---|---|
   | Primary | Main navigation bar |
   | Students & Parents | Footer column 1 |
   | Researchers, Lecturers & Alumni | Footer column 2 |
   | Business, Government & Related Links | Footer column 3 |
   | Others | Footer column 4 |
   | Footer Menu, Social Links Menu | Registered for future use; not output yet |

3. **Privacy policy link**: set it in **Settings → Privacy**. It appears in the footer.

## Building a big navigation menu

The Primary menu supports up to **4 levels**.

### Standard dropdowns

Nest items under a top-level item. The second level opens as a dropdown. The third level and deeper open as side flyouts, which flip to the left automatically if they would run off-screen.

### Mega menu (multi-column panel)

Use a mega menu for a large section such as **About**, which has the columns General, Leadership, Management and Others on www.iium.edu.my.

1. In **Appearance → Menus**, open **Screen Options** (top right) and tick **CSS Classes**.
2. On the top-level item (e.g. *About*), set **CSS Classes** to `mega-menu`.
3. Structure it like this:

   ```
   About                      ← class: mega-menu
   ├── General                ← column heading (can link to a page or be a Custom Link "#")
   │   ├── Educational Goals
   │   ├── Vision and Mission
   │   └── Client Charter
   ├── Leadership             ← column heading
   │   ├── Constitutional Head
   │   ├── President
   │   └── Rector
   ├── Management             ← column heading
   │   └── …
   └── Others                 ← column heading
       └── …
   ```

The panel spans the full container width and creates as many columns as there are headings, wrapping onto new rows when needed. On mobile the mega menu becomes a normal accordion.

### Behaviour

| | Desktop (≥ 992px) | Mobile (< 992px) |
|---|---|---|
| Open submenu | Hover, or click/Enter on the ▾ button | Tap the ▾ button |
| Close | Move the mouse away, <kbd>Esc</kbd>, or click outside | Tap ▾ again, or <kbd>Esc</kbd> |
| Many top-level items | Wrap onto a second line | Stacked list |

## REST API

Both endpoints are public and read-only.

| Endpoint | Returns |
|---|---|
| `GET /wp-json/iium-wp-theme/v1/logo/` | `{ "logo": "<url or null>" }` |
| `GET /wp-json/iium-wp-theme/v1/sites/` | On multisite: list of **public, active** sites (`name`, `url`, `last_updated`, `public`, `description`). Archived, deleted, spam and private sites are never exposed. On a single site: `{ "status": "Not a multisite site" }` |

## Development

```
iium-wp-theme/
├── style.scss        ← edit styles here
├── style.css         ← compiled output (also holds the theme header WordPress reads)
├── functions.php     ← theme setup, assets, navigation toggle, REST routes, hardening
├── header.php / footer.php
├── index.php / home.php / search.php
├── js/master.js      ← navigation behaviour (vanilla JS, no jQuery)
└── img/              ← footer backgrounds
```

### Building

Requires Node.js 18+.

```bash
npm install
npm run build   # compile style.scss → style.css
npm run watch   # recompile on save
npm run zip     # creates ../iium-wp-theme.zip ready to upload
```

Keep the comment block at the top of `style.scss`. WordPress reads the theme name and version from it after it is compiled into `style.css`.

### Releasing

1. Bump `Version` in `style.scss` and in `package.json`.
2. Run `npm run build` and then `npm run zip`.
3. Upload the zip, or replace the theme folder on the server.

## Security notes

- All template output is escaped (`esc_html`, `esc_attr`, `esc_url`).
- REST routes declare `permission_callback` and expose public data only.
- The WordPress version generator meta tag is removed.
- CDN stylesheets are pinned to a version and verified with SRI.
- Directory listing is blocked with `index.php` files in the asset folders.

Recommended at the server or plugin level (outside the theme's scope): HTTPS everywhere, security headers (CSP, HSTS, `X-Content-Type-Options`), disabling XML-RPC if unused, limiting login attempts, and keeping WordPress core and plugins updated.

## Changelog

### 1.4.1
- Compatibility: declared tested up to WordPress 7.1, with PHP 8.4 as the default runtime (minimum 7.4). Requires WordPress 6.5 or newer.
- The navigation script now loads with the `defer` strategy (WordPress 6.3+ script API).
- The no-js detection script is printed with `wp_print_inline_script_tag()`, which works with a Content Security Policy.

### 1.4.0
- New accessible navigation: a single responsive menu (it was rendered twice before), multi-level flyouts, `mega-menu` support, keyboard support and ARIA.
- Removed the jQuery dependency from the theme script.
- CDN styles are now enqueued properly with SRI. Removed the hardcoded `<title>`, the duplicate viewport tag and the cache meta tag.
- REST: added `permission_callback`, and `/sites` now returns only public, active sites.
- Search: results were cut short by `return` inside the loop. Added escaping and pagination.
- Footer: dynamic copyright year, `tel:`/`mailto:` links, removed a call to a missing template part.
- Cleanup: removed `.DS_Store` and the stale source map. Added `.gitignore`, `.distignore` and npm build scripts.

### 1.3.2
- Previous release.
