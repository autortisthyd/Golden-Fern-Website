<?php
/**
 * Search form.
 *
 * WordPress ships a default when a theme has html5 'search-form' support, but
 * it arrives with browser-default field chrome that belongs to no design
 * system. This is the same form wearing the site's own input and button.
 *
 * @package goldenfern
 */

defined( 'ABSPATH' ) || exit;

$gfw_id = wp_unique_id( 'gfw-search-' );
?>
<form role="search" method="get" class="flex gap-2" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $gfw_id ); ?>" class="sr-only">
		<?php esc_html_e( 'Search this site', 'golden-fern' ); ?>
	</label>
	<input
		type="search"
		id="<?php echo esc_attr( $gfw_id ); ?>"
		name="s"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		placeholder="<?php esc_attr_e( 'Search…', 'golden-fern' ); ?>"
		class="field flex-1"
	>
	<button type="submit" class="btn btn-primary shrink-0">
		<?php esc_html_e( 'Search', 'golden-fern' ); ?>
	</button>
</form>
