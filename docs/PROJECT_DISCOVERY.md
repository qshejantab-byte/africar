# Project discovery

Phase 0, 7 December 2026. Labels used in all Phase 0 documents:
**[V]** verified by direct observation · **[A]** reasonable assumption · **[U]** unknown · **[D]** needs a business decision.

## Scope of the inspection

- [V] The project folder was empty: no source code, database, assets or Git history. Everything below comes from the public website.
- [V] Public pages, public API listings and DNS were read. A search for 6–9 January 2027 was run in Chrome and followed to step 3 (Driver Details). Steps 4 and 5 were blocked, no personal data was entered and no booking was created.
- [U] WordPress admin, server files, database, emails, existing reservations and payment accounts were not accessible.

## The business, as published

| Topic | Published information |
|---|---|
| Name / tagline | Africar Ltd, "Going beyond adventure" (logo) |
| Address | KG 9 Avenue, n°7, Kigali |
| Contact | +250 788 352 003 (phone and WhatsApp), info@africar.rw |
| Services | Self-drive, car with driver, airport transfer, 4x4 and safari vehicles, corporate leasing (12 months and above) |
| Tours | Offered with a partner, Afri-X (afrixtours.com) |
| Social | Instagram and TikTok `africar_rw`, X `Africarltd`, Facebook, Tripadvisor |

These are published claims [V]. AFRICAR still needs to confirm that they are current [D].

## Contradictions on the live site

These must be resolved before the content is reused [D].

| Topic | Conflict |
|---|---|
| Founding year | Homepage says 2005, About says 2008, the Côte d'Ivoire page says both. **Answered by the company profile: 2008** |
| Opening hours | 08:00–19:00 on most pages and in the booking engine; 09:00–22:00 on Our Fleets and Self-Drive |
| Côte d'Ivoire | Page says "Based in Abidjan" and also "Kigali-based team"; the booking form only offers Kigali |
| Driver age | Terms: 21+. Documents article: 25+ may apply to SUVs and 4x4s. Booking engine shows 15–99 |
| Driving experience | Terms: 2 years. Documents article: one to two years |
| International permit | Terms: only if the licence is not in English or French. Self-Drive page: most visitors |
| Deposit | Terms: cash, Mobile Money or credit card. FAQ and article: a card in the renter's name |
| Cancellation | Rules cover "more than 72 h" and "24 to 48 h". 48–72 h is undefined |
| Refund policy | Still contains the placeholder "[insert contact email]" |
| Website in Terms | Refers to www.africar.com, not africar.rw |
| Fleet copy | Homepage promotes Toyota Corolla, Hyundai Tucson and Mini Van; none is in the shop or appeared in the test search |
| Dzire | Described as a "Toyota Dzire"; the Dzire is a Suzuki model |
| LC300 | Shop page reuses the Prado description |

## Local environment

- [V] Node 24.15, npm 11.12, Composer 2.11, Git 2.54, XAMPP with PHP 8.2.12 and MariaDB 10.4.32, Chrome.
- [V] PHP is not on PATH; use `C:\xampp\php\php.exe`.
- [A] PHP 8.2 is at the end of its security support. New work should use PHP 8.3 or later, installed beside XAMPP so the other local projects are unaffected.
