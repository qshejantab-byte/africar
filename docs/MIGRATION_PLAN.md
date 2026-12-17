# Booking migration plan

Draft. CRBS (the current plugin) stays the only live booking system until AFRICAR accepts the replacement. The new booking system runs locally only, see [BOOKING.md](BOOKING.md). No bookings, customers or payments were imported.

## What moves

| Current data | New place | Status |
|---|---|---|
| CRBS vehicles and WooCommerce products | `vehicles` (exists) | 12 models entered from public pages; AFRICAR must confirm them |
| Number of cars per model | `vehicles.units` (exists) | Empty until AFRICAR gives the numbers. Plates are not recorded yet |
| Prices and pricing rules | `vehicles.daily_price_usd` (exists) | One price per day. Seasonal rules are not visible publicly |
| Extras | `config/extras.php` (exists) | 8 found, see BOOKING_SYSTEM_AUDIT.md. Prices to be confirmed |
| Future and active bookings | `bookings` (exists) | Storage format in CRBS not seen |
| Past bookings | Read-only history | Retention period to be decided |
| Customers and WordPress users | Customers | Passwords are not needed for guest booking |
| WooCommerce orders and payments | Payment history | Never import card data |
| Uploaded identity documents, if any | Decide case by case | Sensitive; keep only what is legally needed |

## Workflow comparison

| Today in CRBS | New website, local | Still planned |
|---|---|---|
| Dates, times, one Kigali location | Built, with opening hours | More locations, if wanted |
| Availability check | Built, with database locking. Needs the number of cars per model | |
| Filters for seats, bags, engine, type | Seats and journey | More filters, if wanted |
| Extras | Built. Without a price they are quoted by staff | |
| Customer, billing and document fields | Built with fewer fields. No documents | |
| Confirming by staff | Built: list, calendar and fleet at `/staff` | |
| Coupon codes | None | Only if AFRICAR uses them |
| Customer sign-in | Not needed. Each booking has its own secret link | |
| Card payment through WooCommerce | None | Phase 5 |
| Emails | Written, and sent once a mail account is set up | |
| Calendar or other links | Calendar file for the customer | Confirm the rest in admin |

## Why the plugin cannot simply be connected

It exposes no routes in the public REST API, and no supported API documentation was found. Its AJAX replies are HTML for its own page. Reading its data properly needs a private copy of the site.

## Steps

1. **Copy.** Restore a backup privately, with outgoing email and payments disabled.
2. **Map.** List CRBS record types, fields, booking statuses and links to WooCommerce orders.
3. **Rehearse.** Write a repeatable import that keeps the old booking number. Run it at least twice with the same result.
4. **Reconcile.** Compare counts, dates, vehicles, totals and paid amounts. Staff check every future booking by hand.
5. **Accept.** Staff use the new system with test data and sign off.
6. **Cut over.** At a quiet time: back up, pause CRBS bookings, run the final import, reconcile, open the new system.
7. **Watch.** Keep the old system read-only for an agreed period.

**Go only if** every future booking matches, no vehicle is double-booked, totals agree, and payments and emails pass.

**Roll back** by closing the new form, entering any new bookings into CRBS, checking them, and only then reopening CRBS.

## Still to confirm

- What `vehicle_count: 24` means, and how many cars exist per model.
- Where phone, WhatsApp and walk-in bookings are recorded.
- Booking statuses, and which of them block a car.
- Day calculation: 24-hour periods or calendar days, and the rule for late returns.
- Pricing rules, seasonal rates, taxes, deposits and coupons in use.
- Calendar sync, emails and other integrations.
- How long customer records may be kept.
