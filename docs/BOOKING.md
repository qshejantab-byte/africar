# Booking

The new website takes real booking requests and AFRICAR answers them at a booking desk. It runs on this computer only. **The booking plugin on africar.rw is still the only live booking system**, and nothing here is connected to it.

## What a customer does

1. Chooses dates on the homepage, or opens a car and presses **Check dates and book**.
2. Chooses extras. The slip beside the form adds up the price, VAT included.
3. Fills in name, phone and email, accepts the terms and presses **Send booking request**. No payment is taken.
4. Lands on a private page with a booking number such as AFR-CTR79. It shows whether the car is confirmed, what it costs and where to come. From there the customer can ask on WhatsApp, print, add the trip to a calendar, or cancel a request that is not answered yet.

Someone who loses the link opens **Your booking** in the footer and enters the booking number and email address.

## What AFRICAR does

The booking desk is at `/staff`. It has three pages.

| Page | Use |
|---|---|
| Bookings | Answer new requests: enter the total and deposit, add a message, then confirm or decline. The customer's page changes at once |
| Cars out | Four weeks at a glance, one row for each model |
| Cars and prices | Daily price before VAT, number of cars, and whether a model is on the website |

Make an account for each person with:

```
C:\xampp\php\php.exe artisan staff:add "First Last" name@africar.rw
```

The command asks for a password. Leave it empty and it makes one up and shows it once. Anyone with an account can see and change everything at the desk. Separate roles are not built yet.

## Rules

| Situation | What happens |
|---|---|
| A request is sent | It does not block the car. Only a confirmed booking does |
| Two staff members confirm the last car at the same moment | The vehicle is locked while one is confirmed, so the second gets a message instead |
| All cars of a model are confirmed for the dates | The search and the car's booking page say "Out on these dates" |
| The number of cars is not entered | The website does not say whether the car is free. The desk accepts one confirmed booking at a time for that model |
| A car has no price | The estimate says "On request". Staff enter the total. It never shows $0 |
| The send button is pressed twice | One booking |
| Rental days | Every 24 hours that begin count as one day. 3 days and 30 minutes is 4 days. **AFRICAR must confirm this rule** |
| A hired driver | Needs a seat, and has a daily price |
| VAT | AFRICAR's rates are before VAT, so prices say "+ VAT". The estimate adds 18%, and the total the desk confirms is with VAT. The percentage is in `config/africar.php`. **AFRICAR must confirm that the extras are also before VAT** |
| Prado with 5 to 7 seats | Can be booked for up to 7 people. From 6 on, the page says that AFRICAR confirms one with enough seats |
| Customer cancels | Online while the request is not answered. A confirmed booking is cancelled by phone, because the cancellation terms apply |

Prices are always calculated on the server and saved with the booking, so a later price change does not alter it.

## What it does not do yet

- **No online payment.** The customer pays AFRICAR directly, as agreed with the confirmation.
- **No email until a mail server is set up.** Emails are written to `storage/logs/laravel.log` on this computer. Until `MAIL_*` in `.env` points to a real server, the pages do not promise an email and the desk reminds staff to tell the customer themselves.
- **No link with the bookings in WordPress.** Before launch, confirmed bookings there must be brought over. See [MIGRATION_PLAN.md](MIGRATION_PLAN.md).

## Switching it on and off

`BOOKINGS_OPEN=true` in `.env` opens the form. It is off when the line is missing. With it off, the booking page offers WhatsApp, and the current africar.rw booking page for cars with a price. Keep it off on a public server until the WordPress bookings have been brought over, so that two systems never give away the same car.

## Where things are

| File | Job |
|---|---|
| `config/extras.php` | Extras and prices, as published on africar.rw on 7 December 2026 |
| `app/Support/Trip.php`, `app/Support/Quote.php` | Rules for dates, number of days, and the price |
| `app/Models/Vehicle.php` | `isFree()` and `mostOutBetween()`: is a car available? |
| `app/Http/Controllers/BookingController.php` | The customer's side |
| `app/Http/Controllers/StaffController.php` | The booking desk |
| `resources/views/book.blade.php`, `booking.blade.php`, `staff/` | The pages |
| `app/Mail/BookingMail.php`, `resources/views/mail/booking.blade.php` | The emails |
| `tests/Feature/BookingTest.php` | Checks for everything in the table above |
