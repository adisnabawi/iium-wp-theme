<?php
/**
 * Seed the IIUM menus and Home page (content mirrored from www.iium.edu.my).
 *
 * Usage (from the WordPress root or anywhere):
 *   php wp-content/themes/iium-wp-theme/tools/seed-content.php
 *
 * Safe to re-run: menus with the same names are emptied and rebuilt, and the
 * "Home" page (slug: home) is updated in place. Command line only.
 *
 * @package iium2021
 */

if ( 'cli' !== PHP_SAPI ) {
	http_response_code( 403 );
	exit( 'CLI only.' );
}

$iium_wp_load = dirname( __DIR__, 4 ) . '/wp-load.php';
if ( ! is_file( $iium_wp_load ) ) {
	fwrite( STDERR, "Cannot find wp-load.php at {$iium_wp_load}\n" );
	exit( 1 );
}
require $iium_wp_load;

if ( ! is_blog_installed() ) {
	fwrite( STDERR, "WordPress is not installed yet. Finish the installer first.\n" );
	exit( 1 );
}

$home = 'https://www.iium.edu.my';

/*
 * Menus. Items: [ title, url, children[], options[] ].
 */
$menus = array(
	'Primary Menu'           => array(
		'location' => 'primary',
		'items'    => array(
			array( 'Home', home_url( '/' ) ),
			array(
				'About',
				'#',
				array(
					array(
						'General',
						'#',
						array(
							array( 'Educational Goals', "$home/educational-goals-2024/" ),
							array( 'Vision and Mission', "$home/vision-and-mission-2024/" ),
							array( 'Client Charter', "$home/client-charter-2024/" ),
						),
					),
					array(
						'Leadership',
						'#',
						array(
							array( 'Constitutional Head', "$home/constitutional-head-2024/" ),
							array( 'President', "$home/president-2024/" ),
							array( 'Rector', "$home/rector-2024/" ),
						),
					),
					array(
						'Management',
						'#',
						array(
							array( 'Board of Governors', "$home/bog-2024/" ),
							array( 'University Management Committee', "$home/umc-2024/" ),
							array( 'Ombudsman', "$home/ombudsman/" ),
							array( 'Legal Adviser', "$home/legal-adviser/" ),
							array( 'Chief Digital Officer', "$home/chief-digital-officer/" ),
							array( 'Principal Directors', "$home/principal-directors/" ),
							array( 'Deans', "$home/deans/" ),
							array( 'Campus Director', "$home/campus-directors/" ),
							array( 'Directors and Heads', "$home/directors-centres/" ),
						),
					),
					array(
						'Others',
						'#',
						array(
							array( 'Official IIUM', 'https://office.iium.edu.my/ocap/official-iium-2/' ),
							array( 'RCE Greater Gombak', 'https://rce2g.iium.edu.my/' ),
							array( 'Institution for Sustainability', 'https://centre.iium.edu.my/sejahtera/' ),
							array( 'IIUM at Unesco', 'https://flagship.iium.edu.my/unesco/' ),
							array( 'BustanAl-Jamiah', "$home/bustanal-jamiah-2024/" ),
						),
					),
				),
				array( 'classes' => 'mega-menu' ),
			),
			array( 'Admission', "$home/admissions/" ),
			array( 'Academic', "$home/academics/" ),
			array( 'Administration', home_url( '/administration/' ) ),
			array( 'Directory', "$home/directory/" ),
			array( 'Research', 'https://research.iium.edu.my/' ),
			array( 'Contact Info', home_url( '/contact/' ) ),
		),
	),
	'Top Bar'                => array(
		'location' => 'utility',
		'external' => true,
		'items'    => array(
			array( 'i-Ma’luum', 'https://imaluum.iium.edu.my/' ),
			array( 'MyIIUM Portal', 'https://my.iium.edu.my/' ),
			array( 'iTa’LeEM', 'https://italeem.iium.edu.my/' ),
			array( 'Library', 'https://division.iium.edu.my/lib' ),
			array( 'Careers', 'https://huris.iium.edu.my/recruitment/' ),
			array( 'Newsroom', 'https://newsroom.iium.edu.my/' ),
		),
	),
	'Students & Parents'     => array(
		'location' => 'footer-student-parent',
		'external' => true,
		'items'    => array(
			array( 'i-Ma’luum', 'https://imaluum.iium.edu.my/' ),
			array( 'Academic Calendars', 'https://division.iium.edu.my/amad/academic-calendar/' ),
			array( 'Student Resources', "$home/students-resources/" ),
			array( 'E-Payment', 'https://ezpay.iium.edu.my/' ),
			array( 'Scholarship & Financial Assistance', 'https://division.iium.edu.my/finance/scholarship/' ),
		),
	),
	'Researchers & Alumni'   => array(
		'location' => 'footer-researchers-lecturers-alumni',
		'external' => true,
		'items'    => array(
			array( 'Research Portal', 'https://research.iium.edu.my/' ),
			array( 'Research Management System', 'https://rmsv2.iium.edu.my/' ),
			array( 'Dar al-Hikmah Library', 'https://division.iium.edu.my/lib' ),
			array( 'List of Expertise', "$home/directory/" ),
			array( 'IIUM Repository', 'http://irep.iium.edu.my/cgi/latest' ),
			array( 'E-Bookstore', 'https://bookshop.iium.edu.my/' ),
			array( 'Alumni Portal', 'https://alumni.iium.edu.my/' ),
			array( 'Staff Email', 'https://mail.google.com/' ),
			array( 'iTa’LeEM', 'https://italeem.iium.edu.my/' ),
		),
	),
	'Business & Governments' => array(
		'location' => 'footer-business-government',
		'external' => true,
		'items'    => array(
			array( 'IIUM Holdings Sdn. Bhd.', 'http://www.iiumholdings.com.my/' ),
			array( 'Vendor Portal', 'https://vendor.iium.edu.my/' ),
			array( 'Jabatan Perkhidmatan Awam', 'https://www.jpa.gov.my/' ),
			array( 'Ministry of Digital', 'https://www.digital.gov.my/en-GB' ),
			array( 'MQA', 'https://www2.mqa.gov.my/portal_swa/' ),
			array( 'MOHE', 'https://www.mohe.gov.my/' ),
			array( 'Rumah Sewa Siswa', 'https://rumahsiswa.mohe.gov.my/' ),
		),
	),
	'Others'                 => array(
		'location' => 'footer-others',
		'external' => true,
		'items'    => array(
			array( 'Job Opportunities', 'https://huris.iium.edu.my/recruitment/' ),
			array( 'Sitemap', "$home/sitemap" ),
			array( 'MyIIUM Portal', 'https://my.iium.edu.my/' ),
			array( 'Give to IIUM', 'https://ezpay.iium.edu.my/services/ongoing-campaign-and-one-off-campaign' ),
			array( 'IIUM In News', 'https://newsroom.iium.edu.my/' ),
			array( 'IIUM Radio', 'http://radio.iium.edu.my/v7/' ),
			array( 'Feedback / Inquiries', 'https://i-first.iium.edu.my/' ),
			array( 'Disclaimers', "$home/disclaimer" ),
		),
	),
	'Social Links'           => array(
		'location' => 'social',
		'items'    => array(
			array( 'Facebook', 'https://www.facebook.com/OfficialIIUM' ),
			array( 'X', 'https://x.com/OfficialIIUM' ),
			array( 'YouTube', 'https://www.youtube.com/@OfficialIIUM' ),
			array( 'Instagram', 'https://www.instagram.com/officialiium/' ),
			array( 'TikTok', 'https://www.tiktok.com/@officialiium' ),
			array( 'Threads', 'https://www.threads.com/@officialiium' ),
		),
	),
);

