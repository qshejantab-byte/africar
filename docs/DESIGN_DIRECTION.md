# Design direction

> The visual concept below was replaced during the Phase 1 design correction. The current design is in [DESIGN_SYSTEM.md](DESIGN_SYSTEM.md).

Labels are defined in [PROJECT_DISCOVERY.md](PROJECT_DISCOVERY.md). Approved on 7 December 2026. The result is described in [DESIGN_SYSTEM.md](DESIGN_SYSTEM.md), which replaces this document where they differ.

## What the references do

All three were opened in Chrome on 7 December 2026 at 1440 px. Mobile versions were not reviewed.

| Site | Observed | Take | Leave |
|---|---|---|---|
| Forge | Black stage, thin serif headlines, vehicles emerging from darkness, small sharp image over a blurred enlargement, numbered chapters, progress line | Staging, scale contrast, pacing | Entry gate before content, hidden navigation, supercar tone |
| Lucid | Image and thumbnails stay fixed while a right-hand panel scrolls through price, key facts and action | Fixed gallery beside practical information | Long legal text in the panel |
| Range Rover | Full-width landscape hero, few words, two clear actions, sticky section menu, light pages after a dark opening | Vehicle in a real place, dark-to-light rhythm | Crowded toolbars and floating buttons |

- The exact Lucid car in the brief is no longer available, so another Lucid vehicle page was studied.
- The Range Rover homepage redirected to a market selector, so the UK Range Rover model page was studied.

## Concept: one line, one day

Two ideas that belong to AFRICAR:

1. **One line.** The logo draws a car with a single brush-like stroke. That stroke becomes the site's thread: a road, a hill contour, a route between destinations and booking progress.
2. **One day.** The homepage moves from pre-dawn Kigali, through daylight on the road, to dusk. Dark sections carry the drama and light sections carry reading, comparison and forms.

Vehicles are shown by journey (city, family, upcountry, safari, group), so a Swift receives the same care as an LC300.

## Colour

Forest and Olive stone were sampled from the logo file on the current site.

| Role | Value | Source |
|---|---|---|
| Forest | `#1E5237` | Logo "AFRI" |
| Olive stone | `#777766` | Logo "CAR" |
| Night | `#0E1311` | Proposed green-black |
| Mist | `#EEF0EA` | Proposed light surface |
| Signal | to be tested | One bright accent for booking actions only |

The forest green is too dark for text on Night, so a lighter tint is needed there. The brief says official brand files are still to come; a vector logo and a light version are needed.

## Type

Proposal: **Archivo** variable, self-hosted. Its width range gives tall condensed headlines that relate to the logo lettering and a normal width for text, from one family. It also avoids repeating Forge's thin serif. Prices use tabular figures. Confirm licence and language coverage in Phase 1.

## Key screens

- **Home:** full-screen vehicle and landscape, one headline stating what AFRICAR does, and the booking search visible on the first screen, including on mobile.
- **Fleet:** large alternating compositions by journey, with a compact comparison view and plain filters.
- **Vehicle:** fixed gallery with a scrolling facts and price panel; on mobile, a swipe gallery and a bottom booking bar.
- **Booking:** quiet light interface, almost no animation, the total always visible.
- **Admin:** dense, neutral and fast. No cinematic effects.

## Motion

- One major moment per page; everything else is a short response to an action.
- Content is readable before scripts run. No entry gate, loading screen or scroll hijacking.
- Animate only transform and opacity where possible. GSAP ScrollTrigger loads only on pages that need it.
- `prefers-reduced-motion` receives still compositions with the same information.

## Temporary images

- Stored in `public/assets/placeholders/`, referenced from one manifest with source, licence, author and "temporary" status.
- Labelled as representative wherever a visitor could mistake one for a specific AFRICAR vehicle.
- Photos already on africar.rw are reused only after AFRICAR confirms it owns the rights; some may be manufacturer or stock images [U].
