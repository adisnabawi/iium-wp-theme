<?php
/**
 * 404 page.
 *
 * @package iium2021
 */

get_header();
?>
<main id="main" class="site-main site-main--404">
	<?php get_template_part( 'template-parts/page-header', null, array( 'title' => esc_html__( 'Page not found', 'iium2021' ) ) ); ?>
	<div class="listing">
		<div class="empty-state">
			<p class="empty-state__code">404</p>
			<h2><?php esc_html_e( 'Sorry, we couldn’t find that page.', 'iium2021' ); ?></h2>
			<p><?php esc_html_e( 'It may have moved. Try a search, or go back to the homepage.', 'iium2021' ); ?></p>
			<?php get_search_form(); ?>
			<p><a class="btn-iium" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to homepage', 'iium2021' ); ?></a></p>
		</div>
	</div>
</main>
<?php
get_footer();
