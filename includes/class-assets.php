<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CPH_Assets {
	public static function enqueue_frontend(): void {
		global $post;

		if ( ! is_a( $post, 'WP_Post' ) ) {
			return;
		}

		$has_shortcode = has_shortcode( $post->post_content, 'cph_compare_table' );
		$has_block     = function_exists( 'has_block' ) && has_block( 'cph/comparison-table', $post );

		if ( ! $has_shortcode && ! $has_block ) {
			return;
		}

		wp_enqueue_style(
			'cph-styles',
			CPH_PLUGIN_URL . 'public/css/cph-styles.css',
			[],
			CPH_VERSION
		);

		wp_enqueue_script(
			'cph-app',
			CPH_PLUGIN_URL . 'public/js/cph-app.js',
			[],
			CPH_VERSION,
			true 
		);

		wp_localize_script(
			'cph-app',
			'cphData',
			[
				'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
				'nonce'     => wp_create_nonce( 'cph_nonce' ),
				'pluginUrl' => CPH_PLUGIN_URL,
				'currency'  => 'R',
				'i18n'      => [
					'viewMore'    => __( 'View More', 'cph-v2' ),
					'getQuote'    => __( 'Get a Quote', 'cph-v2' ),
					'noResults'   => __( 'No products match your selected filters.', 'cph-v2' ),
					'clearFilter' => __( 'Clear filters', 'cph-v2' ),
					'showing'     => __( 'Showing', 'cph-v2' ),
					'products'    => __( 'products', 'cph-v2' ),
					'close'       => __( 'Close', 'cph-v2' ),
					'yes'         => __( 'Yes', 'cph-v2' ),
					'no'          => __( 'No', 'cph-v2' ),
				],
			]
		);
	}

	public static function enqueue_admin( string $hook ): void {
		$screen = get_current_screen();

		if ( ! $screen || $screen->post_type !== CPH_CPT::POST_TYPE ) {
			return;
		}

		wp_enqueue_style(
			'cph-admin',
			CPH_PLUGIN_URL . 'admin/css/cph-admin.css',
			[],
			CPH_VERSION
		);
	}
}
