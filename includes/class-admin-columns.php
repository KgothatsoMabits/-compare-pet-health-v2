<?php
/**
 * Admin Columns for cph_product post type list table.
 *
 * Adds: Logo, Brand, Benefit Limit, Vet %, Sort Order columns.
 * Removes: the default 'Date' column (irrelevant for this CPT).
 *
 * @package ComparePetHealthV2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CPH_Admin_Columns {

	public static function init(): void {
		$pt = CPH_CPT::POST_TYPE;

		add_filter( "manage_{$pt}_posts_columns",       [ __CLASS__, 'set_columns' ] );
		add_action( "manage_{$pt}_posts_custom_column", [ __CLASS__, 'render_column' ], 10, 2 );
		add_filter( "manage_edit-{$pt}_sortable_columns", [ __CLASS__, 'sortable_columns' ] );
	}

	/**
	 * Define column headers.
	 */
	public static function set_columns( array $columns ): array {
		$new = [];

		// Keep checkbox.
		$new['cb'] = $columns['cb'];

		// Custom columns.
		$new['cph_logo']        = __( 'Logo', 'cph-v2' );
		$new['title']           = __( 'Product Name', 'cph-v2' );
		$new['cph_brand']       = __( 'Brand', 'cph-v2' );
		$new['cph_abl']         = __( 'Benefit Limit', 'cph-v2' );
		$new['cph_vcr']         = __( '% Vet Cost', 'cph-v2' );
		$new['cph_sort_order']  = __( 'Order', 'cph-v2' );
		$new['cph_featured']    = __( 'Featured', 'cph-v2' );

		// Keep taxonomy columns that WP auto-adds.
		if ( isset( $columns[ 'taxonomy-' . CPH_Taxonomies::BRAND_TAX ] ) ) {
			$new[ 'taxonomy-' . CPH_Taxonomies::BRAND_TAX ] = $columns[ 'taxonomy-' . CPH_Taxonomies::BRAND_TAX ];
		}

		return $new;
	}

	/**
	 * Render custom column content.
	 */
	public static function render_column( string $column, int $post_id ): void {
		if ( ! function_exists( 'get_field' ) ) {
			return;
		}

		switch ( $column ) {

			case 'cph_logo':
				$logo = get_field( 'cph_brand_logo', $post_id );
				if ( $logo && ! empty( $logo['url'] ) ) {
					printf(
						'<img src="%s" alt="%s" style="max-width:80px;max-height:40px;object-fit:contain;">',
						esc_url( $logo['url'] ),
						esc_attr( $logo['alt'] ?? '' )
					);
				} else {
					echo '<span style="color:#aaa;">—</span>';
				}
				break;

			case 'cph_brand':
				$brand = get_field( 'cph_brand_name', $post_id );
				echo esc_html( $brand ?: '—' );
				break;

			case 'cph_abl':
				$type = get_field( 'cph_abl_type', $post_id );
				if ( $type === 'no_limit' ) {
					echo '<strong>No Limit</strong>';
				} elseif ( $type === 'options' ) {
					$opts = get_field( 'cph_abl_options_text', $post_id );
					echo '<em>Options: </em>' . esc_html( $opts ?: '—' );
				} else {
					$fixed = get_field( 'cph_abl_fixed', $post_id );
					echo $fixed ? 'R' . number_format( (float) $fixed ) : '—';
				}
				break;

			case 'cph_vcr':
				$type = get_field( 'cph_vcr_type', $post_id );
				if ( $type === 'options' ) {
					echo esc_html( get_field( 'cph_vcr_options_text', $post_id ) ?: '—' );
				} else {
					$pct = get_field( 'cph_vcr_fixed', $post_id );
					echo $pct ? esc_html( $pct ) . '%' : '—';
				}
				break;

			case 'cph_sort_order':
				$order = get_field( 'cph_sort_order', $post_id );
				echo esc_html( $order !== false ? $order : '—' );
				break;

			case 'cph_featured':
				$featured = get_field( 'cph_is_featured', $post_id );
				echo $featured
					? '<span style="color:#00b2a9;font-size:18px;" title="Featured">★</span>'
					: '<span style="color:#ccc;" title="Not featured">☆</span>';
				break;
		}
	}

	/**
	 * Make 'Order' column sortable.
	 */
	public static function sortable_columns( array $columns ): array {
		$columns['cph_sort_order'] = 'cph_sort_order';
		return $columns;
	}
}
