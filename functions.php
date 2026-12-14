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
				'utility'                            => __( 'Top Bar Menu', 'iium2021' ),
				'footer'                             => __( 'Footer Menu', 'iium2021' ),
				'social'                             => __( 'Social Links Menu', 'iium2021' ),
				'footer-student-parent'              => __( 'Students & Parents', 'iium2021' ),
				'footer-researchers-lecturers-alumni' => __( 'Researchers & Alumni', 'iium2021' ),
				'footer-business-government'         => __( 'Business & Governments', 'iium2021' ),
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
		'iium2021-bootstrap',
		'https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css',
		array(),
		null // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- version is in the URL, keeps SRI valid.
	);
	wp_style_add_data( 'iium2021-bootstrap', 'integrity', 'sha384-JcKb8q3iqJ61gNV9KGb8thSsNjpSL0n8PARn9HuZOnIxN0hoP+VmmDGMN5t9UJ0Z' );

	// Handles are prefixed so plugins that register their own 'font-awesome' or
	// 'bootstrap' (e.g. Elementor) cannot swap the file under our SRI hash.
	// Font Awesome 6 (brand icons for X, TikTok, Threads) + v4 shims so old `fa fa-*` markup keeps working.
	wp_enqueue_style(
		'iium2021-font-awesome',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css',
		array(),
		null // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	);
	wp_style_add_data( 'iium2021-font-awesome', 'integrity', 'sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==' );
	wp_enqueue_style(
		'iium2021-font-awesome-v4-shims',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/v4-shims.min.css',
		array( 'iium2021-font-awesome' ),
		null // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	);
	wp_style_add_data( 'iium2021-font-awesome-v4-shims', 'integrity', 'sha512-U+fiq69HDM4etLVUiZeQxmJE5AZoft4ti4TIM95MqXV0IjBXgT2oHw5cNeIFqz3OE/axTKQIR8e7zlm3xbOVmg==' );

	wp_enqueue_style( 'iium2021', get_stylesheet_uri(), array( 'iium2021-bootstrap' ), $version );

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
 * Slider: a Gallery block with the CSS class `iium-slider` becomes a carousel.
 * The script loads only on pages that use one.
 */
function iium2021_enqueue_slider() {
	$post = get_queried_object();
	if ( ! is_singular() || ! ( $post instanceof WP_Post ) || false === strpos( $post->post_content, 'iium-slider' ) ) {
		return;
	}
	wp_enqueue_script(
		'iium2021-slider',
		get_template_directory_uri() . '/js/slider.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_localize_script(
		'iium2021-slider',
		'iium2021Slider',
		array(
			'label'    => __( 'Highlights', 'iium2021' ),
			'carousel' => __( 'carousel', 'iium2021' ),
			'slide'    => __( 'slide', 'iium2021' ),
			/* translators: 1: slide number, 2: number of slides. */
			'of'       => __( '%1$s of %2$s', 'iium2021' ),
			'prev'     => __( 'Previous slide', 'iium2021' ),
			'next'     => __( 'Next slide', 'iium2021' ),
			'pause'    => __( 'Pause slideshow', 'iium2021' ),
			'play'     => __( 'Play slideshow', 'iium2021' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'iium2021_enqueue_slider' );

/**
 * Print SRI + crossorigin attributes for CDN styles that declare an integrity hash.
 *
 * @param string $html   Link tag.
 * @param string $handle Style handle.
 * @return string
 */
function iium2021_style_integrity( $html, $handle ) {
	$integrity = wp_styles()->get_data( $handle, 'integrity' );
	$src       = isset( wp_styles()->registered[ $handle ] ) ? (string) wp_styles()->registered[ $handle ]->src : '';
	// Only pin files served from the CDNs the hashes were made for.
	if ( $integrity && preg_match( '#^https://(stackpath\.bootstrapcdn\.com|cdnjs\.cloudflare\.com)/#', $src ) ) {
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

/* -------------------------------------------------------------------------
 * Branding (Appearance → Customize → IIUM Branding)
 * ---------------------------------------------------------------------- */

/**
 * Default branding values. Images default to the official assets on www.iium.edu.my;
 * upload local copies in the Customizer to stop hotlinking.
 *
 * @return array
 */
function iium2021_branding_defaults() {
	return array(
		'header_logo'       => 'https://www.iium.edu.my/wp-content/uploads/2024/02/FULL_IIUM_Official_Logo_Regis_1_Horizontal_CMYK.png',
		'header_tagline'    => '', // the default header logo already includes the Tawhidic tagline
		'footer_logo'       => 'https://www.iium.edu.my/wp-content/uploads/2022/06/FULL_IIUM_Official_Logo_Regis_1_Horizontal_WHITE.png',
		'header_logo_dark'  => 'https://www.iium.edu.my/wp-content/uploads/2022/06/FULL_IIUM_Official_Logo_Regis_1_Horizontal_WHITE.png',
		'footer_background' => 'https://www.iium.edu.my/wp-content/uploads/2022/06/international_islamic_university_malaysia_midnight_blue_20260810_122746.png',
		'footer_badge'      => 'https://www.iium.edu.my/wp-content/uploads/elementor/thumbs/MADANI_PUTIH-r6453igz1stc0b9fc8uxllp26fz3mwmqw0v6hem8hg.png',
		'footer_address'    => "International Islamic University Malaysia\nP.O. Box 10,\n50728 Kuala Lumpur",
		'footer_phone'      => '(+603) 6421 6421',
		'footer_fax'        => '(+603) 6421 4053',
		'footer_email'      => 'webmaster@iium.edu.my',
	);
}

/**
 * Read a branding value (Customizer value, else default).
 *
 * @param string $key Setting key.
 * @return string
 */
function iium2021_brand( $key ) {
	$defaults = iium2021_branding_defaults();
	return (string) get_theme_mod( 'iium2021_' . $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

/**
 * Register Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function iium2021_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'iium2021_branding',
		array(
			'title'    => __( 'IIUM Branding', 'iium2021' ),
			'priority' => 30,
		)
	);

	$images = array(
		'header_logo'       => __( 'Header logo (used when no Site Identity logo is set)', 'iium2021' ),
		'header_tagline'    => __( 'Extra header image, right side (optional)', 'iium2021' ),
		'header_logo_dark'  => __( 'Header logo for dark mode (light/white artwork)', 'iium2021' ),
		'footer_logo'       => __( 'Footer logo (white)', 'iium2021' ),
		'footer_background' => __( 'Footer background', 'iium2021' ),
		'footer_badge'      => __( 'Footer badge (e.g. Malaysia MADANI)', 'iium2021' ),
	);
	foreach ( $images as $key => $label ) {
		$wp_customize->add_setting(
			'iium2021_' . $key,
			array(
				'default'           => iium2021_branding_defaults()[ $key ],
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Image_Control(
				$wp_customize,
				'iium2021_' . $key,
				array(
					'label'   => $label,
					'section' => 'iium2021_branding',
				)
			)
		);
	}

	// Appearance: opt-in dark colour scheme.
	$wp_customize->add_section(
		'iium2021_appearance',
		array(
			'title'       => __( 'Colour Scheme', 'iium2021' ),
			'description' => __( 'Light is the default. Dark and Automatic (follows the visitor\'s device) are opt-in.', 'iium2021' ),
			'priority'    => 31,
		)
	);
	$wp_customize->add_setting(
		'iium2021_color_scheme',
		array(
			'default'           => 'light',
			'sanitize_callback' => 'iium2021_sanitize_scheme',
		)
	);
	$wp_customize->add_control(
		'iium2021_color_scheme',
		array(
			'label'   => __( 'Site colour scheme', 'iium2021' ),
			'type'    => 'radio',
			'section' => 'iium2021_appearance',
			'choices' => array(
				'light' => __( 'Light', 'iium2021' ),
				'dark'  => __( 'Dark', 'iium2021' ),
				'auto'  => __( 'Automatic (match visitor device)', 'iium2021' ),
			),
		)
	);
	$wp_customize->add_setting(
		'iium2021_scheme_toggle',
		array(
			'default'           => false,
			'sanitize_callback' => 'rest_sanitize_boolean',
		)
	);
	$wp_customize->add_control(
		'iium2021_scheme_toggle',
		array(
			'label'   => __( 'Show a light/dark switch for visitors', 'iium2021' ),
			'type'    => 'checkbox',
			'section' => 'iium2021_appearance',
		)
	);

	$texts = array(
		'footer_address' => array( __( 'Footer address', 'iium2021' ), 'textarea', 'sanitize_textarea_field' ),
		'footer_phone'   => array( __( 'Phone', 'iium2021' ), 'text', 'sanitize_text_field' ),
		'footer_fax'     => array( __( 'Fax', 'iium2021' ), 'text', 'sanitize_text_field' ),
		'footer_email'   => array( __( 'Email', 'iium2021' ), 'email', 'sanitize_email' ),
	);
	foreach ( $texts as $key => $conf ) {
		$wp_customize->add_setting(
			'iium2021_' . $key,
			array(
				'default'           => iium2021_branding_defaults()[ $key ],
				'sanitize_callback' => $conf[2],
			)
		);
		$wp_customize->add_control(
			'iium2021_' . $key,
			array(
				'label'   => $conf[0],
				'type'    => $conf[1],
				'section' => 'iium2021_branding',
			)
		);
	}
}
add_action( 'customize_register', 'iium2021_customize_register' );


/* -------------------------------------------------------------------------
 * Dark mode (opt-in): Customizer "Colour Scheme", optional visitor switch.
 * The scheme is the data-scheme attribute on <html>, set before first paint.
 * ---------------------------------------------------------------------- */

/**
 * Sanitize the colour scheme choice.
 *
 * @param string $value Value.
 * @return string
 */
function iium2021_sanitize_scheme( $value ) {
	return in_array( $value, array( 'light', 'dark', 'auto' ), true ) ? $value : 'light';
}

/**
 * Configured scheme: light, dark or auto.
 *
 * @return string
 */
function iium2021_scheme_mode() {
	return iium2021_sanitize_scheme( get_theme_mod( 'iium2021_color_scheme', 'light' ) );
}

/**
 * Whether visitors get the light/dark switch.
 *
 * @return bool
 */
function iium2021_scheme_toggle_enabled() {
	return (bool) get_theme_mod( 'iium2021_scheme_toggle', false );
}

/**
 * Is any dark mode feature switched on?
 *
 * @return bool
 */
function iium2021_scheme_active() {
	return 'light' !== iium2021_scheme_mode() || iium2021_scheme_toggle_enabled();
}

/**
 * Set data-scheme before first paint (no flash). A visitor's saved choice wins when the switch is on.
 */
function iium2021_scheme_script() {
	if ( ! iium2021_scheme_active() ) {
		return;
	}
	wp_print_inline_script_tag(
		sprintf(
			"(function(d){var m=%s,t=%s,s=null;try{if(t){s=localStorage.getItem('iium-scheme');}}catch(e){}if(s!=='light'&&s!=='dark'){s=null;}var v=s||m;if(v==='auto'){v=window.matchMedia&&matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light';}d.documentElement.setAttribute('data-scheme',v);})(document);",
			wp_json_encode( iium2021_scheme_mode() ),
			iium2021_scheme_toggle_enabled() ? 'true' : 'false'
		)
	);
}
add_action( 'wp_head', 'iium2021_scheme_script', 0 );

/**
 * Enqueue the switch script when the visitor switch is on.
 */
function iium2021_scheme_assets() {
	if ( iium2021_scheme_toggle_enabled() ) {
		wp_enqueue_script( 'iium2021-scheme', get_template_directory_uri() . '/js/scheme.js', array(), wp_get_theme()->get( 'Version' ), true );
	}
}
add_action( 'wp_enqueue_scripts', 'iium2021_scheme_assets' );

/**
 * Light/dark switch button.
 *
 * @param string $class Extra class (scheme-toggle--bar | scheme-toggle--panel).
 */
function iium2021_scheme_toggle( $class = '' ) {
	if ( ! iium2021_scheme_toggle_enabled() ) {
		return;
	}
	printf(
		'<button type="button" class="scheme-toggle %1$s" aria-pressed="false" aria-label="%2$s" title="%2$s"><i class="fa-solid fa-moon scheme-toggle__moon" aria-hidden="true"></i><i class="fa-solid fa-sun scheme-toggle__sun" aria-hidden="true"></i><span class="scheme-toggle__text scheme-toggle__text--dark">%3$s</span><span class="scheme-toggle__text scheme-toggle__text--light">%4$s</span></button>',
		esc_attr( $class ),
		esc_attr__( 'Dark mode', 'iium2021' ),
		esc_html__( 'Dark mode', 'iium2021' ),
		esc_html__( 'Light mode', 'iium2021' )
	);
}

/**
 * Dark-mode header logo (second image, shown only in the dark scheme).
 *
 * @return string Image URL or empty.
 */
function iium2021_dark_logo() {
	return iium2021_scheme_active() ? iium2021_brand( 'header_logo_dark' ) : '';
}

/**
 * Add the dark scheme body class hook for Customizer preview / styling.
 *
 * @param string[] $classes Classes.
 * @return string[]
 */
function iium2021_scheme_body_class( $classes ) {
	if ( iium2021_scheme_active() ) {
		$classes[] = 'has-color-scheme';
	}
	return $classes;
}
add_filter( 'body_class', 'iium2021_scheme_body_class' );

/**
 * Header logo: Site Identity logo if set, else the branding default.
 */
function iium2021_header_logo() {
	$dark = iium2021_dark_logo();
	if ( $dark ) {
		printf(
			'<a href="%1$s" class="custom-logo-link custom-logo-link--dark" rel="home"><img src="%2$s" class="custom-logo" alt="%3$s"></a>',
			esc_url( home_url( '/' ) ),
			esc_url( $dark ),
			esc_attr( get_bloginfo( 'name' ) )
		);
	}
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	$src = iium2021_brand( 'header_logo' );
	if ( $src ) {
		printf(
			'<a href="%1$s" class="custom-logo-link" rel="home"><img src="%2$s" class="custom-logo" alt="%3$s"></a>',
			esc_url( home_url( '/' ) ),
			esc_url( $src ),
			esc_attr( get_bloginfo( 'name' ) )
		);
	}
}

/* -------------------------------------------------------------------------
 * Social links (menu location "Social Links Menu")
 * ---------------------------------------------------------------------- */

/**
 * Font Awesome 6 brand icon class for a URL.
 *
 * @param string $url Link URL.
 * @return string
 */
function iium2021_social_icon_class( $url ) {
	$host = (string) wp_parse_url( $url, PHP_URL_HOST );
	$map  = array(
		'facebook.com'  => 'fa-facebook-f',
		'x.com'         => 'fa-x-twitter',
		'twitter.com'   => 'fa-x-twitter',
		'youtube.com'   => 'fa-youtube',
		'instagram.com' => 'fa-instagram',
		'tiktok.com'    => 'fa-tiktok',
		'threads.com'   => 'fa-threads',
		'threads.net'   => 'fa-threads',
		'linkedin.com'  => 'fa-linkedin-in',
		'telegram.me'   => 'fa-telegram',
		't.me'          => 'fa-telegram',
		'wa.me'         => 'fa-whatsapp',
	);
	foreach ( $map as $domain => $class ) {
		if ( $host === $domain || substr( $host, -strlen( '.' . $domain ) ) === '.' . $domain ) {
			return 'fa-brands ' . $class;
		}
	}
	return 'fa-solid fa-link';
}

/**
 * Output the social links as round icon buttons.
 *
 * @param string $class Wrapper class.
 */
function iium2021_social_links( $class = 'social-links' ) {
	$locations = get_nav_menu_locations();
	if ( empty( $locations['social'] ) ) {
		return;
	}
	$items = wp_get_nav_menu_items( $locations['social'] );
	if ( empty( $items ) ) {
		return;
	}
	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( $items as $item ) {
		printf(
			'<li><a href="%1$s" target="_blank" rel="noopener noreferrer"><i class="%2$s" aria-hidden="true"></i><span class="screen-reader-text">%3$s</span></a></li>',
			esc_url( $item->url ),
			esc_attr( iium2021_social_icon_class( $item->url ) ),
			esc_html( $item->title )
		);
	}
	echo '</ul>';
}

/* -------------------------------------------------------------------------
 * Footer link columns
 * ---------------------------------------------------------------------- */

/**
 * Output one footer column. The heading is the assigned menu's name.
 *
 * @param string $location Menu location.
 */
function iium2021_footer_column( $location ) {
	if ( ! has_nav_menu( $location ) ) {
		return;
	}
	$heading = wp_get_nav_menu_name( $location );
	$id      = 'footer-menu-' . sanitize_html_class( $location );
	?>
	<nav class="footer-column" aria-labelledby="<?php echo esc_attr( $id ); ?>">
		<h2 class="footer-column__title" id="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $heading ); ?></h2>
		<?php
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'menu_class'     => 'footer-column__menu',
				'depth'          => 1,
				'fallback_cb'    => false,
			)
		);
		?>
	</nav>
	<?php
}

/**
 * External footer/menu links open safely in a new tab.
 *
 * @param array   $atts Link attributes.
 * @param WP_Post $item Menu item.
 * @return array
 */
function iium2021_external_link_atts( $atts, $item ) {
	if ( ! empty( $atts['href'] ) ) {
		$host = wp_parse_url( $atts['href'], PHP_URL_HOST );
		if ( $host && wp_parse_url( home_url(), PHP_URL_HOST ) !== $host && '_blank' === ( $atts['target'] ?? '' ) ) {
			$atts['rel'] = 'noopener noreferrer';
		}
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'iium2021_external_link_atts', 10, 2 );

/* -------------------------------------------------------------------------
 * Content templates: width, breadcrumbs, page header
 * ---------------------------------------------------------------------- */

/**
 * Max content width (embeds, Elementor "Full Width", wide images).
 */
function iium2021_content_width() {
	$GLOBALS['content_width'] = 1320; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
}
add_action( 'after_setup_theme', 'iium2021_content_width', 0 );

/**
 * Breadcrumb trail: Home › ancestors › current.
 */
function iium2021_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}

	$crumbs = array( array( __( 'Home', 'iium2021' ), home_url( '/' ) ) );

	if ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $ancestor ) {
			$crumbs[] = array( get_the_title( $ancestor ), get_permalink( $ancestor ) );
		}
		$crumbs[] = array( get_the_title(), '' );
	} elseif ( is_singular( 'post' ) ) {
		$posts_page = (int) get_option( 'page_for_posts' );
		if ( $posts_page ) {
			$crumbs[] = array( get_the_title( $posts_page ), get_permalink( $posts_page ) );
		}
		$categories = get_the_category();
		if ( $categories ) {
			$crumbs[] = array( $categories[0]->name, get_category_link( $categories[0] ) );
		}
		$crumbs[] = array( get_the_title(), '' );
	} elseif ( is_singular() ) {
		$crumbs[] = array( get_the_title(), '' );
	} elseif ( is_search() ) {
		/* translators: %s: search query. */
		$crumbs[] = array( sprintf( __( 'Search: %s', 'iium2021' ), get_search_query() ), '' );
	} elseif ( is_404() ) {
		$crumbs[] = array( __( 'Page not found', 'iium2021' ), '' );
	} elseif ( is_home() ) {
		$crumbs[] = array( single_post_title( '', false ) ? single_post_title( '', false ) : __( 'News', 'iium2021' ), '' );
	} elseif ( is_archive() ) {
		$crumbs[] = array( wp_strip_all_tags( get_the_archive_title() ), '' );
	}

	echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'iium2021' ) . '"><ol>';
	foreach ( $crumbs as $crumb ) {
		if ( $crumb[1] ) {
			printf( '<li><a href="%1$s">%2$s</a></li>', esc_url( $crumb[1] ), esc_html( wp_strip_all_tags( $crumb[0] ) ) );
		} else {
			printf( '<li><span aria-current="page">%s</span></li>', esc_html( wp_strip_all_tags( $crumb[0] ) ) );
		}
	}
	echo '</ol></nav>';
}

/**
 * Shorter, cleaner archive titles ("Category: News" → "News").
 *
 * @param string $title Title.
 * @return string
 */
function iium2021_archive_title( $title ) {
	if ( is_category() || is_tag() || is_tax() ) {
		return single_term_title( '', false );
	}
	if ( is_post_type_archive() ) {
		return post_type_archive_title( '', false );
	}
	return $title;
}
add_filter( 'get_the_archive_title', 'iium2021_archive_title' );

/* -------------------------------------------------------------------------
 * Elementor compatibility
 * ---------------------------------------------------------------------- */

/**
 * Is this post built with Elementor?
 *
 * @param int|null $post_id Post id (default current).
 * @return bool
 */
function iium2021_is_elementor( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	return $post_id && did_action( 'elementor/loaded' ) && 'builder' === get_post_meta( $post_id, '_elementor_edit_mode', true );
}

/**
 * Should the page header (title band) be shown for this post?
 * Hidden for the Full Width template and when Elementor's "Hide Title" is on.
 *
 * @param int|null $post_id Post id.
 * @return bool
 */
function iium2021_show_page_header( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( 'templates/full-width.php' === get_page_template_slug( $post_id ) ) {
		return false;
	}
	if ( did_action( 'elementor/loaded' ) ) {
		$settings = get_post_meta( $post_id, '_elementor_page_settings', true );
		if ( is_array( $settings ) && isset( $settings['hide_title'] ) && 'yes' === $settings['hide_title'] ) {
			return false;
		}
	}
	return (bool) apply_filters( 'iium2021_show_page_header', true, $post_id );
}

/**
 * Render an Elementor Pro Theme Builder location if one is assigned.
 *
 * @param string $location header|footer|single|archive.
 * @return bool True when Elementor rendered it (theme markup should be skipped).
 */
function iium2021_elementor_location( $location ) {
	return function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( $location );
}

/**
 * Elementor Pro: allow Theme Builder templates for all core locations.
 *
 * @param \ElementorPro\Modules\ThemeBuilder\Classes\Locations_Manager $manager Locations manager.
 */
function iium2021_register_elementor_locations( $manager ) {
	$manager->register_all_core_location();
}
add_action( 'elementor/theme/register_locations', 'iium2021_register_elementor_locations' );

/**
 * Body classes for layout hooks.
 *
 * @param string[] $classes Classes.
 * @return string[]
 */
function iium2021_body_classes( $classes ) {
	if ( is_singular() && iium2021_is_elementor() ) {
		$classes[] = 'iium-elementor-page';
	}
	if ( is_singular() && ! iium2021_show_page_header() ) {
		$classes[] = 'iium-no-page-header';
	}
	return $classes;
}
add_filter( 'body_class', 'iium2021_body_classes' );

/* -------------------------------------------------------------------------
 * News cards: an RSS block with the CSS class `iium-news-cards` renders as a
 * card grid with each article's picture (the feed's first image), date,
 * title and excerpt. The first item is a large featured card.
 * ---------------------------------------------------------------------- */

/**
 * Best picture for a feed item: a media enclosure/thumbnail, else the first
 * <img> in the content, choosing a ~768px candidate from its srcset.
 *
 * @param SimplePie_Item|\SimplePie\Item $item Feed item.
 * @return string Image URL or ''.
 */
function iium2021_feed_item_image( $item ) {
	$enclosure = $item->get_enclosure();
	if ( $enclosure ) {
		$thumb = $enclosure->get_thumbnail();
		if ( $thumb ) {
			return $thumb;
		}
		if ( 0 === strpos( (string) $enclosure->get_type(), 'image/' ) && $enclosure->get_link() ) {
			return $enclosure->get_link();
		}
	}

	$html = (string) $item->get_content();
	if ( ! preg_match( '/<img\s[^>]*>/i', $html, $img ) ) {
		return '';
	}
	$best = '';
	if ( preg_match( '/\ssrc=["\']([^"\']+)["\']/i', $img[0], $src ) ) {
		$best = $src[1];
	}
	if ( preg_match( '/\ssrcset=["\']([^"\']+)["\']/i', $img[0], $srcset ) ) {
		$best_diff = PHP_INT_MAX;
		foreach ( explode( ',', $srcset[1] ) as $candidate ) {
			$parts = preg_split( '/\s+/', trim( $candidate ) );
			if ( count( $parts ) < 2 || ! preg_match( '/^(\d+)w$/', $parts[1], $w ) ) {
				continue;
			}
			if ( ! preg_match( '/\.(jpe?g|png|webp|avif|gif)(\?|$)/i', $parts[0] ) ) {
				continue; // skip originals like .bmp that browsers may not show
			}
			$diff = abs( (int) $w[1] - 768 );
			if ( $diff < $best_diff ) {
				$best_diff = $diff;
				$best      = $parts[0];
			}
		}
	}
	$best = html_entity_decode( $best, ENT_QUOTES );
	return preg_match( '#^https?://#i', $best ) ? $best : '';
}

/**
 * Feed items for the news cards, cached for an hour.
 *
 * @param string $url   Feed URL.
 * @param int    $count Number of items.
 * @return array|null List of items, or null if the feed can't be read.
 */
function iium2021_news_items( $url, $count ) {
	$key   = 'iium2021_news_' . md5( $url . '|' . $count );
	$items = get_transient( $key );
	if ( is_array( $items ) ) {
		return $items;
	}

	include_once ABSPATH . WPINC . '/feed.php';
	$feed = fetch_feed( $url ); // SimplePie through wp_safe_remote_request().
	if ( is_wp_error( $feed ) ) {
		return null;
	}

	$items = array();
	foreach ( $feed->get_items( 0, $count ) as $item ) {
		$items[] = array(
			'title'   => html_entity_decode( wp_strip_all_tags( (string) $item->get_title() ), ENT_QUOTES, 'UTF-8' ),
			'link'    => (string) $item->get_permalink(),
			'date'    => (int) $item->get_date( 'U' ),
			'excerpt' => wp_trim_words( html_entity_decode( wp_strip_all_tags( (string) $item->get_description() ), ENT_QUOTES, 'UTF-8' ), 24, '…' ),
			'image'   => iium2021_feed_item_image( $item ),
		);
	}
	set_transient( $key, $items, HOUR_IN_SECONDS );
	return $items;
}

/**
 * Render an RSS block that has the class `iium-news-cards` as news cards.
 *
 * @param string $content Block HTML.
 * @param array  $block   Parsed block.
 * @return string
 */
function iium2021_render_news_cards( $content, $block ) {
	$class = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
	if ( ! in_array( 'iium-news-cards', preg_split( '/\s+/', $class ), true ) || empty( $block['attrs']['feedURL'] ) ) {
		return $content;
	}

	$count = isset( $block['attrs']['itemsToShow'] ) ? (int) $block['attrs']['itemsToShow'] : 6;
	$items = iium2021_news_items( $block['attrs']['feedURL'], max( 1, min( 12, $count ) ) );
	if ( empty( $items ) ) {
		return $content; // fall back to the core RSS output (or its error message)
	}

	$out = '<div class="' . esc_attr( trim( 'iium-news-cards ' . str_replace( 'iium-news-cards', '', $class ) ) ) . '"><ul class="iium-news-cards__grid">';
	foreach ( $items as $i => $item ) {
		$out .= '<li class="news-card' . ( 0 === $i ? ' news-card--featured' : '' ) . '">';
		$out .= '<a class="news-card__link" href="' . esc_url( $item['link'] ) . '" target="_blank" rel="noopener">';
		$out .= '<div class="news-card__media">';
		if ( $item['image'] ) {
			$out .= '<img src="' . esc_url( $item['image'] ) . '" alt="" loading="lazy" decoding="async">';
		} else {
			$out .= '<span class="news-card__placeholder" aria-hidden="true"></span>';
		}
		$out .= '</div><div class="news-card__body">';
		if ( $item['date'] ) {
			$out .= '<time class="news-card__date" datetime="' . esc_attr( gmdate( 'c', $item['date'] ) ) . '">' . esc_html( wp_date( get_option( 'date_format' ), $item['date'] ) ) . '</time>';
		}
		$out .= '<h3 class="news-card__title">' . esc_html( $item['title'] ) . '</h3>';
		if ( $item['excerpt'] ) {
			$out .= '<p class="news-card__excerpt">' . esc_html( $item['excerpt'] ) . '</p>';
		}
		$out .= '<span class="news-card__more">' . esc_html__( 'Read more', 'iium2021' ) . '<span class="screen-reader-text"> ' . esc_html__( '(opens in a new tab)', 'iium2021' ) . '</span></span>';
		$out .= '</div></a></li>';
	}
	return $out . '</ul></div>';
}
add_filter( 'render_block_core/rss', 'iium2021_render_news_cards', 10, 2 );

/* -------------------------------------------------------------------------
 * Lite YouTube: a YouTube Embed block with the class `iium-lite-video` shows
 * the thumbnail, title and a play button, and loads the privacy-enhanced
 * player (youtube-nocookie.com) only when clicked. Faster pages, no YouTube
 * cookies until the visitor plays. Without JavaScript it links to YouTube.
 * ---------------------------------------------------------------------- */

/**
 * YouTube video ID from a URL.
 *
 * @param string $url Video URL.
 * @return string ID or ''.
 */
function iium2021_youtube_id( $url ) {
	if ( preg_match( '#(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})#', (string) $url, $m ) ) {
		return $m[1];
	}
	return '';
}

/**
 * Render a YouTube Embed block that has the class `iium-lite-video`.
 *
 * @param string $content Block HTML.
 * @param array  $block   Parsed block.
 * @return string
 */
function iium2021_render_lite_video( $content, $block ) {
	$attrs   = $block['attrs'];
	$classes = preg_split( '/\s+/', isset( $attrs['className'] ) ? (string) $attrs['className'] : '' );
	if ( ! in_array( 'iium-lite-video', $classes, true ) ) {
		return $content;
	}
	$id = iium2021_youtube_id( isset( $attrs['url'] ) ? $attrs['url'] : '' );
	if ( ! $id ) {
		return $content;
	}

	// The title comes from the oEmbed iframe WordPress rendered, else the caption.
	$title = '';
	if ( preg_match( '/<iframe[^>]*\stitle="([^"]*)"/i', $content, $m ) ) {
		$title = html_entity_decode( $m[1], ENT_QUOTES, 'UTF-8' );
	}
	if ( preg_match( '#<figcaption[^>]*>(.*?)</figcaption>#is', $content, $cap ) ) {
		$caption = trim( wp_strip_all_tags( $cap[1] ) );
		$title   = $caption ? $caption : $title;
	}
	if ( ! $title ) {
		$title = __( 'Video', 'iium2021' );
	}

	$wanted = array_diff( $classes, array( '', 'wp-embed-aspect-16-9', 'wp-has-aspect-ratio', 'wp-embed-aspect-4-3' ) );
	$watch  = 'https://www.youtube.com/watch?v=' . $id;

	wp_enqueue_script( 'iium2021-lite-video' );

	return sprintf(
		'<figure class="%1$s" data-video-id="%2$s"><a class="iium-video__poster" href="%3$s" target="_blank" rel="noopener"><img src="https://i.ytimg.com/vi/%2$s/maxresdefault.jpg" data-fallback="https://i.ytimg.com/vi/%2$s/hqdefault.jpg" alt="" loading="lazy" decoding="async"><span class="iium-video__play" aria-hidden="true"></span><span class="iium-video__title">%4$s</span><span class="screen-reader-text">%5$s</span></a></figure>',
		esc_attr( 'wp-block-embed iium-video ' . implode( ' ', $wanted ) ),
		esc_attr( $id ),
		esc_url( $watch ),
		esc_html( $title ),
		/* translators: Hidden text after a video title. */
		esc_html__( '(play video)', 'iium2021' )
	);
}
add_filter( 'render_block_core/embed', 'iium2021_render_lite_video', 10, 2 );

/**
 * Register the lite video script; it is enqueued only by blocks that use it.
 */
function iium2021_register_lite_video() {
	wp_register_script(
		'iium2021-lite-video',
		get_template_directory_uri() . '/js/lite-video.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'iium2021_register_lite_video' );
