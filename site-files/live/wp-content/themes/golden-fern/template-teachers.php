<?php
/**
 * Template Name: Teachers
 *
 * @package goldenfern
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	gfw_page_hero( get_the_title(), gfw_field( 'page_subtitle' ) );
	?>

	<section class="py-16 md:py-24 px-6 bg-offwhite">
		<div class="max-w-6xl mx-auto">

			<div class="text-center mb-14 reveal-up">
				<p class="eyebrow text-forest mb-3"><?php esc_html_e( 'Teacher to child ratio', 'goldenfern' ); ?></p>
				<p class="font-serif text-6xl md:text-7xl text-forest"><?php gfw_the_field( 'ratio' ); ?></p>
			</div>

			<div class="stagger-container grid gap-6 sm:grid-cols-2">
				<?php foreach ( gfw_field_rows( 'assurances' ) as $gfw_row ) : ?>
					<article class="stagger-item card p-7 flex gap-5">
						<span class="text-gold shrink-0"><?php gfw_the_icon( 'shield', 'w-7 h-7' ); ?></span>
						<span>
							<h2 class="font-serif text-lg text-forest mb-2"><?php echo esc_html( $gfw_row[0] ); ?></h2>
							<p class="text-sm text-ink/75"><?php echo esc_html( $gfw_row[1] ); ?></p>
						</span>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php $gfw_team = gfw_get_items( 'gfw_team' ); ?>
	<?php if ( $gfw_team ) : // Team grid appears once real staff are added. ?>
	<section class="py-16 md:py-24 px-6 bg-offwhite-alt">
		<div class="max-w-6xl mx-auto">
			<?php gfw_section_head( array( 'title' => gfw_field( 'team_title' ) ) ); ?>

			<div class="stagger-container grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
				<?php
				foreach ( $gfw_team as $gfw_member ) {
					gfw_team_card( $gfw_member );
				}
				?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( trim( get_the_content() ) ) : ?>
		<section class="py-16 md:py-24 px-6 bg-offwhite">
			<div class="max-w-3xl mx-auto prose reveal-up"><?php the_content(); ?></div>
		</section>
	<?php endif; ?>

	<?php
endwhile;

get_footer();
