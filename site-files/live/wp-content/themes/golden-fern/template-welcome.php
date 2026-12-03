<?php
/**
 * Template Name: Welcome (scrolling)
 *
 * The conventional scrolling landing page: hero, highlights, teasers,
 * admissions band, testimonials, gallery preview and the enquiry form.
 *
 * The spatial canvas is the front page, so this lives on its own page and is
 * linked from the canvas. It is where the trust content parents scan for
 * (curriculum, safety, ratio, admissions) is gathered in one scroll.
 *
 * @package goldenfern
 */

defined( 'ABSPATH' ) || exit;

get_header();

$hero_image  = gfw_field_image( 'hero_image', 'gfw-hero' );
$hero_video  = gfw_field( 'hero_video' );
$cta_1_url   = gfw_field( 'hero_cta_primary_url' );
$cta_2_url   = gfw_field( 'hero_cta_secondary_url' );
$admissions  = gfw_page_url( 'template-admissions.php' );
$programs_pg = gfw_page_url( 'template-programs.php' );
?>

<section class="relative min-h-[92svh] flex items-center overflow-hidden bg-forest-dark">

	<?php if ( $hero_video ) : ?>
		<video class="absolute inset-0 w-full h-full object-cover"
			autoplay muted loop playsinline
			<?php echo $hero_image ? 'poster="' . esc_url( $hero_image ) . '"' : ''; ?>>
			<source src="<?php echo esc_url( $hero_video ); ?>" type="video/mp4">
		</video>
	<?php elseif ( $hero_image ) : ?>
		<img src="<?php echo esc_url( $hero_image ); ?>" alt=""
			class="absolute inset-0 w-full h-full object-cover" fetchpriority="high">
	<?php endif; ?>

	<?php // Gradient keeps the headline readable over any photo the client picks. ?>
	<div class="absolute inset-0 bg-gradient-to-t from-forest-dark via-forest-dark/70 to-forest-dark/40"></div>

	<div class="relative z-10 max-w-6xl mx-auto px-6 py-32 w-full">
		<div class="max-w-3xl text-white">

			<?php if ( gfw_field( 'hero_eyebrow' ) ) : ?>
				<p class="eyebrow text-gold-light mb-5 hero-interactive"><?php gfw_the_field( 'hero_eyebrow' ); ?></p>
			<?php endif; ?>

			<h1 class="font-serif t-display text-balance">
				<?php
				// Split server-side so the headline is readable without JS.
				foreach ( preg_split( '/\s+/', trim( gfw_field( 'hero_title' ) ) ) as $word ) {
					printf( '<span class="hero-word inline-block">%s</span> ', esc_html( $word ) );
				}
				?>
			</h1>

			<p class="t-lead text-white/85 mt-6 max-w-xl hero-interactive"><?php gfw_the_field( 'hero_subtitle' ); ?></p>

			<div class="flex flex-wrap gap-4 mt-9 hero-interactive">
				<a href="<?php echo esc_url( $cta_1_url ? $cta_1_url : $admissions . '#enquire' ); ?>" class="btn btn-primary">
					<?php gfw_the_field( 'hero_cta_primary_text' ); ?>
				</a>
				<a href="<?php echo esc_url( $cta_2_url ? $cta_2_url : $programs_pg ); ?>" class="btn btn-outline btn-on-dark">
					<?php gfw_the_field( 'hero_cta_secondary_text' ); ?>
				</a>
			</div>
		</div>
	</div>

	<a href="#highlights" class="hero-interactive absolute bottom-8 left-1/2 -translate-x-1/2 z-10 text-white/70 hover:text-gold-light transition-colors flex flex-col items-center gap-1">
		<span class="eyebrow"><?php esc_html_e( 'Scroll', 'goldenfern' ); ?></span>
		<?php gfw_the_icon( 'chevron-down', 'w-5 h-5' ); ?>
	</a>
</section>

<?php // ---------------------------------------------------------- Highlights ?>
<section id="highlights" class="py-16 md:py-24 px-6 bg-offwhite">
	<div class="max-w-6xl mx-auto">
		<?php gfw_section_head( array( 'title' => gfw_field( 'highlights_title' ) ) ); ?>

		<div class="stagger-container grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
			<?php
			$highlights = gfw_get_items( 'gfw_highlight', 4 );
			if ( $highlights ) {
				foreach ( $highlights as $item ) {
					gfw_highlight_card( $item );
				}
			} else {
				gfw_empty_state( __( 'No highlights yet.', 'goldenfern' ), 'gfw_highlight' );
			}
			?>
		</div>
	</div>
</section>

