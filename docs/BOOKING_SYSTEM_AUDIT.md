# Booking system audit

Labels are defined in [PROJECT_DISCOVERY.md](PROJECT_DISCOVERY.md).

## Urgent: live pricing problems

Observed on 7 December 2026 for 6–9 January 2027, 3 days [V].

| Vehicle | Shop, per day | Booking engine, per day | Seats | Bags | Gearbox | Fuel in engine |
|---|---:|---:|---:|---:|---|---|
| **Toyota LC300 (2022)** | **$140** | **$0.00** | 7 | 4 | Automatic | Petrol |
| **Kingo Electric Minibus** | no price | **$0.00** | 18 | 4 | Automatic | Electric |
| **Swift** | **$35** | **$30** | 4 | 2 | Automatic | Diesel |
| **Fronx** | **$50** | **$40** | 5 | 2 | Automatic | Diesel |
| Dzire | $40 | $40 | 5 | 4 | Automatic | Diesel |
| Vitara | $50 | $50 | 5 | 3 | Automatic | Diesel |
| Grand Vitara | $60 | $60 | 5 | 3 | Automatic | Diesel |
| RAV4 2018 | $60 | $60 | 5 | 3 | Automatic | Petrol |
| Corolla Cross | not in shop | $60 | 5 | 3 | Automatic | Diesel |
| Prado | $100 | $100.01 | 7 | 4 | Manual | Diesel |
| Prado 2025 | $110 | $110 | 7 | 4 | Automatic | Diesel |
| Safari Car | $130 | $130 | 8 | 8 | Manual | Diesel |

- The Kingo was selected and reached Driver Details with a $0.00 total. The LC300 was listed at $0.00 with an active Select button but was not selected. Whether a $0 booking can be completed is [U], because the test stopped before submission.
- **AFRICAR should set a price for both vehicles or disable them in CRBS now.**
- Diesel is listed for most small cars. AFRICAR should verify every specification before reuse [D].
- [V] WordPress reports a UTC offset of 0 and the form's "current time" was UTC. Kigali is UTC+2, so the pickup cut-off appears to run two hours late.

## How it works

1. [V] The form posts to WordPress `admin-ajax.php` with the action `crbs_go_to_step`.
2. [V] Step 1→2 returns vehicles as HTML, 2→3 returns the customer form, extras and payment methods, and 3→4 is the summary.
3. [A] Step 4→5 creates the booking, then hands over to WooCommerce for payment. This comes from reading the browser script and was not run.
4. [V] No CRBS routes appear in the public REST API, and no official API documentation was found. The AJAX responses are HTML for the plugin's own page, not a supported integration.

## Configuration

- [V] One location: Kigali (ID 16658), 08:00–19:00 every day, 30-minute time steps, USD.
- [V] The form reports `vehicle_count: 24`. 12 vehicles appeared in the test search. Whether 24 means physical cars is [U].
- [V] Fields: name, email, phone, comments, billing address, document type and number. Sign-in is offered; account creation is an optional setting in the form.
- [V] Extras:

| Extra | Price |
|---|---|
| Driver, Kigali / outside Kigali | $15 / $25 per day |
| Airport transfer, Kigali / outside Kigali | $50 / $150 per rental |
| Airport drop-off, Kigali / outside Kigali | $50 / $150 per rental |
| Professional guide | $50 each per day |
| Additional driver | $15 each per day |

## Payments

- [V] Step 3 offered one method: "Pay by card", through the WooCommerce gateway `mastercard_gateway`.
- [V] "Pay via Stripe" and "Pay via PayPal" exist in the page template, but neither was offered in the test.
- [V] MTN MoMo and cash were not offered online.
- [U] Acquiring bank, merchant account owner, settlement currency, refund process and whether the gateway is in live mode.

## Source of truth

| Data | Today |
|---|---|
| Availability and booking price | CRBS [A, strong] |
| Displayed shop price | WooCommerce, separately maintained [V: values differ] |
| Reservations | CRBS, with linked WooCommerce orders [A] |
| Customers | CRBS bookings and WordPress users [A] |
| Payments | WooCommerce and the bank's gateway [A] |
| Phone, WhatsApp and walk-in bookings | [U] If these are kept elsewhere, CRBS availability is already incomplete |

## Options

| Option | Benefit | Problem |
|---|---|---|
| 1. New front end calling CRBS AJAX | No migration | Unsupported, HTML-based, breaks on plugin updates. **Rejected** |
| 2. New front end plus a custom WordPress API plugin over CRBS | CRBS stays in charge | Needs plugin source and staging; two systems to maintain; limits the custom admin |
| 3. New booking engine, one controlled cutover | One system for fleet, prices, bookings, payments and admin | Needs careful migration and staff training |

**Recommendation: option 3.** The catalogue is small, there is one location, and the requested admin covers everything CRBS manages. Until cutover, CRBS is the only system that accepts real bookings.

If the new public site launches before the new engine, its booking buttons must lead to the existing CRBS booking page, kept running at a stable address.

## Cutover outline

1. Clone WordPress to a private staging copy with outgoing email and payments disabled.
2. Map CRBS data and rehearse the import until counts and totals reconcile.
3. Back up, then briefly pause new bookings on CRBS.
4. Run the final import, and reconcile future reservations, vehicle by vehicle, with staff.
5. Open the new engine. Keep the old system read-only.
6. If rolling back, re-enter any new bookings in CRBS **before** reopening it.
