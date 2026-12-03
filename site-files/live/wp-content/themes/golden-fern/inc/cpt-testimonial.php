<?php
/**
 * Testimonial CPT — shown as a homepage section, not a standalone page
 * (see SITEMAP.md). Title = short internal label, content = the quote,
 * one meta field for the attribution line.
 */

defined( 'ABSPATH' ) || exit;

function golden_fern_register_testimonial_cpt() {
	register_post_type( 'testimonial', array(
		'labels' => array(
			'name'          => __( 'Testimonials', 'golden-fern' ),
			'singular_name' => __( 'Testimonial', 'golden-fern' ),
			'add_new_item'  => __( 'Add New Testimonial', 'golden-fern' ),
		),
		'public'       => true,
		'has_archive'  => false,
		'menu_icon'    => 'dashicons-format-quote',
		'supports'     => array( 'title', 'editor', 'page-attributes' ),
		'rewrite'      => false,
		'show_in_rest' => true,
	) );
}
add_action( 'init', 'golden_fern_register_testimonial_cpt' );

function golden_fern_testimonial_meta_box() {
	add_meta_box( 'golden_fern_testimonial_author', __( 'Attribution', 'golden-fern' ), 'golden_fern_render_testimonial_meta_box', 'testimonial', 'side' );
}
add_action( 'add_meta_boxes', 'golden_fern_testimonial_meta_box' );

function golden_fern_render_testimonial_meta_box( $post ) {
	wp_nonce_field( 'golden_fern_save_testimonial_meta', 'golden_fern_testimonial_meta_nonce' );
	$author = get_post_meta( $post->ID, 'testimonial_author', true );
	?>
	<p>
		<label for="testimonial_author"><strong><?php esc_html_e( 'From', 'golden-fern' ); ?></strong></label><br>
		<input type="text" id="testimonial_author" name="testimonial_author" class="widefat" value="<?php echo esc_attr( $author ); ?>" placeholder="e.g. Parent of a UKG student">
	</p>
	<?php
}

function golden_fern_save_testimonial_meta( $post_id ) {
	if ( ! isset( $_POST['golden_fern_testimonial_meta_nonce'] ) || ! wp_verify_nonce( $_POST['golden_fern_testimonial_meta_nonce'], 'golden_fern_save_testimonial_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['testimonial_author'] ) ) {
		update_post_meta( $post_id, 'testimonial_author', sanitize_text_field( $_POST['testimonial_author'] ) );
	}
}
add_action( 'save_post_testimonial', 'golden_fern_save_testimonial_meta' );
