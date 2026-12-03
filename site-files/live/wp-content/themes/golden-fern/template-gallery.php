<?php
/**
 * Template Name: Gallery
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
			<?php $gfw_photos = gfw_get_items( 'gfw_gallery' ); ?>

			<?php if ( $gfw_photos ) : ?>
				<div class="stagger-container masonry">
					<?php foreach ( $gfw_photos as $gfw_photo ) : ?>
						<?php gfw_gallery_tile( $gfw_photo ); ?>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<div class="grid"><?php gfw_empty_state( __( 'No photos yet.', 'goldenfern' ), 'gfw_gallery' ); ?></div>
			<?php endif; ?>
		</div>
	</section>

	<?php if ( trim( get_the_content() ) ) : ?>
		<section class="py-16 px-6 bg-offwhite-alt">
			<div class="max-w-3xl mx-auto prose reveal-up"><?php the_content(); ?></div>
		</section>
	<?php endif; ?>

	<?php
endwhile;

get_footer();
