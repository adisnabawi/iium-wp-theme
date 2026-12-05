<?php
/**
 * The posts / home page template.
 *
 * @package iium2021
 */

get_header();
?>

<div id="primary" class="content-area">
	<main id="main" class="site-main container">
		<h1><?php esc_html_e( 'Hello. This is HOME page.', 'iium2021' ); ?></h1>
	</main>
	<div class="div_search">
		<form action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get" class="form-inline iium_search" role="search">
			<label for="iium-home-search" class="screen-reader-text"><?php esc_html_e( 'Search', 'iium2021' ); ?></label>
			<input type="search" id="iium-home-search" name="s" class="form-control search" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'What do you want to study', 'iium2021' ); ?>">
			<input type="submit" class="btn btn-primary btn-search" value="<?php esc_attr_e( 'Search', 'iium2021' ); ?>">
		</form>
	</div>
</div><!-- .content-area -->

<?php
get_footer();
