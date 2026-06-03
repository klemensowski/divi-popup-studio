# Divi Popup Studio

Divi Popup Studio turns Divi sections and rows into lightbox-style popups while keeping the element's rendered Divi markup and styling.

## Features

- Adds popup controls to Divi sections and rows.
- Hides enabled popup sections or rows from the normal page layout.
- Moves the rendered Divi element into a frontend lightbox overlay.
- Supports page-load, time-delay, scroll-distance, exit-intent, and manual CSS-selector triggers.
- Includes global settings for RGBA overlay color, animation, easing, shadow, corner radius, close behavior, and one-popup-at-a-time behavior.
- Supports cookie-based one-time, daily, weekly, and monthly frequency rules.
- Can either remove popup-enabled sections/rows from the page layout or keep them visible while also showing a popup copy.
- Includes a guarded Divi 5/block-render fallback for popup-enabled section and row attributes while preserving the existing Divi 4 shortcode path.

## How to use

1. Install and activate the plugin folder in WordPress.
2. Go to **Settings > Divi Popup Studio** and set global defaults.
3. Edit a Divi page.
4. Open any Divi Section or Row settings.
5. Open **Content > Pop-up Studio Settings**.
6. Enable **Use as Popup**.
7. Choose the popup trigger and optional frequency settings.
8. Enable **Keep In Page Layout** if the section or row should stay visible on the page while also appearing as a popup.

For manual triggers, set a selector such as `.open-newsletter` and add that class to a button or link on the page.

## Notes

This version intentionally uses Divi's rendered section output instead of rebuilding section content. That keeps existing Divi styling intact and avoids duplicating builder behavior.
