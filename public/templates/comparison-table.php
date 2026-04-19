<?php
/**
 *
 * @var array  $products_json
 * @var array  $filter_options
 * @var bool   $show_hero
 * @var int    $initial_count
 */

if ( ! defined( 'ABSPATH' ) ) exit;
?>

<div class="cph-wrapper" id="cph-compare-wrapper">

	<?php if ( $show_hero ) : ?>
	<div
		class="cph-hero"
		style="background-image: url('<?php echo esc_url( CPH_PLUGIN_URL . 'public/images/hero/hero-img.png' ); ?>');"
		role="banner"
	>
		<div class="cph-hero__inner">

			<!-- LEFT SIDE OF HERO -->
			<div class="cph-hero__badge-wrap">
				<img
					src="<?php echo esc_url( CPH_PLUGIN_URL . 'public/images/hero/2-months-free-badge.png' ); ?>"
					alt="2 months free"
					class="cph-hero__badge-img"
					width="180"
					height="180"
				>
			</div>

			<!-- RIGHT SIDE OF HERO -->
			<div class="cph-hero__content">
				<h1 class="cph-hero__heading">
					Compare South Africa's largest range of
					<span class="cph-hero__highlight">GapOnly&#174; ready pet insurance</span> policies.
				</h1>
				<p class="cph-hero__sub">
					Trusted by vets and accepted at 80% of clinics nationwide.
				</p>
				<div class="cph-hero__actions">
					<a href="#" class="cph-btn cph-btn--hero-solid">Read more Articles</a>
					<a href="#" class="cph-btn cph-btn--hero-solid">Read FAQs</a>
				</div>
			</div>

		</div>
	</div>

	<div class="cph-description">
		<p class="cph-description__intro">
			<?php esc_html_e( "GapOnly&reg; is setting the benchmark in pet insurance with claims sorted on the spot while you're still at the vet. Choose from our GapOnly&reg; partner policies to find one that best suits you.", 'cph-v2' ); ?>
		</p>
		<p class="cph-description__label"><?php esc_html_e( 'Every policy listed here includes:', 'cph-v2' ); ?></p>
		<ul class="cph-description__checklist">
			<li>GapOnly&reg; claiming</li>
			<li><?php esc_html_e( '24/7 vet telehealth from qualified vets', 'cph-v2' ); ?></li>
			<li><?php esc_html_e( 'Discounts on pet meds and essentials', 'cph-v2' ); ?></li>
		</ul>
		<p class="cph-description__safenet">
			<?php esc_html_e( 'R1 from every GapOnly claim supports pets in need through the PetSafetyNet program.', 'cph-v2' ); ?>
			<a href="#"><?php esc_html_e( 'Learn more about Pet SafetyNet.', 'cph-v2' ); ?></a>
		</p>
	</div>
	<?php endif; ?>

	<!-- FILTERING SECTION -->
	<div class="cph-filters" role="search" aria-label="<?php esc_attr_e( 'Filter insurance products', 'cph-v2' ); ?>">
		<p class="cph-filters__label">
			<?php esc_html_e( 'Filter the products below based on features that are important to you', 'cph-v2' ); ?>
		</p>
		<div class="cph-filters__row">

			<div class="cph-filter-group">
				<label for="cph-filter-pet-age" class="sr-only"><?php esc_html_e( 'Pet Age', 'cph-v2' ); ?></label>
				<select id="cph-filter-pet-age" class="cph-select" data-filter="pet_age">
					<?php foreach ( $filter_options['pet_age'] as $val => $label ) : ?>
						<option value="<?php echo esc_attr( $val ); ?>"><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
				<span class="cph-select__arrow" aria-hidden="true">&#8964;</span>
			</div>

			<div class="cph-filter-group">
				<label for="cph-filter-excess" class="sr-only"><?php esc_html_e( 'Excess Options', 'cph-v2' ); ?></label>
				<select id="cph-filter-excess" class="cph-select" data-filter="excess">
					<?php foreach ( $filter_options['excess'] as $val => $label ) : ?>
						<option value="<?php echo esc_attr( $val ); ?>"><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
				<span class="cph-select__arrow" aria-hidden="true">&#8964;</span>
			</div>

			<div class="cph-filter-group">
				<label for="cph-filter-benefit" class="sr-only"><?php esc_html_e( 'Annual Benefit Limit', 'cph-v2' ); ?></label>
				<select id="cph-filter-benefit" class="cph-select" data-filter="benefit_limit">
					<?php foreach ( $filter_options['benefit_limit'] as $val => $label ) : ?>
						<option value="<?php echo esc_attr( $val ); ?>"><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
				<span class="cph-select__arrow" aria-hidden="true">&#8964;</span>
			</div>

			<div class="cph-filter-group">
				<label for="cph-filter-vet-cost" class="sr-only"><?php esc_html_e( '% Vet Cost Reimbursed', 'cph-v2' ); ?></label>
				<select id="cph-filter-vet-cost" class="cph-select" data-filter="vet_cost">
					<?php foreach ( $filter_options['vet_cost'] as $val => $label ) : ?>
						<option value="<?php echo esc_attr( $val ); ?>"><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
				<span class="cph-select__arrow" aria-hidden="true">&#8964;</span>
			</div>

		</div>

		<div class="cph-filters__meta">
			<span class="cph-results-count" id="cph-results-count" aria-live="polite">
				<?php printf( esc_html__( 'Showing %d products', 'cph-v2' ), count( $products_json ) ); ?>
			</span>
			<button class="cph-btn-reset" id="cph-clear-filters" style="display:none;">
				<?php esc_html_e( '✕ Clear filters', 'cph-v2' ); ?>
			</button>
		</div>
	</div>

	<div class="cph-table-container" role="region" aria-label="<?php esc_attr_e( 'Pet insurance comparison table', 'cph-v2' ); ?>">
		<table class="cph-table" id="cph-table">
			<thead class="cph-table__head">
				<tr>
					<th class="cph-th cph-th--logo" scope="col" aria-label="Brand logo"></th>
					<th class="cph-th cph-th--product" scope="col"><?php esc_html_e( '', 'cph-v2' ); ?></th>
					<th class="cph-th cph-th--abl" scope="col">
						<?php esc_html_e( 'Annual Benefit Limit (Up to)', 'cph-v2' ); ?>
					</th>
					<th class="cph-th cph-th--excess" scope="col"><?php esc_html_e( 'Excess Options', 'cph-v2' ); ?></th>
					<th class="cph-th cph-th--excess-type" scope="col"><?php esc_html_e( 'Excess Type', 'cph-v2' ); ?></th>
					<th class="cph-th cph-th--vcr" scope="col">
						<?php esc_html_e( '% of Vet Cost Reimbursed (Up to)', 'cph-v2' ); ?>
					</th>
					<th class="cph-th cph-th--actions" scope="col" aria-label="Actions"></th>
				</tr>
			</thead>
			<tbody class="cph-table__body" id="cph-table-body">

				<?php foreach ( $products_json as $index => $product ) :
					$hidden  = $index >= $initial_count ? ' cph-row--hidden-initial' : '';
					$featured = $product['is_featured'] ? ' cph-row--featured' : '';
				?>
				<tr
					class="cph-row<?php echo esc_attr( $hidden . $featured ); ?>"
					data-product-id="<?php echo esc_attr( $product['id'] ); ?>"
					data-abl-max="<?php echo esc_attr( $product['abl_max_value'] ); ?>"
					data-abl-type="<?php echo esc_attr( $product['abl_type'] ); ?>"
					data-excess-values="<?php echo esc_attr( $product['excess_filter'] ); ?>"
					data-vcr-max="<?php echo esc_attr( $product['vcr_max_value'] ); ?>"
					data-age-min-weeks="<?php echo esc_attr( $product['pet_age_min_weeks'] ); ?>"
					data-age-max-years="<?php echo esc_attr( $product['pet_age_max_years'] ); ?>"
				>

					<td class="cph-td cph-td--logo">
						<?php if ( ! empty( $product['brand_logo_url'] ) ) : ?>
							<img src="<?php echo esc_url( $product['brand_logo_url'] ); ?>"
							     alt="<?php echo esc_attr( $product['brand_logo_alt'] ); ?>"
							     class="cph-logo" loading="lazy" width="110" height="52">
						<?php else : ?>
							<span class="cph-logo-fallback"><?php echo esc_html( $product['brand_name'] ); ?></span>
						<?php endif; ?>
					</td>

					<td class="cph-td cph-td--product">
						<strong class="cph-product-name"><?php echo esc_html( $product['title'] ); ?></strong>
						<span class="cph-product-type"><?php echo wp_kses_post( $product['coverage_label'] ); ?></span>
					</td>

					<td class="cph-td cph-td--abl" data-label="Annual Benefit Limit">
						<?php echo esc_html( $product['abl_display'] ); ?>
					</td>

					<td class="cph-td cph-td--excess" data-label="Excess Options">
						<?php echo esc_html( $product['excess_display'] ); ?>
					</td>

					<td class="cph-td cph-td--excess-type" data-label="Excess Type">
						<?php echo esc_html( $product['excess_type'] ); ?>
					</td>

					<td class="cph-td cph-td--vcr" data-label="% Vet Cost Reimbursed">
						<?php echo esc_html( $product['vcr_display'] ); ?>
					</td>

					<td class="cph-td cph-td--actions">
						<button
							class="cph-btn cph-btn--outline cph-view-more"
							data-product-id="<?php echo esc_attr( $product['id'] ); ?>"
							aria-haspopup="dialog"
							aria-label="<?php echo esc_attr( sprintf( __( 'View more about %s', 'cph-v2' ), $product['title'] ) ); ?>"
						><?php esc_html_e( 'View More', 'cph-v2' ); ?></button>
						<a
							href="<?php echo esc_url( $product['quote_url'] ); ?>"
							class="cph-btn cph-btn--primary cph-get-quote"
							target="_blank"
							rel="noopener noreferrer"
							aria-label="<?php echo esc_attr( sprintf( __( 'Get a quote for %s', 'cph-v2' ), $product['title'] ) ); ?>"
						><?php esc_html_e( 'Get a Quote', 'cph-v2' ); ?></a>
					</td>
				</tr>
				<?php endforeach; ?>

			</tbody>
		</table>

		<!-- ERROR HANDLING: No results -->
		<div class="cph-no-results" id="cph-no-results" style="display:none;" aria-live="polite">
			<svg width="48" height="48" viewBox="0 0 24 24" fill="none" aria-hidden="true">
				<circle cx="11" cy="11" r="8" stroke="#00b2a9" stroke-width="2"/>
				<path d="M21 21l-4.35-4.35" stroke="#00b2a9" stroke-width="2" stroke-linecap="round"/>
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
			<?php printf( esc_html__( 'Show more products (%d remaining)', 'cph-v2' ), count( $products_json ) - $initial_count ); ?>
		</button>
	</div>
	<?php endif; ?>

	<!-- Disclaimer -->
	<div class="cph-disclaimer">
		<p><?php esc_html_e( 'Costs and product information should be confirmed with the relevant insurance brand’s contact centre or online quote tool. These products are only available to persons over the age of 18 and are only suitable if you can afford to pay the applicable premium, upfront veterinary expenses before submitting a claim (unless GapOnly® is used), and veterinary expenses that are above the accepted claim amount.', 'cph-v2' ); ?></p>
		<p><?php esc_html_e( '*GapOnly® is a claims payment service available on PetSure administered and issued pet insurance policies. Not all conditions and treatments are covered. You will need to cover a portion of the vet bill on covered claims. GapOnly® available at participating vets.FAQ', 'cph-v2' ); ?></p>
		<p><?php esc_html_e( '1 Average lifetime healthcare costs estimated using output from PetSure proprietary modelling. This modelling incorporates PetSure claims and policy data from ~c. 2016 to the present day across all insured breeds. This estimate relies on assumptions around future healthcare cost increases and represents a 15-year view of an average animal, for the mix of breeds currently insured with PetSure brand partners.', 'cph-v2' ); ?></p>
		<p><?php esc_html_e( '2 Premium ranges are based on PetSure sales of new Comprehensive policies across all brands administered or issued by PetSure for FY2023-24. Premiums vary based on policy inclusions, policy selections (eg excess and benefit percentage) individual risk factors, commercial arrangements and promotional offers. Renewal prices are different and premiums will increase from year to year.', 'cph-v2' ); ?></p>
		<p><?php esc_html_e( '3 Search filters allow you to group products with similar features and may not compare all features relevant to you.', 'cph-v2' ); ?></p>
		<p><?php esc_html_e( '^ Multi-pet discount applies if a current PetSure administered or issued policyholder holds a second and subsequent pet insurance policy within the same pet insurance brand (“Discount”). The Discount is based on the order that pet details are entered when you obtain a quote, or the order that policies are purchased (if purchased separately). Discount is applied to the premium at the time of purchasing a second or subsequent policy for an additional pet, when purchased in the same transaction. For existing policyholders that wish to insure an additional pet with the same pet insurance brand, please call your pet insurance brand for the Discount to apply. Application and order of the Discount is reallocated across remaining policies upon a policy cancellation, where there are two (2) or more active policies. Should a policy(s) be cancelled resulting in only one (1) remaining active policy, the multi-pet discount will cease to apply on the next renewal. Discount may be used in conjunction with other offers, unless otherwise specified. Eligibility criteria applies (visit or contact your insurance brand for more information) and is subject to the applicable policy terms and conditions (Refer to the relevant Product Disclosure Statement). We reserve the right to withdraw, vary or amend the Discount at any time without notice.', 'cph-v2' ); ?></p>
	</div>

