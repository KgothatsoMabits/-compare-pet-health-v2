# PetSure Developer Assessment — Submission

**Candidate:** [Your Full Name]
**Role applied for:** Web Developer
**Submitted:** April 2026
**Assessment duration:** 4 days

---

## Deliverables

| Deliverable | Link / Detail |
|---|---|
| **Live URL** | [https://your-live-link.localwp.com](https://your-live-link.localwp.com) |
| **GitHub Repository** | [https://github.com/yourusername/compare-pet-health-v2](https://github.com/yourusername/compare-pet-health-v2) |
| **WordPress Backend** | URL: [https://your-live-link.localwp.com/wp-admin] · User: `assessor` · Pass: `provided separately` |
| **Architecture Summary** | See `ARCHITECTURE.md` in this repository |

---

## Quick Start (for assessors)

### Option A — Live URL
Visit the live URL above. The comparison table is on the homepage or at `/compare`.

### Option B — Local setup
1. Install [LocalWP](https://localwp.com)
2. Import the provided `.zip` site export via **File → Import site**
3. The site will be available at `http://comparepethealthv2.local`

### Option C — Plugin only
1. Install WordPress + ACF Free
2. Upload `compare-pet-health-v2.zip` via **Plugins → Add New → Upload**
3. Activate → click the seed data import notice
4. Create a page, add shortcode `[cph_compare_table]`

---

## What was built

A fully bespoke WordPress plugin (`compare-pet-health-v2`) that powers a pet insurance comparison experience. No Elementor. No page builder.

### Plugin architecture at a glance

```
compare-pet-health-v2/
├── compare-pet-health-v2.php   Main entry point
├── includes/
│   ├── class-cpt.php           Custom Post Type (cph_product)
│   ├── class-taxonomies.php    Brand + Coverage taxonomies
│   ├── class-acf-fields.php    All ACF field groups (PHP-registered, version-controlled)
│   ├── class-admin-columns.php Enhanced admin list table
│   ├── class-ajax.php          REST-style AJAX endpoint
│   ├── class-assets.php        Conditional asset loading
│   ├── class-shortcode.php     [cph_compare_table] + Gutenberg block
│   └── class-seed-data.php     12 sample products + logo importer
├── public/
│   ├── templates/              PHP comparison table template
│   ├── css/cph-styles.css      Design-tokenized CSS (no framework)
│   ├── js/cph-app.js           Vanilla JS — filters, modal, analytics hooks
│   └── images/brands/          10 SVG brand logo placeholders
├── blocks/comparison-table/    Gutenberg block (block.json + editor script)
└── admin/css/                  Admin-only styles
```

---

## Key decisions

**Why ACF field groups are registered in PHP, not the database**
Field definitions live in `class-acf-fields.php` — version-controlled, portable between environments, readable without a database.

**Why client-side filtering**
Product data is embedded as JSON on page load. Filter interactions are instantaneous. An AJAX fallback endpoint exists for datasets that outgrow this approach.

**Why no jQuery**
The entire JS application is ~8KB of vanilla ES6. No jQuery dependency, no build step, no npm required to run.

**Why CSS custom properties**
Every colour is a design token (`--cph-teal`, `--cph-orange`, etc.). Re-skinning for a different brand requires overriding two variables.

---

## Core requirements checklist

- [x] Product comparison table
- [x] Filters — Pet Age, Excess Options, Annual Benefit Limit, % Vet Cost Reimbursement
- [x] CTA buttons — View More (opens modal), Get a Quote (external link)
- [x] Responsive design (mobile card layout, desktop table)
- [x] Bespoke WordPress plugin (not a theme, not Elementor)
- [x] ACF field groups (programmatically registered, Free compatible)
- [x] Custom Post Type (`cph_product`)
- [x] Taxonomies — `cph_brand`, `cph_coverage`
- [x] Gutenberg block + shortcode embed options
- [x] Backend access provided (see Deliverables above)

## Bonus items completed

- [x] Custom Post Types
- [x] Taxonomies for filtering
- [x] CMS-editable (marketing can manage all content, no code required)
- [x] Analytics event hooks (GA4 + GTM dataLayer)
- [x] AJAX endpoint for future headless/API use
- [x] Architecture document covering scalability, headless evolution, performance

---

## Summary

Full architecture decisions, data structure, multi-brand scaling strategy, headless CMS evolution path, analytics plan, performance approach, and improvement backlog are documented in **[ARCHITECTURE.md](./ARCHITECTURE.md)**.

---

*PetSure Services South Africa · Assessment Submission · April 2026*
