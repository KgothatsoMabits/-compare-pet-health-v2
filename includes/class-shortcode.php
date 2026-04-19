<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CPH_Shortcode {

	public static function init(): void {
		add_shortcode( 'cph_compare_table', [ __CLASS__, 'render_shortcode' ] );
		add_action( 'init', [ __CLASS__, 'register_block' ] );
	}

	public static function render_shortcode( array $atts = [] ): string {
		$atts = shortcode_atts(
			[
				'show_hero'     => 'true',
				'initial_count' => 10,
			],
			$atts,
			'cph_compare_table'
		);

		return self::render( $atts );
	}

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

		wp_register_script(
			'cph-block-editor',
			CPH_PLUGIN_URL . 'blocks/comparison-table/index.js',
			[ 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components' ],
			CPH_VERSION,
			true
		);
	}

	public static function render_block( array $attributes ): string {
		return self::render( [
			'show_hero'     => $attributes['showHero'] ? 'true' : 'false',
			'initial_count' => $attributes['initialCount'] ?? 10,
		] );
	}

	private static function render( array $args ): string {
		if ( ! function_exists( 'get_field' ) ) {
			return '<p class="cph-error">⚠️ Advanced Custom Fields (ACF) is required to display this comparison table.</p>';
		}

		$products      = CPH_CPT::get_products();
		$show_hero     = filter_var( $args['show_hero'], FILTER_VALIDATE_BOOLEAN );
		$initial_count = max( 1, (int) $args['initial_count'] );
		$products_json = [];
		foreach ( $products as $post ) {
			$products_json[] = CPH_Ajax::format_product( $post );
		}
		$filter_options = self::build_filter_options( $products_json );

		ob_start();
		include CPH_PLUGIN_DIR . 'public/templates/comparison-table.php';
		return ob_get_clean();
	}

	private static function build_filter_options( array $products ): array {
		$excess_values = [];
		$vcr_values    = [];

		foreach ( $products as $p ) {
			if ( ! empty( $p['excess_filter'] ) ) {
				foreach ( explode( ',', $p['excess_filter'] ) as $val ) {
					$v = (int) trim( $val );
					$excess_values[ $v ] = $v;
				}
			}

			if ( $p['vcr_max_value'] > 0 ) {
				$vcr_values[ (int) $p['vcr_max_value'] ] = (int) $p['vcr_max_value'];
			}
		}

		ksort( $excess_values );
		ksort( $vcr_values );

		return [
			'pet_age' => [
				''     => __( 'Pet Age', 'cph-v2' ),
				'0-4'  => __( '0 – 4 years', 'cph-v2' ),
				'5-8'  => __( '5 – 8 years', 'cph-v2' ),
				'9-14' => __( '9 – 14 years', 'cph-v2' ),
			],
			'benefit_limit' => [
				''      => __( 'Annual Benefit Limit (Up to)', 'cph-v2' ),
				'lt10'  => __( 'Less than R10,000', 'cph-v2' ),
				'10-20' => __( 'R10,000 – R19,999', 'cph-v2' ),
				'20-35' => __( 'R20,000 – R35,000', 'cph-v2' ),
				'no'    => __( 'No limit', 'cph-v2' ),
			],
			'excess' => array_merge(
				[ '' => __( 'Excess Options', 'cph-v2' ) ],
				array_combine(
					array_keys( $excess_values ),
					array_map( fn( $v ) => 'R' . number_format( $v ), $excess_values )
				)
			),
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
