<?php
/**
 * Search results.
 *
 * Nothing on the site links here, but WordPress answers /?s= whether a theme
 * is ready for it or not — and a bot, a browser search shortcut or a pasted
 * link all reach it. Without this it rendered through index.php unstyled.
 *
 * @package goldenfern
 */

defined( 'ABSPATH' ) || exit;

get_header();

$gfw_query = get_search_query();
$gfw_found = (int) $GLOBALS['wp_query']->found_posts;
?>

<section class="bg-offwhite-alt pt-36 pb-16 md:pt-44 md:pb-20 px-6">
	<div class="max-w-4xl mx-auto text-center reveal-up">
		<p class="eyebrow text-forest mb-4"><?php esc_html_e( 'Search', 'golden-fern' ); ?></p>
		<h1 class="font-serif t-h1 text-forest text-balance">
			<?php
			if ( '' === $gfw_query ) {
				esc_html_e( 'What are you looking for?', 'golden-fern' );
			} else {
				/* translators: %s: the search term. */
				printf( esc_html__( 'Results for %s', 'golden-fern' ), '&ldquo;' . esc_html( $gfw_query ) . '&rdquo;' );
			}
			?>
		</h1>

		<?php if ( '' !== $gfw_query ) : ?>
			<p class="t-lead text-ink/70 mt-5">
				<?php
				printf(
					/* translators: %d: number of matches. */
					esc_html( _n( '%d match', '%d matches', $gfw_found, 'golden-fern' ) ),
					esc_html( number_format_i18n( $gfw_found ) )
				);
				?>
			</p>
		<?php endif; ?>

		<div class="mt-8 max-w-md mx-auto"><?php get_search_form(); ?></div>
		<?php gfw_fern_rule( 'mt-10' ); ?>
	</div>
</section>

<section class="py-16 md:py-24 px-6 bg-offwhite">
	<div class="max-w-6xl mx-auto">
		<?php if ( have_posts() ) : ?>

			<div class="stagger-container grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
				<?php
				while ( have_posts() ) :
					the_post();
					gfw_post_card();
				endwhile;
				?>
			</div>

			<?php gfw_pagination(); ?>

		<?php else : ?>
			<div class="grid">
				<?php gfw_empty_state( __( 'Nothing matched that. Try a different word.', 'golden-fern' ) ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
