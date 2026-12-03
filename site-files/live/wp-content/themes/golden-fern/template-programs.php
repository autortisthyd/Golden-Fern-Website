<?php
/**
 * Template Name: Programs
 *
 * @package goldenfern
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	gfw_page_hero( get_the_title(), gfw_field( 'page_subtitle' ) );

	$gfw_programs = gfw_get_items( 'gfw_program' );
	?>

	<section class="py-16 md:py-24 px-6 bg-offwhite">
		<div class="max-w-6xl mx-auto">
			<?php if ( $gfw_programs ) : ?>

				<div class="flex flex-wrap justify-center gap-2 mb-12 reveal-up" role="tablist"
					aria-label="<?php esc_attr_e( 'Programs', 'goldenfern' ); ?>">
					<?php foreach ( $gfw_programs as $gfw_i => $gfw_program ) : ?>
						<button type="button"
							role="tab"
							id="tab-<?php echo esc_attr( $gfw_program->ID ); ?>"
							aria-controls="panel-<?php echo esc_attr( $gfw_program->ID ); ?>"
							aria-selected="<?php echo 0 === $gfw_i ? 'true' : 'false'; ?>"
							tabindex="<?php echo 0 === $gfw_i ? '0' : '-1'; ?>"
							class="px-6 py-3 rounded-full font-bold text-sm transition-colors border-2 border-forest/15
								aria-selected:bg-forest aria-selected:text-white aria-selected:border-forest
								hover:border-forest/40">
							<?php echo esc_html( get_the_title( $gfw_program ) ); ?>
						</button>
					<?php endforeach; ?>
				</div>

				<?php foreach ( $gfw_programs as $gfw_i => $gfw_program ) : ?>
					<?php $gfw_age = get_post_meta( $gfw_program->ID, '_gfw_age_range', true ); ?>
					<div role="tabpanel"
						id="panel-<?php echo esc_attr( $gfw_program->ID ); ?>"
						aria-labelledby="tab-<?php echo esc_attr( $gfw_program->ID ); ?>"
						tabindex="0"
						<?php echo 0 === $gfw_i ? '' : 'hidden'; ?>>

						<div class="grid gap-10 md:grid-cols-2 items-center">
							<?php gfw_post_media( $gfw_program->ID, array( 'ratio' => 'aspect-[4/3]' ) ); ?>

							<div>
								<?php if ( $gfw_age ) : ?>
									<p class="eyebrow text-forest mb-3"><?php echo esc_html( $gfw_age ); ?></p>
								<?php endif; ?>
								<h2 class="font-serif t-h2 text-forest mb-5"><?php echo esc_html( get_the_title( $gfw_program ) ); ?></h2>
								<div class="prose text-ink/80">
									<?php echo wp_kses_post( apply_filters( 'the_content', get_the_content( null, false, $gfw_program ) ) ); ?>
								</div>
								<a href="<?php echo esc_url( gfw_page_url( 'template-admissions.php' ) . '#enquire' ); ?>" class="btn btn-primary mt-8">
									<?php esc_html_e( 'Enquire about this program', 'goldenfern' ); ?>
								</a>
								<?php
								// Same slug as the program's own page (single-program.php).
								$gfw_detail = get_posts( array( 'post_type' => 'program', 'name' => $gfw_program->post_name, 'post_status' => 'publish', 'posts_per_page' => 1 ) );
								if ( $gfw_detail ) :
									?>
									<p class="mt-6">
										<a href="<?php echo esc_url( get_permalink( $gfw_detail[0] ) ); ?>" class="text-forest font-bold">
											<?php
											/* translators: %s: program name. */
											echo esc_html( sprintf( __( 'More about %s in Miyapur', 'goldenfern' ), get_the_title( $gfw_program ) ) );
											?>
										</a>
									</p>
								<?php endif; ?>
							</div>
						</div>
					</div>
				<?php endforeach; ?>

			<?php else : ?>
				<div class="grid"><?php gfw_empty_state( __( 'No programs yet.', 'goldenfern' ), 'gfw_program' ); ?></div>
			<?php endif; ?>
		</div>
	</section>

	<section class="py-16 md:py-24 px-6 bg-forest text-white">
		<div class="max-w-3xl mx-auto text-center">
			<?php
			gfw_section_head(
				array(
					'title' => gfw_field( 'curriculum_title' ),
					'tone'  => 'dark',
					'class' => 'mb-6',
				)
			);
			?>
			<div class="reveal-up prose text-white/80 t-lead">
				<?php echo wp_kses_post( gfw_field_html( 'curriculum_text' ) ); ?>
			</div>
		</div>
	</section>

	<section class="py-16 md:py-24 px-6 bg-offwhite-alt">
		<div class="max-w-3xl mx-auto">
			<?php gfw_section_head( array( 'title' => gfw_field( 'day_title' ) ) ); ?>

			<ol class="stagger-container space-y-6">
				<?php foreach ( gfw_field_rows( 'day_schedule' ) as $gfw_row ) : ?>
					<li class="stagger-item timeline-item">
						<p class="eyebrow text-forest"><?php echo esc_html( $gfw_row[0] ); ?></p>
						<p class="text-ink/85 mt-1"><?php echo esc_html( $gfw_row[1] ); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</section>

	<?php if ( trim( get_the_content() ) ) : ?>
		<section class="py-16 md:py-24 px-6 bg-offwhite">
			<div class="max-w-3xl mx-auto prose reveal-up"><?php the_content(); ?></div>
		</section>
	<?php endif; ?>

	<?php
endwhile;

get_footer();
