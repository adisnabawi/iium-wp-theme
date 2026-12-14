<?php
/**
 * Create the Contact page (campus cards + map) and point the "Contact Info" menu
 * links at it. Contact details mirror https://www.iium.edu.my/contact/.
 *
 * Usage:  php wp-content/themes/iium-wp-theme/tools/seed-contact.php
 *
 * Needs the "Evenergy Maps" plugin (activated here if present). Safe to re-run.
 * Command line only.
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
require_once ABSPATH . 'wp-admin/includes/plugin.php';

if ( ! is_blog_installed() ) {
	fwrite( STDERR, "WordPress is not installed yet.\n" );
	exit( 1 );
}

$plugin = 'evenergy-google-maps/gmaps_evenergy.php';
if ( ! file_exists( WP_PLUGIN_DIR . '/' . $plugin ) ) {
	fwrite( STDERR, "Install the Evenergy Maps plugin first.\n" );
	exit( 1 );
}
if ( ! is_plugin_active( $plugin ) ) {
	$res = activate_plugin( $plugin );
	if ( is_wp_error( $res ) ) {
		fwrite( STDERR, 'Cannot activate plugin: ' . $res->get_error_message() . "\n" );
		exit( 1 );
	}
	echo "Activated Evenergy Maps.\n";
}
// Make sure the plugin's functions and table exist in this request.
require_once WP_PLUGIN_DIR . '/' . $plugin;
evenergy_maps_install();

/* ---- Data: [ name, area, phone, fax, lat, lng ] ---- */
$campuses = array(
	array( 'Gombak', 'Main campus · Kuala Lumpur', '+603 6421 6421', '+603 6421 4053', 3.2530813, 101.7356842 ),
	array( 'Kuantan', 'Pahang', '+609 570 4000', '', 3.8461693, 103.3057136 ),
	array( 'CFS Gambang', 'Centre for Foundation Studies · Pahang', '+609 518 3400', '', 3.7243610, 103.0597276 ),
	array( 'SASMEC @ IIUM', 'Sultan Ahmad Shah Medical Centre · Kuantan', '+609 591 2500', '', 3.8357618, 103.3041204 ),
	array( 'ISTAC', 'International Institute of Islamic Thought and Civilisation · Kuala Lumpur', '+603 6421 1200', '', 3.1663729, 101.6743659 ),
	array( 'Pagoh', 'Pagoh Education Hub · Johor', '+606 974 2600', '', 2.1548836, 102.7279725 ),
);
$tel = static function ( $n ) {
	return 'tel:+' . preg_replace( '/\D/', '', $n );
};

/* ---- Map data file (served from uploads, read from disk by the plugin) ---- */
// Optional photos (Wikimedia Commons, CC BY-SA 4.0). Campuses without one show a text-only card.
$photos = array(
	'Gombak'      => array( 'https://upload.wikimedia.org/wikipedia/commons/thumb/d/df/International_Islamic_University_of_Malaysia_building.jpg/960px-International_Islamic_University_of_Malaysia_building.jpg', 'Photo: Geleparaplu, CC BY-SA 4.0' ),
	'CFS Gambang' => array( 'https://upload.wikimedia.org/wikipedia/commons/thumb/b/b6/CFS_IIUM_Administration_Building.jpg/960px-CFS_IIUM_Administration_Building.jpg', 'Photo: EmpAhmadK, CC BY-SA 4.0' ),
);
$items = array();
foreach ( $campuses as $c ) {
	$item = array(
		'lat'      => $c[4],
		'long'     => $c[5],
		'title'    => 'IIUM ' . $c[0],
		'subtitle' => $c[1],
		'phone'    => $c[2],
	);
	if ( isset( $photos[ $c[0] ] ) ) {
		$item['image']  = $photos[ $c[0] ][0];
		$item['credit'] = $photos[ $c[0] ][1];
	}
	$items[] = $item;
}
$upload = wp_upload_dir();
wp_mkdir_p( $upload['basedir'] );
file_put_contents( $upload['basedir'] . '/iium-campuses.json', wp_json_encode( $items, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ) );
$json_url = $upload['baseurl'] . '/iium-campuses.json';

