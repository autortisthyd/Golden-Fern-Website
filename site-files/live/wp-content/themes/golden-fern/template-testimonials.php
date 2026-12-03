<?php
/**
 * Template Name: Testimonials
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
			<?php get_template_part( 'template-parts/testimonials' ); ?>
		</div>
	</section>

	<?php if ( trim( get_the_content() ) ) : ?>
		<section class="py-16 px-6 bg-offwhite-alt">
			<div class="max-w-3xl mx-auto prose reveal-up"><?php the_content(); ?></div>
		</section>
	<?php endif; ?>

	<section class="py-16 md:py-24 px-6 bg-forest text-white">
		<div class="max-w-3xl mx-auto text-center">
			<?php
			gfw_section_head(
				array(
					'title' => __( 'Ready to see it for yourself?', 'goldenfern' ),
					'intro' => __( 'Book a visit and spend a morning with us.', 'goldenfern' ),
					'tone'  => 'dark',
					'class' => 'mb-8',
				)
			);
			?>
			<div class="reveal-up">
				<a href="<?php echo esc_url( gfw_page_url( 'template-admissions.php' ) . '#enquire' ); ?>" class="btn btn-primary">
					<?php esc_html_e( 'Book a visit', 'goldenfern' ); ?>
				</a>
			</div>
		</div>
	</section>

	<?php
endwhile;

get_footer();
