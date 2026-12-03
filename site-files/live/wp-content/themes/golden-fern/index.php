<?php
/**
 * Fallback template (required by WordPress). Every real page on this site
 * has a dedicated template (front-page.php, page-*.php) — this only renders
 * for content types that don't, e.g. search results or a future blog.
 */
get_header();
?>

<main class="max-w-4xl mx-auto px-6 py-32">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class( 'reveal-up mb-16' ); ?>>
				<h1 class="font-serif text-4xl text-forest-green mb-4"><?php the_title(); ?></h1>
				<div class="prose text-text-dark/80"><?php the_content(); ?></div>
			</article>
		<?php endwhile; ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing found.', 'golden-fern' ); ?></p>
	<?php endif; ?>
</main>

<?php get_footer(); ?>
