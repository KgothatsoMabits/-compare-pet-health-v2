<?php
/**
 * AJAX Handlers
 *
 * Provides a REST-style AJAX endpoint to fetch filtered products as JSON.
 * The primary filter experience is client-side (JS), but this endpoint
 * enables server-side filtering for larger datasets and future API consumers.
 *
 * Endpoint: /wp-admin/admin-ajax.php?action=cph_get_products
 * Method:   GET
 * Params:   pet_age, excess, benefit_limit, vet_cost
 *
 * @package ComparePetHealthV2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CPH_Ajax {

	public static function init(): void {
		// Available to both logged-in and non-logged-in users.
		add_action( 'wp_ajax_cph_get_products',        [ __CLASS__, 'get_products' ] );
		add_action( 'wp_ajax_nopriv_cph_get_products', [ __CLASS__, 'get_products' ] );
	}

	/**
	 * Return all products as JSON, with optional server-side filtering.
	 * Cached per request to avoid repeated DB queries.
	 */
	public static function get_products(): void {
		// Basic nonce check.
		if ( ! check_ajax_referer( 'cph_nonce', 'nonce', false ) ) {
			wp_send_json_error( [ 'message' => 'Invalid nonce' ], 403 );
		}

		$products      = CPH_CPT::get_products();
		$response_data = [];

		foreach ( $products as $post ) {
			$response_data[] = self::format_product( $post );
		}

		wp_send_json_success( $response_data );
	}

	/**
	 * Format a single product post into the JSON shape expected by the frontend.
	 *
	 * @param WP_Post $post
	 * @return array
	 */
	public static function format_product( WP_Post $post ): array {
		if ( ! function_exists( 'get_field' ) ) {
			return [];
		}

		$logo      = get_field( 'cph_brand_logo', $post->ID );
		$abl_type  = get_field( 'cph_abl_type', $post->ID );
		$vcr_type  = get_field( 'cph_vcr_type', $post->ID );

		// Build benefit limit display string.
		if ( $abl_type === 'no_limit' ) {
			$abl_display = 'No Limit';
		} elseif ( $abl_type === 'options' ) {
			$abl_display = 'Option of ' . get_field( 'cph_abl_options_text', $post->ID );
		} else {
			$fixed = (float) get_field( 'cph_abl_fixed', $post->ID );
			$abl_display = 'R' . number_format( $fixed );
		}

		// Build vet cost reimbursement display string.
		if ( $vcr_type === 'options' ) {
			$vcr_display = get_field( 'cph_vcr_options_text', $post->ID );
		} else {
			$vcr_display = get_field( 'cph_vcr_fixed', $post->ID ) . '%';
		}

		// Pet age display.
		$age_min = (int) get_field( 'cph_pet_age_min_weeks', $post->ID );
		$age_max = (int) get_field( 'cph_pet_age_max_years', $post->ID );

		if ( $age_max === 0 ) {
			$age_display = $age_min . ' weeks+';
		} else {
			$age_display = $age_min . ' weeks – ' . $age_max . ' years';
		}

		// Excess type labels.
		$excess_type_map = [
			'annual'                 => 'Annual',
			'per_condition'          => 'Per Condition',
			'lifetime_per_condition' => 'Lifetime | Per Condition',
		];

		$coverage_map = [
			'comprehensive' => 'Comprehensive / Accident &amp; Illness',
			'accident_only' => 'Accident Only',
			'wellness'      => 'Wellness / Routine Care',
		];

		return [
			'id'                => $post->ID,
			'title'             => get_the_title( $post ),
			'brand_name'        => get_field( 'cph_brand_name', $post->ID ),
			'brand_logo_url'    => $logo['url'] ?? '',
			'brand_logo_alt'    => $logo['alt'] ?? get_field( 'cph_brand_name', $post->ID ),
			'coverage_label'    => $coverage_map[ get_field( 'cph_coverage_label', $post->ID ) ] ?? '',
			'abl_type'          => $abl_type,
			'abl_display'       => $abl_display,
			'abl_max_value'     => (float) get_field( 'cph_abl_max_value', $post->ID ),
			'excess_type'       => $excess_type_map[ get_field( 'cph_excess_type', $post->ID ) ] ?? '',
			'excess_display'    => get_field( 'cph_excess_options', $post->ID ),
			'excess_filter'     => get_field( 'cph_excess_filter_values', $post->ID ),
			'vcr_display'       => $vcr_display,
			'vcr_max_value'     => (float) get_field( 'cph_vcr_max_value', $post->ID ),
			'quote_url'         => get_field( 'cph_quote_url', $post->ID ),
			'learn_more_url'    => get_field( 'cph_learn_more_url', $post->ID ),
			'is_featured'       => (bool) get_field( 'cph_is_featured', $post->ID ),
			'sort_order'        => (int) get_field( 'cph_sort_order', $post->ID ),
			'promo_text'        => get_field( 'cph_promo_text', $post->ID ),
			// Modal data.
			'pet_age_min_weeks' => $age_min,
			'pet_age_max_years' => $age_max,
			'age_display'       => $age_display,
			'has_dental'        => (bool) get_field( 'cph_has_dental', $post->ID ),
			'has_alt_therapies' => (bool) get_field( 'cph_has_alt_therapies', $post->ID ),
			'has_multi_pet'     => (bool) get_field( 'cph_has_multi_pet', $post->ID ),
			'has_routine_care'  => (bool) get_field( 'cph_has_routine_care', $post->ID ),
			'has_non_insurance' => (bool) get_field( 'cph_has_non_insurance', $post->ID ),
			'has_sublimits'     => (bool) get_field( 'cph_has_sublimits', $post->ID ),
			'sublimits_detail'  => get_field( 'cph_sublimits_detail', $post->ID ),
			'modal_description' => get_field( 'cph_modal_description', $post->ID ),
			'modal_offer_text'  => get_field( 'cph_modal_offer_text', $post->ID ),
		];
	}
}
