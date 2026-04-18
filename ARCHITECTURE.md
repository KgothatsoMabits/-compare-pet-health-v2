# Compare Pet Health V2 — Architecture Summary

**Developer:** [Your Name]
**Submitted to:** PetSure Services South Africa
**Date:** April 2026
**Assessment:** PetSure Web Developer Practical Assessment

---

## 1. Approach & Key Decisions

### Why a bespoke plugin?

The brief explicitly prohibited Elementor and a purely theme-based build. A dedicated plugin was the correct choice for three reasons: it is portable (can be dropped into any WordPress installation regardless of theme), it is updatable independently of the theme, and it encapsulates all comparison-table logic in one place — which matters when a marketing team is making theme changes that shouldn't break core functionality.

### Plugin-first, theme-agnostic output

The comparison table is embedded via a shortcode (`[cph_compare_table]`) or a native Gutenberg block (`cph/comparison-table`). Both call the same PHP render function, so there is a single source of truth for the HTML. The theme only needs to provide a container — it does not need to know anything about the plugin's internals.

### ACF Free — programmatic field registration

Rather than exporting ACF field groups to JSON or relying on the database, all field groups are registered in PHP via `acf_add_local_field_group()` inside `class-acf-fields.php`. This approach:

- Keeps field definitions version-controlled in Git (no database drift between environments)
- Works with ACF Free (no Pro dependency)
- Is self-documenting — a developer reading the class can understand the entire data model without logging into WordPress

### Client-side filtering, server-side data

All product data is embedded in the page as a JSON blob inside a `<script type="application/json">` tag. The JavaScript filter engine reads this on page load and reconciles the DOM without any additional HTTP requests. This means:

- Filter interactions are **instantaneous** (no loading state)
- The page works if JavaScript takes a moment to load (products are visible from the first render)
- A server-side AJAX endpoint (`wp_ajax_cph_get_products`) is also registered for future use, enabling lazy-loading for larger datasets

### No jQuery

The entire frontend application (`cph-app.js`) is written in modern vanilla JavaScript (ES6 classes, arrow functions, template literals). This removes a ~30KB dependency and aligns with WordPress's own direction of shipping lighter default builds.

---

## 2. Data Structure

### Custom Post Type: `cph_product`

Each insurance product is a post. The post title is the product name. This gives marketing full access to the standard WordPress admin UI for creating, editing, duplicating, and trashing products — no custom CRUD screens were needed.

```
cph_product (post)
  ├── post_title             → Product display name
  ├── cph_brand_name         → Brand/insurer name (text field)
  ├── cph_brand_logo         → Brand logo (ACF image → WP Media Library)
  ├── cph_coverage_label     → Coverage tier (select)
  │
  ├── [Tab: Annual Benefit Limit]
  │   ├── cph_abl_type       → 'fixed' | 'options' | 'no_limit'
  │   ├── cph_abl_fixed      → Numeric amount (ZAR)
  │   ├── cph_abl_options_text → Display string e.g. "R7,500 | R12,500"
  │   └── cph_abl_max_value  → Numeric max for JS filter engine
  │
  ├── [Tab: Excess]
  │   ├── cph_excess_type    → 'annual' | 'per_condition' | 'lifetime_per_condition'
  │   ├── cph_excess_options → Display string e.g. "R0 | R250 | R500"
  │   └── cph_excess_filter_values → Comma-separated numeric values for JS
  │
  ├── [Tab: % Vet Cost]
  │   ├── cph_vcr_type       → 'fixed' | 'options'
  │   ├── cph_vcr_fixed      → Percentage (select: 60–100)
  │   ├── cph_vcr_options_text → Display string e.g. "Option of 70% | 80%"
  │   └── cph_vcr_max_value  → Numeric max for JS filter engine
  │
  ├── [Tab: Settings & CTAs]
  │   ├── cph_quote_url      → External "Get a Quote" URL
  │   ├── cph_learn_more_url → PDS or product page URL
  │   ├── cph_is_featured    → Boolean — highlights row, listed first
  │   ├── cph_sort_order     → Numeric sort weight
  │   └── cph_promo_text     → Short badge text e.g. "2 months FREE"
  │
  └── [Group: Coverage Details / Modal]
      ├── cph_pet_age_min_weeks  → Minimum entry age in weeks
      ├── cph_pet_age_max_years  → Maximum entry age in years (0 = no limit)
      ├── cph_has_dental         → Boolean
      ├── cph_has_alt_therapies  → Boolean
      ├── cph_has_multi_pet      → Boolean
      ├── cph_has_routine_care   → Boolean
      ├── cph_has_non_insurance  → Boolean
      ├── cph_has_sublimits      → Boolean
      ├── cph_sublimits_detail   → Text description
      ├── cph_modal_description  → Additional product copy
      └── cph_modal_offer_text   → Special offer text for modal
```

