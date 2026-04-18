<?php
/**
 * Asset Enqueuing
 *
 * Handles registration and enqueueing of all CSS and JS assets.
 * Assets are only loaded on pages that contain the shortcode or block,
 * keeping the plugin's footprint minimal on unrelated pages.
 *
 * @package ComparePetHealthV2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CPH_Assets {

	/**
	 * Enqueue frontend assets.
	 * Only loads on pages where the [cph_compare_table] shortcode is present.
	 */
	public static function enqueue_frontend(): void {
		global $post;

		// Only enqueue if the shortcode or block is present on this page.
		if ( ! is_a( $post, 'WP_Post' ) ) {
			return;
		}

		$has_shortcode = has_shortcode( $post->post_content, 'cph_compare_table' );
		$has_block     = function_exists( 'has_block' ) && has_block( 'cph/comparison-table', $post );

		if ( ! $has_shortcode && ! $has_block ) {
			return;
		}

		// Styles.
		wp_enqueue_style(
			'cph-styles',
			CPH_PLUGIN_URL . 'public/css/cph-styles.css',
			[],
			CPH_VERSION
		);

		// Scripts.
		wp_enqueue_script(
			'cph-app',
			CPH_PLUGIN_URL . 'public/js/cph-app.js',
			[],          // No jQuery dependency — pure vanilla JS.
			CPH_VERSION,
			true         // Load in footer.
		);

		// Pass PHP data to JS.
		wp_localize_script(
			'cph-app',
			'cphData',
			[
				'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'cph_nonce' ),
				'pluginUrl' => CPH_PLUGIN_URL,
				'currency' => 'R',
				'i18n'     => [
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

	/**
	 * Enqueue admin-only assets (for the CPT list/edit screens).
	 */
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
