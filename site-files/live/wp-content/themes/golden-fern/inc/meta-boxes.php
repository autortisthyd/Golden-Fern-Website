<?php
/**
 * The theme's entire one-off custom-fields footprint: the founder/principal
 * message shown on the About page. Everything else editable lives in core
 * fields (title/content/featured image) or the Program/Facility CPTs.
 */

defined( 'ABSPATH' ) || exit;

function golden_fern_founder_meta_box() {
	$about_page = get_page_by_path( 'about' );
	if ( ! $about_page ) {
		return;
	}
	add_meta_box( 'golden_fern_founder', __( "Founder's Message", 'golden-fern' ), 'golden_fern_render_founder_meta_box', 'page', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'golden_fern_founder_meta_box' );

function golden_fern_render_founder_meta_box( $post ) {
	if ( 'about' !== $post->post_name ) {
		return;
	}
	wp_nonce_field( 'golden_fern_save_founder_meta', 'golden_fern_founder_meta_nonce' );
	$name    = get_post_meta( $post->ID, 'founder_name', true );
	$title   = get_post_meta( $post->ID, 'founder_title', true );
	$message = get_post_meta( $post->ID, 'founder_message', true );
	?>
	<p>
		<label for="founder_name"><strong><?php esc_html_e( 'Name', 'golden-fern' ); ?></strong></label><br>
		<input type="text" id="founder_name" name="founder_name" class="widefat" value="<?php echo esc_attr( $name ); ?>">
	</p>
	<p>
		<label for="founder_title"><strong><?php esc_html_e( 'Title', 'golden-fern' ); ?></strong></label><br>
		<input type="text" id="founder_title" name="founder_title" class="widefat" value="<?php echo esc_attr( $title ); ?>" placeholder="e.g. Founder & Principal">
	</p>
	<p>
		<label for="founder_message"><strong><?php esc_html_e( 'Message', 'golden-fern' ); ?></strong></label><br>
		<textarea id="founder_message" name="founder_message" class="widefat" rows="5"><?php echo esc_textarea( $message ); ?></textarea>
	</p>
	<?php
}

function golden_fern_save_founder_meta( $post_id ) {
	if ( ! isset( $_POST['golden_fern_founder_meta_nonce'] ) || ! wp_verify_nonce( $_POST['golden_fern_founder_meta_nonce'], 'golden_fern_save_founder_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_page', $post_id ) ) {
		return;
	}
	foreach ( array( 'founder_name', 'founder_title' ) as $field ) {
		if ( isset( $_POST[ $field ] ) ) {
			update_post_meta( $post_id, $field, sanitize_text_field( $_POST[ $field ] ) );
		}
	}
	if ( isset( $_POST['founder_message'] ) ) {
		update_post_meta( $post_id, 'founder_message', sanitize_textarea_field( $_POST['founder_message'] ) );
	}
}
add_action( 'save_post_page', 'golden_fern_save_founder_meta' );
