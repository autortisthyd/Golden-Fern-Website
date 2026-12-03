<?php
/**
 * Template Name: Events
 *
 * @package goldenfern
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	gfw_page_hero( get_the_title(), gfw_field( 'page_subtitle' ) );

	$gfw_events = gfw_get_events();
	?>

	<section class="py-16 md:py-24 px-6 bg-offwhite">
		<div class="max-w-6xl mx-auto">
			<?php gfw_section_head( array( 'title' => __( 'Coming up', 'goldenfern' ) ) ); ?>

			<div class="stagger-container grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
				<?php
				if ( $gfw_events['upcoming'] ) {
					foreach ( $gfw_events['upcoming'] as $gfw_event ) {
						gfw_event_card( $gfw_event );
					}
				} else {
					gfw_empty_state( __( 'Nothing scheduled just now.', 'goldenfern' ), 'gfw_event' );
				}
				?>
			</div>
		</div>
	</section>

	<?php if ( $gfw_events['past'] ) : ?>
		<section class="py-16 md:py-24 px-6 bg-offwhite-alt">
			<div class="max-w-6xl mx-auto">
				<?php gfw_section_head( array( 'title' => __( 'Past highlights', 'goldenfern' ) ) ); ?>

				<div class="stagger-container grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
					<?php foreach ( $gfw_events['past'] as $gfw_event ) : ?>
						<?php gfw_event_card( $gfw_event, true ); ?>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( trim( get_the_content() ) ) : ?>
		<section class="py-16 px-6 bg-offwhite">
			<div class="max-w-3xl mx-auto prose reveal-up"><?php the_content(); ?></div>
		</section>
	<?php endif; ?>

	<?php
endwhile;

get_footer();
