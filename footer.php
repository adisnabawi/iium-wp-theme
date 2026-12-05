<?php
/**
 * Site footer.
 *
 * @package iium2021
 */

$iium2021_footer_bg   = iium2021_brand( 'footer_background' );
$iium2021_footer_logo = iium2021_brand( 'footer_logo' );
$iium2021_badge       = iium2021_brand( 'footer_badge' );
$iium2021_email       = iium2021_brand( 'footer_email' );
$iium2021_phone       = iium2021_brand( 'footer_phone' );
$iium2021_fax         = iium2021_brand( 'footer_fax' );
?>
	</div><!-- #content -->

	<?php if ( ! iium2021_elementor_location( 'footer' ) ) : // Elementor Pro Theme Builder footer replaces the theme footer. ?>
	<footer id="colophon" class="site-footer"<?php echo $iium2021_footer_bg ? ' style="--footer-bg-image: url(' . esc_url( $iium2021_footer_bg ) . ');"' : ''; ?>>
		<div class="site-footer__main">
			<div class="site-footer__inner">

				<?php if ( $iium2021_footer_logo ) : ?>
					<div class="site-footer__brand">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
							<img src="<?php echo esc_url( $iium2021_footer_logo ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" loading="lazy">
						</a>
					</div>
				<?php endif; ?>

				<div class="site-footer__grid">
					<div class="site-footer__contact">
						<h2 class="footer-column__title"><?php esc_html_e( 'Contact Us', 'iium2021' ); ?></h2>
						<ul class="contact-list">
							<li>
								<i class="fa-solid fa-location-dot" aria-hidden="true"></i>
								<address><?php echo nl2br( esc_html( iium2021_brand( 'footer_address' ) ) ); ?></address>
							</li>
							<?php if ( $iium2021_phone ) : ?>
								<li>
									<i class="fa-solid fa-phone" aria-hidden="true"></i>
									<span><span class="screen-reader-text"><?php esc_html_e( 'Phone', 'iium2021' ); ?>: </span><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $iium2021_phone ) ); ?>"><?php echo esc_html( $iium2021_phone ); ?></a></span>
								</li>
							<?php endif; ?>
							<?php if ( $iium2021_fax ) : ?>
								<li>
									<i class="fa-solid fa-fax" aria-hidden="true"></i>
									<span><span class="screen-reader-text"><?php esc_html_e( 'Fax', 'iium2021' ); ?>: </span><?php echo esc_html( $iium2021_fax ); ?></span>
								</li>
							<?php endif; ?>
							<?php if ( $iium2021_email ) : ?>
								<li>
									<i class="fa-solid fa-envelope" aria-hidden="true"></i>
									<span><span class="screen-reader-text"><?php esc_html_e( 'Email', 'iium2021' ); ?>: </span><a href="mailto:<?php echo esc_attr( antispambot( $iium2021_email ) ); ?>"><?php echo esc_html( antispambot( $iium2021_email ) ); ?></a></span>
								</li>
							<?php endif; ?>
						</ul>

						<?php if ( $iium2021_badge ) : ?>
							<img class="site-footer__badge" src="<?php echo esc_url( $iium2021_badge ); ?>" alt="<?php esc_attr_e( 'Malaysia MADANI', 'iium2021' ); ?>" loading="lazy">
						<?php endif; ?>
					</div>

					<?php
					foreach ( array( 'footer-student-parent', 'footer-researchers-lecturers-alumni', 'footer-business-government', 'footer-others' ) as $iium2021_location ) {
						iium2021_footer_column( $iium2021_location );
					}
					?>
				</div>
			</div>
		</div>

		<div class="site-footer__bottom">
			<div class="site-footer__inner site-footer__bottom-inner">
				<p class="site-footer__copyright">&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> International Islamic University Malaysia. <?php esc_html_e( 'All rights reserved.', 'iium2021' ); ?></p>
				<?php
				if ( function_exists( 'the_privacy_policy_link' ) ) {
					the_privacy_policy_link( '<p class="site-footer__legal">', '</p>' );
				}
				iium2021_social_links( 'social-links social-links--footer' );
				?>
			</div>
		</div>
	</footer><!-- #colophon -->
	<?php endif; // Elementor footer. ?>

</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
