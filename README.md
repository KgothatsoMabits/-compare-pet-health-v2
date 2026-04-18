# Compare Pet Health V2

A bespoke WordPress plugin powering the **pet insurance comparison table** experience for PetSure Services South Africa.

---

## Requirements

| Dependency | Version |
|---|---|
| WordPress | 6.0+ |
| PHP | 8.0+ |
| Advanced Custom Fields (ACF) | Free or Pro |

---

## Installation (LocalWP / Development)

### Step 1 — Install ACF first

1. In your WordPress admin, go to **Plugins → Add New**
2. Search for **"Advanced Custom Fields"**
3. Install and **Activate** it

> ACF must be active before activating this plugin. If you activate in the wrong order, deactivate both, activate ACF first, then activate Compare Pet Health V2.

---

### Step 2 — Install the plugin

**Option A — ZIP upload (recommended for LocalWP)**

1. Download `compare-pet-health-v2.zip`
2. Go to **Plugins → Add New → Upload Plugin**
3. Choose the ZIP file → **Install Now → Activate**

**Option B — Manual (developer)**

1. Extract the ZIP into your `wp-content/plugins/` directory:
   ```
   wp-content/plugins/compare-pet-health-v2/
   ```
2. In WP Admin → **Plugins** → find "Compare Pet Health V2" → **Activate**

---

### Step 3 — Import sample products

After activation you'll see a green admin notice:

> ✅ **Compare Pet Health V2 activated!** [Click here to import sample insurance products]

Click that link. It will:
- Create 12 insurance products (mirroring the PetSure AU comparison page)
- Import 10 SVG brand logos into your Media Library
- Assign all ACF field data, taxonomies, and sort orders

You can verify by going to **Insurance Products** in the admin sidebar — you should see 12 products listed with logos and data.

---

### Step 4 — Create a page and embed the table

**Via shortcode:**

1. **Pages → Add New**
2. Name it e.g. "Compare Pet Insurance"
3. Add a **Shortcode block** and paste: `[cph_compare_table]`
4. Publish and visit the page

**Via Gutenberg block:**

1. **Pages → Add New**
2. Click **+** to add a block → search **"Pet Insurance Comparison Table"**
3. Insert it — you'll see a teal placeholder in the editor
4. Use the Inspector sidebar (right panel) to toggle the hero or change the initial product count
5. Publish and visit the page

---

## Shortcode Options

```php
[cph_compare_table]                          // Default — hero on, 10 products initially
[cph_compare_table show_hero="false"]        // Hide the hero banner
[cph_compare_table initial_count="5"]        // Show only 5 before "Load more"
[cph_compare_table show_hero="false" initial_count="20"]
```

---

## Adding / Editing Products

1. Go to **Insurance Products → Add New** (or click any existing product to edit)
2. The post title is the **product name** displayed in the table
3. Fill in the field tabs:
   - **Annual Benefit Limit** — choose Fixed, Options, or No Limit
   - **Excess** — enter the display string and numeric filter values
   - **% Vet Cost** — fixed percentage or options text
   - **Settings & CTAs** — quote URL, sort order, featured toggle
4. Scroll down to **Coverage Details (shown in modal)** — fill in pet age, feature toggles
5. On the right sidebar: assign an **Insurance Brand** taxonomy term and **Coverage Type**
6. **Update/Publish**

### Tips for marketing editors

- **Sort Order** — lower numbers appear first. Featured products (Sort Order 5) always float to the top.
- **Featured** — toggle this on to add a teal left border and "Featured" badge to the row.
- **Promo Text** — short text like "2 months FREE" shows as an orange badge above the product name.
- **Filter Value fields** — always keep these in sync with your display strings. If excess display is `R0 | R250 | R500`, the filter values field should be `0,250,500`.

---

## Managing Logos

Logos are stored in the WP Media Library (imported from the plugin's bundled SVGs on first seed).

To replace a logo:
1. Go to **Media Library** — search "cph-logo"
2. Delete the old logo
3. Upload your new logo (PNG, SVG, WebP recommended)
4. Open the product in **Insurance Products**
5. In the **Product Details** field group → **Brand Logo** field → select the new image

---

## Filters (Frontend)

The comparison table supports four live filters:

| Filter | Logic |
|---|---|
| **Pet Age** | Shows products whose entry age range covers the selected bracket |
| **Excess Options** | Shows products that offer the selected excess value |
| **Annual Benefit Limit** | Shows products in the selected limit tier (< R10k, R10k–R20k, R20k–R35k, No limit) |
| **% Vet Cost Reimbursed** | Shows products whose maximum reimbursement ≥ selected % |

Filters are combinable — all active at once, client-side, zero page reloads.

---

## Analytics

Events fire automatically if Google Analytics 4 or Google Tag Manager is on the page:

| Event | Trigger |
|---|---|
| `cph_filter_applied` | Dropdown selection changes |
| `cph_filters_cleared` | Clear button clicked |
| `cph_view_more_clicked` | "View More" button |
| `cph_get_quote_clicked` | "Get a Quote" button (table or modal) |
| `cph_load_more_clicked` | "Show more products" button |

To debug events, append `?cph_debug=1` to the page URL and open your browser console.

---

## AJAX Endpoint

A server-side endpoint is available for future headless/API use:

```
GET /wp-admin/admin-ajax.php?action=cph_get_products&nonce=NONCE
```

Returns the full product list as JSON. The nonce is available in `cphData.nonce` (set via `wp_localize_script`).

---

## Developer Notes

- **No jQuery** — pure vanilla JS (ES6)
- **No build step** — no webpack, no npm required to run
- **ACF Free compatible** — fields registered via `acf_add_local_field_group()` in PHP
- All strings are internationalised via `__()` / `_e()` with text domain `cph-v2`
- CSS is design-tokenized via CSS custom properties — re-skin by overriding `--cph-teal`, `--cph-orange`, etc.

---

## Troubleshooting

**"Advanced Custom Fields is required" error after activation**
→ Install and activate ACF Free, then deactivate/reactivate this plugin.

**Products appear but have no logos**
→ Re-run the seed: add `?cph_seed=1` to any admin URL with a valid nonce (easiest: deactivate and reactivate the plugin, then click the import notice).

**Filters not working**
→ Check that `cph_excess_filter_values` and `cph_abl_max_value` are filled in for each product. These are the numeric values the JS filter reads.

**Table not appearing on the page**
→ Confirm the shortcode `[cph_compare_table]` is present, or the Gutenberg block is inserted. The plugin only loads its assets on pages that contain the shortcode or block.

---

## Licence

GPL v2 or later — https://www.gnu.org/licenses/gpl-2.0.html

---

*Compare Pet Health V2 — PetSure Services South Africa*
*Assessment submission — April 2026*
