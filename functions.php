<?php
/**
 * IIUM 2021 theme functions.
 *
 * @package iium2021
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'iium2021_setup' ) ) :
	/**
	 * Theme setup.
	 */
	function iium2021_setup() {

		load_theme_textdomain( 'iium2021', get_template_directory() . '/languages' );

		add_theme_support( 'automatic-feed-links' );

		// WordPress manages the <title> tag.
		add_theme_support( 'title-tag' );

		add_theme_support( 'post-thumbnails' );
		set_post_thumbnail_size( 1568, 9999 );

		register_nav_menus(
			array(
				'primary'                            => __( 'Primary', 'iium2021' ),
				'footer'                             => __( 'Footer Menu', 'iium2021' ),
				'social'                             => __( 'Social Links Menu', 'iium2021' ),
				'footer-student-parent'              => __( 'Students & Parents', 'iium2021' ),
				'footer-researchers-lecturers-alumni' => __( 'Researchers, Lecturers & Alumni', 'iium2021' ),
				'footer-business-government'         => __( 'Business, Government & Related Links', 'iium2021' ),
				'footer-others'                      => __( 'Others', 'iium2021' ),
			)
		);

		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'script',
				'style',
				'navigation-widgets',
			)
		);

		add_theme_support(
			'custom-logo',
			array(
				'height'      => 190,
				'flex-width'  => true,
				'flex-height' => true,
			)
		);

		add_theme_support( 'customize-selective-refresh-widgets' );
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'responsive-embeds' );

		add_theme_support(
			'editor-font-sizes',
			array(
				array(
					'name'      => __( 'Small', 'iium2021' ),
					'shortName' => __( 'S', 'iium2021' ),
					'size'      => 19.5,
					'slug'      => 'small',
				),
				array(
					'name'      => __( 'Normal', 'iium2021' ),
					'shortName' => __( 'M', 'iium2021' ),
					'size'      => 22,
					'slug'      => 'normal',
				),
				array(
					'name'      => __( 'Large', 'iium2021' ),
					'shortName' => __( 'L', 'iium2021' ),
					'size'      => 36.5,
					'slug'      => 'large',
				),
				array(
					'name'      => __( 'Huge', 'iium2021' ),
					'shortName' => __( 'XL', 'iium2021' ),
					'size'      => 49.5,
					'slug'      => 'huge',
				),
			)
		);
	}
endif;
add_action( 'after_setup_theme', 'iium2021_setup' );

/**
 * Styles and scripts.
 */
