<?php
/**
 * Fallback template: news page, archives and any other listing.
 *
 * @package iium2021
 */

get_header();

if ( ! iium2021_elementor_location( 'archive' ) ) :
	if ( is_home() ) {
		$iium2021_title = single_post_title( '', false ) ? single_post_title( '', false ) : __( 'News', 'iium2021' );
		$iium2021_sub   = '';
	} elseif ( is_archive() ) {
		$iium2021_title = get_the_archive_title();
		$iium2021_sub   = get_the_archive_description();
	} else {
		$iium2021_title = get_bloginfo( 'name' );
		$iium2021_sub   = '';
	}
	?>
	<main id="main" class="site-main site-main--listing">
		<?php
		get_template_part(
			'template-parts/page-header',
			null,
			array(
				'title'    => esc_html( wp_strip_all_tags( $iium2021_title ) ),
				'subtitle' => $iium2021_sub,
			)
		);
		?>
		<div class="listing">
			<?php if ( have_posts() ) : ?>
				<div class="post-grid">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/card' );
					endwhile;
					?>
				</div>
				<?php
				the_posts_pagination(
					array(
						'mid_size'  => 1,
						'prev_text' => '<span aria-hidden="true">&larr;</span> ' . esc_html__( 'Previous', 'iium2021' ),
						'next_text' => esc_html__( 'Next', 'iium2021' ) . ' <span aria-hidden="true">&rarr;</span>',
					)
				);
				?>
			<?php else : ?>
				<div class="empty-state">
					<h2><?php esc_html_e( 'Nothing here yet', 'iium2021' ); ?></h2>
					<p><?php esc_html_e( 'Try searching for what you need.', 'iium2021' ); ?></p>
					<?php get_search_form(); ?>
				</div>
			<?php endif; ?>
		</div>
	</main>
	<?php
endif;

get_footer();
