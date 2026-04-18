<?php
/**
 * Seed Data
 *
 * Inserts sample insurance products into the database so the comparison
 * table is populated immediately after activation.
 *
 * Products mirror the Australian PetSure dataset (used as placeholder data).
 * Currency values are in ZAR (Rands) to suit the SA context.
 *
 * Run via: CPH_Seed_Data::seed()
 * Triggered from the activation notice link in WP Admin.
 *
 * @package ComparePetHealthV2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CPH_Seed_Data {

	/**
	 * Products data array.
	 * Each item maps directly to ACF field names.
	 */
	private static function products(): array {
		return [
			[
				'title'                   => 'Gold Cover',
				'cph_brand_name'          => 'Pet Insurance',
				'cph_coverage_label'      => 'comprehensive',
				'cph_abl_type'            => 'fixed',
				'cph_abl_fixed'           => 20000,
				'cph_abl_max_value'       => 20000,
				'cph_abl_options_text'    => '',
				'cph_excess_type'         => 'per_condition',
				'cph_excess_options'      => 'R0 | R250 | R500',
				'cph_excess_filter_values' => '0,250,500',
				'cph_vcr_type'            => 'fixed',
				'cph_vcr_fixed'           => '80',
				'cph_vcr_max_value'       => 80,
				'cph_vcr_options_text'    => '',
				'cph_quote_url'           => 'https://example.com/quote',
				'cph_learn_more_url'      => '',
				'cph_is_featured'         => 0,
				'cph_sort_order'          => 10,
				'cph_promo_text'          => '',
				// Coverage details
				'cph_pet_age_min_weeks'   => 8,
				'cph_pet_age_max_years'   => 9,
				'cph_has_dental'          => 1,
				'cph_has_alt_therapies'   => 1,
				'cph_has_multi_pet'       => 1,
				'cph_has_routine_care'    => 0,
				'cph_has_non_insurance'   => 0,
				'cph_has_sublimits'       => 0,
				'cph_sublimits_detail'    => '',
				'cph_modal_description'   => '',
				'cph_modal_offer_text'    => '',
			],
			[
				'title'                   => 'Platinum Cover',
				'cph_brand_name'          => 'Pet Insurance',
				'cph_coverage_label'      => 'comprehensive',
				'cph_abl_type'            => 'fixed',
				'cph_abl_fixed'           => 30000,
				'cph_abl_max_value'       => 30000,
				'cph_abl_options_text'    => '',
				'cph_excess_type'         => 'per_condition',
				'cph_excess_options'      => 'R0 | R250 | R500',
				'cph_excess_filter_values' => '0,250,500',
				'cph_vcr_type'            => 'fixed',
				'cph_vcr_fixed'           => '80',
				'cph_vcr_max_value'       => 80,
				'cph_vcr_options_text'    => '',
				'cph_quote_url'           => 'https://example.com/quote',
				'cph_learn_more_url'      => '',
				'cph_is_featured'         => 1,
				'cph_sort_order'          => 5,
				'cph_promo_text'          => '2 months FREE',
				// Coverage details
				'cph_pet_age_min_weeks'   => 8,
				'cph_pet_age_max_years'   => 9,
				'cph_has_dental'          => 1,
				'cph_has_alt_therapies'   => 1,
				'cph_has_multi_pet'       => 1,
				'cph_has_routine_care'    => 0,
				'cph_has_non_insurance'   => 0,
				'cph_has_sublimits'       => 0,
				'cph_sublimits_detail'    => '',
				'cph_modal_description'   => '',
				'cph_modal_offer_text'    => 'Get 2 months free when you take out pet insurance',
			],
			[
				'title'                   => 'Total Paw Protection',
				'cph_brand_name'          => 'Everyday Insurance',
				'cph_coverage_label'      => 'comprehensive',
				'cph_abl_type'            => 'options',
				'cph_abl_fixed'           => 0,
				'cph_abl_max_value'       => 35000,
				'cph_abl_options_text'    => 'R7,500 | R12,500 | R24,000 | R35,000',
				'cph_excess_type'         => 'annual',
				'cph_excess_options'      => 'R0 | R100 | R200 | R500',
				'cph_excess_filter_values' => '0,100,200,500',
				'cph_vcr_type'            => 'fixed',
				'cph_vcr_fixed'           => '90',
				'cph_vcr_max_value'       => 90,
				'cph_vcr_options_text'    => '',
				'cph_quote_url'           => 'https://example.com/quote',
				'cph_learn_more_url'      => '',
				'cph_is_featured'         => 0,
				'cph_sort_order'          => 20,
				'cph_promo_text'          => '',
				'cph_pet_age_min_weeks'   => 8,
				'cph_pet_age_max_years'   => 8,
				'cph_has_dental'          => 0,
				'cph_has_alt_therapies'   => 1,
				'cph_has_multi_pet'       => 0,
				'cph_has_routine_care'    => 0,
				'cph_has_non_insurance'   => 0,
				'cph_has_sublimits'       => 0,
				'cph_sublimits_detail'    => '',
				'cph_modal_description'   => '',
				'cph_modal_offer_text'    => '',
			],
			[
				'title'                   => 'Pet Plus',
				'cph_brand_name'          => 'Medibank',
				'cph_coverage_label'      => 'comprehensive',
				'cph_abl_type'            => 'fixed',
				'cph_abl_fixed'           => 25000,
				'cph_abl_max_value'       => 25000,
				'cph_abl_options_text'    => '',
				'cph_excess_type'         => 'per_condition',
				'cph_excess_options'      => 'R0 | R100 | R250',
				'cph_excess_filter_values' => '0,100,250',
				'cph_vcr_type'            => 'fixed',
				'cph_vcr_fixed'           => '80',
				'cph_vcr_max_value'       => 80,
				'cph_vcr_options_text'    => '',
				'cph_quote_url'           => 'https://example.com/quote',
				'cph_learn_more_url'      => '',
				'cph_is_featured'         => 0,
				'cph_sort_order'          => 30,
				'cph_promo_text'          => '',
				'cph_pet_age_min_weeks'   => 8,
				'cph_pet_age_max_years'   => 9,
				'cph_has_dental'          => 0,
				'cph_has_alt_therapies'   => 0,
				'cph_has_multi_pet'       => 0,
				'cph_has_routine_care'    => 0,
				'cph_has_non_insurance'   => 0,
				'cph_has_sublimits'       => 0,
				'cph_sublimits_detail'    => '',
				'cph_modal_description'   => '',
				'cph_modal_offer_text'    => '',
			],
			[
				'title'                   => 'Nose-to-Tail Cover',
				'cph_brand_name'          => 'Bow Wow Meow',
				'cph_coverage_label'      => 'comprehensive',
				'cph_abl_type'            => 'options',
				'cph_abl_fixed'           => 0,
				'cph_abl_max_value'       => 30000,
				'cph_abl_options_text'    => 'R10,000 | R20,000 | R30,000',
				'cph_excess_type'         => 'annual',
				'cph_excess_options'      => 'R0 | R250 | R500',
				'cph_excess_filter_values' => '0,250,500',
				'cph_vcr_type'            => 'fixed',
				'cph_vcr_fixed'           => '80',
				'cph_vcr_max_value'       => 80,
				'cph_vcr_options_text'    => '',
				'cph_quote_url'           => 'https://example.com/quote',
				'cph_learn_more_url'      => '',
				'cph_is_featured'         => 0,
				'cph_sort_order'          => 40,
				'cph_promo_text'          => '',
				'cph_pet_age_min_weeks'   => 8,
				'cph_pet_age_max_years'   => 9,
				'cph_has_dental'          => 0,
				'cph_has_alt_therapies'   => 0,
				'cph_has_multi_pet'       => 0,
				'cph_has_routine_care'    => 0,
				'cph_has_non_insurance'   => 0,
				'cph_has_sublimits'       => 0,
				'cph_sublimits_detail'    => '',
				'cph_modal_description'   => '',
				'cph_modal_offer_text'    => '',
			],
			[
				'title'                   => 'Select and Protect',
				'cph_brand_name'          => 'Pet Insurance Australia',
				'cph_coverage_label'      => 'comprehensive',
				'cph_abl_type'            => 'options',
				'cph_abl_fixed'           => 0,
				'cph_abl_max_value'       => 35000,
				'cph_abl_options_text'    => 'R15,000 | R25,000 | R35,000',
				'cph_excess_type'         => 'annual',
				'cph_excess_options'      => 'R0 | R100 | R300 | R600',
				'cph_excess_filter_values' => '0,100,300,600',
				'cph_vcr_type'            => 'fixed',
				'cph_vcr_fixed'           => '90',
				'cph_vcr_max_value'       => 90,
				'cph_vcr_options_text'    => '',
				'cph_quote_url'           => 'https://example.com/quote',
				'cph_learn_more_url'      => '',
				'cph_is_featured'         => 0,
				'cph_sort_order'          => 50,
				'cph_promo_text'          => '',
				'cph_pet_age_min_weeks'   => 8,
				'cph_pet_age_max_years'   => 0,
				'cph_has_dental'          => 0,
				'cph_has_alt_therapies'   => 1,
				'cph_has_multi_pet'       => 0,
				'cph_has_routine_care'    => 0,
				'cph_has_non_insurance'   => 0,
				'cph_has_sublimits'       => 0,
				'cph_sublimits_detail'    => '',
				'cph_modal_description'   => '',
				'cph_modal_offer_text'    => '',
			],
			[
				'title'                   => 'Classic Cover',
				'cph_brand_name'          => 'Commonwealth Bank',
				'cph_coverage_label'      => 'comprehensive',
				'cph_abl_type'            => 'fixed',
				'cph_abl_fixed'           => 15000,
				'cph_abl_max_value'       => 15000,
				'cph_abl_options_text'    => '',
				'cph_excess_type'         => 'per_condition',
				'cph_excess_options'      => 'R0 | R200',
				'cph_excess_filter_values' => '0,200',
				'cph_vcr_type'            => 'options',
				'cph_vcr_fixed'           => '',
				'cph_vcr_max_value'       => 80,
				'cph_vcr_options_text'    => 'Option of 70% | 80%',
				'cph_quote_url'           => 'https://example.com/quote',
				'cph_learn_more_url'      => '',
				'cph_is_featured'         => 0,
				'cph_sort_order'          => 60,
				'cph_promo_text'          => '',
				'cph_pet_age_min_weeks'   => 8,
				'cph_pet_age_max_years'   => 9,
				'cph_has_dental'          => 0,
				'cph_has_alt_therapies'   => 0,
				'cph_has_multi_pet'       => 0,
				'cph_has_routine_care'    => 0,
				'cph_has_non_insurance'   => 0,
				'cph_has_sublimits'       => 0,
				'cph_sublimits_detail'    => '',
				'cph_modal_description'   => '',
				'cph_modal_offer_text'    => '',
			],
			[
				'title'                   => 'Silver Accidental Injury and Illness Cover',
				'cph_brand_name'          => 'Buddy Pet Insurance',
				'cph_coverage_label'      => 'comprehensive',
				'cph_abl_type'            => 'fixed',
				'cph_abl_fixed'           => 20000,
				'cph_abl_max_value'       => 20000,
				'cph_abl_options_text'    => '',
				'cph_excess_type'         => 'annual',
				'cph_excess_options'      => 'R0 | R200 | R500',
				'cph_excess_filter_values' => '0,200,500',
				'cph_vcr_type'            => 'fixed',
				'cph_vcr_fixed'           => '80',
				'cph_vcr_max_value'       => 80,
				'cph_vcr_options_text'    => '',
				'cph_quote_url'           => 'https://example.com/quote',
				'cph_learn_more_url'      => '',
				'cph_is_featured'         => 0,
				'cph_sort_order'          => 70,
				'cph_promo_text'          => '',
				'cph_pet_age_min_weeks'   => 8,
				'cph_pet_age_max_years'   => 9,
				'cph_has_dental'          => 0,
				'cph_has_alt_therapies'   => 0,
				'cph_has_multi_pet'       => 0,
				'cph_has_routine_care'    => 0,
				'cph_has_non_insurance'   => 0,
				'cph_has_sublimits'       => 0,
				'cph_sublimits_detail'    => '',
				'cph_modal_description'   => '',
				'cph_modal_offer_text'    => '',
			],
			[
				'title'                   => 'Standard Cover',
				'cph_brand_name'          => 'Bupa',
				'cph_coverage_label'      => 'comprehensive',
				'cph_abl_type'            => 'fixed',
				'cph_abl_fixed'           => 12000,
				'cph_abl_max_value'       => 12000,
				'cph_abl_options_text'    => '',
				'cph_excess_type'         => 'per_condition',
				'cph_excess_options'      => 'R0 | R100 | R200',
				'cph_excess_filter_values' => '0,100,200',
				'cph_vcr_type'            => 'fixed',
				'cph_vcr_fixed'           => '80',
				'cph_vcr_max_value'       => 80,
				'cph_vcr_options_text'    => '',
				'cph_quote_url'           => 'https://example.com/quote',
				'cph_learn_more_url'      => '',
				'cph_is_featured'         => 0,
				'cph_sort_order'          => 80,
				'cph_promo_text'          => '',
				'cph_pet_age_min_weeks'   => 8,
				'cph_pet_age_max_years'   => 9,
				'cph_has_dental'          => 1,
				'cph_has_alt_therapies'   => 0,
				'cph_has_multi_pet'       => 1,
				'cph_has_routine_care'    => 0,
				'cph_has_non_insurance'   => 0,
				'cph_has_sublimits'       => 1,
				'cph_sublimits_detail'    => 'Dental illness sub-limit applies. Refer to PDS.',
				'cph_modal_description'   => '',
				'cph_modal_offer_text'    => '',
			],
			[
				'title'                   => 'Trupanion Pet Cover',
				'cph_brand_name'          => 'Trupanion',
				'cph_coverage_label'      => 'comprehensive',
				'cph_abl_type'            => 'no_limit',
				'cph_abl_fixed'           => 0,
				'cph_abl_max_value'       => 999999,
				'cph_abl_options_text'    => '',
				'cph_excess_type'         => 'lifetime_per_condition',
				'cph_excess_options'      => 'R0 | R100 | R500 | R700 | R1,000',
				'cph_excess_filter_values' => '0,100,500,700,1000',
				'cph_vcr_type'            => 'fixed',
				'cph_vcr_fixed'           => '90',
				'cph_vcr_max_value'       => 90,
				'cph_vcr_options_text'    => '',
				'cph_quote_url'           => 'https://example.com/quote',
				'cph_learn_more_url'      => '',
				'cph_is_featured'         => 0,
				'cph_sort_order'          => 90,
				'cph_promo_text'          => '',
				'cph_pet_age_min_weeks'   => 8,
				'cph_pet_age_max_years'   => 14,
				'cph_has_dental'          => 0,
				'cph_has_alt_therapies'   => 1,
				'cph_has_multi_pet'       => 0,
				'cph_has_routine_care'    => 0,
				'cph_has_non_insurance'   => 0,
				'cph_has_sublimits'       => 0,
				'cph_sublimits_detail'    => '',
				'cph_modal_description'   => 'Trupanion covers 90% of eligible expenses with no payout limits per condition.',
				'cph_modal_offer_text'    => '',
			],
			[
				'title'                   => 'Pet Premium Plus Routine Care',
				'cph_brand_name'          => 'HCF',
				'cph_coverage_label'      => 'comprehensive',
				'cph_abl_type'            => 'fixed',
				'cph_abl_fixed'           => 12000,
				'cph_abl_max_value'       => 12000,
				'cph_abl_options_text'    => '',
				'cph_excess_type'         => 'annual',
				'cph_excess_options'      => 'R0 | R50 | R100 | R200',
				'cph_excess_filter_values' => '0,50,100,200',
				'cph_vcr_type'            => 'fixed',
				'cph_vcr_fixed'           => '80',
				'cph_vcr_max_value'       => 80,
				'cph_vcr_options_text'    => '',
				'cph_quote_url'           => 'https://example.com/quote',
				'cph_learn_more_url'      => '',
				'cph_is_featured'         => 0,
				'cph_sort_order'          => 100,
				'cph_promo_text'          => '',
				'cph_pet_age_min_weeks'   => 8,
				'cph_pet_age_max_years'   => 9,
				'cph_has_dental'          => 1,
				'cph_has_alt_therapies'   => 1,
				'cph_has_multi_pet'       => 1,
				'cph_has_routine_care'    => 1,
				'cph_has_non_insurance'   => 0,
				'cph_has_sublimits'       => 1,
				'cph_sublimits_detail'    => 'Sub-limits apply to routine care benefits.',
				'cph_modal_description'   => '',
				'cph_modal_offer_text'    => '',
			],
			[
				'title'                   => 'Gold Accidental Injury and Illness Cover',
				'cph_brand_name'          => 'Buddy Pet Insurance',
				'cph_coverage_label'      => 'comprehensive',
				'cph_abl_type'            => 'fixed',
				'cph_abl_fixed'           => 35000,
				'cph_abl_max_value'       => 35000,
				'cph_abl_options_text'    => '',
				'cph_excess_type'         => 'annual',
				'cph_excess_options'      => 'R0 | R200 | R500',
				'cph_excess_filter_values' => '0,200,500',
				'cph_vcr_type'            => 'fixed',
				'cph_vcr_fixed'           => '90',
				'cph_vcr_max_value'       => 90,
				'cph_vcr_options_text'    => '',
				'cph_quote_url'           => 'https://example.com/quote',
				'cph_learn_more_url'      => '',
				'cph_is_featured'         => 0,
				'cph_sort_order'          => 110,
				'cph_promo_text'          => '',
				'cph_pet_age_min_weeks'   => 8,
				'cph_pet_age_max_years'   => 9,
				'cph_has_dental'          => 0,
				'cph_has_alt_therapies'   => 0,
				'cph_has_multi_pet'       => 0,
				'cph_has_routine_care'    => 0,
				'cph_has_non_insurance'   => 0,
				'cph_has_sublimits'       => 0,
				'cph_sublimits_detail'    => '',
				'cph_modal_description'   => '',
				'cph_modal_offer_text'    => '',
			],
		];
	}

	/**
	 * ACF fields that are 'true_false' — stored as '1' or '0'.
	 */
	private static function boolean_fields(): array {
		return [
			'cph_is_featured',
			'cph_has_dental',
			'cph_has_alt_therapies',
			'cph_has_multi_pet',
			'cph_has_routine_care',
			'cph_has_non_insurance',
			'cph_has_sublimits',
		];
	}

	/**
	 * Maps brand names to their bundled SVG logo filenames.
	 */
	private static function brand_logo_map(): array {
		return [
			'Pet Insurance'          => 'pet-insurance.svg',
			'Everyday Insurance'     => 'everyday-insurance.svg',
			'Medibank'               => 'medibank.svg',
			'Bow Wow Meow'           => 'bow-wow-meow.svg',
			'Pet Insurance Australia' => 'pet-insurance-australia.svg',
			'Commonwealth Bank'      => 'commonwealth-bank.svg',
			'Buddy Pet Insurance'    => 'buddy-pet-insurance.svg',
			'Bupa'                   => 'bupa.svg',
			'Trupanion'              => 'trupanion.svg',
			'HCF'                    => 'hcf.svg',
		];
	}

	/**
	 * Import a bundled SVG logo into the WP Media Library.
	 * Returns the attachment ID or 0 on failure.
	 * Skips import if a logo for this brand already exists (idempotent).
	 *
	 * @param string $brand_name
	 * @param string $filename
	 * @return int  attachment_id or 0
	 */
	private static function import_logo( string $brand_name, string $filename ): int {
		// Check if already imported.
		$existing = get_posts( [
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'title'       => 'cph-logo-' . sanitize_title( $brand_name ),
			'numberposts' => 1,
		] );

		if ( ! empty( $existing ) ) {
			return (int) $existing[0]->ID;
		}

		$source_path = CPH_PLUGIN_DIR . 'public/images/brands/' . $filename;
		if ( ! file_exists( $source_path ) ) {
			return 0;
		}

		// Copy to upload directory.
		$upload_dir = wp_upload_dir();
		$dest_path  = trailingslashit( $upload_dir['path'] ) . 'cph-logo-' . sanitize_file_name( $brand_name ) . '.svg';
		$dest_url   = trailingslashit( $upload_dir['url']  ) . 'cph-logo-' . sanitize_file_name( $brand_name ) . '.svg';

		if ( ! copy( $source_path, $dest_path ) ) {
			return 0;
		}

		// Create attachment.
		$attachment_id = wp_insert_attachment(
			[
				'post_title'     => 'cph-logo-' . sanitize_title( $brand_name ),
				'post_mime_type' => 'image/svg+xml',
				'post_status'    => 'inherit',
				'post_content'   => '',
			],
			$dest_path
		);

		if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
			return 0;
		}

		// Generate metadata (minimal for SVG).
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$metadata = wp_generate_attachment_metadata( $attachment_id, $dest_path );
		if ( $metadata ) {
			wp_update_attachment_metadata( $attachment_id, $metadata );
		}

		return $attachment_id;
	}

	/**
	 * Run the seed. Creates all products if they don't already exist.
	 */
	public static function seed(): void {
		if ( ! function_exists( 'update_field' ) ) {
			return;
		}

		$logo_map = self::brand_logo_map();

		// Pre-import all logos (keyed by brand name to avoid duplicate imports).
		$logo_attachment_ids = [];
		foreach ( $logo_map as $brand_name => $filename ) {
			$logo_attachment_ids[ $brand_name ] = self::import_logo( $brand_name, $filename );
		}

		foreach ( self::products() as $product ) {
			// Skip if a product with this title already exists.
			$existing = get_page_by_title( $product['title'], OBJECT, CPH_CPT::POST_TYPE );
			if ( $existing ) {
				continue;
			}

			// Insert the post.
			$post_id = wp_insert_post( [
				'post_title'  => sanitize_text_field( $product['title'] ),
				'post_type'   => CPH_CPT::POST_TYPE,
				'post_status' => 'publish',
			] );

			if ( is_wp_error( $post_id ) ) {
				continue;
			}

			// Assign brand taxonomy.
			$brand_name = $product['cph_brand_name'];
			if ( $brand_name ) {
				wp_set_object_terms( $post_id, $brand_name, CPH_Taxonomies::BRAND_TAX );
			}

			// Assign coverage taxonomy.
			$coverage_map = [
				'comprehensive' => 'Comprehensive / Accident & Illness',
				'accident_only' => 'Accident Only',
				'wellness'      => 'Wellness / Routine Care',
			];
			$coverage_slug = $product['cph_coverage_label'] ?? 'comprehensive';
			$coverage_name = $coverage_map[ $coverage_slug ] ?? 'Comprehensive / Accident & Illness';
			wp_set_object_terms( $post_id, $coverage_name, CPH_Taxonomies::COVERAGE_TAX );

			// Attach brand logo if imported.
			if ( ! empty( $logo_attachment_ids[ $brand_name ] ) ) {
				// ACF image field expects either attachment ID (int) or array.
				// We store the attachment ID — ACF resolves it to an array when fetched.
				update_field( 'cph_brand_logo', $logo_attachment_ids[ $brand_name ], $post_id );
			}

			// Save all other ACF fields.
			foreach ( $product as $field_name => $value ) {
				if ( $field_name === 'title' || $field_name === 'cph_brand_name' ) {
					continue; // title handled by wp_insert_post; brand name saved below.
				}

				// Boolean fields stored as int.
				if ( in_array( $field_name, self::boolean_fields(), true ) ) {
					update_field( $field_name, (int) $value, $post_id );
				} else {
					update_field( $field_name, $value, $post_id );
				}
			}

			// Save brand name field explicitly (excluded from loop above).
			update_field( 'cph_brand_name', $brand_name, $post_id );
		}
	}
}
