# Existing system audit

Labels are defined in [PROJECT_DISCOVERY.md](PROJECT_DISCOVERY.md).

## Stack

| Layer | Finding |
|---|---|
| CMS | [V] WordPress on Apache |
| Theme | [V] Divi 4.27.9 |
| Second page builder | [V] Elementor 4.2.4 with ElementsKit, Jeg Elementor Kit, Header Footer Elementor and GutenKit |
| Commerce | [V] WooCommerce 11.3.1 with ShopEngine |
| Booking | [V] Car Rental Booking System (CRBS) 4.1 by QuanticaLabs |
| Card payment | [V] WooCommerce `mastercard_gateway`, shown as "Pay by card" |
| Forms | [V] Divi contact form and MetForm |
| Marketing | [V] Two Facebook plugins and two different pixel IDs, Google Site Kit, Yoast SEO |
| Other | [V] GTranslate, WhatsApp click-to-chat, Wordfence |
| DNS | [V] Infomaniak nameservers |
| Email | [V] Google mail servers |
| Hosting plan, PHP version, database, backups | [U] Hosting is probably also Infomaniak [A] |

## Content

- [V] 23 published pages, 3 articles and 11 shop products.
- [V] Divi and Elementor pages have different headers, menus and footers, so the site changes appearance between pages.
- [V] Overlapping pages: two booking pages (`/booking/`, `/booking-new/`), two fleet pages (`/car-rental-fleet/`, `/our-fleets/`) plus `/shop/`.
- [V] The sitemap index lists internal content such as `elementskit_template` and `metform-form`.

## Performance and usability

Single measurements from this computer, not a Lighthouse audit.

- [V] Server response took about 2.4–5.0 s on the pages and API calls fetched.
- [V] Homepage HTML alone is 527 KB.
- [V] At a 390 px viewport the homepage made 211 requests and finished loading in 9.1 s without network throttling.
- [V] No horizontal overflow on the homepage at 390 px.
- [V] Zoom is disabled (`user-scalable=0`), which is an accessibility failure.
- [V] The language and WhatsApp buttons cover text on mobile.
- [V] The homepage has no booking search, only a link to the booking page.

## Security and privacy

No security testing was performed. These need checking by someone with admin access.

- [V] Facebook `_fbp` cookies are set by the server on the first response, before any consent choice.
- [V] `xmlrpc.php` is advertised. Whether it accepts logins is [U].
- [V] The public API index lists user and MetForm entry routes. They were deliberately not opened because they could contain personal data. **Confirm that form entries cannot be read without logging in** [U].
- [V] The homepage response has HSTS but no Content-Security-Policy, X-Content-Type-Options or Referrer-Policy header.
- [A] The number of plugins creates a large update and attack surface.
- Rwanda's data protection law (058/2021) is summarised by law firms as requiring registration and, by default, storage in Rwanda unless the certificate authorises storage abroad. AFRICAR's registration status is [U]. Take legal advice before choosing hosting [D].

## Preserve

- Domain, email setup and search rankings. Every old URL needs a tested 301 redirect.
- All bookings, orders, customers and payment records.
- CRBS and the card gateway, untouched, until an approved cutover.
- Verified company text, policies, vehicle photos owned by AFRICAR, and analytics history.

## Replace

- Divi, Elementor and their add-ons, the shop-style vehicle pages, the duplicate pages and the duplicate pixels.
- The split between shop prices and booking prices (see [BOOKING_SYSTEM_AUDIT.md](BOOKING_SYSTEM_AUDIT.md)).
