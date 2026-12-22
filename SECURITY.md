# Security Policy

## Reporting a vulnerability

Please do not report security vulnerabilities through public GitHub issues.

Instead, report them privately by opening a [security advisory on GitHub](../../security/advisories/new).

Include as much of this information as you can:

* The plugin version you tested against.
* Step-by-step instructions to reproduce the issue.
* The impact of the issue and how an attacker could use it.

## Scope

This plugin disables purchasing in WooCommerce. It registers no input
surfaces of its own: no AJAX handlers, no REST routes, no forms, and no
database tables. It only filters WooCommerce behavior and returns constant
values.

Reports about WooCommerce core behavior (for example, the Store API in
general) belong in the [WooCommerce repository](https://github.com/woocommerce/woocommerce/security/advisories/new).

## Supported versions

Only the latest release is supported with security updates.