</div>

<footer class="cph-footer">
	<div class="cph-footer__inner">

		<!-- Logo -->
		<div class="cph-footer__brand">
			<div class="cph-footer__logo">
				<img
					src="<?php echo esc_url( CPH_PLUGIN_URL . 'public/images/hero/gaponly-logo.png' ); ?>"
					alt="GapOnly"
					class="cph-footer__logo-img"
					width="220"
					height="60"
				>
			</div>
		</div>
		<!-- Nav columns -->
		<nav class="cph-footer__nav" aria-label="Footer navigation">

			<div class="cph-footer__col">
				<a href="#" class="cph-footer__link">Find a GapOnly® vet</a>
				<a href="#" class="cph-footer__link">How GapOnly® works</a>
				<a href="#" class="cph-footer__link">GapOnly® insurance partners</a>
				<a href="#" class="cph-footer__link">FAQs</a>
				<a href="#" class="cph-footer__link">For vets</a>
			</div>

			<div class="cph-footer__col">
				<a href="#" class="cph-footer__link">About</a>
				<a href="#" class="cph-footer__link">Media</a>
				<a href="#" class="cph-footer__link">PetHub</a>
			</div>

			<div class="cph-footer__col">
				<a href="#" class="cph-footer__link">Privacy policy</a>
				<a href="#" class="cph-footer__link">Terms &amp; conditions</a>
				<a href="#" class="cph-footer__link">Partner PDS &amp; TMDs</a>
			</div>

		</nav>

		<!-- Contact -->
		<div class="cph-footer__contact">
			<p class="cph-footer__contact-heading">Contact Us</p>
			<a href="tel:+27860738787" class="cph-footer__contact-phone">+27 (0860) 738 787</a>
			<address class="cph-footer__address">
				24 Wellington Rd<br>
				Parktown,<br>
				Johannesburg, 2193
			</address>
		</div>

	</div>

	<!-- Divider -->
	<div class="cph-footer__divider"></div>

	<!-- Bottom row: socials + legal -->
	<div class="cph-footer__bottom">

		<!-- Social icons  -->
		<div class="cph-footer__social">
			<a href="#" class="cph-footer__social-link" aria-label="Facebook">
				<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
					<path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/>
				</svg>
			</a>
			<a href="#" class="cph-footer__social-link" aria-label="Instagram">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
					<circle cx="12" cy="12" r="4"/>
					<circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>
				</svg>
			</a>
			<a href="#" class="cph-footer__social-link" aria-label="LinkedIn">
				<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
					<path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6z"/>
					<rect x="2" y="9" width="4" height="12"/>
					<circle cx="4" cy="4" r="2"/>
				</svg>
			</a>
			<a href="#" class="cph-footer__social-link" aria-label="Email">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
					<polyline points="22,6 12,13 2,6"/>
				</svg>
			</a>
		</div>

		<!-- Legal text -->
		<p class="cph-footer__legal">
			*The gap means the difference between the vet's invoice and the eligible claim benefit under your policy.
			GapOnly® is a trademark owned by PetSure (Australia) Pty Ltd. Insurance products are issued by The Hollard Insurance
			Company Pty Ltd and administered and distributed by PetSure and their authorised representatives and distribution partners.
			Any advice provided is general only and does not take into account your individual objectives, financial situation or needs.
			Please consider the Product Disclosure Statement (PDS) to ensure this product meets your needs before purchasing.
		</p>

	</div>
</footer>

<!-- MODAL -->
<div class="cph-modal-overlay" id="cph-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="cph-modal-title" aria-hidden="true">
	<div class="cph-modal" id="cph-modal">
		<button class="cph-modal__close" id="cph-modal-close" aria-label="<?php esc_attr_e( 'Close', 'cph-v2' ); ?>">
			<span aria-hidden="true">&times;</span>
		</button>
		<div class="cph-modal__inner" id="cph-modal-inner">
		</div>
	</div>
</div>

<!-- JSON data for JS -->
<script id="cph-products-data" type="application/json">
<?php echo wp_json_encode( $products_json, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?>
</script>
