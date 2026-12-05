<?php
/**
 * The main template file.
 *
 * @package iium2021
 */

get_header();
?>

<div id="primary" class="content-area">
	<main id="main" class="site-main container">
		<?php
		while ( have_posts() ) :
			the_post();
			the_title( '<h1>', '</h1>' );
			?>
			<div class="entry-content"><?php the_content(); ?></div>
		<?php endwhile; ?>
	</main>
</div><!-- .content-area -->

<?php
get_footer();
