<?php
/**
 * Template Name: Admissions
 *
 * @package goldenfern
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	gfw_page_hero( get_the_title(), gfw_field( 'page_subtitle' ) );

	$gfw_steps = gfw_field_rows( 'steps' );
	?>

	<section class="py-16 md:py-24 px-6 bg-offwhite">
		<div class="max-w-6xl mx-auto">
			<div class="stepper-track stagger-container grid gap-10 md:grid-cols-4 relative">
				<div class="stepper-line-fill" aria-hidden="true"></div>

				<?php foreach ( $gfw_steps as $gfw_i => $gfw_step ) : ?>
					<div class="stagger-item relative">
						<div class="w-16 h-16 rounded-full bg-gold text-forest-dark font-serif text-2xl flex items-center justify-center relative z-10 mb-5">
							<?php echo esc_html( (string) ( $gfw_i + 1 ) ); ?>
						</div>
						<h2 class="font-serif text-lg text-forest mb-2"><?php echo esc_html( $gfw_step[0] ); ?></h2>
						<p class="text-sm text-ink/75"><?php echo esc_html( $gfw_step[1] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="py-16 md:py-24 px-6 bg-offwhite-alt">
		<div class="max-w-6xl mx-auto grid gap-12 md:grid-cols-2">

			<div class="reveal-up">
				<h2 class="font-serif t-h3 text-forest mb-6"><?php esc_html_e( 'Age criteria', 'goldenfern' ); ?></h2>
				<table class="w-full text-left">
					<thead>
						<tr class="border-b-2 border-forest/15">
							<th class="py-3 eyebrow text-forest"><?php esc_html_e( 'Stage', 'goldenfern' ); ?></th>
							<th class="py-3 eyebrow text-forest"><?php esc_html_e( 'Age', 'goldenfern' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( gfw_field_rows( 'age_criteria' ) as $gfw_row ) : ?>
							<tr class="border-b border-forest/10">
								<td class="py-3 font-bold text-forest"><?php echo esc_html( $gfw_row[0] ); ?></td>
								<td class="py-3 text-ink/80"><?php echo esc_html( $gfw_row[1] ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>

				<h2 class="font-serif t-h3 text-forest mt-12 mb-6"><?php esc_html_e( 'Fees', 'goldenfern' ); ?></h2>
				<div class="prose text-ink/80"><?php echo wp_kses_post( gfw_field_html( 'fees_note' ) ); ?></div>
				<a href="#enquire" class="btn btn-primary mt-6"><?php esc_html_e( 'Request the current fee structure', 'goldenfern' ); ?></a>
			</div>

			<div class="reveal-up">
				<h2 class="font-serif t-h3 text-forest mb-6"><?php esc_html_e( 'Documents required', 'goldenfern' ); ?></h2>
				<ul class="space-y-4">
					<?php foreach ( gfw_field_rows( 'documents', 1 ) as $gfw_row ) : ?>
						<li class="flex gap-3 items-start">
							<span class="text-gold shrink-0 mt-1"><?php gfw_the_icon( 'book', 'w-5 h-5' ); ?></span>
							<span class="text-ink/85"><?php echo esc_html( $gfw_row[0] ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</section>

	<?php if ( trim( get_the_content() ) ) : ?>
		<section class="py-16 px-6 bg-offwhite">
			<div class="max-w-3xl mx-auto prose reveal-up"><?php the_content(); ?></div>
		</section>
	<?php endif; ?>

	<?php get_template_part( 'template-parts/faq' ); ?>

	<section class="py-16 md:py-24 px-6 bg-offwhite">
		<div class="max-w-3xl mx-auto">
			<?php
			gfw_section_head(
				array(
					'eyebrow' => __( 'Start here', 'goldenfern' ),
					'title'   => __( 'Send us an enquiry', 'goldenfern' ),
					'intro'   => __( 'Tell us about your child and the front office will call you back to arrange a visit.', 'goldenfern' ),
					'class'   => 'mb-10',
				)
			);
			?>
			<div class="reveal-up"><?php gfw_enquiry_form( array( 'id' => 'enquire' ) ); ?></div>
		</div>
	</section>

	<?php
endwhile;

get_footer();
