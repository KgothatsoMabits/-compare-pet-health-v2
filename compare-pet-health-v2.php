<?php
// Never allow this file to be loaded directly from a browser.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// A few handy constants so we don't repeat these paths all over the place.
define( 'CPH_VERSION',    '1.0.0' );
define( 'CPH_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'CPH_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'CPH_PLUGIN_FILE', __FILE__ );

// Pull in all the class files. Each one handles a single responsibility,
// which makes it much easier to find things when something needs changing.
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

// When the plugin is activated, register the post type and taxonomies
// immediately so WordPress picks up the new rewrite rules. We also drop
// a flag in the database so we can show the "import sample data" notice.
register_activation_hook( __FILE__, 'cph_activate' );
function cph_activate(): void {
	CPH_CPT::register();
	CPH_Taxonomies::register();
	flush_rewrite_rules();
	add_option( 'cph_activated', true );
}

// On deactivation, just flush the rewrite rules to clean up.
register_deactivation_hook( __FILE__, 'cph_deactivate' );
function cph_deactivate(): void {
	flush_rewrite_rules();
}

// Register the post type and taxonomies on every page load.
add_action( 'init', function () {
	CPH_CPT::register();
	CPH_Taxonomies::register();
} );

// ACF field groups are registered programmatically rather than through the
// database, so they travel with the plugin when it moves between environments.
// We hook into acf/init to make sure ACF itself is ready before we try to register anything.
add_action( 'acf/init', [ 'CPH_ACF_Fields', 'register' ] );

// Wire up the custom admin list table columns for the Insurance Products screen.
add_action( 'init', [ 'CPH_Admin_Columns', 'init' ] );

// Load CSS and JS, but only on pages that actually use the comparison table.
add_action( 'wp_enqueue_scripts',    [ 'CPH_Assets', 'enqueue_frontend' ] );
add_action( 'admin_enqueue_scripts', [ 'CPH_Assets', 'enqueue_admin' ] );

// Register the shortcode and the Gutenberg block.
CPH_Shortcode::init();

// Register the AJAX endpoint so the filter can work for both logged-in and guest users.
CPH_Ajax::init();

// If ACF isn't active, the plugin won't work at all. Show a clear error in the admin
// rather than letting it fail silently somewhere deeper in the code.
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

// After first activation, show a notice with a one-click link to import the sample products.
// We delete the option straight away so the notice only ever shows once.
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

// Handle the seed data import when the admin clicks the notice link.
// We check the nonce and capability before doing anything.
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

// Show a confirmation notice after the seed import finishes.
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
