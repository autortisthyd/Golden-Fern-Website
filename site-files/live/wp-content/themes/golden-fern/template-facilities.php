<?php
/**
 * Template Name: Facilities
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
			<div class="stagger-container grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
				<?php
				$gfw_facilities = gfw_get_items( 'gfw_facility' );
				if ( $gfw_facilities ) {
					foreach ( $gfw_facilities as $gfw_facility ) {
						gfw_facility_card( $gfw_facility );
					}
				} else {
					gfw_empty_state( __( 'No facilities yet.', 'goldenfern' ), 'gfw_facility' );
				}
				?>
			</div>
		</div>
	</section>

	<section class="py-16 md:py-24 px-6 bg-forest text-white">
		<div class="max-w-3xl mx-auto text-center">
			<div class="flex justify-center text-gold-light mb-6 reveal-up">
				<?php gfw_the_icon( 'shield', 'w-10 h-10' ); ?>
			</div>
			<?php
			gfw_section_head(
				array(
					'title' => gfw_field( 'safety_title' ),
					'tone'  => 'dark',
					'class' => 'mb-6',
				)
			);
			?>
			<div class="reveal-up prose text-white/80 t-lead">
				<?php echo wp_kses_post( gfw_field_html( 'safety_text' ) ); ?>
			</div>
		</div>
	</section>

	<?php if ( trim( get_the_content() ) ) : ?>
		<section class="py-16 md:py-24 px-6 bg-offwhite-alt">
			<div class="max-w-3xl mx-auto prose reveal-up"><?php the_content(); ?></div>
		</section>
	<?php endif; ?>

	<section class="py-16 px-6 bg-offwhite-alt">
		<div class="max-w-3xl mx-auto text-center reveal-up">
			<h2 class="font-serif t-h3 text-forest mb-5"><?php esc_html_e( 'Come and see it for yourself', 'goldenfern' ); ?></h2>
			<a href="<?php echo esc_url( gfw_page_url( 'template-admissions.php' ) . '#enquire' ); ?>" class="btn btn-primary">
				<?php esc_html_e( 'Book a campus visit', 'goldenfern' ); ?>
			</a>
		</div>
	</section>

	<?php
endwhile;

get_footer();
