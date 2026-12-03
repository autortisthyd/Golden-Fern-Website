<?php
/**
 * Program CPT — powers the tabbed age-group cards on the Programs page.
 * Fields used: title, content, featured image, menu_order (drag to reorder
 * in the admin list = tab order), plus two meta fields below.
 */

defined( 'ABSPATH' ) || exit;

function golden_fern_register_program_cpt() {
	register_post_type( 'program', array(
		'labels' => array(
			'name'          => __( 'Programs', 'golden-fern' ),
			'singular_name' => __( 'Program', 'golden-fern' ),
			'add_new_item'  => __( 'Add New Program', 'golden-fern' ),
		),
		'public'       => true,
		'has_archive'  => false,
		'menu_icon'    => 'dashicons-welcome-learn-more',
		'supports'     => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
		'rewrite'      => array( 'slug' => 'programs' ),
		'show_in_rest' => true,
	) );
}
add_action( 'init', 'golden_fern_register_program_cpt' );

function golden_fern_program_meta_box() {
	add_meta_box( 'golden_fern_program_details', __( 'Program Details', 'golden-fern' ), 'golden_fern_render_program_meta_box', 'program', 'side' );
}
add_action( 'add_meta_boxes', 'golden_fern_program_meta_box' );

function golden_fern_render_program_meta_box( $post ) {
	wp_nonce_field( 'golden_fern_save_program_meta', 'golden_fern_program_meta_nonce' );
	$age_range  = get_post_meta( $post->ID, 'age_range', true );
	$timings    = get_post_meta( $post->ID, 'timings', true );
	$class_size = get_post_meta( $post->ID, 'class_size', true );
	?>
	<p>
		<label for="age_range"><strong><?php esc_html_e( 'Age Range', 'golden-fern' ); ?></strong></label><br>
		<input type="text" id="age_range" name="age_range" class="widefat" value="<?php echo esc_attr( $age_range ); ?>" placeholder="e.g. 2.5 - 3.5 Years">
	</p>
	<p>
		<label for="timings"><strong><?php esc_html_e( 'Timings', 'golden-fern' ); ?></strong></label><br>
		<input type="text" id="timings" name="timings" class="widefat" value="<?php echo esc_attr( $timings ); ?>" placeholder="e.g. 9:00 AM - 12:00 PM">
	</p>
	<p>
		<label for="class_size"><strong><?php esc_html_e( 'Class Size', 'golden-fern' ); ?></strong></label><br>
		<input type="text" id="class_size" name="class_size" class="widefat" value="<?php echo esc_attr( $class_size ); ?>" placeholder="e.g. 15-20 students">
	</p>
	<?php
}

function golden_fern_save_program_meta( $post_id ) {
	if ( ! isset( $_POST['golden_fern_program_meta_nonce'] ) || ! wp_verify_nonce( $_POST['golden_fern_program_meta_nonce'], 'golden_fern_save_program_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array( 'age_range', 'timings', 'class_size' ) as $field ) {
		if ( isset( $_POST[ $field ] ) ) {
			update_post_meta( $post_id, $field, sanitize_text_field( $_POST[ $field ] ) );
		}
	}
}
add_action( 'save_post_program', 'golden_fern_save_program_meta' );
