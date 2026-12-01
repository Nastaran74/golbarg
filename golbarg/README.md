# Golbarg — RTL WooCommerce theme for beauty shops

A soft, modern WordPress theme for Persian (RTL) cosmetics and skincare stores, built with **PHP + Tailwind CSS v4** and designed to be extended.

![Homepage](docs/home.png)

## Features

- **Skin-type finder** — a 3-question quiz on the homepage; results come from a custom REST endpoint (`GET /wp-json/golbarg/v1/skin-finder?type=dry`) with transient caching.
- **Color swatches** for variable products (lipstick, foundation…). Each attribute term gets a color picker in the admin; the front end keeps WooCommerce's `<select>` and drives it from the swatches.
- **Live cart count** in the header through WooCommerce cart fragments.
- **Hook-based WooCommerce layout** — product cards, shop header, single product badges and trust row are built with `add_action` / `remove_action`, with **zero template overrides**, so WooCommerce updates never leave outdated templates.
- **Customizer** — brand color (re-themes every Tailwind utility through CSS variables), announcement bar, hero text/image, Instagram and phone.
- Glass sticky header, mobile drawer, search overlay (`/` shortcut), accessible tabs, scroll reveal, `prefers-reduced-motion` support.
- Self-hosted **Vazirmatn** variable font (no external requests), RTL forced for `fa_*` locales.

| Product page | Skin finder | Mobile |
|---|---|---|
| ![](docs/product.png) | ![](docs/quiz.png) | ![](docs/home-mobile.png) |

## Structure

```
golbarg/
├── functions.php          # loads files from inc/ (filterable list)
├── inc/
│   ├── setup.php          # theme supports, menus, image sizes, RTL
│   ├── enqueue.php        # assets with filemtime() cache busting
│   ├── customizer.php     # options + CSS variable overrides
│   ├── template-tags.php  # icons, cart count, headings, menu classes
│   ├── skin-finder.php    # quiz data + REST route
│   ├── woocommerce.php    # wrappers, product card, single product
│   └── swatches.php       # term meta + swatch rendering
├── template-parts/
│   ├── home/              # one file per homepage section
│   └── content/card.php
├── assets/
│   ├── src/css/main.css   # Tailwind source + design tokens (@theme)
│   ├── dist/main.css      # compiled, committed
│   ├── js/main.js         # vanilla JS, no build step
│   └── fonts/
└── front-page.php, header.php, footer.php, index.php, single.php, page.php, 404.php
```

## Setup

1. Copy the `golbarg` folder to `wp-content/themes/` and activate it.
2. Install and activate WooCommerce.
3. **Appearance → Customize → تنظیمات گلبرگ** for color, hero and contact info.
4. Assign menus to *Primary* and *Footer*.
5. Skin finder: tag products with `skin-dry`, `skin-oily`, `skin-combination`, `skin-sensitive` or `skin-normal`.
6. Swatches: **Products → Attributes → (e.g. Color) → Configure terms**, set a color for each term.

## Development

```bash
npm install
npm run watch   # rebuild CSS while editing
npm run build   # minified production CSS
```

Colors, fonts, radii and shadows live in the `@theme` block of `assets/src/css/main.css`.

## Extending

| Hook | Type | Use |
|---|---|---|
| `golbarg_home_sections` | filter | add, remove or reorder homepage sections |
| `golbarg_before_section_{key}` / `golbarg_after_section_{key}` | action | inject content around a section |
| `golbarg_skin_types`, `golbarg_skin_questions` | filter | change quiz results and questions |
| `golbarg_product_tabs` | filter | change homepage product tabs |
| `golbarg_product_card_media` | action | add wishlist / quick view buttons on cards |
| `golbarg_trust_items`, `golbarg_benefits`, `golbarg_promos`, `golbarg_hero_stats` | filter | edit content blocks |
| `golbarg_use_swatches` | filter | turn swatches off for an attribute |
| `golbarg_icons` | filter | register new SVG icons |
| `golbarg_includes` | filter | load or drop feature files |
| `golbarg_before_header`, `golbarg_after_header`, `golbarg_before_footer`, `golbarg_after_footer` | action | layout slots |

Example — remove the journal section from a child theme:

```php
add_filter( 'golbarg_home_sections', function ( $sections ) {
	unset( $sections['journal'] );
	return $sections;
} );
```

## Requirements

WordPress 6.4+, PHP 7.4+, WooCommerce 8.0+ (tested with 11.3).

## License

GPL-2.0-or-later. Vazirmatn font: SIL Open Font License (`assets/fonts/OFL.txt`).

---

**فارسی:** قالب «گلبرگ» یک قالب راست‌چین ووکامرس برای فروشگاه‌های آرایشی و مراقبت پوست است؛ با تست نوع پوست، نمونه‌رنگ برای محصولات متغیر، شمارنده‌ی زنده‌ی سبد خرید و تنظیمات رنگ از سفارشی‌ساز. ساخته‌شده با PHP و Tailwind CSS، و قابل توسعه با هوک‌ها.

**Author:** Nastaran Azizi — [github.com/Nastaran74](https://github.com/Nastaran74)
