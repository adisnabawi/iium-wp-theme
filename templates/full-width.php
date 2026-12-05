<?php
/**
 * Template Name: Full Width (no page header)
 * Template Post Type: page, post
 *
 * Edge-to-edge content between the site header and footer. Ideal for Elementor
 * or block layouts that design their own hero.
 *
 * @package iium2021
 */

get_header();
?>
<main id="main" class="site-main site-main--full">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<div class="entry-content entry-content--full"><?php the_content(); ?></div>
		</article>
		<?php
	endwhile;
	?>
</main>
<?php
get_footer();
