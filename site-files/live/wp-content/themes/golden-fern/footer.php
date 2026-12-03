<?php if ( ! is_front_page() ) : ?>
	<?php get_template_part( 'template-parts/site-footer' ); ?>

	<?php
	/**
	 * Shared gallery lightbox. Lives in the footer rather than in
	 * template-gallery.php because two pages open it — the Gallery page and
	 * the Welcome page's gallery preview — and a second copy of a dialog id
	 * would break both. Front page excluded: it has no gallery tiles, and its
	 * body is a fixed non-scrolling viewport.
	 */
	?>
	<dialog id="lightbox" aria-label="<?php esc_attr_e( 'Photo', 'golden-fern' ); ?>">
		<img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="">
		<p class="text-white/80 text-sm text-center mt-3"></p>
		<button type="button" class="absolute top-3 right-3 text-white p-2" data-close>
			<?php gfw_the_icon( 'close', 'w-6 h-6' ); ?>
			<span class="sr-only"><?php esc_html_e( 'Close', 'golden-fern' ); ?></span>
		</button>
	</dialog>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
