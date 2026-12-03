<?php
/**
 * Event CPT — Open House, Orientation Day, Annual Day, festival celebrations.
 * A real recurring, dated content type (unlike Testimonials/Facilities,
 * events need a date to sort/split upcoming vs. past), so unlike the rest
 * of the theme's meta this earns a dedicated field rather than living in
 * post content.
 */

defined( 'ABSPATH' ) || exit;

function golden_fern_register_event_cpt() {
	register_post_type( 'gf_event', array(
		'labels' => array(
			'name'          => __( 'Events', 'golden-fern' ),
			'singular_name' => __( 'Event', 'golden-fern' ),
			'add_new_item'  => __( 'Add New Event', 'golden-fern' ),
		),
		'public'       => true,
		'has_archive'  => false,
		'menu_icon'    => 'dashicons-calendar-alt',
		'supports'     => array( 'title', 'editor', 'thumbnail' ),
		'rewrite'      => array( 'slug' => 'events' ),
		'show_in_rest' => true,
	) );
}
add_action( 'init', 'golden_fern_register_event_cpt' );

function golden_fern_event_meta_box() {
	add_meta_box( 'golden_fern_event_date', __( 'Event Date', 'golden-fern' ), 'golden_fern_render_event_meta_box', 'gf_event', 'side', 'high' );
}
add_action( 'add_meta_boxes', 'golden_fern_event_meta_box' );

function golden_fern_render_event_meta_box( $post ) {
	wp_nonce_field( 'golden_fern_save_event_meta', 'golden_fern_event_meta_nonce' );
	$event_date = get_post_meta( $post->ID, 'event_date', true );
	?>
	<p>
		<label for="event_date"><strong><?php esc_html_e( 'Date', 'golden-fern' ); ?></strong></label><br>
		<input type="date" id="event_date" name="event_date" class="widefat" value="<?php echo esc_attr( $event_date ); ?>">
	</p>
	<?php
}

function golden_fern_save_event_meta( $post_id ) {
	if ( ! isset( $_POST['golden_fern_event_meta_nonce'] ) || ! wp_verify_nonce( $_POST['golden_fern_event_meta_nonce'], 'golden_fern_save_event_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['event_date'] ) ) {
		update_post_meta( $post_id, 'event_date', sanitize_text_field( $_POST['event_date'] ) );
	}
}
add_action( 'save_post_gf_event', 'golden_fern_save_event_meta' );
