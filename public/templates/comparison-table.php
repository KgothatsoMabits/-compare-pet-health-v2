<?php
/**
 * Comparison Table Template
 *
 * Variables available in scope (set by CPH_Shortcode::render()):
 *
 * @var array  $products       WP_Post objects
 * @var array  $products_json  Formatted product data for JS
 * @var array  $filter_options Filter dropdown options
 * @var bool   $show_hero      Whether to show the hero banner
 * @var int    $initial_count  Number of rows shown before "Load more"
 *
 * @package ComparePetHealthV2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="cph-wrapper" id="cph-compare-wrapper">

	<?php if ( $show_hero ) : ?>
	<!-- ===================================================
		 HERO BANNER
	==================================================== -->
	<div class="cph-hero">
		<div class="cph-hero__inner">
			<div class="cph-hero__content">
				<h1 class="cph-hero__heading">
					Compare South Africa's leading<br>
					<span class="cph-hero__highlight">GapOnly® ready pet insurance</span> policies.
				</h1>
				<p class="cph-hero__sub">
					Trusted by vets. Accepted at clinics nationwide.
				</p>
				<div class="cph-hero__actions">
					<a href="#" class="cph-btn cph-btn--ghost cph-btn--sm">Read more Articles</a>
					<a href="#" class="cph-btn cph-btn--ghost cph-btn--sm">Read FAQs</a>
				</div>
			</div>
			<div class="cph-hero__badge" aria-hidden="true">
				<span class="cph-hero__badge-number">2</span>
				<span class="cph-hero__badge-unit">months</span>
				<span class="cph-hero__badge-free">FREE</span>
			</div>
		</div>
		<div class="cph-hero__trust">
			<p>
				Every policy listed here includes:
				<?php _e( ' GapOnly® claiming · 24/7 vet telehealth from qualified vets · Discounts on pet meds and essentials', 'cph-v2' ); ?>
			</p>
		</div>
	</div>
	<?php endif; ?>

	<!-- ===================================================
		 FILTER BAR
	==================================================== -->
	<div class="cph-filters" role="search" aria-label="Filter insurance products">
		<p class="cph-filters__label">
			<?php esc_html_e( 'Filter the products below based on features that are important to you', 'cph-v2' ); ?>
		</p>
		<div class="cph-filters__row">

			<!-- Pet Age -->
			<div class="cph-filter-group">
				<label for="cph-filter-pet-age" class="sr-only">
					<?php esc_html_e( 'Pet Age', 'cph-v2' ); ?>
				</label>
				<select id="cph-filter-pet-age" class="cph-select" data-filter="pet_age">
					<?php foreach ( $filter_options['pet_age'] as $val => $label ) : ?>
						<option value="<?php echo esc_attr( $val ); ?>">
							<?php echo esc_html( $label ); ?>
						</option>
					<?php endforeach; ?>
				</select>
				<span class="cph-select__arrow" aria-hidden="true">&#8964;</span>
			</div>

			<!-- Excess Options -->
			<div class="cph-filter-group">
				<label for="cph-filter-excess" class="sr-only">
					<?php esc_html_e( 'Excess Options', 'cph-v2' ); ?>
				</label>
				<select id="cph-filter-excess" class="cph-select" data-filter="excess">
					<?php foreach ( $filter_options['excess'] as $val => $label ) : ?>
						<option value="<?php echo esc_attr( $val ); ?>">
							<?php echo esc_html( $label ); ?>
						</option>
					<?php endforeach; ?>
				</select>
				<span class="cph-select__arrow" aria-hidden="true">&#8964;</span>
			</div>

			<!-- Annual Benefit Limit -->
			<div class="cph-filter-group">
				<label for="cph-filter-benefit" class="sr-only">
					<?php esc_html_e( 'Annual Benefit Limit', 'cph-v2' ); ?>
				</label>
				<select id="cph-filter-benefit" class="cph-select" data-filter="benefit_limit">
					<?php foreach ( $filter_options['benefit_limit'] as $val => $label ) : ?>
						<option value="<?php echo esc_attr( $val ); ?>">
							<?php echo esc_html( $label ); ?>
						</option>
					<?php endforeach; ?>
				</select>
				<span class="cph-select__arrow" aria-hidden="true">&#8964;</span>
			</div>

			<!-- % Vet Cost Reimbursed -->
			<div class="cph-filter-group">
				<label for="cph-filter-vet-cost" class="sr-only">
					<?php esc_html_e( '% of Vet Cost Reimbursed', 'cph-v2' ); ?>
				</label>
				<select id="cph-filter-vet-cost" class="cph-select" data-filter="vet_cost">
					<?php foreach ( $filter_options['vet_cost'] as $val => $label ) : ?>
						<option value="<?php echo esc_attr( $val ); ?>">
							<?php echo esc_html( $label ); ?>
						</option>
					<?php endforeach; ?>
				</select>
				<span class="cph-select__arrow" aria-hidden="true">&#8964;</span>
			</div>

		</div>

		<!-- Results meta + clear filters -->
		<div class="cph-filters__meta">
			<span class="cph-results-count" id="cph-results-count" aria-live="polite">
				<?php
				printf(
					/* translators: %d = number of products */
					esc_html__( 'Showing %d products', 'cph-v2' ),
					count( $products_json )
				);
				?>
			</span>
			<button class="cph-btn-reset" id="cph-clear-filters" style="display:none;">
				<?php esc_html_e( '✕ Clear filters', 'cph-v2' ); ?>
			</button>
		</div>
	</div>

	<!-- ===================================================
		 COMPARISON TABLE
	==================================================== -->
	<div class="cph-table-container" role="region" aria-label="Pet insurance comparison table">
		<table class="cph-table" id="cph-table">
			<thead class="cph-table__head">
				<tr>
					<th class="cph-th cph-th--logo" scope="col" aria-label="Brand logo"></th>
					<th class="cph-th cph-th--product" scope="col">
						<?php esc_html_e( 'Product', 'cph-v2' ); ?>
					</th>
					<th class="cph-th cph-th--abl" scope="col">
						<?php esc_html_e( 'Annual Benefit Limit', 'cph-v2' ); ?>
						<small><?php esc_html_e( '(Up to)', 'cph-v2' ); ?></small>
					</th>
					<th class="cph-th cph-th--excess" scope="col">
						<?php esc_html_e( 'Excess Options', 'cph-v2' ); ?>
					</th>
					<th class="cph-th cph-th--excess-type" scope="col">
						<?php esc_html_e( 'Excess Type', 'cph-v2' ); ?>
					</th>
					<th class="cph-th cph-th--vcr" scope="col">
						<?php esc_html_e( '% of Vet Cost Reimbursed', 'cph-v2' ); ?>
						<small><?php esc_html_e( '(Up to)', 'cph-v2' ); ?></small>
					</th>
					<th class="cph-th cph-th--actions" scope="col" aria-label="Actions"></th>
				</tr>
			</thead>
			<tbody class="cph-table__body" id="cph-table-body">

				<?php foreach ( $products_json as $index => $product ) :
					$hidden_class = $index >= $initial_count ? ' cph-row--hidden-initial' : '';
					$featured_class = $product['is_featured'] ? ' cph-row--featured' : '';
				?>
				<tr
					class="cph-row<?php echo esc_attr( $hidden_class . $featured_class ); ?>"
					data-product-id="<?php echo esc_attr( $product['id'] ); ?>"
					data-abl-max="<?php echo esc_attr( $product['abl_max_value'] ); ?>"
					data-abl-type="<?php echo esc_attr( $product['abl_type'] ); ?>"
					data-excess-values="<?php echo esc_attr( $product['excess_filter'] ); ?>"
					data-vcr-max="<?php echo esc_attr( $product['vcr_max_value'] ); ?>"
					data-age-min-weeks="<?php echo esc_attr( $product['pet_age_min_weeks'] ); ?>"
					data-age-max-years="<?php echo esc_attr( $product['pet_age_max_years'] ); ?>"
					role="row"
				>
					<!-- Logo -->
					<td class="cph-td cph-td--logo">
						<?php if ( ! empty( $product['brand_logo_url'] ) ) : ?>
							<img
								src="<?php echo esc_url( $product['brand_logo_url'] ); ?>"
								alt="<?php echo esc_attr( $product['brand_logo_alt'] ); ?>"
								class="cph-logo"
								loading="lazy"
								width="100"
								height="50"
							>
						<?php else : ?>
							<span class="cph-logo-fallback">
								<?php echo esc_html( $product['brand_name'] ); ?>
							</span>
						<?php endif; ?>
					</td>

					<!-- Product name + type -->
					<td class="cph-td cph-td--product">
						<?php if ( $product['is_featured'] ) : ?>
							<span class="cph-badge cph-badge--featured">Featured</span>
						<?php endif; ?>
						<?php if ( ! empty( $product['promo_text'] ) ) : ?>
							<span class="cph-badge cph-badge--promo">
								<?php echo esc_html( $product['promo_text'] ); ?>
							</span>
						<?php endif; ?>
						<strong class="cph-product-name">
							<?php echo esc_html( $product['title'] ); ?>
						</strong>
						<span class="cph-product-type">
							<?php echo wp_kses_post( $product['coverage_label'] ); ?>
						</span>
					</td>

					<!-- Annual Benefit Limit -->
					<td class="cph-td cph-td--abl" data-label="Annual Benefit Limit">
						<?php echo esc_html( $product['abl_display'] ); ?>
					</td>

					<!-- Excess Options -->
					<td class="cph-td cph-td--excess" data-label="Excess Options">
						<?php echo esc_html( $product['excess_display'] ); ?>
					</td>

					<!-- Excess Type -->
					<td class="cph-td cph-td--excess-type" data-label="Excess Type">
						<?php echo esc_html( $product['excess_type'] ); ?>
					</td>

					<!-- % Vet Cost Reimbursed -->
					<td class="cph-td cph-td--vcr" data-label="% Vet Cost Reimbursed">
						<?php echo esc_html( $product['vcr_display'] ); ?>
					</td>

					<!-- Actions -->
					<td class="cph-td cph-td--actions">
						<button
							class="cph-btn cph-btn--outline cph-view-more"
							data-product-id="<?php echo esc_attr( $product['id'] ); ?>"
							aria-haspopup="dialog"
							aria-label="<?php echo esc_attr( sprintf( __( 'View more details about %s', 'cph-v2' ), $product['title'] ) ); ?>"
						>
							<?php esc_html_e( 'View More', 'cph-v2' ); ?>
						</button>
						<a
							href="<?php echo esc_url( $product['quote_url'] ); ?>"
							class="cph-btn cph-btn--primary cph-get-quote"
							target="_blank"
							rel="noopener noreferrer"
							aria-label="<?php echo esc_attr( sprintf( __( 'Get a quote for %s', 'cph-v2' ), $product['title'] ) ); ?>"
						>
							<?php esc_html_e( 'Get a Quote', 'cph-v2' ); ?>
						</a>
					</td>
				</tr>
				<?php endforeach; ?>

			</tbody>
		</table>

		<!-- No results state -->
		<div class="cph-no-results" id="cph-no-results" style="display:none;" aria-live="polite">
			<svg width="48" height="48" viewBox="0 0 24 24" fill="none" aria-hidden="true">
				<circle cx="11" cy="11" r="8" stroke="#00b2a9" stroke-width="2"/>
				<path d="M21 21l-4.35-4.35" stroke="#00b2a9" stroke-width="2" stroke-linecap="round"/>
				<path d="M8 11h6M11 8v6" stroke="#e0e0e0" stroke-width="2" stroke-linecap="round"/>
			</svg>
			<h3><?php esc_html_e( 'No products match your filters', 'cph-v2' ); ?></h3>
			<p><?php esc_html_e( 'Try adjusting or clearing your filter selections.', 'cph-v2' ); ?></p>
			<button class="cph-btn cph-btn--outline" id="cph-clear-filters-empty">
				<?php esc_html_e( 'Clear all filters', 'cph-v2' ); ?>
			</button>
		</div>
	</div>

	<!-- Load More -->
	<?php if ( count( $products_json ) > $initial_count ) : ?>
	<div class="cph-load-more-wrap" id="cph-load-more-wrap">
		<button class="cph-btn cph-btn--load-more" id="cph-load-more">
			<?php
			printf(
				/* translators: %d = remaining count */
				esc_html__( 'Show more products (%d remaining)', 'cph-v2' ),
				count( $products_json ) - $initial_count
			);
			?>
		</button>
	</div>
	<?php endif; ?>

	<!-- Legal disclaimer -->
	<div class="cph-disclaimer">
		<p>
			<?php esc_html_e(
				'Costs and product information should be confirmed with the relevant insurance brand\'s contact centre or online quote tool. These products are only available to persons over the age of 18.',
				'cph-v2'
			); ?>
		</p>
		<p>
			<?php esc_html_e(
				'Search filters allow you to group products with similar features and may not compare all features relevant to you.',
				'cph-v2'
			); ?>
		</p>
	</div>

</div><!-- /.cph-wrapper -->

<!-- ===================================================
	 MODAL (Product Detail Drawer)
	 Hidden by default. Populated by JS when "View More" clicked.
==================================================== -->
<div
	class="cph-modal-overlay"
	id="cph-modal-overlay"
	role="dialog"
	aria-modal="true"
	aria-labelledby="cph-modal-title"
	aria-hidden="true"
>
	<div class="cph-modal" id="cph-modal">
		<button class="cph-modal__close" id="cph-modal-close" aria-label="<?php esc_attr_e( 'Close product details', 'cph-v2' ); ?>">
			<span aria-hidden="true">&times;</span>
		</button>
		<div class="cph-modal__inner" id="cph-modal-inner">
			<!-- Populated by cph-app.js -->
		</div>
	</div>
</div>

<!-- Products JSON payload for JS filter engine -->
<script id="cph-products-data" type="application/json">
<?php echo wp_json_encode( $products_json, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?>
</script>
