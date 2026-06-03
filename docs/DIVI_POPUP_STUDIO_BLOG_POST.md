# Divi Popup Studio: Turn Divi Sections and Rows Into Flexible Lightbox Popups

Divi Popup Studio is a WordPress plugin built for Divi sites that need popups without rebuilding content in a separate popup editor. Instead of designing the same layout twice, you can turn an existing Divi Section or Row into a lightbox-style popup and keep the Divi styling you already created.

This makes it useful for announcements, newsletter signups, event promotions, calls to action, forms, alerts, and other content that should appear at the right moment without taking over the page design process.

## What Is Divi Popup Studio?

Divi Popup Studio adds popup controls directly to Divi Sections and Rows. When enabled, that section or row can open as a styled popup using triggers such as page load, time delay, scroll distance, exit intent, or a manual button/link selector.

The plugin uses Divi's rendered output, which helps preserve the formatting, spacing, modules, colors, typography, and other design settings already applied in the builder.

## What Is New In Version 0.2.21?

The latest working update adds two important controls:

- Cookie-based display frequency
- A layout option that can keep the original Section or Row visible on the page

The display frequency control now supports:

- Every trigger
- One time
- Once per day
- Once per week
- Once per month

These limits use browser cookies, making it easier to avoid showing the same popup too often to the same visitor.

The new **Keep In Page Layout** option gives you more flexibility. You can still use the original behavior, where the popup-enabled Section or Row is removed from the normal frontend layout and shown only as a popup. Or, you can keep the Section or Row in its original page position while also showing a popup copy when its trigger fires.

This is especially helpful when the same content should be available both inline and as a timed or triggered reminder.

## Divi 5 Compatibility Note

Version 0.2.22 adds a guarded Divi 5 compatibility fallback while keeping the original Divi 4 shortcode render path intact. The plugin still avoids mutating the Visual Builder canvas, which has been the safest path for stability, but it can now also look for Popup Studio settings exposed through Divi 5/block-rendered attributes.

## Key Features

- Add popup behavior to Divi Sections and Rows
- Preserve Divi-rendered styling and formatting
- Use page load, time delay, scroll distance, exit intent, or manual selector triggers
- Set display frequency with cookies
- Choose whether popup content stays in the page layout or appears only in the popup
- Customize the overlay tint with RGBA color support
- Choose transition styles such as fade, slide, bounce, flip, and spin
- Use simple easing options like ease-in, ease-out, and ease-in-out
- Add popup shadow and rounded corners
- Keep Divi image and gallery lightboxes above Popup Studio overlays
- Display popups above headers, footers, and other site elements

## Common Use Cases

Divi Popup Studio can be used for:

- Newsletter signup forms
- Event announcements
- Admission or registration calls to action
- Donation prompts
- Limited-time notices
- Featured content reminders
- Contact forms
- Download offers
- Important alerts
- Promotional banners that need more space than a standard banner

Because the popup content is built with normal Divi Sections and Rows, site editors can use familiar Divi modules and styling controls instead of learning a separate popup layout system.

## How It Works

After the plugin is installed, open a page in Divi and edit a Section or Row. In the settings modal, go to **Content > Pop-up Studio Settings**.

From there, enable **Use as Popup** and choose the popup trigger. You can also set a custom popup ID, display frequency, priority, and overlay color override.

If you want the Section or Row to remain visible on the page, enable **Keep In Page Layout**. If that option is off, the plugin removes the enabled Section or Row from the normal frontend layout and uses it only as popup content.

## Display Frequency Options

The plugin can control how often a visitor sees a popup:

- **Every trigger:** The popup can appear whenever its trigger fires.
- **One time:** The popup appears once for that visitor.
- **Once per day:** The popup can appear again after one day.
- **Once per week:** The popup can appear again after one week.
- **Once per month:** The popup can appear again after about one month.

These controls are useful when balancing visibility with visitor experience. For example, an important announcement might appear once per day, while a newsletter signup might only need to appear one time.

## Layout Options

Divi Popup Studio now supports two frontend layout modes:

- **Popup only:** The Section or Row is removed from the normal page flow and appears only as a popup.
- **Keep in layout:** The Section or Row stays visible in its original place and a popup copy opens when triggered.

This gives site builders more control. A call-to-action section can remain part of the page while still appearing as a popup for visitors who scroll, wait, or show exit intent.

## Requirements

- WordPress
- Divi theme or Divi Builder
- A Divi layout using Sections or Rows

The plugin is designed specifically for Divi workflows and adds its controls to Divi Section and Row settings.

## Installation

1. Upload and activate the Divi Popup Studio plugin in WordPress.
2. Go to **Settings > Divi Popup Studio** to configure global defaults.
3. Open a page with the Divi Builder.
4. Edit a Section or Row.
5. Open **Content > Pop-up Studio Settings**.
6. Enable **Use as Popup**.
7. Choose the trigger, frequency, and layout behavior.
8. Save the page and test the popup on the frontend.

## FAQ

### Does this work with existing Divi designs?

Yes. The plugin uses Divi's rendered Section or Row output, so the popup keeps the styling already applied in Divi.

### Can a popup appear only once?

Yes. Version 0.2.21 includes cookie-based frequency options, including one-time display.

### Can a popup appear once per day, week, or month?

Yes. The frequency setting supports once per day, once per week, and once per month.

### Can the Section or Row stay visible on the page?

Yes. Enable **Keep In Page Layout** to leave the original Section or Row in place while also using it as popup content.

### Can I open a popup from a button?

Yes. Use the manual selector trigger and assign the matching class or selector to a button or link.

### Will Divi gallery or image lightboxes work inside Popup Studio popups?

Yes. Popup Studio is designed so Divi image and gallery lightboxes can appear above the Popup Studio overlay.

## Final Thoughts

Divi Popup Studio is built around a simple idea: if you already designed something in Divi, you should be able to turn it into a popup without rebuilding it somewhere else.

With cookie-based frequency controls and the new option to keep content in the page layout, the plugin gives Divi site builders more control over how and when popup content appears while keeping the editing experience familiar.
