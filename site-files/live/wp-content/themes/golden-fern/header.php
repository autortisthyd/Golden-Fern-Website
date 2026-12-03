<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class( is_front_page() ? 'loading font-sans antialiased bg-forest-green text-white overflow-hidden h-dvh w-screen selection:bg-warm-gold' : 'font-sans antialiased bg-primary-bg text-text-dark selection:bg-warm-gold' ); ?>>
<?php wp_body_open(); ?>

<?php if ( is_front_page() ) : ?>
	<?php get_template_part( 'template-parts/preloader' ); ?>
<?php endif; ?>

<?php get_template_part( 'template-parts/site-header' ); ?>
