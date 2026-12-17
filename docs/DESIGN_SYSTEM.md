# Design system

The working version is `public/css/base.css`. This page explains the decisions. It replaces both earlier Phase 1 designs.

## Idea: AFRICAR's own cars, then the roads they are for

Every car picture on the homepage is an AFRICAR car or, until it is photographed, the same model with a label. Until 17 December 2026 the homepage was a film of a rendered white Land Cruiser 200. AFRICAR does not rent that car, so the film was removed (see [SHOWROOM.md](SHOWROOM.md)).

| Section | What it does |
|---|---|
| Hero | AFRICAR's own safari Land Cruisers, the headline, and the booking form at the bottom |
| Kigali, Kivu Belt, Nyungwe, Akagera | Four scenes that rise over each other. Each is a real photo of the place, standing on the real line of hills at its latitude with a pin where it is, and a suitable car in a small studio card |
| See it before you take the keys | A photo from inside AFRICAR's Prado 2025, and the five cars that are photographed first, each leading to its showroom |
| The fleet | Daylight. One large car at a time, and an index by journey |
| On the road since 2008 | Photos of AFRICAR's own cars, the services, and the companies that trust AFRICAR |
| Before you drive | Plain answers in large type |
| The keys are in Kigali | AFRICAR's own city cars, and the way back to the form |

**Header.** Its lower edge is the real outline of Rwanda from Lake Kivu in the west to Akagera in the east. Kigali lies exactly in the middle, and that is where the logo stands. A light runs along the hills and shows how far down the page you are. Next to the phone number it says whether the office is open, by the clock in Kigali.

**Footer.** The page ends at dawn. Seven lines of real hills, the northern volcanoes furthest away, with the sun coming up in the east. AFRICAR, Akagera, Nyungwe and the Kivu Belt stand on them as road signs at their real longitude, and each sign is a link. The heights are in `config/hills.php` and are drawn steeper than they are.

**Search results and fleet.** Every car has the same two buttons: "See details and book" in the booking colour, and "Open the showroom" in dark with a small turntable. In the results the showroom button stands under the price. A car without pictures has no showroom button yet and says so.

**Vehicle page.** The car stands in front of its own name. Price, booking and showroom are beside it and the dates are on the same screen.

**Showroom.** A dark room with the car and almost nothing else. Five modes at the bottom, viewpoints above them, a scale that shows where you are looking. A mode that is not photographed yet says so and offers the photos. Booking slides in from the side and never closes the room. See [SHOWROOM.md](SHOWROOM.md).

**Booking.** One page, no steps to click through. The price builds up next to the form while you choose, and it never shows a total that is not certain. After sending, the booking has its own page with what happens next. The staff pages use the same parts with less space and no pictures. See [BOOKING.md](BOOKING.md).

## Two kinds of light

| Light | For | Why |
|---|---|---|
| Dark | Hero, roads, showroom, closing | Photos sit full width under a dark gradient, so white type stays readable |
| Daylight studio | The fleet row | Cut-out photos of each model on paper |

Cutouts are never placed on scenery.

## Photography rules

1. Only photos taken in Rwanda carry a Rwandan place name. The `place` field in `config/photos.php` is shown as the caption.
3. Photos of AFRICAR's own cars have `temporary` set to false and a caption that says so. Number plates are covered. They are never shown larger than the file.
3. Only cars AFRICAR rents are shown. Photos of the same model say so until AFRICAR's own photos replace them.
4. A photo must not contradict the vehicle data.

## Colour

From AFRICAR's brand guidelines: black leads, green is for actions and emphasis, white for text and space.

| Token | Value | Use |
|---|---|---|
| `--black` | `#000000` | Dark surfaces and body text |
| `--green` | `#01844E` | Buttons, vehicle names, chosen options, focus |
| `--white` | `#FFFFFF` | Text on dark, cards on paper |
| `--green-deep` | `#01673C` | Our addition: small green text and pressed buttons, so they stay easy to read |
| `--fade` | `#02180F` | The dark green fade at the bottom of pictures, as in the guidelines |
| `--grey`, `--fog`, `--paper` | `#4D5752`, `#E2E9E5`, `#F4F6F5` | Our additions: secondary text, studio floor and wall |

## Type

Montserrat, as the brand guidelines say. One self-hosted variable family under the SIL Open Font License. Headlines are bold with tight spacing, text is regular. Sentence case everywhere.

The guidelines also name a script typeface, Inktopia, for rare use. It is not on the website, because the free version is for personal use only. AFRICAR needs a licence before it can be added.

## Booking form

It has no box. It takes its colour from where it stands: white in the dark, dark on paper. Dates read "Tue 8 Dec", but the real date field is underneath and shows itself for keyboard users. If the pickup moves past the return, the trip keeps its length.

## Motion

No animation library. On arrival the hero photo settles and the headline comes in. The roads are a deck of four scenes: each road is two screens tall and its scene sticks for the second, so the next one rises over it while it sinks back and goes dark. As a scene arrives its photo opens out, the hills rise, the name comes up letter by letter and the car drives into its card from the way it faces. Each photo has its own camera move (into the Kigali lights, along the Kivu road, into the Nyungwe forest with mist, towards the Akagera antelope). All of this runs on CSS scroll timelines, so it follows the scroll exactly and costs no script; without them the scenes still stack, standing still. Measured at 60 frames a second while scrolling. `home.js` only runs the fleet row.

- Scrolling is never blocked or taken over.
- With reduced motion, with the browser's data saver or without JavaScript, the page shows still pictures. Nothing is missing.

## Logo

The colour and white logos are AFRICAR's own files from the current website. They are small PNG originals, so a vector file is still needed.
