# TLDers Software Deals

Deals on SaaS, software, WordPress plugins and themes, VPNs and courses for WordPress, with coupon reveal, lifetime-deal badges, expiry dates and tracked affiliate links.

**Requires:** [TLDers Core](https://github.com/tlderscom/tlders-core-wordpress) **0.3.0 or newer**.
**Works with:** [TLDers Affiliate Link Manager](https://github.com/tlderscom/tlders-affiliate-links-wordpress) (optional), which gives every deal a tracked `/go/` link.

**Requirements:** WordPress 6.5+, PHP 8.0+.

## Features
- **Software Deals** under the TLDers menu, at `/software-deals/deal-name/`. Each deal has:
  - the vendor, product and category (SaaS, WordPress plugin, WordPress theme, desktop, mobile, VPN & security, course)
  - a **Lifetime deal** flag, platforms and license terms (e.g. "5 sites")
  - a coupon code, deal and regular price, discount label, start and expiry dates, exclusive flag, verified date and terms
- **From the TLDers Core deals engine:** coupon reveal ("Show code" reveals and copies the code and opens the deal), automatic expiry and cleanup, tracked links whose affiliate URL is never shown publicly, and admin columns.

## Shortcode
| Example | Shows |
|---|---|
| `[tlders_software_deals]` | Newest active deals |
| `[tlders_software_deals category="wordpress-plugin,wordpress-theme"]` | WordPress deals |
| `[tlders_software_deals lifetime="yes"]` | Lifetime deals only |
| `[tlders_software_deals vendor="NordVPN"]` / `product="Elementor Pro"` | By vendor or product |
| `[tlders_software_deals orderby="discount" limit="6"]` | `orderby`: `newest`, `ending`, `discount`, `price` |

## Free and Pro
Everything above is free and complete. [TLDers Pro](https://tlders.com/) adds three features:
- **CSV import and export.**
- **Bulk actions:** extend expiry, mark as verified, duplicate.
- **Layouts:** `layout="table|grid|featured"` and `countdown="yes"` in the shortcode.

Without Pro, these shortcode options are ignored and the standard cards are shown.

**Hook:** `tlders_deals_render` lets you render the deals list your own way (from TLDers Core 0.3.0).

## Your data
Deleting the plugin keeps your deals unless **Delete a TLDers plugin's data when the plugin is deleted** is ticked on the TLDers dashboard. See `uninstall.php`.

## Install
Copy this folder to `wp-content/plugins/tlders-software-deals/` (the folder must be named `tlders-software-deals`), or zip it and upload it in **Plugins → Add New → Upload**. Then activate it.
