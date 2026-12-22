# Disable Purchasing for Woo

A WooCommerce plugin that turns your shop into a catalogue. Purchasing is
disabled site-wide: no cart, no checkout, no orders. Prices and stock status
stay visible.

## How it works

The plugin closes every path from visitor to order:

| Layer | What it does |
| --- | --- |
| Product pages | Add to Cart buttons are hidden on shop pages, product pages, and variations. Prices stay. |
| Add to cart | Every attempt is rejected: classic form, `?add-to-cart=` URLs, AJAX, and the Store API. |
| Routes | Cart, checkout, and all WooCommerce endpoints redirect to the shop page. |
| Cart | The cart is emptied on every page load. |
| Cart UI | The cart widget is removed and cart fragments are not loaded. |
| Payment | All payment gateways are removed. |
| My Account | Orders, downloads, and payment methods are removed from the menu. |
| REST API | All WooCommerce REST routes (`wc/*`) return 404. |
| Reviews | Reviews and ratings are forced off. Reviews tabs and forms are hidden. |
| SEO | Products keep their price and `InStock` structured data. |
| Updates | License-gated updates via the iWorks License Gate client (`includes/iworks/`). |

Admins and shop managers keep full control. Manual order creation in
wp-admin works as usual.

## Installation

1. Upload the plugin files to `/wp-content/plugins/disable-purchasing-for-woo`.
2. Activate the plugin.

There are no settings. Purchasing is disabled immediately.

## Requirements

* WordPress 6.0 or newer
* PHP 7.4 or newer
* WooCommerce

## Development

The project uses [Bun](https://bun.sh) for the release build and
[PHPUnit](https://phpunit.de) for tests.

```sh
bun install                 # install build dependencies
composer install            # install test dependencies
bun run build.ts verify     # build and verify the release zip
vendor/bin/phpunit          # run the test suite
```

The release zip lands in `release/disable-purchasing-for-woo.<version>.zip`.

## License

GPL-3.0-or-later.
