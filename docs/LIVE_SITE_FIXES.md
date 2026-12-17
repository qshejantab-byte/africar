# Live site fixes

For the AFRICAR WordPress administrator. **Status: not done.** No WordPress access was available, so nothing on africar.rw has been changed.

Menu names can differ slightly, because the admin area has not been seen. If a screen does not match, stop and ask before saving.

## Before you start

1. Take a full backup of files and database in the hosting panel, and check that it finished.
2. Note the current value of every setting you change, with the date and your name.
3. Ask the AFRICAR manager to confirm the daily prices in writing.

## 1. Stop zero-price bookings (first)

Affected: **Toyota LC300 (2022)** (shop $140, booking form $0.00) and **Kingo Electric Minibus** (no shop price, booking form $0.00).

1. Open the Car Rental Booking System menu, then Vehicles.
2. If the price is **not confirmed**, set the vehicle to Draft so it leaves the booking form. Do not delete it, because old bookings may refer to it.
3. If the price **is confirmed**, enter it, then check Pricing Rules for anything that sets it back to zero.

## 2. Make Swift and Fronx prices match

| Vehicle | Shop | Booking form | Confirmed price |
|---|---:|---:|---|
| Swift | $35 | $30 | |
| Fronx | $50 | $40 | |

1. If the correct price is not known, set the vehicle to Draft in the booking system until it is.
2. Otherwise update **both** places: WooCommerce Products, and the booking system's vehicle price or pricing rules.
3. Check that there is no intended discount or pricing rule behind the lower price.

## 3. Correct the timezone

1. Before changing it, write down the pickup and return times of five upcoming bookings.
2. Go to Settings, General, Timezone and choose **Kigali** (Africa/Kigali), not a manual "UTC+2".
3. Compare the same five bookings. If any time moved, change the setting back and report it.

## 4. Verify without booking

1. Clear the site cache, then open africar.rw/booking/ in a private window.
2. Search dates about a month ahead. **Stop at the list of vehicles. Do not press Book now.**
3. Check that nothing shows $0.00, the Swift and Fronx match the shop, and today's earliest pickup time follows Kigali time.
4. Repeat with a 1-day and a 10-day search, because pricing rules can depend on length.

| Check | Result | Name and date |
|---|---|---|
| Backup finished | | |
| No vehicle at $0.00 | | |
| Swift and Fronx match | | |
| Kigali time is used | | |
| Five existing bookings unchanged | | |

Also check past bookings for any with a $0 total.
