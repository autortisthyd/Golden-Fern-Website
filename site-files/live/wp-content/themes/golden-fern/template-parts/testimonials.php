<?php
/**
 * Testimonials carousel.
 *
 * Shows whatever the client has, topped up to three slots with empty
 * placeholders so the section reads as deliberate rather than broken while
 * real quotes are still being collected.
 *
 * @package goldenfern
 */

defined( 'ABSPATH' ) || exit;

$gfw_items  = gfw_get_items( 'gfw_testimonial' );
$gfw_blanks = max( 0, 3 - count( $gfw_items ) );
if ( ! $gfw_items ) {
	// Nothing real to show yet: no empty carousel, no placeholder cards.
	echo '<p class="text-center text-ink/75">' . esc_html__( 'Parent stories will be shared here soon.', 'goldenfern' ) . '</p>';
	return;
}
?>

<div data-carousel class="reveal-up relative">
	<div class="carousel pb-2" tabindex="0" role="region" aria-label="<?php esc_attr_e( 'Parent testimonials', 'goldenfern' ); ?>">
		<?php
		foreach ( $gfw_items as $gfw_item ) {
			gfw_testimonial_card( $gfw_item );
		}
		for ( $gfw_i = 0; $gfw_i < $gfw_blanks; $gfw_i++ ) {
			gfw_testimonial_placeholder();
		}
		?>
	</div>

	<div data-carousel-nav class="flex justify-center gap-3 mt-8">
		<button type="button" data-carousel-prev
			class="w-11 h-11 rounded-full border-2 border-forest/25 text-forest flex items-center justify-center hover:bg-forest hover:text-white hover:border-forest transition-colors">
			<?php gfw_the_icon( 'chevron-left', 'w-5 h-5' ); ?>
			<span class="sr-only"><?php esc_html_e( 'Previous testimonial', 'goldenfern' ); ?></span>
		</button>
		<button type="button" data-carousel-next
			class="w-11 h-11 rounded-full border-2 border-forest/25 text-forest flex items-center justify-center hover:bg-forest hover:text-white hover:border-forest transition-colors">
			<?php gfw_the_icon( 'chevron-right', 'w-5 h-5' ); ?>
			<span class="sr-only"><?php esc_html_e( 'Next testimonial', 'goldenfern' ); ?></span>
		</button>
	</div>

	<?php if ( ! $gfw_items && current_user_can( 'edit_posts' ) ) : ?>
		<p class="text-center text-sm text-ink/50 mt-4">
			<a class="underline" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=gfw_testimonial' ) ); ?>">
				<?php esc_html_e( 'Add your first parent testimonial', 'goldenfern' ); ?>
			</a>
		</p>
	<?php endif; ?>
</div>
