<?php
/**
 * Shortcode + Gutenberg Block
 *
 * Registers two ways to embed the comparison table:
 *
 * 1. Shortcode: [cph_compare_table]
 *    - Instant embed anywhere — pages, posts, widgets.
 *
 * 2. Gutenberg Block: cph/comparison-table
 *    - A dynamic block (server-side rendered) with optional
 *      block settings in the inspector sidebar.
 *    - ACF Free compatible — registered via register_block_type(),
 *      not acf_register_block_type().
 *
 * @package ComparePetHealthV2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CPH_Shortcode {

	public static function init(): void {
		add_shortcode( 'cph_compare_table', [ __CLASS__, 'render_shortcode' ] );
		add_action( 'init', [ __CLASS__, 'register_block' ] );
	}

	// =========================================================================
	// Shortcode
	// =========================================================================

	/**
	 * Render the comparison table shortcode.
	 *
	 * Usage: [cph_compare_table show_hero="true" initial_count="10"]
	 *
	 * @param array $atts
	 * @return string
	 */
	public static function render_shortcode( array $atts = [] ): string {
		$atts = shortcode_atts(
			[
				'show_hero'     => 'true',
				'initial_count' => 10,      // Products shown before "Load more".
			],
			$atts,
			'cph_compare_table'
		);

		return self::render( $atts );
	}

	// =========================================================================
	// Gutenberg Block
	// =========================================================================

	/**
	 * Register the comparison-table block.
	 * Dynamic block — rendered server-side, not stored as HTML in post content.
	 */
	public static function register_block(): void {
		if ( ! function_exists( 'register_block_type' ) ) {
			return;
		}

		register_block_type(
			'cph/comparison-table',
			[
				'render_callback' => [ __CLASS__, 'render_block' ],
				'editor_script'   => 'cph-block-editor',
				'attributes'      => [
					'showHero'     => [ 'type' => 'boolean', 'default' => true ],
					'initialCount' => [ 'type' => 'number',  'default' => 10 ],
				],
			]
		);

		// Register a minimal block editor script.
		// This gives the block a presence in the Gutenberg inserter.
		wp_register_script(
			'cph-block-editor',
			CPH_PLUGIN_URL . 'blocks/comparison-table/index.js',
			[ 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components' ],
			CPH_VERSION,
			true
		);
	}

	/**
	 * Block render callback — delegates to the same render function as the shortcode.
	 *
	 * @param array $attributes Block attributes from the editor.
	 * @return string
	 */
	public static function render_block( array $attributes ): string {
		return self::render( [
			'show_hero'     => $attributes['showHero'] ? 'true' : 'false',
			'initial_count' => $attributes['initialCount'] ?? 10,
		] );
	}

	// =========================================================================
	// Shared render
	// =========================================================================

	/**
	 * Core render function — outputs the full comparison table HTML.
	 *
	 * Data is embedded as a JSON blob in a data attribute so the JavaScript
	 * filter engine can work client-side without additional AJAX calls.
	 * For very large datasets (100+ products), swap this for an AJAX fetch.
	 *
	 * @param array $args
	 * @return string
	 */
	private static function render( array $args ): string {
		if ( ! function_exists( 'get_field' ) ) {
			return '<p class="cph-error">⚠️ Advanced Custom Fields (ACF) is required to display this comparison table.</p>';
		}

		$products      = CPH_CPT::get_products();
		$show_hero     = filter_var( $args['show_hero'], FILTER_VALIDATE_BOOLEAN );
		$initial_count = max( 1, (int) $args['initial_count'] );

		// Build the product data payload for JS.
		$products_json = [];
		foreach ( $products as $post ) {
			$products_json[] = CPH_Ajax::format_product( $post );
		}

		// Determine unique filter options from the actual data.
		$filter_options = self::build_filter_options( $products_json );

		ob_start();
		include CPH_PLUGIN_DIR . 'public/templates/comparison-table.php';
		return ob_get_clean();
	}

	/**
	 * Build dropdown filter options from product data.
	 * Options are derived from actual data — no hardcoded lists.
	 *
	 * @param array $products
	 * @return array
	 */
	private static function build_filter_options( array $products ): array {
		$excess_values = [];
		$vcr_values    = [];

		foreach ( $products as $p ) {
			// Collect all excess values.
			if ( ! empty( $p['excess_filter'] ) ) {
				foreach ( explode( ',', $p['excess_filter'] ) as $val ) {
					$v = (int) trim( $val );
					$excess_values[ $v ] = $v;
				}
			}

			// Collect all VCR values.
			if ( $p['vcr_max_value'] > 0 ) {
				$vcr_values[ (int) $p['vcr_max_value'] ] = (int) $p['vcr_max_value'];
			}
		}

		ksort( $excess_values );
		ksort( $vcr_values );

		return [
			// Pet age brackets — standard industry ranges.
			'pet_age' => [
				''     => __( 'Pet Age', 'cph-v2' ),
				'0-4'  => __( '0 – 4 years', 'cph-v2' ),
				'5-8'  => __( '5 – 8 years', 'cph-v2' ),
				'9-14' => __( '9 – 14 years', 'cph-v2' ),
			],
			// Annual benefit limit tiers (ZAR).
			'benefit_limit' => [
				''      => __( 'Annual Benefit Limit (Up to)', 'cph-v2' ),
				'lt10'  => __( 'Less than R10,000', 'cph-v2' ),
				'10-20' => __( 'R10,000 – R19,999', 'cph-v2' ),
				'20-35' => __( 'R20,000 – R35,000', 'cph-v2' ),
				'no'    => __( 'No limit', 'cph-v2' ),
			],
			// Excess values from data.
			'excess' => array_merge(
				[ '' => __( 'Excess Options', 'cph-v2' ) ],
				array_combine(
					array_keys( $excess_values ),
					array_map( fn( $v ) => 'R' . number_format( $v ), $excess_values )
				)
			),
			// VCR values from data.
			'vet_cost' => array_merge(
				[ '' => __( '% of Vet Cost Reimbursed (Up to)', 'cph-v2' ) ],
				array_combine(
					array_keys( $vcr_values ),
					array_map( fn( $v ) => $v . '%', $vcr_values )
				)
			),
		];
	}
}
