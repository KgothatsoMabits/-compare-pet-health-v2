<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CPH_Taxonomies {

	const BRAND_TAX    = 'cph_brand';
	const COVERAGE_TAX = 'cph_coverage';

	public static function register(): void {
		self::register_brand();
		self::register_coverage();
	}

	private static function register_brand(): void {
		$labels = [
			'name'          => __( 'Insurance Brands', 'cph-v2' ),
			'singular_name' => __( 'Insurance Brand', 'cph-v2' ),
			'search_items'  => __( 'Search Brands', 'cph-v2' ),
			'all_items'     => __( 'All Brands', 'cph-v2' ),
			'edit_item'     => __( 'Edit Brand', 'cph-v2' ),
			'update_item'   => __( 'Update Brand', 'cph-v2' ),
			'add_new_item'  => __( 'Add New Brand', 'cph-v2' ),
			'new_item_name' => __( 'New Brand Name', 'cph-v2' ),
			'menu_name'     => __( 'Brands', 'cph-v2' ),
			'not_found'     => __( 'No brands found', 'cph-v2' ),
		];

		register_taxonomy(
			self::BRAND_TAX,
			CPH_CPT::POST_TYPE,
			[
				'labels'            => $labels,
				'hierarchical'      => false,  
				'public'            => false,
				'show_ui'           => true,
				'show_admin_column' => true,   
				'show_in_rest'      => true,
				'rewrite'           => false,
			]
		);
	}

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
				'hierarchical'      => true,  
				'public'            => false,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => false,
			]
		);
	}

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
