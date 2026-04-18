<?php
/**
 * Taxonomies for Compare Pet Health V2
 *
 * cph_brand    — Insurance brands (e.g. "Medibank", "Bupa", "Trupanion").
 *                Used to group products by insurer and enables brand-level filtering.
 *
 * cph_coverage — Coverage tier taxonomy (e.g. "Comprehensive", "Accident Only").
 *                Bonus: supports taxonomy-based filtering in future.
 *
 * @package ComparePetHealthV2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CPH_Taxonomies {

	const BRAND_TAX    = 'cph_brand';
	const COVERAGE_TAX = 'cph_coverage';

	/**
	 * Register all taxonomies. Called on 'init'.
	 */
	public static function register(): void {
		self::register_brand();
		self::register_coverage();
	}

	// -----------------------------------------------------------------------
	// Brand taxonomy
	// -----------------------------------------------------------------------
	private static function register_brand(): void {
		$labels = [
			'name'              => __( 'Insurance Brands', 'cph-v2' ),
			'singular_name'     => __( 'Insurance Brand', 'cph-v2' ),
			'search_items'      => __( 'Search Brands', 'cph-v2' ),
			'all_items'         => __( 'All Brands', 'cph-v2' ),
			'edit_item'         => __( 'Edit Brand', 'cph-v2' ),
			'update_item'       => __( 'Update Brand', 'cph-v2' ),
			'add_new_item'      => __( 'Add New Brand', 'cph-v2' ),
			'new_item_name'     => __( 'New Brand Name', 'cph-v2' ),
			'menu_name'         => __( 'Brands', 'cph-v2' ),
			'not_found'         => __( 'No brands found', 'cph-v2' ),
		];

		register_taxonomy(
			self::BRAND_TAX,
			CPH_CPT::POST_TYPE,
			[
				'labels'            => $labels,
				'hierarchical'      => false,   // Tag-like, not category-like.
				'public'            => false,
				'show_ui'           => true,
				'show_admin_column' => true,    // Shows brand column in products list.
				'show_in_rest'      => true,
				'rewrite'           => false,
			]
		);
	}

	// -----------------------------------------------------------------------
	// Coverage taxonomy (bonus)
	// -----------------------------------------------------------------------
	private static function register_coverage(): void {
		$labels = [
			'name'          => __( 'Coverage Types', 'cph-v2' ),
			'singular_name' => __( 'Coverage Type', 'cph-v2' ),
			'menu_name'     => __( 'Coverage Types', 'cph-v2' ),
			'all_items'     => __( 'All Coverage Types', 'cph-v2' ),
			'add_new_item'  => __( 'Add Coverage Type', 'cph-v2' ),
			'not_found'     => __( 'No coverage types found', 'cph-v2' ),
		];

		register_taxonomy(
			self::COVERAGE_TAX,
			CPH_CPT::POST_TYPE,
			[
				'labels'            => $labels,
				'hierarchical'      => true,    // Category-like — allows parent/child (e.g. Comprehensive > Accident & Illness).
				'public'            => false,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => false,
			]
		);
	}

	/**
	 * Get all terms for a given taxonomy, formatted as an array of [value => label].
	 *
	 * @param string $taxonomy
	 * @return array
	 */
	public static function get_terms_for_select( string $taxonomy ): array {
		$terms  = get_terms( [ 'taxonomy' => $taxonomy, 'hide_empty' => false ] );
		$result = [];

		if ( is_wp_error( $terms ) ) {
			return $result;
		}

		foreach ( $terms as $term ) {
			$result[ $term->slug ] = $term->name;
		}

		return $result;
	}
}
