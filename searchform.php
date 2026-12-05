<?php
/**
 * Search form.
 *
 * @package iium2021
 */

$iium2021_id = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $iium2021_id ); ?>"><?php esc_html_e( 'Search for:', 'iium2021' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $iium2021_id ); ?>" class="search-form__input" placeholder="<?php esc_attr_e( 'Search IIUM…', 'iium2021' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s">
	<button type="submit" class="search-form__button"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><span class="screen-reader-text"><?php esc_html_e( 'Search', 'iium2021' ); ?></span></button>
</form>
