# IIUM 2021 WordPress Theme

[![CI](https://github.com/adisnabawi/iium-wp-theme/actions/workflows/ci.yml/badge.svg?branch=main)](https://github.com/adisnabawi/iium-wp-theme/actions/workflows/ci.yml)
[![Latest release](https://img.shields.io/github/v/release/adisnabawi/iium-wp-theme)](https://github.com/adisnabawi/iium-wp-theme/releases/latest)
[![License: GPL v2+](https://img.shields.io/badge/license-GPL--2.0--or--later-blue.svg)](http://www.gnu.org/licenses/gpl-2.0.html)

The first WordPress theme for IIUM, built to keep IIUM websites consistent with the university design. The design is by OCAP (Office of Communication and Publications). Development is overseen by Adis Nabawi (adis@iium.edu.my / adisazizan@gmail.com).

| | |
|---|---|
| Version | 1.7.0 |
| Requires WordPress | 6.5+ (tested up to 7.1) |
| Requires PHP | 7.4+ (PHP 8.4 is the default and recommended version) |
| Text domain | `iium2021` |
| License | GPL-2.0-or-later |

![IIUM theme: header, navigation and hero](docs/screenshots/desktop-header.jpg)

## Screenshots

![Theme preview: header, hero and highlights slider](screenshot.png)

| Highlights slider | News cards (live newsroom feed) |
|---|---|
| ![Highlights slider](docs/screenshots/slider.jpg) | ![News section](docs/screenshots/news.jpg) |

| Videos (lite YouTube) | Mobile (header, full-screen menu, footer) |
|---|---|
| ![Videos section](docs/screenshots/videos.jpg) | ![Mobile views](docs/screenshots/mobile.jpg) |

| Mega menu (desktop) | Footer |
|---|---|
| ![Mega menu](docs/screenshots/mega-menu.jpg) | ![Footer](docs/screenshots/footer.jpg) |

## Features

- **Corporate header**: a top bar with quick links and social icons, the full IIUM logo with the Tawhidic tagline, and a **sticky** teal navigation bar with gold hover underlines.
- **Large navigation**: multi-level dropdowns, side flyouts and **mega menus** in white corporate panels. On mobile the header collapses into one slim white bar (crest and name, **Menu** button) that opens a full-screen panel with accordion menus, search, quick links and social icons.
- **Branded footer**: the campus-map background with a dark overlay, white logo, contact details with icons, the Malaysia MADANI badge, four link columns whose headings come from the menu names, and a bottom bar with the copyright, privacy link and social icons.
- **Front page** (`front-page.php`): full-width block content. A seed script builds the iium.edu.my sections: hero, a **highlights slider**, quick links, **news cards with pictures** from the live newsroom feed, and a **Videos** band with click-to-play embeds.
- **Slider without a plugin**: any Gallery block with the class `iium-slider` becomes an accessible carousel. It autoplays (pausing on hover, focus or the pause button, and turned off for reduced motion), has a counter, an autoplay progress line and previous, pause and next buttons, supports swiping and arrow keys, and stays a swipeable strip without JavaScript.
- **IIUM Branding settings** in the Customizer: logos, footer background, badge, address, phone, fax and email.
- Fully responsive at desktop (≥ 992px), tablet and phone widths. On small screens the wide logo is cropped to the crest and name.
- Keyboard and screen-reader friendly: skip link, ARIA `aria-expanded` toggles, <kbd>Esc</kbd> to close, focus outlines and reduced-motion support.
- Bootstrap 4 and Font Awesome 6 from CDNs with Subresource Integrity (SRI). Font Awesome 4 class names still work through the v4 shims.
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

### Quick start: copy the iium.edu.my menus and Home page

From the WordPress root, run:

```bash
php wp-content/themes/iium-wp-theme/tools/seed-content.php
```

The script:
- creates all the menus (Primary with the About mega menu, Top Bar, four footer columns and Social Links) and assigns them to their locations
- creates the **Home** page and sets it as the static front page
- sets the site title and tagline

It is safe to re-run: menus with the same names are rebuilt, and the Home page is updated in place. It runs from the command line only and is not included in the deploy zip.

### Manual setup

1. **Branding**: go to **Appearance → Customize → IIUM Branding**. The images default to the official assets on www.iium.edu.my. Upload local copies there to stop loading them from that site. A logo set in **Site Identity** overrides the header logo.
2. **Menus**: go to **Appearance → Menus** and assign menus to these locations:

   | Location | Used for |
   |---|---|
   | Primary | Sticky main navigation bar (supports `mega-menu`) |
   | Top Bar Menu | Quick links in the top bar (hidden on phones) |
   | Social Links Menu | Round icons in the top bar and footer. The icon is chosen from the URL: Facebook, X, YouTube, Instagram, TikTok, Threads, LinkedIn, Telegram or WhatsApp. |
   | Students & Parents · Researchers & Alumni · Business & Governments · Others | The four footer columns. **The column heading is the menu's name.** |
   | Footer Menu | Registered for future use; not output yet |

3. **Front page**: in **Settings → Reading**, choose "A static page" and select your Home page. `front-page.php` renders it full width without a title.
4. **Privacy policy link**: set it in **Settings → Privacy**. It appears in the footer's bottom bar.

### Front page sections

The Home page is ordinary block content. Each section is a Group block with one of these CSS classes (**Block → Advanced → Additional CSS class**):

| Class | Section |
|---|---|
| `iium-section iium-hero` | Hero: "Study at IIUM", lead text and a call-to-action button |
| `iium-section iium-highlights` | Highlights slider band (holds the Gallery block below; straddles the hero background) |
| `iium-slider` (on a **Gallery** block) | Turns the gallery into the slider. Add, remove and reorder images in the gallery. Use 1330 × 738 images (the iium.edu.my masthead size) with descriptive alt text. Image captions show over the slide, and an image link makes the slide clickable. |
| `iium-section iium-quicklinks` | Row of icon links (iKNOW, i-First, Whistleblower, Branding) |
| `iium-section iium-news` | A heading with the class `iium-section-title`, plus an **RSS** block using `https://newsroom.iium.edu.my/index.php/feed/` |
| `iium-news-cards` (on the **RSS** block) | Shows the feed as news cards: each article's picture (the first image in the post), date, title and excerpt, with the newest story as a large featured card (picture on top, title and excerpt below) beside two compact stories. The feed is cached for an hour. Without the class you get the plain RSS list. |
| `iium-section iium-videos` | Deep teal Videos band |
| `iium-video-grid` (on a Group block inside it) | Grid of YouTube **Embed** blocks: the first video is featured (2 × 2) and the next two stack beside it |
| `iium-lite-video` (on a YouTube **Embed** block) | Shows the thumbnail, title and a play button, and loads the privacy-enhanced `youtube-nocookie.com` player only on click. Without JavaScript it links to YouTube. The embed caption, if any, replaces the YouTube title. |
| `iium-more` (on a Buttons block) | Light "More …" button |

The seed script links the slider images to their URLs on www.iium.edu.my. For production, upload the images to the Media Library and replace them in the gallery, so the site doesn't depend on another server.

## Page templates and Elementor

| Template | Used for | Layout |
|---|---|---|
| `page.php` | Pages | Page header band (breadcrumbs, title, featured image as background), then content at a readable width. Wide and full-width blocks break out of that width. |
| `single.php` | Posts | Header band with date and categories, featured image, content, tags, previous/next links and comments |
| `templates/full-width.php` | **Full Width (no page header)**, chosen under Page → Template | Content runs edge to edge between the site header and footer |
| `index.php` | News page, categories, tags and archives | Header band and a responsive grid of post cards with pagination |
| `search.php` / `searchform.php` | Search | Results grid and a rounded search box |
| `404.php` | Not found | Friendly message, search box and a homepage button |
| `front-page.php` | Static front page | Full-width content without a title |
| `comments.php` | Comments | Avatar cards, reply buttons and a styled form |

### Elementor

The theme works with **Elementor** (free) and **Elementor Pro**:

- **Pages built with Elementor** use the default template: the IIUM header and footer, the page header band, and full-width Elementor content without the theme's width limit.
- To remove the title band, turn on **Hide Title** in Elementor's page settings (⚙), or choose the **Full Width (no page header)** template.
- Elementor's own **Elementor Canvas** (blank page) and **Elementor Full Width** templates also work.
- **Elementor Pro Theme Builder**: Header, Footer, Single and Archive templates replace the theme's versions wherever they are assigned (the core locations are registered). Without Pro, the theme's header and footer are used.
- Content width is 1320px (`$content_width`). Running `tools/seed-content.php` with Elementor active sets the kit for you. To do it by hand, open **Site Settings**:
  - **Layout**: content width **1320**, container padding **24px** left and right.
  - **Global colours**: primary `#17605F`, secondary `#0F4746`, text `#1F2933`, accent `#D39E1F`.
  - **Global fonts**: leave the family empty so the theme font is used.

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
| Many top-level items | Wrap onto a second line | Stacked list (scrolls inside the menu if it is long) |
| Position | Sticky at the top while scrolling (offset below the admin bar) | Sticky "Menu" bar |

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
├── functions.php     ← setup, assets, navigation toggle, branding Customizer, social/footer helpers, REST routes
├── header.php        ← top bar, branding bar, sticky navigation
├── footer.php        ← footer (contact, columns, bottom bar)
├── front-page.php    ← full-width front page
├── page.php / single.php / index.php / search.php / 404.php / comments.php / searchform.php
├── templates/full-width.php ← "Full Width (no page header)" page template
├── template-parts/   ← page-header.php (title band + breadcrumbs), card.php (post card)
├── js/master.js      ← navigation behaviour (vanilla JS, no jQuery)
├── js/scheme.js      ← light/dark switch (loaded only when the visitor switch is enabled)
├── js/slider.js      ← Gallery → carousel for the `iium-slider` class (loaded only where used)
├── js/lite-video.js  ← click-to-play YouTube for `iium-lite-video` embeds (loaded only where used)
├── img/              ← Kerawang lattice and rosette SVGs, footer backgrounds
├── phpcs.xml.dist    ← security and PHP-compatibility ruleset used by CI (not deployed)
├── .github/          ← CI workflow and Dependabot config (not deployed)
├── tools/seed-content.php   ← imports the iium.edu.my menus and Home page (CLI, not deployed)
└── docs/screenshots/        ← README images (not deployed)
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

### Continuous integration

`.github/workflows/ci.yml` runs **only on pushes to `main`** (nothing runs on other branches). All jobs must pass:

| Job | What it checks |
|---|---|
| PHP lint | Every PHP file parses on PHP 7.4 (minimum) and 8.4 |
| Security and compatibility (PHPCS) | WordPress security sniffs: output escaping, nonce verification, sanitised and validated input, prepared SQL, no `eval`/`create_function`, no discouraged or dev functions, plus PHPCompatibility for PHP 7.4+ (ruleset: `phpcs.xml.dist`) |
| Build, version and script checks | `style.css` matches a fresh build of `style.scss`, JS syntax, theme header fields, and the version is identical in `style.scss`, `style.css`, `package.json` and the README changelog |
| Dependency audit | `npm audit` fails on high or critical advisories |
| Secret scan | Gitleaks over the full history |

The workflow has read-only permissions, and Dependabot proposes weekly updates for GitHub Actions and npm packages. To run the PHP checks locally: `composer global require squizlabs/php_codesniffer wp-coding-standards/wpcs phpcompatibility/phpcompatibility-wp dealerdirect/phpcodesniffer-composer-installer`, then `phpcs --standard=phpcs.xml.dist`.

### Releasing

1. Bump `Version` in `style.scss` and in `package.json`, and add a changelog entry below (CI fails if they disagree).
2. Run `npm run build` and then `npm run zip`.
3. Commit, tag `vX.Y.Z`, push with `--follow-tags`, and publish a GitHub release with the zip attached.
4. To refresh the README screenshots, save them to `docs/screenshots/`. `screenshot.png` (1200×900) is the preview shown in **Appearance → Themes**.

## Security notes

- All template output is escaped (`esc_html`, `esc_attr`, `esc_url`).
- REST routes declare `permission_callback` and expose public data only.
- The WordPress version generator meta tag is removed.
- CDN stylesheets are pinned to a version and verified with SRI.
- Directory listing is blocked with `index.php` files in the asset folders.
- CI on `main` enforces these automatically: escaping, nonce and input-sanitisation sniffs, PHP 7.4+ compatibility, dependency audit and a secret scan (see Continuous integration).

Recommended at the server or plugin level (outside the theme's scope): HTTPS everywhere, security headers (CSP, HSTS, `X-Content-Type-Options`), disabling XML-RPC if unused, limiting login attempts, and keeping WordPress core and plugins updated.

## Changelog

### 1.7.0
- **Kerawang design**: page headers get a deep teal band with a subtle pierced-lattice pattern and a large eight-fold rosette (echoing the IIUM crest). Headings, separators and cards pick up quiet Kerawang accents, with no loud colours.
- **Dark mode (opt-in)**: Customizer → Colour Scheme: Light (default), Dark, or Automatic (follows the visitor's device). An optional light/dark switch for visitors (top bar on desktop, menu panel on mobile) remembers their choice, and the scheme is applied before first paint so there is no flash. New "Header logo for dark mode" setting (defaults to the white IIUM logo). Content built in Elementor keeps its own colours.
- **Mobile polish**: tighter page headers, single-line scrolling breadcrumbs, sideways-scrolling tables, 44px buttons, single-column listings.
- **CI and security**: GitHub Actions on `main` (PHP lint 7.4/8.4, WordPress security and compatibility PHPCS, build and version consistency, `npm audit`, Gitleaks) and Dependabot.

### 1.6.3
- **News cards**: long unbroken words in a title or excerpt (for example a greeting with no spaces) now wrap inside the card on phones instead of running past its edge.

### 1.6.2
- **News cards**: fixed a tall featured card that stretched the grid when the story picture was square or portrait. Pictures now fill fixed-height frames, the featured text sits below the picture (no more text over posters), and the side stories have even heights. Refreshed the News screenshot.

### 1.6.1
- Contact page: the Pagoh pin now points at the real campus (Pagoh Education Hub), and campus popups show photos with Call and Directions buttons.
- Works with Evenergy Maps 2.0.1 (security hardening for local data files).

### 1.6.0
- **Contact page**: new `tools/seed-contact.php` builds a designed Contact page (info cards, campus cards with tap-to-call and directions, and a campus map using the Evenergy Maps plugin) and points the "Contact Info" menu link at it. Styles under `.iium-contact` in `style.scss`.
- `seed-content.php` now links "Contact Info" to the local Contact page.

### 1.5.0
- **Header redesign**: a top bar with quick links (new **Top Bar Menu** location) and social icons, a clean white branding bar with the full IIUM logo, and a sticky navigation bar matching iium.edu.my (`#17605f`, gold `#e5b27e` active state and underline).
- **Dropdowns and mega menu** are now white corporate panels with a gold top border, teal column headings and a subtle open animation.
- **Mobile header rebuilt**: the top bar, logo bar and menu bar merge into one slim, sticky white bar with the crest and name and a **Menu / Close** button. The menu opens as a full-screen panel with large touch targets, accordion submenus, a search box, the Top Bar quick links and social icons, and page scrolling is locked while it is open.
- **Footer redesign**: campus-map background with a dark overlay, contact details with icons, gold-accented column headings taken from the menu names, a MADANI badge, and a bottom bar with the copyright, privacy link and social icons. Responsive grid: 5, then 3, 2 and 1 columns.
- New **IIUM Branding** Customizer section (logos, footer background, badge, contact details) and a social links menu with automatic Font Awesome 6 brand icons.
- New `front-page.php` and front page section styles. `tools/seed-content.php` imports the iium.edu.my menus and Home page (hero, quick links, live news RSS, videos).
- **Content templates**: new `page.php`, `single.php`, `index.php` (card grid), `search.php`, `404.php`, `comments.php` and `searchform.php`, with a branded page header band (breadcrumbs and a gold accent), readable typography, wide and full-width block support, styled tables, quotes and buttons, and responsive post cards. Removed the placeholder `home.php`.
- **Elementor support**: Elementor pages render at full width, Elementor's **Hide Title** setting hides the page header, a new **Full Width (no page header)** template, Elementor Pro Theme Builder locations for header, footer, single and archive, and `$content_width` set to 1320.
- Upgraded Font Awesome 4.7 to 6.7.2 (with v4 shims), with SRI. The CDN style handles are prefixed (`iium2021-bootstrap`, `iium2021-font-awesome`), and SRI is added only to CDN URLs. This fixes icons disappearing when Elementor registers its own `font-awesome` handle.
- **Highlights slider**: Gallery blocks with the class `iium-slider` become a carousel (`js/slider.js`, loaded only on pages that use it). The Home page gets the 13 current iium.edu.my masthead slides under the hero.
- **News cards**: the RSS block with the class `iium-news-cards` renders the newsroom feed as picture cards (featured story, two compact stories, then a grid), using `fetch_feed()` with a one-hour cache.
- **Videos redesign**: a deep teal band with a featured video and two stacked beside it, and lite YouTube embeds (thumbnail, title, play button; the `youtube-nocookie.com` player loads on click).
- New theme `screenshot.png` and README screenshots (slider, news, videos, mobile).
- `tools/seed-content.php` also sets the active Elementor kit to the IIUM palette, the theme font, a 1320px container and pill buttons.
- The SCSS is compiled with Dart Sass using `sass:color` (no deprecation warnings). Added screenshots to the README and a new theme screenshot.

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