/**
 * Add items recursively.
 *
 * @param int   $menu_id  Menu term id.
 * @param array $items    Items.
 * @param int   $parent   Parent item id.
 * @param bool  $external Open in new tab.
 */
function iium_seed_items( $menu_id, $items, $parent = 0, $external = false ) {
	foreach ( $items as $item ) {
		$opts = isset( $item[3] ) ? $item[3] : array();
		$id   = wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'     => $item[0],
				'menu-item-url'       => $item[1],
				'menu-item-type'      => 'custom',
				'menu-item-status'    => 'publish',
				'menu-item-parent-id' => $parent,
				'menu-item-classes'   => isset( $opts['classes'] ) ? $opts['classes'] : '',
				'menu-item-target'    => $external ? '_blank' : '',
			)
		);
		if ( is_wp_error( $id ) ) {
			fwrite( STDERR, "  ! {$item[0]}: {$id->get_error_message()}\n" );
			continue;
		}
		if ( ! empty( $item[2] ) ) {
			iium_seed_items( $menu_id, $item[2], $id, $external );
		}
	}
}

$locations = get_theme_mod( 'nav_menu_locations', array() );

foreach ( $menus as $name => $conf ) {
	$menu = wp_get_nav_menu_object( $name );
	if ( $menu ) {
		foreach ( (array) wp_get_nav_menu_items( $menu->term_id, array( 'post_status' => 'any' ) ) as $old ) {
			wp_delete_post( $old->ID, true );
		}
		$menu_id = $menu->term_id;
	} else {
		$menu_id = wp_create_nav_menu( $name );
	}
	iium_seed_items( $menu_id, $conf['items'], 0, ! empty( $conf['external'] ) );
	$locations[ $conf['location'] ] = $menu_id;
	echo "Menu \"{$name}\" → {$conf['location']}\n";
}

