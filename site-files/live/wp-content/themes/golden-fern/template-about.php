<?php
/**
 * Template Name: About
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
		<div class="max-w-6xl mx-auto grid gap-12 md:grid-cols-2 items-center">
			<div class="reveal-up">
				<?php
				gfw_media(
					array(
						'id'    => absint( gfw_field( 'story_image' ) ),
						'ratio' => 'aspect-[4/5]',
						'size'  => 'gfw-portrait',
						'alt'   => gfw_field( 'story_title' ),
						'label' => '[INSERT photo: candid shot of children playing]',
					)
				);
				?>
			</div>

			<div>
				<?php
				gfw_section_head(
					array(
						'title' => gfw_field( 'story_title' ),
						'align' => 'left',
						'class' => 'mb-5',
					)
				);
				?>
				<div class="reveal-up prose text-ink/80">
					<?php echo wp_kses_post( gfw_field_html( 'story_text' ) ); ?>
				</div>

				<?php
				gfw_section_head(
					array(
						'title' => gfw_field( 'mission_title' ),
						'align' => 'left',
						'class' => 'mb-5 mt-12',
					)
				);
				?>
				<div class="reveal-up prose text-ink/80">
					<?php echo wp_kses_post( gfw_field_html( 'mission_text' ) ); ?>
				</div>
			</div>
		</div>
	</section>

	<section class="py-16 md:py-24 px-6 bg-forest text-white">
		<div class="max-w-3xl mx-auto text-center">
			<?php
			gfw_section_head(
				array(
					'title' => gfw_field( 'philosophy_title' ),
					'tone'  => 'dark',
					'class' => 'mb-6',
				)
			);
			?>
			<div class="reveal-up prose text-white/80 t-lead">
				<?php echo wp_kses_post( gfw_field_html( 'philosophy_text' ) ); ?>
			</div>
			<?php gfw_fern_rule( 'mt-10' ); ?>
		</div>
	</section>

	<?php if ( false === strpos( (string) gfw_field( 'founder_message' ), '[INSERT' ) ) : // Founder section appears once the real message is added. ?>
	<section class="py-16 md:py-24 px-6 bg-offwhite-alt">
		<div class="max-w-5xl mx-auto grid gap-10 md:grid-cols-5 items-center">
			<div class="md:col-span-2 reveal-up">
				<?php
				gfw_media(
					array(
						'id'    => absint( gfw_field( 'founder_image' ) ),
						'ratio' => 'aspect-[4/5]',
						'size'  => 'gfw-portrait',
						'alt'   => gfw_field( 'founder_title' ),
						'label' => '[INSERT photo: portrait of the founder]',
					)
				);
				?>
			</div>

			<div class="md:col-span-3">
				<?php
				gfw_section_head(
					array(
						'title' => gfw_field( 'founder_title' ),
						'align' => 'left',
						'class' => 'mb-5',
					)
				);
				?>
				<blockquote class="reveal-up prose italic text-ink/80 border-l-0 pl-0">
					<?php echo wp_kses_post( gfw_field_html( 'founder_message' ) ); ?>
				</blockquote>
				<p class="reveal-up mt-8">
					<span class="block font-serif text-2xl text-forest">[INSERT founder name]</span>
					<span class="eyebrow text-forest">[INSERT founder title]</span>
				</p>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( trim( get_the_content() ) ) : ?>
		<section class="py-16 md:py-24 px-6 bg-offwhite">
			<div class="max-w-3xl mx-auto prose reveal-up">
				<?php the_content(); ?>
			</div>
		</section>
	<?php endif; ?>

	<?php
endwhile;

get_footer();
