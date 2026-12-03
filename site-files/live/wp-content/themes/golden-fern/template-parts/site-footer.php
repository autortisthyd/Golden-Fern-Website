<?php
/**
 * Dark (forest-green) footer: contact block, two CTA cards, social icons,
 * legal links. See DESIGN.md §4 and SITEMAP.md ("Utility / footer links")
 * for why the reference's CRICOS/international-compliance links are omitted.
 */
defined( 'ABSPATH' ) || exit;

$admissions_page = get_page_by_path( 'admissions' );
$contact_page    = get_page_by_path( 'contact' );
?>
<footer class="bg-forest-green text-white py-20 px-6">
	<div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-12 mb-16">
		<div>
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo-white.png' ); ?>" width="640" height="268" class="h-20 w-auto mb-5" alt="<?php esc_attr_e( 'Golden Fern School', 'golden-fern' ); ?>">
			<p class="text-white/70 text-sm leading-relaxed"><?php esc_html_e( 'Have a question or need more information? Our team is ready to help.', 'golden-fern' ); ?></p>
			<?php if ( gfw_has_option( 'phone' ) ) : ?>
				<p class="mt-4 text-sm"><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', gfw_option( 'phone' ) ) ); ?>" class="text-white hover:text-warm-gold transition-colors"><?php esc_html_e( 'Call', 'golden-fern' ); ?> <?php echo esc_html( gfw_option( 'phone' ) ); ?></a></p>
			<?php endif; ?>
			<?php if ( $contact_page ) : ?>
				<a href="<?php echo esc_url( get_permalink( $contact_page ) ); ?>" class="inline-block mt-4 text-warm-gold text-sm font-bold uppercase tracking-wide hover:opacity-80 transition-opacity"><?php esc_html_e( 'Contact Us', 'golden-fern' ); ?> &rarr;</a>
			<?php endif; ?>
		</div>
		<div>
			<h3 class="font-serif text-2xl mb-2"><?php esc_html_e( 'Begin Your Journey', 'golden-fern' ); ?></h3>
			<p class="text-white/70 text-sm mb-4"><?php esc_html_e( "Explore our admissions process and take the next step for your child.", 'golden-fern' ); ?></p>
			<?php if ( $admissions_page ) : ?>
				<a href="<?php echo esc_url( get_permalink( $admissions_page ) ); ?>" class="text-warm-gold text-sm font-bold uppercase tracking-wide hover:opacity-80 transition-opacity"><?php esc_html_e( 'Admissions Overview', 'golden-fern' ); ?> &rarr;</a>
			<?php endif; ?>
		</div>
		<div>
			<h3 class="font-serif text-2xl mb-2"><?php esc_html_e( 'Visit the Campus', 'golden-fern' ); ?></h3>
			<p class="text-white/70 text-sm mb-4"><?php esc_html_e( 'See the classrooms, meet the teachers, and experience a day at Golden Fern.', 'golden-fern' ); ?></p>
			<a href="<?php echo esc_url( $admissions_page ? get_permalink( $admissions_page ) . '#enquire' : '#enquire' ); ?>" class="text-warm-gold text-sm font-bold uppercase tracking-wide hover:opacity-80 transition-opacity"><?php esc_html_e( 'Book a Tour', 'golden-fern' ); ?> &rarr;</a>
		</div>
	</div>

	<div class="max-w-6xl mx-auto border-t border-white/10 pt-8 flex flex-col md:flex-row justify-between items-center gap-6">
		<nav aria-label="<?php esc_attr_e( 'Social Links', 'golden-fern' ); ?>" class="flex items-center gap-3">
			<?php
			$socials = array(
				'facebook'  => gfw_has_option( 'facebook' ) ? gfw_option( 'facebook' ) : '',
				'instagram' => gfw_has_option( 'instagram' ) ? gfw_option( 'instagram' ) : '',
			);
			foreach ( $socials as $network => $url ) :
				if ( ! $url ) {
					continue;
				}
				?>
				<a href="<?php echo esc_url( $url ); ?>" class="w-9 h-9 rounded-full border border-white/20 flex items-center justify-center text-xs uppercase hover:border-warm-gold hover:text-warm-gold transition-colors" aria-label="<?php echo esc_attr( ucfirst( $network ) ); ?>">
					<?php echo esc_html( strtoupper( substr( $network, 0, 1 ) ) ); ?>
				</a>
			<?php endforeach; ?>
		</nav>

		<p class="text-white/50 text-xs"><?php printf( esc_html__( '© %d Golden Fern School. All rights reserved.', 'golden-fern' ), gmdate( 'Y' ) ); ?></p>

		<nav aria-label="<?php esc_attr_e( 'Legal', 'golden-fern' ); ?>" class="flex flex-wrap justify-center items-center gap-6 gap-y-3 text-xs text-white/50 uppercase tracking-wide">
			<?php $gfw_blog = (int) get_option( 'page_for_posts' ); ?>
			<?php if ( $gfw_blog ) : ?>
				<a href="<?php echo esc_url( get_permalink( $gfw_blog ) ); ?>" class="hover:text-warm-gold transition-colors"><?php echo esc_html( get_the_title( $gfw_blog ) ); ?></a>
			<?php endif; ?>
			<?php
			foreach ( array( 'gallery' => __( 'Gallery', 'golden-fern' ), 'events' => __( 'Events', 'golden-fern' ), 'preschool-and-play-school-nearby-areas' => __( 'Areas we serve', 'golden-fern' ), 'day-care-in-ameenpur-miyapur' => __( 'Day Care', 'golden-fern' ), 'terms-of-use' => __( 'Terms of Use', 'golden-fern' ) ) as $slug => $label ) :
				$page = get_page_by_path( $slug );
				if ( ! $page ) {
					continue;
				}
				?>
				<a href="<?php echo esc_url( get_permalink( $page ) ); ?>" class="hover:text-warm-gold transition-colors"><?php echo esc_html( $label ); ?></a>
			<?php endforeach; ?>
			<?php $privacy = get_privacy_policy_url(); ?>
			<?php if ( $privacy ) : ?>
				<a href="<?php echo esc_url( $privacy ); ?>" class="hover:text-warm-gold transition-colors"><?php esc_html_e( 'Privacy Policy', 'golden-fern' ); ?></a>
			<?php endif; ?>
		</nav>
	</div>
</footer>
