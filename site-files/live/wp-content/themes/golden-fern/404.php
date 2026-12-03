<?php
/**
 * 404.
 *
 * @package goldenfern
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="min-h-[70svh] flex items-center px-6 bg-offwhite pt-32 pb-20">
	<div class="max-w-xl mx-auto text-center">
		<div class="flex justify-center mb-8"><?php echo gfw_fern_mark( 'w-14 h-20 opacity-40' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		<h1 class="font-serif t-h1 text-forest mb-5"><?php esc_html_e( 'This page has wandered off', 'goldenfern' ); ?></h1>
		<p class="t-lead text-ink/70 mb-9">
			<?php esc_html_e( 'The page you were looking for is not here. Let us point you back to something useful.', 'goldenfern' ); ?>
		</p>
		<div class="flex flex-wrap gap-4 justify-center">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Back to home', 'goldenfern' ); ?></a>
			<a href="<?php echo esc_url( gfw_page_url( 'template-contact.php' ) ); ?>" class="btn btn-outline"><?php esc_html_e( 'Contact us', 'goldenfern' ); ?></a>
		</div>
	</div>
</section>

<?php
get_footer();
