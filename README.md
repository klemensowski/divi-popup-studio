# Divi Popup Studio Codex Project

This folder is a Codex-friendly project workspace for the Divi Popup Studio WordPress plugin.

## Current Stable Version

Stable version: `0.2.22`

Working plugin copy:

`plugin/divi-popup-studio`

Confirmed restore points are kept locally and are intentionally excluded from GitHub.

## Project Goal

Divi Popup Studio turns Divi Sections and Rows into lightbox-style popups while preserving Divi-rendered styling.

## Current Status

The current stable build works for frontend popup behavior and should be treated as the baseline before any future changes.

Known-good behavior:

- Sections and Rows can be enabled as popups.
- Enabled popup elements can be removed from normal frontend page flow or kept visible while a popup copy is shown.
- Popup content keeps Divi styling.
- Cookie-based display frequency supports one-time, daily, weekly, and monthly rules.
- Divi 5/block-render fallback is guarded so Divi 4 behavior remains the primary working path.
- Divi image/gallery lightboxes can appear above Popup Studio.
- Popup overlays appear above site header/footer.
- Visual Builder remains stable in version `0.2.22`.

## Where To Start

Read these first:

- `AGENTS.md`
- `docs/PROJECT_STATE.md`
- `docs/CHAT_NOTES.md`

## Important Warning

Do not reintroduce builder-canvas marker experiments without a new strategy. Prior attempts caused Visual Builder crashes or critical site errors.