function iium2021_enqueue_assets() {
	$version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style(
		'bootstrap',
		'https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css',
		array(),
		null // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- version is in the URL, keeps SRI valid.
	);
	wp_style_add_data( 'bootstrap', 'integrity', 'sha384-JcKb8q3iqJ61gNV9KGb8thSsNjpSL0n8PARn9HuZOnIxN0hoP+VmmDGMN5t9UJ0Z' );

	wp_enqueue_style(
		'font-awesome',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css',
		array(),
		null // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	);

	wp_enqueue_style( 'iium2021', get_stylesheet_uri(), array( 'bootstrap' ), $version );

	// Vanilla JS, no jQuery needed.
	wp_enqueue_script(
		'iium2021-navigation',
		get_template_directory_uri() . '/js/master.js',
		array(),
		$version,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'iium2021_enqueue_assets' );

/**
 * Print SRI + crossorigin attributes for CDN styles that declare an integrity hash.
 *
 * @param string $html   Link tag.
 * @param string $handle Style handle.
 * @return string
 */
function iium2021_style_integrity( $html, $handle ) {
	$integrity = wp_styles()->get_data( $handle, 'integrity' );
	if ( $integrity ) {
		$html = str_replace( ' href=', ' integrity="' . esc_attr( $integrity ) . '" crossorigin="anonymous" href=', $html );
	}
	return $html;
}
add_filter( 'style_loader_tag', 'iium2021_style_integrity', 10, 2 );

/**
 * Swap the no-js class for js as early as possible (used by the mobile menu CSS).
 */
function iium2021_js_detection() {
	wp_print_inline_script_tag( "document.documentElement.className=document.documentElement.className.replace(/\\bno-js\\b/,'js');" );
}
add_action( 'wp_head', 'iium2021_js_detection', 0 );

/**
 * Meta description: page excerpt, else site tagline, else default IIUM description.
 */
function iium2021_meta_description() {
	$description = '';
	if ( is_singular() && has_excerpt() ) {
		$description = get_the_excerpt();
	}
	if ( ! $description ) {
		$description = get_bloginfo( 'description' );
	}
	if ( ! $description ) {
		$description = __( 'The International Islamic University Malaysia (IIUM) is the manifestation of one of the major aspirations of Muslim scholars in Malaysia to have an Islamic university in Malaysia to lead the Muslim ummah in all branches of knowledge', 'iium2021' );
	}
	printf( '<meta name="description" content="%s">' . "\n", esc_attr( wp_strip_all_tags( $description ) ) );
}
add_action( 'wp_head', 'iium2021_meta_description', 1 );

/**
 * Hardening: don't advertise the WordPress version.
 */
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

/* -------------------------------------------------------------------------
 * Primary navigation (supports dropdowns, multi-level flyouts and mega menus)
 * ---------------------------------------------------------------------- */

/**
 * Max depth rendered for the primary menu.
 */
define( 'IIUM2021_NAV_DEPTH', 4 );

/**
 * Add an accessible submenu toggle button after every primary menu item that has children.
 *
 * @param string   $item_output Item HTML.
 * @param WP_Post  $item        Menu item.
 * @param int      $depth       Depth.
 * @param stdClass $args        wp_nav_menu() args.
 * @return string
 */
function iium2021_nav_submenu_toggle( $item_output, $item, $depth, $args ) {
	if ( empty( $args->theme_location ) || 'primary' !== $args->theme_location ) {
		return $item_output;
	}
	if ( ! in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
		return $item_output;
	}
	// Children beyond the rendered depth are not output, so no toggle needed.
	if ( ! empty( $args->depth ) && $depth + 1 >= $args->depth ) {
		return $item_output;
	}

	/* translators: %s: menu item title. */
	$label = sprintf( __( 'Show submenu for %s', 'iium2021' ), wp_strip_all_tags( $item->title ) );

	$item_output .= sprintf(
		'<button type="button" class="submenu-toggle" aria-expanded="false"><span class="screen-reader-text">%s</span><span class="submenu-toggle__icon" aria-hidden="true"></span></button>',
		esc_html( $label )
	);

	return $item_output;
}
add_filter( 'walker_nav_menu_start_el', 'iium2021_nav_submenu_toggle', 10, 4 );

/* -------------------------------------------------------------------------
 * REST API
 * ---------------------------------------------------------------------- */

/**
 * GET /wp-json/iium-wp-theme/v1/logo/
 */
function iium2021_rest_logo() {
	$logo_id = get_theme_mod( 'custom_logo' );
	$image   = $logo_id ? wp_get_attachment_image_src( $logo_id, 'full' ) : false;

	return rest_ensure_response( array( 'logo' => $image ? esc_url_raw( $image[0] ) : null ) );
}

/**
 * GET /wp-json/iium-wp-theme/v1/sites/
 * Only lists public, active sites (never archived, deleted, spam or private ones).
 */
function iium2021_rest_sites() {
	if ( ! is_multisite() ) {
		return rest_ensure_response( array( 'status' => 'Not a multisite site' ) );
	}

	$output = array();
	$sites  = get_sites(
		array(
			'public'   => 1,
			'archived' => 0,
			'deleted'  => 0,
			'spam'     => 0,
			'mature'   => 0,
			'number'   => 500,
		)
	);

	foreach ( $sites as $site ) {
		$details  = get_blog_details( $site->blog_id );
		$output[] = array(
			'name'         => $details ? $details->blogname : '',
			'url'          => $details ? esc_url_raw( $details->siteurl ) : '',
			'last_updated' => $site->last_updated,
			'public'       => $site->public,
			'description'  => get_blog_option( $site->blog_id, 'blogdescription' ),
		);
	}

	return rest_ensure_response( $output );
}

/**
 * Register public, read-only routes.
 */
function iium2021_register_rest_routes() {
	register_rest_route(
		'iium-wp-theme/v1',
		'/logo/',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'iium2021_rest_logo',
			'permission_callback' => '__return_true',
		)
	);

	register_rest_route(
		'iium-wp-theme/v1',
		'/sites/',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'iium2021_rest_sites',
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'iium2021_register_rest_routes' );
