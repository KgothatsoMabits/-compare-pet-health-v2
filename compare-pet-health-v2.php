<?php
/**
 * Plugin Name:       Compare Pet Health V2
 * Plugin URI:        https://petsure.co.za
 * Description:       A bespoke plugin powering the Compare Pet Health insurance comparison experience. Registers a Custom Post Type, ACF field groups, taxonomies, and a shortcode/Gutenberg block.
 * Version:           1.0.0
 * Author:            PetSure Services South Africa
 * Author URI:        https://petsure.co.za
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       cph-v2
 * Domain Path:       /languages
 * Requires at least: 6.0
 * Requires PHP:      8.0
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ---------------------------------------------------------------------------
// Constants
// ---------------------------------------------------------------------------
define( 'CPH_VERSION',    '1.0.0' );
define( 'CPH_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'CPH_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'CPH_PLUGIN_FILE', __FILE__ );

// ---------------------------------------------------------------------------
// Autoload includes
// ---------------------------------------------------------------------------
$cph_includes = [
	'includes/class-cpt.php',
	'includes/class-taxonomies.php',
	'includes/class-acf-fields.php',
	'includes/class-admin-columns.php',
	'includes/class-ajax.php',
	'includes/class-assets.php',
	'includes/class-shortcode.php',
	'includes/class-seed-data.php',
];

foreach ( $cph_includes as $file ) {
	$path = CPH_PLUGIN_DIR . $file;
	if ( file_exists( $path ) ) {
		require_once $path;
	}
}

// ---------------------------------------------------------------------------
// Activation / Deactivation
// ---------------------------------------------------------------------------
register_activation_hook( __FILE__, 'cph_activate' );
function cph_activate(): void {
	CPH_CPT::register();
	CPH_Taxonomies::register();
	flush_rewrite_rules();

	// Flag for first-run admin notice.
	add_option( 'cph_activated', true );
}

register_deactivation_hook( __FILE__, 'cph_deactivate' );
function cph_deactivate(): void {
	flush_rewrite_rules();
}

// ---------------------------------------------------------------------------
// Bootstrap hooks
// ---------------------------------------------------------------------------
add_action( 'init', function () {
	CPH_CPT::register();
	CPH_Taxonomies::register();
} );

// ACF fields — fires after ACF itself is ready.
add_action( 'acf/init', [ 'CPH_ACF_Fields', 'register' ] );

// Admin columns.
add_action( 'init', [ 'CPH_Admin_Columns', 'init' ] );

// Enqueue assets.
add_action( 'wp_enqueue_scripts',    [ 'CPH_Assets', 'enqueue_frontend' ] );
add_action( 'admin_enqueue_scripts', [ 'CPH_Assets', 'enqueue_admin' ] );

// Shortcode & Gutenberg block.
CPH_Shortcode::init();

// AJAX handlers (logged-in + public).
CPH_Ajax::init();

// ---------------------------------------------------------------------------
// Admin notice: missing ACF
// ---------------------------------------------------------------------------
add_action( 'admin_notices', function () {
	if ( function_exists( 'acf' ) ) {
		return;
	}
	?>
	<div class="notice notice-error">
		<p>
			<strong>Compare Pet Health V2</strong> requires
			<a href="https://wordpress.org/plugins/advanced-custom-fields/" target="_blank">Advanced Custom Fields (ACF)</a>
			to be installed and activated.
		</p>
	</div>
	<?php
} );

// ---------------------------------------------------------------------------
// Admin notice: first activation — prompt to seed data
// ---------------------------------------------------------------------------
add_action( 'admin_notices', function () {
	if ( ! get_option( 'cph_activated' ) ) {
		return;
	}
	delete_option( 'cph_activated' );
	$seed_url = wp_nonce_url(
		add_query_arg( 'cph_seed', '1', admin_url() ),
		'cph_seed_nonce'
	);
	?>
	<div class="notice notice-success is-dismissible">
		<p>
			<strong>Compare Pet Health V2</strong> activated successfully!
			<a href="<?php echo esc_url( $seed_url ); ?>">Click here to import sample insurance products</a>.
		</p>
	</div>
	<?php
} );

// ---------------------------------------------------------------------------
// Handle seed data request from admin notice link
// ---------------------------------------------------------------------------
add_action( 'admin_init', function () {
	if (
		isset( $_GET['cph_seed'] ) &&
		check_admin_referer( 'cph_seed_nonce' ) &&
		current_user_can( 'manage_options' )
	) {
		CPH_Seed_Data::seed();
		wp_redirect( add_query_arg( 'cph_seeded', '1', admin_url() ) );
		exit;
	}
} );

add_action( 'admin_notices', function () {
	if ( ! isset( $_GET['cph_seeded'] ) ) {
		return;
	}
	?>
	<div class="notice notice-success is-dismissible">
		<p><strong>Sample products imported!</strong> Visit <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=cph_product' ) ); ?>">Insurance Products</a> to view them.</p>
	</div>
	<?php
} );