/*
 * Home page (blocks).
 */
$quick = array(
	array( 'IIUM Knowledge Portal (iKNOW)', 'https://iknow.iium.edu.my/search', "$home/wp-content/uploads/2025/05/iKnow-3-150x150.png" ),
	array( 'i-First (Feedback)', 'https://i-first.iium.edu.my/portal', "$home/wp-content/uploads/2025/05/iFirst-1-150x150.png" ),
	array( 'Whistleblower', 'https://office.iium.edu.my/ombudsman/iium-whistleblower-protection-policy-iwpp/', "$home/wp-content/uploads/2025/05/Whistleblower-1-150x150.png" ),
	array( 'IIUM Branding', 'https://office.iium.edu.my/ocap/official-iium-2/', "$home/wp-content/uploads/2025/05/IIUMBranding_2025-150x150.png" ),
);
$videos = array( 'm9vHTfqmTDg', 'nFFl9KXtT0o', 'QvdYayVWDAU' );

$quick_cols = '';
foreach ( $quick as $q ) {
	$quick_cols .= '<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"custom","align":"center"} -->
<figure class="wp-block-image aligncenter size-full"><a href="' . esc_url( $q[1] ) . '" target="_blank" rel="noreferrer noopener"><img src="' . esc_url( $q[2] ) . '" alt=""/></a></figure>
<!-- /wp:image -->

<!-- wp:heading {"textAlign":"center","level":3} -->
<h3 class="wp-block-heading has-text-align-center"><a href="' . esc_url( $q[1] ) . '" target="_blank" rel="noreferrer noopener">' . esc_html( $q[0] ) . '</a></h3>
<!-- /wp:heading --></div>
<!-- /wp:column -->

';
}

$video_blocks = '';
foreach ( $videos as $v ) {
	$url           = 'https://www.youtube.com/watch?v=' . $v;
	$video_blocks .= '<!-- wp:embed {"url":"' . $url . '","type":"video","providerNameSlug":"youtube","responsive":true,"className":"wp-embed-aspect-16-9 wp-has-aspect-ratio iium-lite-video"} -->
<figure class="wp-block-embed is-type-video is-provider-youtube wp-block-embed-youtube wp-embed-aspect-16-9 wp-has-aspect-ratio iium-lite-video"><div class="wp-block-embed__wrapper">
' . $url . '
</div></figure>
<!-- /wp:embed -->

';
}

/*
 * Highlights slider (same slides as the iium.edu.my masthead slider). A Gallery
 * block with the class `iium-slider`; js/slider.js turns it into a carousel.
 */
