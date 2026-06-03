# Project State

## Plugin

Name: Divi Popup Studio

Stable version: `0.2.22`

Purpose: Turn Divi Sections and Rows into lightbox-style popups while preserving Divi-rendered formatting.

## Stable Files

Project plugin copy:

`plugin/divi-popup-studio`

Desktop active copy:

Local working copy outside the GitHub repo.

Desktop active install zip:

Local artifact outside the GitHub repo.

Restore zip in this project:

Local artifact outside the GitHub repo.

Current enhancement zip:

Local artifact outside the GitHub repo.

Confirmed working restore point:

Local artifact outside the GitHub repo.

Confirmed working restore zip:

Local artifact outside the GitHub repo.

Project copy of confirmed working restore:

Local artifact outside the GitHub repo.

Project copy of confirmed working restore zip:

Local artifact outside the GitHub repo.

Pre-enhancement restore folder:

Local artifact outside the GitHub repo.

## Stable Feature Set

- Adds popup controls to Divi Sections and Rows.
- Provides global WordPress settings page.
- Supports RGBA overlay color.
- Supports transition choices.
- Supports ease-in, ease-out, and ease-in-out.
- Supports popup shadow and corner radius.
- Supports page load, delay, scroll, exit intent, and manual selector triggers.
- Supports cookie-based one-time, daily, weekly, and monthly display rules.
- Supports keeping popup-enabled sections/rows in the page layout while also displaying a popup copy.
- Adds guarded Divi 5/block-render support while preserving the Divi 4 shortcode render path.
- Preserves Divi-rendered markup and styling.

## Important Frontend Fixes

- Uses regular fixed overlay behavior instead of native `showModal()`.
- Moves popup source to `document.body` so headers/footers do not cover it.
- Keeps Divi/Magnific image and gallery lightboxes above Popup Studio overlays.

## Builder Indicator Attempts

The following were attempted and rejected:

- Magenta canvas outline via render filter.
- Builder-side marker script.
- CSS-only marker generation.
- Admin label helper.
- Divi Extension controller module.
- Drop a Pop draggable interface.

Conclusion: avoid Visual Builder canvas marking for now.

## Recommended Future Work

- Improve settings page UX.
- Improve documentation and screenshots.
- Add safe frontend features only after creating a restore point.
- Avoid any change that touches Divi builder canvas rendering.
