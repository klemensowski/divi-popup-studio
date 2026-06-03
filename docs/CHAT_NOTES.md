# Divi Popup Studio - Chat Notes

## Current Stable State

The working version to keep using is:

- Plugin folder: `plugin/divi-popup-studio`
- Local installable zip and restore points are kept outside Git.

Current stable version: `0.2.22`

Latest enhancement package:

- Installable zip and restore zip are local artifacts, not committed to GitHub.

Confirmed working restore point saved after live testing:

- Folder and zip restore points are local artifacts, not committed to GitHub.

## What Works

- Divi Sections and Rows can be enabled as Popup Studio popups.
- Enabled sections/rows disappear from normal frontend page flow.
- Popups open as lightbox-style overlays.
- Settings page controls overlay color, animations, easing, popup shadow, radius, close behavior, and frequency behavior.
- Popup display limits now use cookies for one-time, daily, weekly, and monthly rules.
- Popup-enabled sections/rows can optionally stay visible in the frontend layout while also opening as a popup copy.
- Divi 5 compatibility work is intentionally guarded: Divi 4 shortcode rendering remains the primary path, with a block-render fallback for popup attributes exposed by Divi 5.
- Divi gallery/image lightboxes can appear above Popup Studio popups.
- Popup Studio popups sit above the site header/footer.
- Visual Builder does not crash on the stable `0.2.15` build.

## Important Fixes In The Stable Build

- Popup Studio no longer uses `showModal()`, because native dialog modal layering forced Divi image/gallery popups underneath.
- Popup source is moved to `document.body` on the frontend so fixed headers/footers do not cover it.
- Magnific Popup classes `.mfp-bg` and `.mfp-wrap` have higher z-index than Popup Studio so Divi image/gallery lightboxes stay on top.

## Experiments That Did Not Work

These approaches caused crashes or unreliable Visual Builder behavior and should not be reused without a new strategy:

- Adding marker classes directly to Divi-rendered Section/Row HTML.
- Builder-side marker scripts that mutate the Visual Builder canvas.
- CSS-only marker rules generated from rendered Divi order classes.
- Divi Admin Label helper as the visual indicator.
- Popup Studio Controller Divi Extension/module experiment.
- Drop a Pop draggable bubble/widget workflows.

## Best Lesson Learned

The stable plugin path is to keep the frontend popup behavior working and avoid touching the Divi Visual Builder canvas. Divi is sensitive when third-party code tries to decorate native Section/Row output or mutate builder-rendered elements.

## Blog/Marketing Assets

We created:

- A WordPress featured image graphic for Divi Popup Studio.
- A 1:1 icon-only graphic for Divi Popup Studio.
- A blog post draft describing the plugin, features, use cases, requirements, installation, and FAQ.

Generated images are stored under:

Generated images were created locally and are not part of the GitHub source repository.

## If We Resume Later

Start from the stable `0.2.15` restore point before making new code changes.

Recommended next direction, if continuing development:

- Keep builder-canvas visual indicators out of scope.
- Improve the WordPress settings page and documentation.
- Add careful frontend-only enhancements.
- Save a restore point before each new feature.
