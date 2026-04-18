<?php
/**
 * Custom Post Type: cph_product
 *
 * Registers the Insurance Product CPT with full admin UI support.
 * Each post represents one insurance product/plan in the comparison table.
 *
 * @package ComparePetHealthV2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CPH_CPT {

	/**
	 * Post type slug. Keep it under 20 chars (WP limit).
	 */
	const POST_TYPE = 'cph_product';

	/**
	 * Register the post type. Called on 'init'.
	 */
	public static function register(): void {
		$labels = [
			'name'                  => __( 'Insurance Products', 'cph-v2' ),
			'singular_name'         => __( 'Insurance Product', 'cph-v2' ),
			'menu_name'             => __( 'Insurance Products', 'cph-v2' ),
			'add_new'               => __( 'Add Product', 'cph-v2' ),
			'add_new_item'          => __( 'Add New Insurance Product', 'cph-v2' ),
			'edit_item'             => __( 'Edit Insurance Product', 'cph-v2' ),
			'new_item'              => __( 'New Insurance Product', 'cph-v2' ),
			'view_item'             => __( 'View Insurance Product', 'cph-v2' ),
			'search_items'          => __( 'Search Insurance Products', 'cph-v2' ),
			'not_found'             => __( 'No insurance products found', 'cph-v2' ),
			'not_found_in_trash'    => __( 'No insurance products found in Trash', 'cph-v2' ),
			'all_items'             => __( 'All Products', 'cph-v2' ),
			'archives'              => __( 'Product Archives', 'cph-v2' ),
			'insert_into_item'      => __( 'Insert into product', 'cph-v2' ),
			'uploaded_to_this_item' => __( 'Uploaded to this product', 'cph-v2' ),
		];

		$args = [
			'labels'             => $labels,
			'public'             => false,   // Not publicly queryable — data served via shortcode/AJAX.
			'publicly_queryable' => false,
			'show_ui'            => true,    // Visible in WP Admin.
			'show_in_menu'       => true,
			'query_var'          => false,
			'rewrite'            => false,
			'capability_type'    => 'post',
			'has_archive'        => false,
			'hierarchical'       => false,
			'menu_position'      => 30,
			'menu_icon'          => 'dashicons-shield-alt',
			'supports'           => [ 'title', 'thumbnail' ],  // Title = Product name. Thumbnail = brand logo fallback.
			'show_in_rest'       => true,    // Enables Gutenberg editor & REST API access.
		];

		register_post_type( self::POST_TYPE, $args );
	}

	/**
	 * Retrieve all published products, ordered by the sort_order ACF field.
	 *
	 * @param array $filter_args Optional WP_Query args to override defaults.
	 * @return WP_Post[]
	 */
	public static function get_products( array $filter_args = [] ): array {
		$defaults = [
			'post_type'      => self::POST_TYPE,
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => 'meta_value_num',
			'meta_key'       => 'cph_sort_order',
			'order'          => 'ASC',
		];

		$args    = wp_parse_args( $filter_args, $defaults );
		$query   = new WP_Query( $args );

		return $query->posts;
	}
}
