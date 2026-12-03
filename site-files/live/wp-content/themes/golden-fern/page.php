<?php
/**
 * Default page - used by Privacy, Terms and anything the client adds.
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
		<div class="max-w-3xl mx-auto prose reveal-up">
			<?php
			the_content();

			wp_link_pages(
				array(
					'before' => '<nav class="mt-10 flex gap-3">',
					'after'  => '</nav>',
				)
			);
			?>
		</div>
	</section>

	<?php
endwhile;

get_footer();