### Taxonomies

| Taxonomy | Type | Purpose |
|---|---|---|
| `cph_brand` | Non-hierarchical (tag-like) | Groups products by insurer. Enables future "filter by brand" or brand-specific pages. |
| `cph_coverage` | Hierarchical (category-like) | Tags products as Comprehensive, Accident Only, etc. Enables taxonomy archive pages in future. |

### Why separate `_display` and `_filter_value` fields?

For example, `cph_excess_options` stores `"R0 | R250 | R500"` (what the user sees), while `cph_excess_filter_values` stores `"0,250,500"` (what the JS filter reads). This separation means:

1. Marketing can format the display string any way they like without breaking filters
2. The filter engine does simple numeric matching — no string parsing in the browser
3. Both can be changed independently as products evolve

---

## 3. Scaling Across Multiple Brands

The plugin is brand-agnostic by design. Scaling to a multi-brand setup (e.g. "Compare Cat Insurance", "Compare Dog Insurance", separate white-label sites) would involve:

### Option A — Shortcode attributes per page
The shortcode accepts a `brand_id` attribute. Filter the CPT query by a `cph_brand` taxonomy term:

```php
[cph_compare_table brand="cats-only-insurer"]
[cph_compare_table brand="comprehensive-only"]
```

This requires no code changes — only new shortcode attributes and a query filter in `CPH_CPT::get_products()`.

### Option B — Multi-site WordPress network
Each brand lives on its own site in a WP Multisite network. The plugin is network-activated. Products are managed per-site. A shared `cph_` table prefix option allows cross-site product queries if needed.

### Option C — CSS custom properties for re-skinning
All colours and spacing are defined as CSS custom properties in `.cph-wrapper`. A child theme or plugin can override them with two lines of CSS:

```css
.cph-wrapper {
  --cph-teal:   #YOUR_BRAND_COLOUR;
  --cph-orange: #YOUR_CTA_COLOUR;
}
```

No CSS file modifications required.

---

## 4. Evolving Into a Headless CMS

The plugin is already partially headless-ready:

### Existing REST support
- `show_in_rest: true` is set on the CPT and both taxonomies
- ACF fields are exposed via the ACF REST API (available in both Free and Pro)
- A dedicated AJAX endpoint (`wp_ajax_cph_get_products`) returns the full product payload as JSON

### Moving to fully headless

**Step 1:** Register a proper WP REST API endpoint under `/wp-json/cph/v1/products` using `register_rest_route()`. This replaces the AJAX endpoint with a clean, versioned URL.

**Step 2:** The Next.js / Nuxt / SvelteKit frontend fetches from this endpoint. The Gutenberg block and shortcode become legacy fallbacks.

**Step 3:** Add `Cache-Control` headers to the REST response and optionally use Transients to cache the product list server-side for 5–15 minutes.

**Step 4:** Product editors continue using the WordPress admin they already know. No retraining required. The "CMS" layer is fully decoupled from the "display" layer.

This approach lets PetSure move to a modern frontend stack at their own pace — the WordPress admin stays in place, and the frontend can be migrated one page at a time.

---

## 5. Analytics & Marketing Awareness

### Events tracked (Google Analytics 4 + GTM dataLayer)

The JavaScript application fires these events automatically. No additional setup needed beyond having GA4 or GTM on the page:

| Event name | When fired | Parameters |
|---|---|---|
| `cph_filter_applied` | Any filter dropdown changes | `filter_name`, `filter_value` |
| `cph_filters_cleared` | "Clear filters" clicked | — |
| `cph_view_more_clicked` | "View More" button clicked | `product_name` |
| `cph_get_quote_clicked` | "Get a Quote" clicked (table or modal) | `product_name`, `source` |
| `cph_load_more_clicked` | "Show more products" clicked | — |

### Marketing insights enabled

