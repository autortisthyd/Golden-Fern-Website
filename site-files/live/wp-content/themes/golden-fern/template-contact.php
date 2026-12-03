<?php
/**
 * Template Name: Contact
 *
 * @package goldenfern
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	gfw_page_hero( get_the_title(), gfw_field( 'page_subtitle' ) );

	$gfw_map = gfw_field( 'map_embed' );
	?>

	<section class="py-16 md:py-24 px-6 bg-offwhite">
		<div class="max-w-6xl mx-auto grid gap-12 lg:grid-cols-2">
			<div>
				<h2 class="font-serif t-h3 text-forest mb-8 reveal-up"><?php esc_html_e( 'Get in touch', 'goldenfern' ); ?></h2>
				<?php get_template_part( 'template-parts/contact-details' ); ?>
			</div>

			<div class="reveal-up">
				<?php
				gfw_enquiry_form(
					array(
						'id'    => 'enquire',
						'title' => __( 'Send us a message', 'goldenfern' ),
					)
				);
				?>
			</div>
		</div>
	</section>

	<?php if ( trim( get_the_content() ) ) : ?>
		<section class="py-16 px-6 bg-offwhite-alt">
			<div class="max-w-3xl mx-auto prose reveal-up"><?php the_content(); ?></div>
		</section>
	<?php endif; ?>

	<section class="bg-offwhite-alt">
		<?php if ( $gfw_map ) : ?>
			<iframe
				src="<?php echo esc_url( $gfw_map ); ?>"
				title="<?php esc_attr_e( 'Map to Golden Fern School', 'goldenfern' ); ?>"
				width="100%" height="460" style="border:0;"
				allowfullscreen loading="lazy"
				referrerpolicy="no-referrer-when-downgrade"></iframe>
		<?php endif; ?>
	</section>

	<?php
endwhile;

get_footer();