<?php // -------------------------------------------------------- About teaser ?>
<section class="py-16 md:py-24 px-6 bg-offwhite-alt">
	<div class="max-w-6xl mx-auto grid gap-12 md:grid-cols-2 items-center">
		<div class="reveal-up">
			<?php
			gfw_media(
				array(
					'id'    => absint( gfw_field( 'about_image' ) ),
					'ratio' => 'aspect-[4/3]',
					'alt'   => gfw_field( 'about_title' ),
					'label' => '[INSERT photo: candid shot of children playing]',
				)
			);
			?>
		</div>
		<div>
			<?php
			gfw_section_head(
				array(
					'eyebrow' => gfw_field( 'about_eyebrow' ),
					'title'   => gfw_field( 'about_title' ),
					'align'   => 'left',
					'class'   => 'mb-6',
				)
			);
			?>
			<div class="reveal-up">
				<p class="text-ink/80 leading-relaxed"><?php gfw_the_field( 'about_text' ); ?></p>
				<a href="<?php echo esc_url( gfw_page_url( 'template-about.php' ) ); ?>" class="btn btn-outline mt-8">
					<?php esc_html_e( 'Read our story', 'goldenfern' ); ?>
				</a>
			</div>
		</div>
	</div>
</section>

<?php // ----------------------------------------------------- Programs teaser ?>
<section class="py-16 md:py-24 px-6 bg-offwhite">
	<div class="max-w-6xl mx-auto">
		<?php
		gfw_section_head(
			array(
				'title' => gfw_field( 'programs_title' ),
				'intro' => gfw_field( 'programs_intro' ),
			)
		);
		?>

		<div class="stagger-container grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
			<?php
			$programs = gfw_get_items( 'gfw_program', 4 );
			if ( $programs ) {
				foreach ( $programs as $program ) {
					gfw_program_card( $program, $programs_pg );
				}
			} else {
				gfw_empty_state( __( 'No programs yet.', 'goldenfern' ), 'gfw_program' );
			}
			?>
		</div>

		<div class="text-center mt-12 reveal-up">
			<a href="<?php echo esc_url( $programs_pg ); ?>" class="btn btn-outline">
				<?php esc_html_e( 'All programs in detail', 'goldenfern' ); ?>
			</a>
		</div>
	</div>
</section>

<?php // ------------------------------------------------------ Admissions band ?>
<section class="py-16 md:py-24 px-6 bg-forest text-white relative overflow-hidden">
	<div class="max-w-4xl mx-auto text-center relative z-10">
		<?php
		gfw_section_head(
			array(
				'title' => gfw_field( 'admissions_band_title' ),
				'intro' => gfw_field( 'admissions_band_text' ),
				'tone'  => 'dark',
				'class' => 'mb-8',
			)
		);
		?>
		<div class="reveal-up flex flex-wrap gap-4 justify-center">
			<a href="<?php echo esc_url( $admissions . '#enquire' ); ?>" class="btn btn-primary">
				<?php gfw_the_field( 'admissions_band_cta' ); ?>
			</a>
			<?php if ( gfw_has_option( 'phone' ) ) : ?>
				<a href="<?php echo esc_url( gfw_tel_href() ); ?>" class="btn btn-outline btn-on-dark">
					<?php gfw_the_icon( 'phone', 'w-4 h-4' ); ?>
					<?php echo esc_html( gfw_option( 'phone' ) ); ?>
				</a>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php // -------------------------------------------------------- Testimonials ?>
<section class="py-16 md:py-24 px-6 bg-offwhite-alt">
	<div class="max-w-6xl mx-auto">
		<?php gfw_section_head( array( 'title' => gfw_field( 'testimonials_title' ) ) ); ?>
		<?php get_template_part( 'template-parts/testimonials' ); ?>
	</div>
</section>

<?php // ------------------------------------------------------ Gallery preview ?>
<section class="py-16 md:py-24 px-6 bg-offwhite">
	<div class="max-w-6xl mx-auto">
		<?php gfw_section_head( array( 'title' => gfw_field( 'gallery_title' ) ) ); ?>

		<div class="stagger-container grid gap-4 grid-cols-2 md:grid-cols-4">
			<?php
			$photos = gfw_get_items( 'gfw_gallery', 8 );
			if ( $photos ) {
				foreach ( $photos as $photo ) {
					gfw_gallery_tile( $photo );
				}
			} else {
				gfw_empty_state( __( 'No photos yet.', 'goldenfern' ), 'gfw_gallery' );
			}
			?>
		</div>

		<div class="text-center mt-12 reveal-up">
			<a href="<?php echo esc_url( gfw_page_url( 'template-gallery.php' ) ); ?>" class="btn btn-outline">
				<?php esc_html_e( 'See the full gallery', 'goldenfern' ); ?>
			</a>
		</div>
	</div>
</section>

<?php // -------------------------------------------------------- Contact band ?>
<section class="py-16 md:py-24 px-6 bg-offwhite-alt">
	<div class="max-w-6xl mx-auto grid gap-12 lg:grid-cols-2">
		<div>
			<?php
			gfw_section_head(
				array(
					'title' => gfw_field( 'contact_title' ),
					'intro' => gfw_field( 'contact_text' ),
					'align' => 'left',
					'class' => 'mb-8',
				)
			);
			?>
			<?php get_template_part( 'template-parts/contact-details' ); ?>
		</div>

		<div class="reveal-up">
			<?php gfw_enquiry_form( array( 'id' => 'enquire' ) ); ?>
		</div>
	</div>
</section>

<?php
get_footer();
