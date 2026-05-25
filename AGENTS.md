# Codex Instructions For Divi Popup Studio

You are working on the Divi Popup Studio WordPress plugin.

## Prime Directive

Preserve the stable `0.2.21` behavior unless the user explicitly asks to experiment.

Before making changes:

1. Confirm the active plugin copy starts from `plugin/divi-popup-studio`.
2. Increment the plugin version for every code change.
3. Create or preserve a restore point before risky changes.
4. Package changes into an installable zip only after verification.

## Stable Baseline

Known-working plugin:

`plugin/divi-popup-studio`

Known-working local restore points are intentionally excluded from GitHub.

Current confirmed version: `0.2.21`

## Do Not Repeat Without A New Plan

Prior attempts caused instability:

- Adding classes directly to Divi Section/Row render output.
- Builder-side DOM mutation scripts that paint Visual Builder canvas elements.
- CSS-only canvas markers based on Divi generated classes.
- Admin label approach.
- Popup Studio Controller Divi Extension/module approach.
- Drop a Pop draggable bubble workflows.

## Safe Development Bias

Prefer:

- Frontend-only behavior improvements.
- Admin/settings page improvements.
- Documentation improvements.
- Small, reversible changes.

Avoid:

- Mutating Visual Builder canvas DOM.
- Rewriting Divi native Section/Row output in builder context.
- New Divi Extension/module experiments unless isolated in a separate test package.

## Verification

Run JavaScript syntax checks when JS changes:

`node --check plugin/divi-popup-studio/assets/js/frontend.js`

PHP CLI may not be available locally, so note when PHP lint cannot be run.

Package from the `plugin` folder:

`COPYFILE_DISABLE=1 zip -r -X divi-popup-studio.zip divi-popup-studio`
