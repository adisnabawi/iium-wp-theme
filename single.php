<?php
/**
 * Single post.
 *
 * @package iium2021
 */

get_header();

if ( ! iium2021_elementor_location( 'single' ) ) :
	while ( have_posts() ) :
		the_post();
		$iium2021_elementor = iium2021_is_elementor();
		$iium2021_cats      = get_the_category_list( ', ' );
		$iium2021_meta      = '<time datetime="' . esc_attr( get_the_date( 'c' ) ) . '">' . esc_html( get_the_date() ) . '</time>';
		if ( $iium2021_cats ) {
			$iium2021_meta .= ' <span class="sep" aria-hidden="true">·</span> ' . $iium2021_cats;
		}
		?>
		<main id="main" class="site-main site-main--single<?php echo $iium2021_elementor ? ' site-main--elementor' : ''; ?>">
			<?php
			if ( iium2021_show_page_header() ) {
				get_template_part(
					'template-parts/page-header',
					null,
					array(
						'title'    => get_the_title(),
						'subtitle' => $iium2021_meta,
					)
				);
			}
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<?php if ( ! $iium2021_elementor && has_post_thumbnail() ) : ?>
					<figure class="entry-featured"><?php the_post_thumbnail( 'large' ); ?></figure>
				<?php endif; ?>
				<div class="<?php echo $iium2021_elementor ? 'entry-content entry-content--elementor' : 'entry-content entry-content--page'; ?>">
					<?php the_content(); ?>
				</div>
				<?php if ( ! $iium2021_elementor ) : ?>
					<footer class="entry-footer">
						<?php the_tags( '<div class="entry-tags"><span>' . esc_html__( 'Tags', 'iium2021' ) . '</span> ', '', '</div>' ); ?>
						<?php
						the_post_navigation(
							array(
								'prev_text' => '<span class="nav-label">' . esc_html__( 'Previous', 'iium2021' ) . '</span><span class="nav-title">%title</span>',
								'next_text' => '<span class="nav-label">' . esc_html__( 'Next', 'iium2021' ) . '</span><span class="nav-title">%title</span>',
							)
						);
						?>
					</footer>
				<?php endif; ?>
			</article>
			<?php
			if ( comments_open() || get_comments_number() ) {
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
