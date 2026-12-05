<?php
/**
 * Static front page: full-width block content, no page title.
 * Build the sections in the block editor (see README → Home page).
 *
 * @package iium2021
 */

get_header();
?>

<main id="main" class="site-main front-page">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<div class="entry-content front-page__content"><?php the_content(); ?></div>
		<?php
	endwhile;
	?>
</main>

<?php
get_footer();
