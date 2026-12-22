# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2026-xx-xx

Initial release. Not yet tagged.

### Added

- Purchasing is disabled site-wide.
  - Add to Cart buttons are hidden on shop pages, product pages, and variations. Prices stay visible.
  - Every add-to-cart attempt is rejected: classic forms, `?add-to-cart=` URLs, AJAX, and the Store API.
  - Cart, checkout, and all WooCommerce endpoints redirect to the shop page.
  - The cart is emptied on every page load.
  - The cart widget and cart fragments are removed.
  - All payment gateways are removed.
  - Orders, downloads, and payment methods are removed from My Account.
  - The entire WooCommerce REST API (`wc/*` namespaces) returns 404.
- Reviews and ratings are forced off. Review tabs and forms are hidden.
- Products keep their price and `InStock` structured data for search engines.
- Admins and shop managers keep the ability to create orders manually.
- Admin bar shows a cart icon with a red badge instead of an admin notice.
- Polish (pl_PL) translation.
- Bun release pipeline with zip verification and index.php guards.
- PHPUnit test suite (32 tests) and a GitHub Actions CI pipeline.