/* ---- Map record ---- */
global $wpdb;
$table  = evenergy_maps_table();
$map_id = (int) $wpdb->get_var( $wpdb->prepare( "SELECT id FROM $table WHERE name = %s", 'IIUM Campuses' ) );
$row    = array( 'name' => 'IIUM Campuses', 'url' => $json_url, 'zoom' => 7, 'height' => 460 );
if ( $map_id ) {
	$wpdb->update( $table, $row, array( 'id' => $map_id ) );
} else {
	$wpdb->insert( $table, $row );
	$map_id = (int) $wpdb->insert_id;
}
delete_transient( 'evenergy_maps_' . md5( $json_url ) );

/* ---- Page markup ---- */
$info = array(
	array( 'fa-location-dot', 'Mailing address', 'International Islamic University Malaysia<br>P.O. Box 10, 50728 Kuala Lumpur', '' ),
	array( 'fa-envelope', 'Email', '<a href="mailto:webmaster@iium.edu.my">webmaster@iium.edu.my</a>', '' ),
	array( 'fa-phone', 'Main line (Gombak)', '<a href="' . $tel( '+603 6421 6421' ) . '">(+603) 6421 6421</a><br><span class="iium-contact__fax">Fax (+603) 6421 4053</span>', '' ),
);

$h  = '<div class="alignwide iium-contact">';
$h .= '<p class="iium-contact__lead">Reach the university through the main line or the campus nearest to you. We are happy to help.</p>';
$h .= '<div class="iium-contact__info">';
foreach ( $info as $i ) {
	$h .= '<div class="iium-contact__card"><span class="iium-contact__icon"><i class="fa-solid ' . $i[0] . '" aria-hidden="true"></i></span><h3>' . $i[1] . '</h3><p>' . $i[2] . '</p></div>';
}
$h .= '</div>';
$h .= '<h2>Our campuses</h2><div class="iium-contact__campuses">';
foreach ( $campuses as $c ) {
	$dir = 'https://www.google.com/maps/search/?api=1&query=' . $c[4] . ',' . $c[5];
	$h  .= '<div class="iium-contact__campus"><h3>' . esc_html( $c[0] ) . '</h3><p class="iium-contact__area">' . esc_html( $c[1] ) . '</p>';
	$h  .= '<p><i class="fa-solid fa-phone" aria-hidden="true"></i> <a href="' . esc_url( $tel( $c[2] ) ) . '">' . esc_html( $c[2] ) . '</a></p>';
	if ( $c[3] ) {
		$h .= '<p><i class="fa-solid fa-fax" aria-hidden="true"></i> ' . esc_html( $c[3] ) . '</p>';
	}
	$h .= '<a class="iium-contact__dir" href="' . esc_url( $dir ) . '" target="_blank" rel="noopener">Get directions <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>';
}
$h .= '</div>';
$h .= '<h2>Find us on the map</h2><div class="iium-contact__map">[evenergy_google_maps id="' . $map_id . '"]</div>';
$h .= '</div>';
$content = "<!-- wp:html -->\n" . $h . "\n<!-- /wp:html -->";

/* ---- Page ---- */
$page = get_page_by_path( 'contact' );
$args = array(
	'post_title'   => 'Contact',
	'post_name'    => 'contact',
	'post_status'  => 'publish',
	'post_type'    => 'page',
	'post_content' => wp_slash( $content ),
);
if ( $page ) {
	$args['ID'] = $page->ID;
	$page_id    = wp_update_post( $args );
} else {
	$page_id = wp_insert_post( $args );
}
echo "Contact page #{$page_id}: " . get_permalink( $page_id ) . "\n";

/* ---- Menus: any item still pointing at iium.edu.my/contact → the local page ---- */
$new = 0;
foreach ( wp_get_nav_menus() as $menu ) {
	foreach ( (array) wp_get_nav_menu_items( $menu ) as $item ) {
		if ( preg_match( '#^https?://(www\.)?iium\.edu\.my/contact(-us)?/?$#i', $item->url ) ) {
			update_post_meta( $item->ID, '_menu_item_url', get_permalink( $page_id ) );
			echo "Menu '{$menu->name}': {$item->title} → local Contact page\n";
			$new++;
		}
	}
}
echo $new ? '' : "No menu items needed updating.\n";
