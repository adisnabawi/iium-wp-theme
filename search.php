<?php
/**
 * Search results template.
 *
 * @package iium2021
 */

get_header();
?>

<div class="container">
<?php if ( have_posts() ) : ?>
	<header class="page-header alignwide">
		<h4 class="page-title">
			<?php
			printf(
				/* translators: %s: search term. */
				esc_html__( 'Results for "%s"', 'iium2021' ),
				'<span class="page-description search-term">' . esc_html( get_search_query() ) . '</span>'
			);
			?>
		</h4>
	</header>

	<p>
		<?php
		global $wp_query;
		printf(
			esc_html(
				/* translators: %d: the number of search results. */
				_n(
					'We found %d result for your search.',
					'We found %d results for your search.',
					(int) $wp_query->found_posts,
					'iium2021'
				)
			),
			(int) $wp_query->found_posts
		);
		?>
	</p>

	<div class="card">
		<div class="card-body">
			<?php
			while ( have_posts() ) :
				the_post();
				$iium2021_format = get_post_format();
				if ( 'aside' === $iium2021_format || 'status' === $iium2021_format ) {
					continue;
				}
				the_title( sprintf( '<p class="search-result-title"><a href="%s">', esc_url( get_permalink() ) ), '</a></p>' );
				echo '<p>' . esc_html( wp_trim_words( wp_strip_all_tags( strip_shortcodes( get_the_content() ) ), 35, '…' ) ) . '</p>';
			endwhile;
			?>
		</div>
	</div>

	<div class="my-4">
		<?php
		the_posts_pagination(
			array(
				'prev_text' => esc_html__( 'Previous', 'iium2021' ),
				'next_text' => esc_html__( 'Next', 'iium2021' ),
			)
		);
		?>
	</div>
<?php else : ?>
	<h5><?php esc_html_e( 'No results', 'iium2021' ); ?></h5>
	<p><?php esc_html_e( 'Please search again. Thank you.', 'iium2021' ); ?></p>
<?php endif; ?>
</div>

<?php
get_footer();
