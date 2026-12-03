<?php
/**
 * Category, tag, author and date archives.
 *
 * Needed because single.php links every post's tags here. Without it those
 * links fell through to index.php and landed on an unstyled page, which is
 * a worse first impression than not linking them at all.
 *
 * @package goldenfern
 */

defined( 'ABSPATH' ) || exit;

get_header();

// get_the_archive_title() prefixes with "Category:" / "Tag:". The prefix is
// dropped and the kind shown as an eyebrow instead, so the heading is the
// thing itself.
$gfw_kind = '';
if ( is_category() ) {
	$gfw_kind = __( 'Category', 'golden-fern' );
} elseif ( is_tag() ) {
	$gfw_kind = __( 'Tag', 'golden-fern' );
} elseif ( is_author() ) {
	$gfw_kind = __( 'Written by', 'golden-fern' );
} elseif ( is_date() ) {
	$gfw_kind = __( 'Archive', 'golden-fern' );
}

$gfw_title = wp_strip_all_tags( get_the_archive_title() );
if ( $gfw_kind ) {
	$gfw_title = trim( preg_replace( '/^[^:]+:\s*/', '', $gfw_title ) );
}
$gfw_description = wp_strip_all_tags( get_the_archive_description() );
?>

<section class="bg-offwhite-alt pt-36 pb-16 md:pt-44 md:pb-20 px-6">
	<div class="max-w-4xl mx-auto text-center reveal-up">
		<?php if ( $gfw_kind ) : ?>
			<p class="eyebrow text-forest mb-4"><?php echo esc_html( $gfw_kind ); ?></p>
		<?php endif; ?>
		<h1 class="font-serif t-h1 text-forest text-balance"><?php echo esc_html( $gfw_title ); ?></h1>
		<?php if ( $gfw_description ) : ?>
			<p class="t-lead text-ink/70 mt-5 text-balance"><?php echo esc_html( $gfw_description ); ?></p>
		<?php endif; ?>
		<?php gfw_fern_rule( 'mt-10' ); ?>
	</div>
</section>

<section class="py-16 md:py-24 px-6 bg-offwhite">
	<div class="max-w-6xl mx-auto">
		<?php if ( have_posts() ) : ?>

			<div class="stagger-container grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
				<?php
				while ( have_posts() ) :
					the_post();
					gfw_post_card();
				endwhile;
				?>
			</div>

			<?php gfw_pagination(); ?>

		<?php else : ?>
			<div class="grid">
				<?php gfw_empty_state( __( 'Nothing here yet.', 'golden-fern' ) ); ?>
			</div>
		<?php endif; ?>

		<?php
		$gfw_blog = (int) get_option( 'page_for_posts' );
		if ( $gfw_blog ) :
			?>
			<p class="text-center mt-12 reveal-up">
				<a href="<?php echo esc_url( get_permalink( $gfw_blog ) ); ?>" class="btn btn-outline">
					<?php
					/* translators: %s: the name of the blog page. */
					printf( esc_html__( 'All %s', 'golden-fern' ), esc_html( get_the_title( $gfw_blog ) ) );
					?>
				</a>
			</p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
