<?php
/**
 * Site footer.
 *
 * @package iium2021
 */

/**
 * Footer column menu (single level, no fallback page list).
 *
 * @param string $location Menu location.
 */
$iium2021_footer_menu = static function ( $location ) {
	wp_nav_menu(
		array(
			'theme_location' => $location,
			'container'      => false,
			'depth'          => 1,
			'fallback_cb'    => false,
		)
	);
};
?>
	</div><!-- #content -->

	<footer id="colophon" class="site-footer" style="background-image: url(<?php echo esc_url( get_theme_file_uri( '/img/bg.jpg' ) ); ?>);">
		<div class="site-info footer" style="background-image: url(<?php echo esc_url( get_theme_file_uri( '/img/kerawang.png' ) ); ?>);">
			<div class="container">
				<div class="row">
					<div class="col-md-4 company-info">
						<?php
						if ( function_exists( 'the_custom_logo' ) ) {
							the_custom_logo();
						}
						?>
						<br><br>

						International Islamic University Malaysia <br>
						P.O. Box 10, 50728 Kuala Lumpur <br> <br>

						<b><?php esc_html_e( 'Phone', 'iium2021' ); ?> : </b><a href="tel:+60364216421">(+603) 6421 6421</a> <br>
						<b><?php esc_html_e( 'Fax', 'iium2021' ); ?> : </b> (+603) 6421 4053 <br>
						<b><?php esc_html_e( 'Email', 'iium2021' ); ?> : </b> <a href="mailto:webmaster@iium.edu.my">webmaster@iium.edu.my</a>
					</div>

					<nav class="col-md-2 link-subs" aria-label="<?php esc_attr_e( 'Students & Parents', 'iium2021' ); ?>">
						<h6><?php esc_html_e( 'Students & Parents', 'iium2021' ); ?></h6>
						<?php $iium2021_footer_menu( 'footer-student-parent' ); ?>
					</nav>
					<nav class="col-md-2 link-subs" aria-label="<?php esc_attr_e( 'Researchers, Lecturers & Alumni', 'iium2021' ); ?>">
						<h6><?php esc_html_e( 'Researchers, Lecturers & Alumni', 'iium2021' ); ?></h6>
						<?php $iium2021_footer_menu( 'footer-researchers-lecturers-alumni' ); ?>
					</nav>
					<nav class="col-md-2 link-subs" aria-label="<?php esc_attr_e( 'Business, Government & Related Links', 'iium2021' ); ?>">
						<h6><?php esc_html_e( 'Business, Government & Related Links', 'iium2021' ); ?></h6>
						<?php $iium2021_footer_menu( 'footer-business-government' ); ?>
					</nav>
					<nav class="col-md-2 link-subs" aria-label="<?php esc_attr_e( 'Others', 'iium2021' ); ?>">
						<h6><?php esc_html_e( 'Others', 'iium2021' ); ?></h6>
						<?php $iium2021_footer_menu( 'footer-others' ); ?>
					</nav>

					<div class="col-md-6">
						<br>
						<small>Copyright &copy; International Islamic University Malaysia <?php echo esc_html( wp_date( 'Y' ) ); ?></small>
					</div>
					<div class="col-md-6 text-right">
						<?php
						if ( function_exists( 'the_privacy_policy_link' ) ) {
							the_privacy_policy_link( '', '<span role="separator" aria-hidden="true"></span>' );
						}
						?>
					</div>
				</div>
			</div>
		</div><!-- .site-info -->
	</footer><!-- #colophon -->

</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