$slides = array(
	array( '2026/12/IMG_20261203_183743_581.jpg', 'Congratulations to the graduates of 2026, 42nd IIUM Convocation Ceremony' ),
	array( '2026/12/IMG_20261203_164952_301.jpg', "Congratulations to Colonel (Hon) Prof. Dato' Dr. Mohamad Fauzan Noordin on his appointment as Chairman of the Permanent Committee on Cybersecurity, Malaysian Crime Prevention Foundation (MCPF) 2026–2029" ),
	array( '2026/12/IMG_20261201_105047_390.jpg', "Congratulations to YBhg. Prof. Dato' Dr. Ahmad Faris Ismail on his reappointment as Deputy Rector (Academic and Internationalisation)" ),
	array( '2026/12/Template_Masthead_1330px-X-738px-1041.jpg', '42nd IIUM Convocation: heartfelt gratitude to our esteemed conferrer, His Excellency A.M. Attia' ),
	array( '2026/12/Template_Masthead_1330px-X-738px-1038.jpg', '42nd IIUM Convocation: heartfelt gratitude to our esteemed conferrer, Prof. Dr. Samsul Draman' ),
	array( '2026/12/Template_Masthead_1330px-X-738px-1037-1.jpg', '42nd IIUM Convocation: heartfelt gratitude to our esteemed conferrer, His Excellency Syed Ahsan Raza Shah' ),
	array( '2026/12/IMG_20261201_105551_732-1.jpg', '42nd IIUM Convocation: heartfelt gratitude to our esteemed conferrer, Her Excellency Dr. Maryam Shabeena Ahmed' ),
	array( '2026/11/Template_Masthead_1330px-X-738px-1034.jpg', '42nd IIUM Convocation: heartfelt gratitude to our esteemed conferrer, Mr. Mohd. Yusmadi Mohd Yusoff' ),
	array( '2026/11/Template_Masthead_1330px-X-738px-1031.jpg', "42nd IIUM Convocation: heartfelt gratitude to our esteemed conferrer, Hon. Dato' Nazmi Othman" ),
	array( '2026/11/Template_Masthead_1330px-X-738px-1029.jpg', '42nd IIUM Convocation: heartfelt gratitude to our esteemed conferrer, YBhg. Tan Sri Abd Rashid Hussain' ),
	array( '2026/11/Template_Masthead_1330px-X-738px-1028.jpg', '42nd IIUM Convocation: with deepest gratitude to His Royal Highness Sultan Nazrin Muizzuddin Shah, Sultan of Perak Darul Ridzuan' ),
	array( '2026/05/Template_Masthead_1330px-X-738px-Copy_result.webp', 'Important notice: temporary deactivation of the micromobility contra lane (blue lane) due to the Gate 2 closure, 15 May 2026 until 30 September 2028' ),
	array( '2026/05/Template_Masthead_1330px-X-738px-19_result.webp', 'Temporary closure: IIUM Cultural Centre, 25 May 2026 until 3 February 2027, for upgrading works' ),
);
$slide_blocks = '';
foreach ( $slides as $slide ) {
	$slide_blocks .= '<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="' . esc_url( "$home/wp-content/uploads/{$slide[0]}" ) . '" alt="' . esc_attr( $slide[1] ) . '"/></figure>
<!-- /wp:image -->

';
}

