# Open questions

## Fix on the live site now

1. Toyota LC300 and Kingo Minibus show $0.00 in the booking engine. Set prices or disable them.
2. Put the prices of the rate sheet into WordPress. It says $35 for the Swift and $50 for the Fronx, before VAT. WordPress shows two different prices for each.
3. Set the WordPress timezone to Africa/Kigali, after checking how it affects existing bookings.
4. Confirm that MetForm entries are not publicly readable.

## Decided on 7 December 2026

1. Architecture: one Laravel application with plain HTML, CSS and JavaScript pages and MySQL.
2. Booking: new engine with one controlled cutover, CRBS untouched until then.
3. Design concept: "one line, one day".

## Decided on 8 December 2026

1. No 3D models, subscriptions or other assets are bought. Free assets with a clear commercial licence only.
2. First the website, a working booking flow and 3 to 5 cars in the showroom. Filming the whole fleet comes later.
3. The brand guidelines, the rate sheet and the company profile are the source for colours, type, prices and company facts. AFRICAR started in 2008.

## Decided on 17 December 2026

1. Only cars AFRICAR rents are shown. The five demonstration cars and the white Land Cruiser film were removed.
2. For real details, africar.rw is the source where it differs from the documents. The website now follows it for insurance, age, the International Driving Permit, the address, the social accounts and the RAV4 and LC300 prices.
3. The public fleet is the ten cars on africar.rw: Kingo Electric Minibus, LC300 2022, Fronx, Swift, RAV4 2018, Vitara, Grand Vitara, Prado 2025, Prado and Safari Land Cruiser. Suzuki Dzire and Toyota Corolla Cross are on the rate sheet only, so they are hidden. Staff can show them again at /staff/fleet if AFRICAR still rents them.

## Found in the three documents

1. **Insurance.** The rate sheet says comprehensive insurance is included. The terms on africar.rw say third-party cover with optional extra cover, and the new website now says the same as the terms. If the rate sheet is right, the terms on africar.rw must change, and then the website.
2. **RAV4, LC300 and the Kingo minibus** are on africar.rw but not on the rate sheet. The new website shows the prices of africar.rw for the RAV4 ($60) and LC300 ($140), and "Price on request" for the Kingo. Are they still for rent? Each can be hidden with one tick at the desk.
3. **VAT on extras.** Are driver, guide and transfers also before VAT? The estimate assumes so.
4. **Logo.** The logo in the company profile says "Going beyong adventure". The website uses the correct one, "Going beyond adventure".
5. **Inktopia.** The free version of this typeface is for personal use only. Does AFRICAR have a licence for its posts?
6. **Instagram.** The profile says `africar.rw`, the current website links to `africar_rw`. The new website now uses `africar_rw`, as africar.rw does.
7. **Address.** The profile says KG 9 Ave, Nyarutarama. The current website says KG 9 Avenue, n°7, and the new website now says the same.

## Needed before the booking desk can be used for real

1. How many cars of each model are there? Without it the website cannot say whether one is free.
2. Are the prices of the extras right? They are copied from the form on africar.rw into `config/extras.php`.
3. When does a late return cost another day? Now every 24 hours that begin count as one day.
4. A price for the Kingo Minibus, and confirmation of the RAV4 and LC300 prices, if they stay.
5. An email account the website may send from.

## Needed during Phases 1 and 2

1. Vector logo.
2. The original files of the photos in the company profile. The copies in the PDF are 720 to 1600 pixels wide, too small for the large pictures.
3. Correct answers to the contradictions in [PROJECT_DISCOVERY.md](PROJECT_DISCOVERY.md): hours, age, licence, deposit and cancellation rules.
4. Is Côte d'Ivoire an active operation, a planned one or a test page?
5. Deposit per model.
6. Languages. English only at first, or also French and Kinyarwanda?
7. Are the three published testimonials genuine, with permission to reuse them?
8. Did the companies under "Brands that trust us" agree to be named on a website? They are in the company profile, so the new website names them without logos.

## Needed before Phase 3

1. WordPress administrator access, or a full backup of files and database for a private staging copy.
2. Where are phone, WhatsApp and walk-in bookings recorded?
3. Is a booking confirmed instantly or after staff approval? Built now: after staff approval.
4. Weekly and monthly rates, seasonal prices, late fees and minimum rental period.
5. Are customer accounts needed? Recommendation: guest booking plus a secure link to manage it.
6. Which identity documents are really needed online, and how long may they be kept?

## Needed before Phase 5

1. Acquiring bank and contact for the existing Mastercard gateway.
2. MTN MoMo merchant status and API contract.
3. Full payment, deposit or pay at pickup for each method?
4. USD to RWF rate source, and who carries rounding and fees.
5. When cash is accepted and how long an unpaid booking is held.
6. Sender address and access for transactional email.

## Needed before launch

1. Hosting account, DNS access and current backup arrangements.
2. Data protection registration status and legal advice on storage outside Rwanda.
3. Admin users and their roles.
4. Google Analytics, Search Console and the correct Facebook pixel.

Send passwords and API keys through a password manager or environment file, never in chat or in these documents.
