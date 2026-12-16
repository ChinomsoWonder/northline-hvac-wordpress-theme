# Northline — HVAC Lead-Generation WordPress Theme

A self-contained, conversion-focused one-page WordPress theme for HVAC and home-service businesses. Built from a React landing page design and ported 1:1 into a native PHP theme, with a multi-step quote form, built-in lead management and ad-tracking integrations — no page builder, no form plugin.

**Live demo:** https://northline.chinomsowonder.com

![Northline hero](shots/northline-hero.webp)

## Features

- **Three-step quote form** submitting to a custom **REST API endpoint**, with leads saved as a private custom post type, email alerts, lead status, CSV export and data-retention cleanup (`inc/leads.php`).
- **Spam protection** — honeypot, minimum fill time, per-IP rate limiting and optional **Cloudflare Turnstile** server-side verification (`inc/spam.php`).
- **Ad tracking integrations** — GA4, Google Ads and Meta Pixel, each loaded only when configured, with lead and click-to-call conversion events (`inc/tracking.php`, `assets/js/site.js`).
- **Attribution capture** — UTM parameters, `gclid` and `fbclid` stored with every lead.
- **LocalBusiness (HVACBusiness) schema**, merged into Yoast SEO's graph when Yoast is active (`inc/schema.php`).
- **Every word and image editable** via ACF Pro field groups registered in PHP, so editors can't change the structure (`inc/fields.php`).
- **One-click demo import** and a setup checklist under Appearance → Northline Setup, including a test-email button (`inc/demo.php`, `inc/setup.php`).
- **Custom "Site Editor" role** for clients who manage content and leads but not the site (`inc/roles.php`).
- Translation-ready (`languages/northline.pot`), self-hosted variable fonts, no jQuery, ~35 KB of CSS.

## Structure

```
northline/              The theme
  inc/                  Feature modules (leads, spam, tracking, schema, fields, demo, roles, setup)
  parts/home/           Landing page sections (hero, services, offers, reviews, FAQ, ...)
  parts/quote/          Multi-step quote card
  assets/               Compiled CSS, vanilla JS, self-hosted fonts
build/                  Tailwind CSS 3 build (source CSS + config)
tools/                  Deploy, packaging, POT generation and screenshot scripts
shots/                  Screenshots
```

## Build CSS

```bash
cd build
npm install
npm run css
```

## AI-assisted development

Built with **Claude Code** as a pair-programming agent: porting the React components to PHP templates, writing the lead/REST/spam modules, generating the translation template, automating full-page QA screenshots at multiple breakpoints, and deploying to the live server through the Novamira CLI. All code was reviewed and tested by me.

## Requirements

- WordPress 6.9+, PHP 8.1+
- ACF Pro (required), FluentSMTP (recommended)

## Screenshots

| Desktop | Mobile |
| --- | --- |
| ![Desktop](shots/northline-desktop-full.webp) | ![Mobile](shots/northline-mobile-full.webp) |

## License

GPL v2 or later. Fonts (Source Serif 4, Hanken Grotesk) under SIL OFL 1.1. Demo photographs are AI-generated, fictional, for preview only.

---
Built by [Chinomso Wonder](https://chinomsowonder.com).
