<?php
/**
 * A single blog post.
 *
 * Without this every post fell through to index.php, which renders a bare
 * title and body with none of the site's chrome — the blog's most-visited
 * page was its least finished one.
 *
 * Measure is capped at max-w-3xl to match the other reading pages; .prose
 * caps the line itself, so long content stays comfortable whatever holds it.
 *
 * @package goldenfern
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$gfw_cats  = get_the_category();
	$gfw_tags  = get_the_tags();
	$gfw_thumb = (int) get_post_thumbnail_id();
	?>

	<article <?php post_class(); ?>>

		<header class="bg-offwhite-alt pt-36 pb-16 md:pt-44 md:pb-20 px-6">
			<div class="max-w-3xl mx-auto text-center reveal-up">
				<p class="eyebrow text-forest mb-4">
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
						<?php echo esc_html( get_the_date( 'j F Y' ) ); ?>
					</time>
					<?php if ( $gfw_cats ) : ?>
						<span aria-hidden="true"> &middot; </span><?php echo esc_html( $gfw_cats[0]->name ); ?>
					<?php endif; ?>
				</p>

				<h1 class="font-serif t-h1 text-forest text-balance"><?php the_title(); ?></h1>

				<?php if ( has_excerpt() ) : ?>
					<p class="t-lead text-ink/70 mt-5 text-balance"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>

				<?php gfw_fern_rule( 'mt-10' ); ?>
			</div>
		</header>

		<?php if ( $gfw_thumb ) : ?>
			<div class="px-6 -mt-4 md:-mt-6">
				<div class="max-w-4xl mx-auto reveal-up">
					<?php
					echo wp_get_attachment_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes.
						$gfw_thumb,
						'gfw-hero',
						false,
						array(
							'class'         => 'w-full h-auto rounded-2xl shadow-soft',
							'alt'           => get_the_title(),
							'fetchpriority' => 'high',
						)
					);
					?>
				</div>
			</div>
		<?php endif; ?>

		<div class="py-16 md:py-24 px-6 bg-offwhite">
			<div class="max-w-3xl mx-auto prose reveal-up">
				<?php
				the_content();

				wp_link_pages(
					array(
						'before' => '<nav class="mt-10 flex gap-3" aria-label="' . esc_attr__( 'Page', 'golden-fern' ) . '">',
						'after'  => '</nav>',
					)
				);
				?>
			</div>

			<?php if ( $gfw_tags ) : ?>
				<div class="max-w-3xl mx-auto mt-12 pt-8 border-t border-forest/10 reveal-up">
					<h2 class="eyebrow text-forest mb-4"><?php esc_html_e( 'Filed under', 'golden-fern' ); ?></h2>
					<ul class="flex flex-wrap gap-2">
						<?php foreach ( $gfw_tags as $gfw_tag ) : ?>
							<li>
								<a href="<?php echo esc_url( get_tag_link( $gfw_tag ) ); ?>"
									class="inline-flex items-center px-4 py-2 rounded-full border border-forest/15 text-sm text-forest hover:bg-forest hover:text-white hover:border-forest transition-colors">
									<?php echo esc_html( $gfw_tag->name ); ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
		</div>
	</article>

	<?php
	// Neighbouring posts, named rather than numbered: "Previous" alone gives a
	// screen reader nothing to choose between.
	$gfw_prev = get_previous_post();
	$gfw_next = get_next_post();
	if ( $gfw_prev || $gfw_next ) :
		?>
		<nav class="pb-16 md:pb-24 px-6 bg-offwhite" aria-label="<?php esc_attr_e( 'More posts', 'golden-fern' ); ?>">
			<div class="max-w-6xl mx-auto grid gap-6 sm:grid-cols-2">
				<?php foreach ( array( 'prev' => $gfw_prev, 'next' => $gfw_next ) as $gfw_dir => $gfw_post ) : ?>
					<?php if ( ! $gfw_post ) { continue; } ?>
					<a href="<?php echo esc_url( get_permalink( $gfw_post ) ); ?>"
						class="card p-6 block <?php echo 'next' === $gfw_dir ? 'sm:text-right sm:col-start-2' : ''; ?>">
						<span class="eyebrow text-forest block mb-2">
							<?php echo 'prev' === $gfw_dir ? esc_html__( 'Previous post', 'golden-fern' ) : esc_html__( 'Next post', 'golden-fern' ); ?>
						</span>
						<span class="font-serif text-lg text-forest"><?php echo esc_html( get_the_title( $gfw_post ) ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</nav>
		<?php
	endif;

endwhile;

get_footer();