$content = '<!-- wp:group {"className":"iium-section iium-hero","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group iium-section iium-hero"><!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"30%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:30%"><!-- wp:heading {"level":1,"className":"iium-hero__title"} -->
<h1 class="wp-block-heading iium-hero__title">Study<br>at <em>IIUM</em></h1>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"45%","className":"iium-hero__lead"} -->
<div class="wp-block-column is-vertically-aligned-center iium-hero__lead" style="flex-basis:45%"><!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Leading the way in Excellence</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Join a world-renowned institution that combines academic excellence with Islamic values, preparing leaders for a global future.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"25%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:25%"><!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="https://office.iium.edu.my/psro" target="_blank" rel="noreferrer noopener">Start your Journey</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"iium-section iium-highlights","layout":{"type":"constrained","contentSize":"1320px"}} -->
<div class="wp-block-group iium-section iium-highlights"><!-- wp:gallery {"linkTo":"none","sizeSlug":"full","className":"iium-slider"} -->
<figure class="wp-block-gallery has-nested-images columns-default is-cropped iium-slider">' . $slide_blocks . '</figure>
<!-- /wp:gallery --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"iium-section iium-quicklinks","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group iium-section iium-quicklinks"><!-- wp:columns -->
<div class="wp-block-columns">' . $quick_cols . '</div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"iium-section iium-news","layout":{"type":"constrained","contentSize":"1320px"}} -->
<div class="wp-block-group iium-section iium-news"><!-- wp:heading {"textAlign":"center","className":"iium-section-title"} -->
<h2 class="wp-block-heading has-text-align-center iium-section-title">NEWS</h2>
<!-- /wp:heading -->

<!-- wp:rss {"feedURL":"https://newsroom.iium.edu.my/index.php/feed/","itemsToShow":6,"displayExcerpt":true,"displayDate":true,"blockLayout":"grid","columns":3,"excerptLength":25,"className":"iium-news-cards"} /-->

<!-- wp:buttons {"className":"iium-more","layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons iium-more"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="https://newsroom.iium.edu.my/" target="_blank" rel="noreferrer noopener">More News &amp; Articles</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"iium-section iium-videos","layout":{"type":"constrained","contentSize":"1320px"}} -->
<div class="wp-block-group iium-section iium-videos"><!-- wp:heading {"textAlign":"center","className":"iium-section-title"} -->
<h2 class="wp-block-heading has-text-align-center iium-section-title">VIDEOS</h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"iium-video-grid","layout":{"type":"default"}} -->
<div class="wp-block-group iium-video-grid">' . $video_blocks . '</div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"iium-more","layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons iium-more"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="https://www.youtube.com/@OfficialIIUM/videos" target="_blank" rel="noreferrer noopener">More Videos</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->';

$page    = get_page_by_path( 'home' );
$page_id = wp_insert_post(
	array(
		'ID'           => $page ? $page->ID : 0,
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Home',
		'post_name'    => 'home',
		'post_content' => $content,
	),
	true
);
if ( is_wp_error( $page_id ) ) {
	fwrite( STDERR, 'Home page: ' . $page_id->get_error_message() . "\n" );
	exit( 1 );
}
echo "Home page #{$page_id}\n";

/*
 * Administration page: the divisions directory, listed by the "List of Sites"
 * plugin from division.iium.edu.my. Created once; later edits are kept.
 */
$admin_page = get_page_by_path( 'administration' );
$admin_page = $admin_page ? $admin_page->ID : 0;
if ( ! $admin_page ) {
	$los_id = 1;
	if ( function_exists( 'iium_los_table_name' ) ) {
		global $wpdb;
		$los_table = iium_los_table_name();
		$los_url   = 'https://division.iium.edu.my/wp-json/wp/v2/posts?per_page=100&_embed=wp:featuredmedia';
		$los_found = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$los_table} WHERE url = %s", $los_url ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		if ( ! $los_found ) {
			$wpdb->insert(
				$los_table,
				array(
					'url'  => $los_url,
					'time' => current_time( 'mysql' ),
				),
				array( '%s', '%s' )
			);
			$los_found = $wpdb->insert_id;
		}
		$los_id = (int) $los_found;
	} else {
		fwrite( STDERR, "  ! List of Sites plugin is not active: the Administration page will show the raw shortcode.\n" );
	}

	$admin_page = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => 'Administration',
			'post_name'    => 'administration',
			'post_content' => '<!-- wp:group {"align":"wide"} -->
<div class="wp-block-group alignwide"><div class="wp-block-group__inner-container"><!-- wp:paragraph -->
<p>Divisions that support the University\'s administration. Select a division to visit its website.</p>
<!-- /wp:paragraph -->

