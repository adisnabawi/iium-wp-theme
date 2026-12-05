<?php
/**
 * Search results.
 *
 * @package iium2021
 */

global $wp_query;
get_header();

/* translators: %d: number of results. */
$iium2021_count = sprintf( _n( '%d result', '%d results', (int) $wp_query->found_posts, 'iium2021' ), (int) $wp_query->found_posts );
?>
<main id="main" class="site-main site-main--listing">
	<?php
	get_template_part(
		'template-parts/page-header',
		null,
		array(
			/* translators: %s: search query. */
			'title'    => esc_html( sprintf( __( 'Search results for “%s”', 'iium2021' ), get_search_query() ) ),
			'subtitle' => esc_html( $iium2021_count ),
		)
	);
	?>
	<div class="listing">
		<div class="listing__search"><?php get_search_form(); ?></div>
		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/card' );
				endwhile;
				?>
			</div>
			<?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?>
		<?php else : ?>
			<div class="empty-state">
				<h2><?php esc_html_e( 'No results', 'iium2021' ); ?></h2>
				<p><?php esc_html_e( 'Please try different keywords.', 'iium2021' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
