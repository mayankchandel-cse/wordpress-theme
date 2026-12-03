# Demo Store — Custom WordPress Theme

A clean, lightweight custom WordPress theme built **from scratch** for a small
local business website (a demo shop / services business). No page builder, no
parent theme, no starter theme — every template, the stylesheet and the theme
logic were written by hand.

**Author:** Mayank Chandel (B.Tech CSE)
**Version:** 1.0.0 · **License:** GPL v2 or later · **Text domain:** `demo-store`

![Demo Store theme preview](screenshot.png)

> All content shown is generic **demo/sample content** ("Demo Store", sample
> services and sample posts). No real client, business or testimonials are
> represented.

## What it proves

- Hand-built WordPress theme development: template hierarchy, theme setup,
  menus, widget areas, enqueueing, custom logo / featured images, HTML5
  support, translation-ready strings.
- Responsive CSS written from scratch (CSS variables, flexbox/grid,
  mobile menu breakpoint) — no CSS framework.
- PHP template logic: the Loop, pagination, post navigation, comments,
  search and 404 handling, with escaping (`esc_html`, `esc_url`,
  `wp_kses_post`) throughout.

## Stack

- **PHP 7.4+** (verified with PHP 8.3 CLI) — WordPress theme templates
- **WordPress 6.0+** — theme APIs only; no plugins required
- **CSS3** (custom, in `style.css`) and **vanilla JavaScript** (`js/main.js`,
  mobile menu toggle only)

## Template files

| File | Purpose |
|---|---|
| `style.css` | Theme header + all styles (responsive, ~400 lines) |
| `functions.php` | Theme setup, menus, widget areas, enqueueing, excerpt helpers |
| `header.php` | Doctype, `<head>`, site branding, primary navigation (with a page-list fallback when no menu is assigned) |
| `footer.php` | Footer widget columns, footer menu, copyright/site info |
| `index.php` | Blog home — hero + demo services section on the front page, then the post loop with pagination |
| `single.php` | Single post view (featured image, meta, tags, post navigation, comments) |
| `page.php` | Single page view |
| `archive.php` | Category / tag / date / author archives |
| `search.php` | Search results |
| `404.php` | Page-not-found template with search form |
| `sidebar.php` | Sidebar widget area |
| `comments.php` | Comment list + comment form |
| `js/main.js` | Mobile menu toggle |
| `screenshot.png` | Real screenshot of the theme's front page, rendered from the theme's own HTML + CSS in headless Chrome (1200×900) |

## Features

- Two navigation menus (Primary, Footer) and four widget areas (Sidebar + 3 footer columns)
- Featured images with a custom `demo-store-featured` image size (1140×480, hard crop)
- Custom logo and custom background support, `title-tag`, HTML5 markup, automatic feed links
- Front-page hero and a three-card services section (demo content, easy to replace)
- Threaded comments, post pagination, previous/next post navigation
- Responsive layout: 3-column services → 2 → 1 column; mobile menu toggle under 640px
- Accessibility: skip link, screen-reader text, ARIA labels on navigation

## Install in WordPress

1. Zip this folder (or copy the folder itself) so the theme directory is
   named `demo-store`.
2. In the WordPress admin go to **Appearance → Themes → Add New → Upload
   Theme**, choose the zip and click **Install Now**, then **Activate**.
   — or — copy the folder into `wp-content/themes/` on the server
   (`wp-content/themes/demo-store/`) and activate it under
   **Appearance → Themes**.
3. Set up content:
   - **Appearance → Menus** — create a menu and assign it to *Primary Menu*
     (and optionally *Footer Menu*). If no menu is assigned, the theme falls
     back to a simple list of pages.
   - **Appearance → Widgets** — add widgets to *Sidebar* and *Footer 1–3*.
   - **Appearance → Customize** — optionally set a custom logo.
   - Create a few posts/pages; set a static front page under
     **Settings → Reading** if you want the hero + services section as the
     home page (the hero shows on the front page).
4. No plugins are required. Works with WordPress 6.0+ and PHP 7.4+.

## Verification (done during development)

- `php -l` run on every `.php` file — all pass with no syntax errors.
- `functions.php` loaded in a stubbed WordPress environment: setup,
  widget-registration and enqueue callbacks all ran without errors.
- `index.php`, `single.php` and `page.php` rendered through stubbed
  WordPress functions (fake posts, no real WordPress install) — hero,
  services, post loop, footer and the no-menu navigation fallback all
  present in the output.
- `screenshot.png` is a genuine render: the stub-rendered front-page HTML
  plus the theme's own `style.css`, screenshotted in headless Chrome.
