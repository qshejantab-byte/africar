# Report: website, booking and showroom

8 December 2026. Local work only. Updated 17 December 2026: the demonstration cars are gone, and the facts follow africar.rw. Nothing was committed, pushed, deployed or changed on africar.rw. Nothing was bought.

## See it

| | |
|---|---|
| http://127.0.0.1:8010 | The website. Start it as described in the [README](../README.md) |
| http://127.0.0.1:8010/staff | The booking desk, for staff accounts |
| [demo-booking.mp4](demo-booking.mp4) | A booking from the homepage to the confirmed car, including the desk |
| `screenshots/` | Every page at 1440, 1024, 768, 430 and 390. Homepage, car page, search and showroom retaken on 17 December |

The booking recording is the real pages in Chrome. Only the round pointer was added. The homepage and showroom recordings showed the demonstration cars and were removed.

## What works

| Part | What it does |
|---|---|
| Booking | Dates, extras, price with VAT, request, and a private page that follows the booking. Staff confirm or decline at the desk. A car is never confirmed twice. See [BOOKING.md](BOOKING.md) |
| Fleet | The ten cars on africar.rw. Years, seats, gearbox, drive, fuel and most prices come from AFRICAR's rate sheet. The RAV4 ($60) and LC300 ($140) have the prices of africar.rw. The Kingo minibus is "Price on request". Dzire and Corolla Cross are on the rate sheet but not on africar.rw, so they are hidden until AFRICAR says otherwise |
| Showroom | Every AFRICAR car has one. It shows AFRICAR's photos now, and the 360° views as soon as the cars are photographed. See [SHOWROOM.md](SHOWROOM.md) and [SHOT_LIST.md](SHOT_LIST.md) |
| Homepage | AFRICAR's own safari Land Cruisers with the booking form, four Rwandan roads, the showroom, the fleet, AFRICAR itself and the practical answers |

## Changed after the brand guidelines, rate sheet and company profile

| Topic | Now |
|---|---|
| Brand | Black, green `#01844E`, white and Montserrat everywhere, also in the emails and at the desk. Dark green fade at the bottom of pictures |
| Prices | From the rate sheet, marked "+ VAT". The estimate adds 18% VAT, and staff confirm a total with VAT |
| Vehicle data | Years, four-wheel or two-wheel drive, and fuel are filled in. The Prado is automatic and has 5 to 7 seats. The "Safari Car" is now called Safari Land Cruiser |
| Included | As in the terms on africar.rw: third-party insurance, servicing and 24/7 roadside assistance. Collision damage and theft cover can be added. The rate sheet says "comprehensive insurance", so AFRICAR must say which is right |
| Photos | AFRICAR's own cars on nine vehicle pages and the homepage, with covered number plates |
| About AFRICAR | New section: since 2008, more than 50 vehicles, 34% hybrid, RDB and RURA, services, and the companies that trust AFRICAR |
| Contact | As on africar.rw: KG 9 Avenue, n°7, Kigali. Instagram `africar_rw`, Facebook and TikTok |
| Rental rules | As in the terms on africar.rw: 21 or older with 2 years of driving, International Driving Permit if the licence is not in English or French |

## Demonstration cars removed

The showroom and the homepage used to show a Toyota Land Cruiser 200, Land Rover Defender 110, Ford F-150, Ford Bronco and Toyota Yaris. AFRICAR does not rent them, so they are gone from every page, with the white Land Cruiser film. The homepage now shows AFRICAR's own photos, and the page is shorter: the showroom starts 4.7 screens from the top instead of 6.6. The files are kept outside the website in `storage/app/removed-demo-cars`.

## What is real and what is temporary

- **No AFRICAR vehicle has 360° media yet.** Their showrooms open with photos and mark the other views "Not yet".
- The large car pictures show similar models. Photos marked "from the AFRICAR fleet" show AFRICAR's own cars.
- Every car shown is a car AFRICAR rents.
- All licences are in `config/photos.php` and public at `/photo-credits`.

## Test results

On this computer, with the preview server. The automated tests and the accessibility check were run again on 17 December, after the demonstration cars were removed. The other rows are from 8 December; the booking and the desk did not change since.

| Check | Result |
|---|---|
| Automated tests | 29 passed. One compares the fleet with the rate sheet, one checks that no removed car appears on any page |
| Booking in Chrome, customer and desk, at 1440 and 390 | All passed: totals, mistakes, double click, confirm, refuse, decline |
| Firefox and WebKit, the engine of Safari | A booking passed in both (8 December). The new homepage was not checked in them yet |
| Accessibility, axe with WCAG A and AA | 0 violations on homepage, car pages, showroom, search and credits at 1440 and 390 (17 December), and on booking pages and desk (8 December) |
| Lighthouse SEO | 69, because the preview deliberately blocks search engines |
| Widths 1440, 1024, 768, 430, 390 | No sideways scrolling and no console errors |

**Not tested:** real phones and tablets, Safari on a real Apple device, screen readers, slow mobile networks and Apache.

## What is missing before launch

1. Answers to [OPEN_QUESTIONS.md](OPEN_QUESTIONS.md). The most important: which insurance is included, and how many cars of each model there are.
2. A mail account. Until then no email is sent, and the website does not promise one.
3. Online payment. The customer pays AFRICAR directly for now.
4. The original photos of AFRICAR's cars, and panoramas. **Best first step:** one 360° camera, about 15 minutes per car.
5. A vector logo.
6. The bookings in WordPress, brought over in one step. See [MIGRATION_PLAN.md](MIGRATION_PLAN.md).
7. The fixes on the live site in [LIVE_SITE_FIXES.md](LIVE_SITE_FIXES.md). They need WordPress access.
8. A server with PHP 8.3 or later and the current Laravel release.

## Limits

1. No 360° view of an AFRICAR car exists yet. The showroom is ready for them, see [SHOT_LIST.md](SHOT_LIST.md).
2. Some browsers, mainly on iPhones, do not allow full screen for a web page. The button is hidden there.
3. AFRICAR's own photos come from PDFs and are 720 to 1600 pixels wide. They are sharp at the size shown on ordinary screens, but too small for the large fleet pictures.
