<?php
/**
 * Address, phone, email, hours and the WhatsApp link.
 *
 * @package goldenfern
 */

defined( 'ABSPATH' ) || exit;

$gfw_whatsapp = gfw_whatsapp_url();
?>

<ul class="space-y-5 reveal-up">
	<li class="flex gap-4">
		<span class="text-gold shrink-0 mt-1"><?php gfw_the_icon( 'pin', 'w-5 h-5' ); ?></span>
		<span>
			<span class="block font-bold text-forest text-sm"><?php esc_html_e( 'Address', 'goldenfern' ); ?></span>
			<span class="text-ink/80"><?php echo nl2br( esc_html( gfw_option( 'address' ) ) ); ?></span>
		</span>
	</li>

	<li class="flex gap-4">
		<span class="text-gold shrink-0 mt-1"><?php gfw_the_icon( 'phone', 'w-5 h-5' ); ?></span>
		<span>
			<span class="block font-bold text-forest text-sm"><?php esc_html_e( 'Phone', 'goldenfern' ); ?></span>
			<?php if ( gfw_has_option( 'phone' ) ) : ?>
				<a href="<?php echo esc_url( gfw_tel_href() ); ?>" class="text-ink/80 hover:text-forest underline decoration-gold underline-offset-4">
					<?php echo esc_html( gfw_option( 'phone' ) ); ?>
				</a>
			<?php else : ?>
				<span class="text-ink/80"><?php echo esc_html( gfw_option( 'phone' ) ); ?></span>
			<?php endif; ?>
		</span>
	</li>

	<?php if ( gfw_has_option( 'email' ) ) : // Shown once the school's real email is set. ?>
	<li class="flex gap-4">
		<span class="text-gold shrink-0 mt-1"><?php gfw_the_icon( 'mail', 'w-5 h-5' ); ?></span>
		<span>
			<span class="block font-bold text-forest text-sm"><?php esc_html_e( 'Email', 'goldenfern' ); ?></span>
			<?php if ( gfw_has_option( 'email' ) ) : ?>
				<a href="mailto:<?php echo esc_attr( gfw_option( 'email' ) ); ?>" class="text-ink/80 hover:text-forest underline decoration-gold underline-offset-4">
					<?php echo esc_html( gfw_option( 'email' ) ); ?>
				</a>
			<?php else : ?>
				<span class="text-ink/80"><?php echo esc_html( gfw_option( 'email' ) ); ?></span>
			<?php endif; ?>
		</span>
	</li>
	<?php endif; ?>

	<li class="flex gap-4">
		<span class="text-gold shrink-0 mt-1"><?php gfw_the_icon( 'clock', 'w-5 h-5' ); ?></span>
		<span class="w-full">
			<span class="block font-bold text-forest text-sm mb-1"><?php esc_html_e( 'Office hours', 'goldenfern' ); ?></span>
			<span class="block space-y-1 text-ink/80 max-w-xs">
				<?php foreach ( gfw_hours_rows() as $gfw_row ) : ?>
					<span class="flex justify-between gap-4">
						<span><?php echo esc_html( $gfw_row[0] ); ?></span>
						<span class="text-ink/60"><?php echo esc_html( $gfw_row[1] ); ?></span>
					</span>
				<?php endforeach; ?>
			</span>
		</span>
	</li>
</ul>

<?php if ( $gfw_whatsapp ) : ?>
	<a href="<?php echo esc_url( $gfw_whatsapp ); ?>" class="btn btn-outline mt-8" target="_blank" rel="noopener noreferrer">
		<?php gfw_the_icon( 'whatsapp', 'w-5 h-5' ); ?>
		<?php esc_html_e( 'Message us on WhatsApp', 'goldenfern' ); ?>
	</a>
<?php endif; ?>
