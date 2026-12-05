<?php
/**
 * Page header band: breadcrumbs, title, optional subtitle/meta and background image.
 *
 * Args: title (string), subtitle (string, HTML allowed), image (url).
 *
 * @package iium2021
 */

$iium2021_args = wp_parse_args(
	isset( $args ) ? $args : array(),
	array(
		'title'    => '',
		'subtitle' => '',
		'image'    => '',
	)
);
$iium2021_style = $iium2021_args['image'] ? ' style="--page-hero-image: url(' . esc_url( $iium2021_args['image'] ) . ');"' : '';
?>
<header class="page-hero<?php echo $iium2021_args['image'] ? ' page-hero--image' : ''; ?>"<?php echo $iium2021_style; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>>
	<div class="page-hero__inner">
		<?php iium2021_breadcrumbs(); ?>
		<h1 class="page-hero__title entry-title"><?php echo wp_kses_post( $iium2021_args['title'] ); ?></h1>
		<?php if ( $iium2021_args['subtitle'] ) : ?>
			<div class="page-hero__subtitle"><?php echo wp_kses_post( $iium2021_args['subtitle'] ); ?></div>
		<?php endif; ?>
	</div>
</header>
