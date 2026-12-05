<?php
/**
 * Page template. Works with the block editor and Elementor.
 *
 * - Default: page header band (breadcrumbs + title) and readable content width.
 * - Elementor pages: content is full width; Elementor's "Hide Title" hides the header band.
 * - Elementor Pro Theme Builder "single" templates take over when assigned.
 *
 * @package iium2021
 */

get_header();

if ( ! iium2021_elementor_location( 'single' ) ) :
	while ( have_posts() ) :
		the_post();
		$iium2021_elementor = iium2021_is_elementor();
		?>
		<main id="main" class="site-main site-main--page<?php echo $iium2021_elementor ? ' site-main--elementor' : ''; ?>">
			<?php
			if ( iium2021_show_page_header() ) {
				get_template_part(
					'template-parts/page-header',
					null,
					array(
						'title' => get_the_title(),
						'image' => has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'full' ) : '',
					)
				);
			}
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<div class="<?php echo $iium2021_elementor ? 'entry-content entry-content--elementor' : 'entry-content entry-content--page'; ?>">
					<?php
					the_content();
					wp_link_pages(
						array(
							'before' => '<nav class="page-links">' . esc_html__( 'Pages:', 'iium2021' ),
							'after'  => '</nav>',
						)
					);
					?>
				</div>
			</article>
			<?php
			if ( ! $iium2021_elementor && ( comments_open() || get_comments_number() ) ) {
				echo '<div class="entry-comments">';
				comments_template();
				echo '</div>';
			}
			?>
		</main>
		<?php
	endwhile;
endif;

get_footer();