<!-- wp:shortcode -->
[iium_list_of_sites id=' . $los_id . ' columns="4" fit="contain" ratio="3:2" description="no" updated="no" search="yes" orderby="name"]
<!-- /wp:shortcode --></div></div>
<!-- /wp:group -->',
		),
		true
	);
	if ( is_wp_error( $admin_page ) ) {
		fwrite( STDERR, '  ! Administration page: ' . $admin_page->get_error_message() . "\n" );
		$admin_page = 0;
	} else {
		echo "Administration page #{$admin_page}\n";
	}
}

// Point the menu item at the page's real permalink (works with plain and pretty permalinks).
$primary = wp_get_nav_menu_object( 'Primary Menu' );
if ( $admin_page && $primary ) {
	foreach ( (array) wp_get_nav_menu_items( $primary->term_id, array( 'post_status' => 'any' ) ) as $nav_item ) {
		if ( 'Administration' === $nav_item->title ) {
			update_post_meta( $nav_item->ID, '_menu_item_url', get_permalink( $admin_page ) );
		}
	}
}

/*
 * Site settings + activate theme.
 */
if ( 'iium-wp-theme' !== get_stylesheet() ) {
	switch_theme( 'iium-wp-theme' );
	echo "Activated theme iium-wp-theme\n";
}
set_theme_mod( 'nav_menu_locations', $locations );
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $page_id );
update_option( 'blogname', 'International Islamic University Malaysia' );
update_option( 'blogdescription', 'Garden of Knowledge and Virtue' );

/*
 * Elementor (if active): match the active kit to the IIUM design tokens so
 * new Elementor content uses the brand colours, theme font and 1320px width.
 */
if ( defined( 'ELEMENTOR_VERSION' ) ) {
	$kit_id = (int) get_option( 'elementor_active_kit' );
	if ( $kit_id ) {
		$kit      = get_post_meta( $kit_id, '_elementor_page_settings', true );
		$kit      = is_array( $kit ) ? $kit : array();
		$color    = static function ( $id, $title, $hex ) {
			return array( '_id' => $id, 'title' => $title, 'color' => $hex );
		};
		$type     = static function ( $id, $title, $weight ) {
			// Empty family = inherit the theme's font stack.
			return array( '_id' => $id, 'title' => $title, 'typography_typography' => 'custom', 'typography_font_family' => '', 'typography_font_weight' => $weight );
		};
		$kit      = array_merge(
			$kit,
			array(
				'system_colors'                 => array(
					$color( 'primary', 'Primary', '#17605F' ),
					$color( 'secondary', 'Secondary', '#0F4746' ),
					$color( 'text', 'Text', '#1F2933' ),
					$color( 'accent', 'Accent', '#D39E1F' ),
				),
				'system_typography'             => array(
					$type( 'primary', 'Primary', '700' ),
					$type( 'secondary', 'Secondary', '600' ),
					$type( 'text', 'Text', '400' ),
					$type( 'accent', 'Accent', '600' ),
				),
				'container_width'               => array( 'unit' => 'px', 'size' => 1320, 'sizes' => array() ),
				'container_padding'             => array( 'unit' => 'px', 'top' => '0', 'right' => '24', 'bottom' => '0', 'left' => '24', 'isLinked' => false ),
				'button_text_color'             => '#FFFFFF',
				'button_background_color'       => '#17605F',
				'button_hover_text_color'       => '#FFFFFF',
				'button_hover_background_color' => '#0F4746',
				'button_border_radius'          => array( 'unit' => 'px', 'top' => '999', 'right' => '999', 'bottom' => '999', 'left' => '999', 'isLinked' => true ),
				'button_padding'                => array( 'unit' => 'px', 'top' => '12', 'right' => '26', 'bottom' => '12', 'left' => '26', 'isLinked' => false ),
			)
		);
		update_post_meta( $kit_id, '_elementor_page_settings', $kit );
		\Elementor\Plugin::$instance->files_manager->clear_cache();
		echo "Elementor kit #{$kit_id} set to IIUM colours, theme font and 1320px container\n";
	}
}

echo "Done. Front page set to Home.\n";