- **Which filters are most used** → informs which products to prioritise / which features matter to users
- **Filter → Quote funnel** → tracks drop-off between filtering and clicking "Get a Quote"
- **Modal engagement** → products where "View More" is clicked but "Get a Quote" is not → copy or pricing issue
- **Load More clicks** → signals that the initial 10 products aren't converting; consider surfacing top performers first

### Recommended additional tracking

- **Scroll depth** on the comparison table (are users seeing all products?)
- **Time on filter selection** (long dwell = confusion → simplify filter options)
- **Exit intent on "Get a Quote"** (user hovers quote button but leaves → price anchoring issue)

---

## 6. Performance Approach

### Current approach (suitable for ≤ 50 products)

- Product data is embedded as JSON in the page — one database query per page load, zero AJAX calls for filters
- Assets are only enqueued on pages that contain the shortcode or block (checked via `has_shortcode()` / `has_block()`)
- Images use `loading="lazy"` and explicit `width`/`height` attributes to prevent layout shift (CLS)
- CSS uses `will-change: transform` on animated modal elements to promote GPU compositing
- No jQuery, no third-party filtering libraries — total JS bundle is ~8KB unminified

### For larger datasets (50–500 products)

- Replace embedded JSON with a single `fetch()` call to the REST endpoint on `DOMContentLoaded`
- Add WordPress Transients caching on the server: `set_transient( 'cph_products', $data, 900 )` (15 minutes)
- Implement virtual scrolling (render only visible rows) using the IntersectionObserver API
- Add pagination support to the REST endpoint: `?page=1&per_page=20`

### For very large datasets (500+ products / CDN delivery)

- Move the REST API to a dedicated caching layer (Redis, Varnish, or Cloudflare Workers)
- Pre-generate static JSON at deploy time using WP-CLI: `wp eval 'CPH_Ajax::export_json();'`
- Serve the static JSON from a CDN — sub-10ms filter responses globally

---

## 7. What I Would Improve With More Time

| Priority | Improvement | Why |
|---|---|---|
| High | **Real brand logos** | Replace SVG placeholders with official brand assets provided by PetSure |
| High | **WP-CLI seed command** | `wp cph seed` for CI/CD environment setup |
| High | **Unit tests** (PHPUnit) | Cover filter logic, ACF field registration, AJAX response shape |
| Medium | **Staggered row animation** | CSS `animation-delay` per row on page load — feels more alive |
| Medium | **Sticky filter bar** | `position: sticky` so filters remain visible when scrolled deep into the table |
| Medium | **"Compare" checkbox** | Let users select 2–3 products and do a side-by-side comparison in the modal |
| Medium | **Print / PDF stylesheet** | `@media print` styles so users can save a clean comparison for offline reference |
| Low | **ACF Pro migration path** | Document the field group export to JSON if the client upgrades to ACF Pro |
| Low | **i18n / Afrikaans** | All strings use `__()` and `_e()` — a `.po` file is all that's needed |
| Low | **Product import via CSV** | WP All Import mapping or a custom `wp cph import products.csv` command |

---

## 8. Plugin File Structure

```
compare-pet-health-v2/
├── compare-pet-health-v2.php      ← Entry point, hooks, activation
├── includes/
│   ├── class-cpt.php              ← Custom Post Type registration + query helper
│   ├── class-taxonomies.php       ← Brand + Coverage taxonomies
│   ├── class-acf-fields.php       ← All ACF field groups (version-controlled)
│   ├── class-admin-columns.php    ← Admin list table columns
│   ├── class-ajax.php             ← REST-style AJAX endpoint + product formatter
│   ├── class-assets.php           ← Conditional asset enqueuing
│   ├── class-shortcode.php        ← Shortcode + Gutenberg block registration
│   └── class-seed-data.php        ← 12 sample products + logo importer
├── public/
│   ├── templates/
│   │   └── comparison-table.php   ← Full HTML template
│   ├── css/
│   │   └── cph-styles.css         ← Design-tokenized styles
│   ├── js/
│   │   └── cph-app.js             ← Vanilla JS filter engine + modal + analytics
│   └── images/brands/             ← 10 SVG brand logo placeholders
├── blocks/comparison-table/
│   ├── block.json                 ← Block metadata (WP 6.0+ schema)
│   └── index.js                   ← Gutenberg editor script
└── admin/css/
    └── cph-admin.css              ← Admin UI enhancements
```

---

*This document is part of the PetSure Developer Assessment submission.*
*All code is original work produced for this assessment.*
