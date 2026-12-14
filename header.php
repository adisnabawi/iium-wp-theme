<?php
/**
 * Site header.
 *
 * @package iium2021
 */

?>
<!doctype html>
<html <?php language_attributes(); ?> class="no-js">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'iium2021' ); ?></a>

	<?php if ( ! iium2021_elementor_location( 'header' ) ) : // Elementor Pro Theme Builder header replaces the theme header. ?>
	<header id="masthead" class="site-header">
		<div class="topbar">
			<div class="topbar__inner">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'utility',
						'container'      => 'nav',
						'container_class' => 'topbar__nav',
						'container_aria_label' => __( 'Quick links', 'iium2021' ),
						'menu_class'     => 'topbar__menu',
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
				echo '<div class="topbar__tools">';
				iium2021_social_links( 'social-links social-links--topbar' );
				iium2021_scheme_toggle( 'scheme-toggle--bar' );
				echo '</div>';
				?>
			</div>
		</div>

		<div class="branding-bar">
			<div class="branding-bar__inner">
				<div class="site-branding">
					<?php iium2021_header_logo(); ?>
				</div>
				<?php $iium2021_tagline = iium2021_brand( 'header_tagline' ); ?>
				<?php if ( $iium2021_tagline ) : ?>
					<div class="site-tagline">
						<img src="<?php echo esc_url( $iium2021_tagline ); ?>" alt="<?php esc_attr_e( 'Tawhidic Epistemology Leading the Way, Ummatic Excellence Leading the World', 'iium2021' ); ?>">
					</div>
				<?php endif; ?>
			</div>
		</div>
	</header>

	<?php if ( has_nav_menu( 'primary' ) ) : ?>
		<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Primary menu', 'iium2021' ); ?>">
			<div class="main-navigation__inner">
				<a class="main-navigation__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<?php
					$iium2021_logo_id  = get_theme_mod( 'custom_logo' );
					$iium2021_logo_src = $iium2021_logo_id ? wp_get_attachment_image_url( $iium2021_logo_id, 'medium_large' ) : iium2021_brand( 'header_logo' );
					?>
					<?php if ( $iium2021_logo_src ) : ?>
						<img src="<?php echo esc_url( $iium2021_logo_src ); ?>" class="logo-light" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="520" height="150">
						<?php if ( iium2021_dark_logo() ) : ?>
							<img src="<?php echo esc_url( iium2021_dark_logo() ); ?>" class="logo-dark" alt="" width="520" height="150">
						<?php endif; ?>
					<?php else : ?>
						<span><?php bloginfo( 'name' ); ?></span>
					<?php endif; ?>
				</a>
				<button type="button" class="menu-toggle" aria-controls="site-navigation-panel" aria-expanded="false">
					<span class="menu-toggle__label menu-toggle__label--open"><?php esc_html_e( 'Menu', 'iium2021' ); ?></span>
					<span class="menu-toggle__label menu-toggle__label--close"><?php esc_html_e( 'Close', 'iium2021' ); ?></span>
					<span class="menu-toggle__icon" aria-hidden="true"><span></span><span></span><span></span></span>
				</button>
				<div class="main-navigation__panel" id="site-navigation-panel">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_id'        => 'primary-menu',
						'menu_class'     => 'menu nav-menu',
						'depth'          => IIUM2021_NAV_DEPTH,
						'fallback_cb'    => false,
					)
				);
				?>
					<div class="main-navigation__extras">
						<?php get_search_form(); ?>
						<?php if ( has_nav_menu( 'utility' ) ) : ?>
							<p class="main-navigation__heading"><?php esc_html_e( 'Quick links', 'iium2021' ); ?></p>
							<?php
							wp_nav_menu(
								array(
									'theme_location' => 'utility',
									'container'      => false,
									'menu_class'     => 'main-navigation__quicklinks',
									'depth'          => 1,
									'fallback_cb'    => false,
								)
							);
							?>
						<?php endif; ?>
						<?php iium2021_social_links( 'social-links social-links--panel' ); ?>
						<?php iium2021_scheme_toggle( 'scheme-toggle--panel' ); ?>
					</div>
				</div>
			</div>
		</nav>
	<?php endif; ?>
	<?php endif; // Elementor header. ?>

	<div id="content" class="site-content">
