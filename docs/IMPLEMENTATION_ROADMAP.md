# Implementation roadmap

## Approved architecture

Approved on 7 December 2026. The owner asked for plain HTML, CSS and JavaScript with MySQL, so the Tailwind, TypeScript and GSAP proposals were dropped.

One Laravel application with MariaDB/MySQL, serving the public site, booking engine and admin.

| Part | Choice | Reason |
|---|---|---|
| Backend | Laravel 12 on XAMPP's PHP 8.2 for now; current release and PHP 8.3+ before launch | Login, queues, validation, migrations, email and tests are included |
| Public pages | HTML templates (Blade), plain CSS and plain JavaScript, no build step | Fast first load, good SEO, little JavaScript |
| Motion | CSS and one small script | No animation library to maintain |
| Admin | Filament, with AFRICAR styling and custom booking screens | Saves building tables, forms and permissions from zero |
| Database | MariaDB/MySQL | Available locally and on common PHP hosting |
| Images | AVIF/WebP in several sizes, CDN if needed | Mobile performance |

Next.js was considered. It would need a separate backend for admin, payments and scheduled jobs, so it adds a second application without a clear benefit here.

### Booking rules the engine must enforce

- Availability is checked again inside a database transaction that locks the vehicle, so two customers cannot take the same car.
- Physical vehicles are separate from models: a customer books a model, staff assign a plate.
- Prices are calculated on the server and saved as a snapshot on each booking.
- Booking status and payment status are separate. Unpaid holds expire.
- Times are handled in Africa/Kigali.
- A vehicle without a valid price cannot be booked online; it becomes "request a quote".

### Payments

| Method | Approach |
|---|---|
| Card | First choice: keep the existing Mastercard gateway merchant account and use its hosted checkout, if the bank allows it |
| MTN MoMo | Direct MTN Collections API, or one aggregator for MoMo and cards if terms are better |
| Cash | Staff record it with receipt number, user and time; corrections are new entries, never edits |

MTN documentation says payment requests are asynchronous, production callbacks require HTTPS on the registered domain, and a callback is sent once. The design therefore needs unique references, duplicate protection and status polling. Success is shown only after the provider confirms it.

Prices are in USD. MoMo is expected to settle in RWF, so an exchange-rate rule is required.

## Where we are, 8 December 2026

The owner's manager asked for a premium website, a booking experience that really works and a showroom with 3 to 5 cars before anything else. No assets are bought. The booking part of Phases 3 and 4 was therefore built early, on this computer only. See [BOOKING.md](BOOKING.md).

Built: request, price estimate, private booking page, booking desk, availability, protection against double bookings. Not built: online payment, physical cars with number plates, staff roles, import from WordPress.

The desk uses the same plain pages as the website. Filament is not needed for it and can be decided again when roles and content editing are built.

## Phases

| Phase | Output | Blocked by |
|---|---|---|
| 1. Design system | Laravel base, tokens, type, navigation, forms, motion rules, homepage and vehicle page at all five widths | Approval of this phase |
| 2. Public website | All public pages, content model, SEO and redirect map | Verified content for final copy; not for building |
| 3. Booking | Engine and customer journey on test data, concurrency tests, import rehearsal | WordPress staging copy for the import |
| 4. Admin | Fleet, bookings, customers, content, roles, audit log | Staff roles and workflow |
| 5. Payments and email | MoMo, card, cash, notifications | Merchant credentials |
| 6. QA | `QA_REPORT.md` with real results | Phases 1–5 |
| 7. Launch preparation | Backups, deployment, cutover and rollback plans | Hosting and launch approval |

Fleet and booking tables are designed at the start of Phase 2 so the public pages use the real data model from the beginning.

## Main risks

| Risk | Response |
|---|---|
| Double bookings during the change | Only one system accepts bookings at any time |
| Offline bookings missing from CRBS | Ask staff and reconcile before cutover |
| Payment approval takes longer than development | Apply during Phase 1 |
| Search traffic lost | Redirect every indexed URL and compare Search Console before and after |
| Weak or unlicensed photography | Plan an AFRICAR vehicle shoot; record a licence for each image |
| Personal data held abroad without authorisation | Get legal advice before choosing hosting |
| Cinematic design slows mobile | Set image and script budgets in Phase 1 and test on throttled mobile |

## Sources

- [MTN MoMo callback documentation](https://momodeveloper.mtn.com/api-documentation/callback)
- [MTN Rwanda go-live page](https://momodeveloper.mtn.co.rw/go-live)
- [Pesapal Rwanda](https://www.pesapal.com/rw)
- [DLA Piper: data protection in Rwanda](https://www.dlapiperdataprotection.com/?c=RW&t=law)
- [CRBS on CodeCanyon](https://codecanyon.net/item/car-rental-booking-system-for-wordpress/21663173)

These were read as search summaries, not in full. Confirm terms with each provider before relying on them.
