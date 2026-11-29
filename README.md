# TLDers Software Deals

Deals on SaaS, software, WordPress plugins and themes, VPNs and courses for WordPress, with coupon reveal, lifetime-deal badges, expiry dates and tracked affiliate links.

**Requires:** [TLDers Core](https://github.com/tlderscom/tlders-core-wordpress) **0.2.0 or newer**.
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

## Install
Copy this folder to `wp-content/plugins/tlders-software-deals/` (the folder must be named `tlders-software-deals`), or zip it and upload it in **Plugins → Add New → Upload**. Then activate it.
