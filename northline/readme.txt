=== Northline ===
Contributors: Chinomso Wonder
Requires at least: 6.9
Tested up to: 7.1
Requires PHP: 8.1
Version: 1.1.0
License: GNU General Public License v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

One-page lead-generation theme for HVAC and home-service businesses.

== Description ==

Northline is a conversion-focused landing page theme for heating, cooling and other local service businesses.

* Three-step quote form with saved leads (Leads menu), email alerts, lead status and CSV export
* Spam protection: honeypot, minimum fill time, rate limit, optional Cloudflare Turnstile
* GA4, Google Ads and Meta Pixel fields with lead and click-to-call conversion events
* UTM, gclid and fbclid capture stored with every lead
* Optional thank-you page for URL-based ad goals
* LocalBusiness (HVACBusiness) structured data, merged into Yoast SEO's graph when Yoast is active
* Offer countdown, service presets, FAQ accordion, service-area map
* Every word and image editable with ACF Pro; no page builder
* One-click demo import and a setup checklist (Appearance > Northline Setup)
* "Site Editor" role for clients who manage content and leads
* Self-hosted fonts, no jQuery, no React, about 35 KB of CSS

== Installation ==

1. Appearance > Themes > Add New > Upload Theme, choose northline.zip, Install, Activate.
2. Install and activate ACF Pro (required) and FluentSMTP (recommended).
3. Appearance > Northline Setup > Import demo content.
4. Edit Pages > Home and Theme settings.

Full documentation is in the Documentation folder of the download package.

== Frequently Asked Questions ==

= Does it work without ACF Pro? =
The front end shows the demo content, but you need ACF Pro to edit it. Repeaters and options pages are ACF Pro features.

= Where do quote requests go? =
They are saved under Leads and emailed to the addresses in Theme settings > Leads (the site admin email when empty).

== Changelog ==

= 1.1.0 =
* Accessibility: fixes for WCAG 2.2 AA across the page and quote form (contrast, keyboard focus, error messages, small screens, reduced motion).
* New fonts: Source Serif 4 and Hanken Grotesk replace Fraunces and Inter Tight.
* Darker orange buttons, so white button text is easier to read.
* Demo offer dates and label updated.

= 1.0.1 =
* Documentation and credits wording updated.

= 1.0.0 =
* Initial release.

== Copyright ==

Northline WordPress Theme, Copyright 2026 Chinomso Wonder.
Northline is distributed under the terms of the GNU GPL v2 or later.

This program is free software: you can redistribute it and/or modify it under the terms of the GNU General Public License as published by the Free Software Foundation, either version 2 of the License, or (at your option) any later version.

This program is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for more details.

== Resources ==

* Source Serif 4, Copyright 2014-2023 Adobe (github.com/adobe-fonts/source-serif). License: SIL Open Font License 1.1.
* Hanken Grotesk, Copyright 2021 The Hanken Grotesk Project Authors (github.com/marcologous/hanken-grotesk). License: SIL Open Font License 1.1.
* Tailwind CSS 3.4.17, Copyright Tailwind Labs, Inc. License: MIT (compiled into assets/css/site.css).
* Icons and illustrations (SVG): created for this theme, GPL v2 or later.
* Demo photographs (demo/*.jpg): AI-generated for this theme. Fictional people and places, for preview only.
