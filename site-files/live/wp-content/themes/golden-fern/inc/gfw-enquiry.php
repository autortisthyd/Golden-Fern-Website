<?php
/**
 * Enquiry form: markup, submission handling and storage.
 *
 * Every submission is written to the Enquiries list before the email is
 * attempted, so a mail failure on the host never loses a lead.
 *
 * @package goldenfern
 */

defined( 'ABSPATH' ) || exit;

/**
 * Store for submitted enquiries. Not publicly queryable, not creatable by hand.
 */
function gfw_register_enquiry_type() {
	register_post_type(
		'gfw_enquiry',
		array(
			'labels'          => array(
				'name'          => __( 'Enquiries', 'goldenfern' ),
				'singular_name' => __( 'Enquiry', 'goldenfern' ),
				'menu_name'     => __( 'Enquiries', 'goldenfern' ),
				'not_found'     => __( 'No enquiries yet.', 'goldenfern' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'show_in_rest'    => false,
			'menu_icon'       => 'dashicons-email-alt',
			'menu_position'   => 28,
			'supports'        => array( 'title' ),
			'has_archive'     => false,
			'rewrite'         => false,
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'gfw_register_enquiry_type' );

/**
 * The enquiry fields, shared by the form, the validation and the email.
 *
 * @return array<string, array<string, mixed>>
 */
function gfw_enquiry_fields() {
	return array(
		'name'    => array(
			'label'    => __( 'Parent name', 'goldenfern' ),
			'type'     => 'text',
			'required' => true,
			'auto'     => 'name',
		),
		'phone'   => array(
			'label'    => __( 'Phone', 'goldenfern' ),
			'type'     => 'tel',
			'required' => true,
			'auto'     => 'tel',
			'pattern'  => '[0-9+()\s-]{7,20}',
			'hint'     => __( 'Digits, spaces and + only.', 'goldenfern' ),
		),
		'email'   => array(
			'label'    => __( 'Email', 'goldenfern' ),
			'type'     => 'email',
			'required' => false,
			'auto'     => 'email',
		),
		'age'     => array(
			'label'    => __( "Child's age", 'goldenfern' ),
			'type'     => 'text',
			'required' => false,
			'auto'     => 'off',
		),
		'message' => array(
			'label'    => __( 'Message', 'goldenfern' ),
			'type'     => 'textarea',
			'required' => false,
			'auto'     => 'off',
		),
	);
}

/**
 * Render the enquiry form.
 *
 * @param array $args tone (light|dark), title, id.
 */
function gfw_enquiry_form( $args = array() ) {
	$a = wp_parse_args(
		$args,
		array(
			'tone'  => 'light',
			'title' => '',
			'id'    => 'enquire',
		)
	);

	$dark   = 'dark' === $a['tone'];
	$label  = $dark ? 'text-white' : 'text-forest';
	$hint   = $dark ? 'text-white/60' : 'text-ink/60';
	$fields = gfw_enquiry_fields();

	// Feedback from the redirect after a submission.
	$sent  = isset( $_GET['gfw_sent'] ) ? sanitize_key( wp_unslash( $_GET['gfw_sent'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only display flag.
	$error = isset( $_GET['gfw_error'] ) ? sanitize_key( wp_unslash( $_GET['gfw_error'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	$messages = array(
		'required' => __( 'Please add your name and a phone number so we can call you back.', 'goldenfern' ),
		'email'    => __( 'That email address does not look right. Please check it and try again.', 'goldenfern' ),
		'spam'     => __( 'We could not process that submission. Please try again.', 'goldenfern' ),
		'nonce'    => __( 'That form expired. Please reload the page and send it again.', 'goldenfern' ),
	);
	?>
	<div id="<?php echo esc_attr( $a['id'] ); ?>" class="scroll-mt-28">
		<?php if ( $a['title'] ) : ?>
			<h3 class="font-serif t-h3 <?php echo esc_attr( $label ); ?> mb-6"><?php echo esc_html( $a['title'] ); ?></h3>
		<?php endif; ?>

		<?php if ( '1' === $sent ) : ?>
			<p class="form-notice is-ok mb-6" role="status">
				<?php esc_html_e( 'Thank you. We have your enquiry and the front office will be in touch shortly.', 'goldenfern' ); ?>
			</p>
		<?php elseif ( $error ) : ?>
			<p class="form-notice is-err mb-6" role="alert">
				<?php echo esc_html( isset( $messages[ $error ] ) ? $messages[ $error ] : $messages['spam'] ); ?>
			</p>
		<?php endif; ?>

		<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" class="grid gap-5 sm:grid-cols-2">
			<input type="hidden" name="action" value="gfw_enquiry">
			<input type="hidden" name="gfw_source" value="<?php echo esc_attr( get_the_title() ); ?>">
			<input type="hidden" name="gfw_redirect" value="<?php echo esc_url( get_permalink() . '#' . $a['id'] ); ?>">
			<?php wp_nonce_field( 'gfw_enquiry', 'gfw_enquiry_nonce' ); ?>

			<p class="gfw-hp" aria-hidden="true">
				<label for="gfw-website-<?php echo esc_attr( $a['id'] ); ?>"><?php esc_html_e( 'Leave this field empty', 'goldenfern' ); ?></label>
				<input type="text" id="gfw-website-<?php echo esc_attr( $a['id'] ); ?>" name="gfw_website" tabindex="-1" autocomplete="off">
			</p>

			<?php foreach ( $fields as $key => $field ) : ?>
				<?php
				$input_id = 'gfw-' . $key . '-' . $a['id'];
				$span     = 'message' === $key || 'age' === $key ? 'sm:col-span-2' : '';
				?>
				<div class="<?php echo esc_attr( $span ); ?>">
					<label class="field-label <?php echo esc_attr( $label ); ?>" for="<?php echo esc_attr( $input_id ); ?>">
						<?php echo esc_html( $field['label'] ); ?>
						<?php if ( ! $field['required'] ) : ?>
							<span class="font-normal <?php echo esc_attr( $hint ); ?>"><?php esc_html_e( '(optional)', 'goldenfern' ); ?></span>
						<?php endif; ?>
					</label>

					<?php if ( 'textarea' === $field['type'] ) : ?>
						<textarea class="field" id="<?php echo esc_attr( $input_id ); ?>" name="gfw_<?php echo esc_attr( $key ); ?>" rows="4"></textarea>
					<?php else : ?>
						<input class="field"
							type="<?php echo esc_attr( $field['type'] ); ?>"
							id="<?php echo esc_attr( $input_id ); ?>"
							name="gfw_<?php echo esc_attr( $key ); ?>"
							autocomplete="<?php echo esc_attr( $field['auto'] ); ?>"
							<?php echo isset( $field['pattern'] ) ? 'pattern="' . esc_attr( $field['pattern'] ) . '"' : ''; ?>
							<?php echo $field['required'] ? 'required' : ''; ?>>
					<?php endif; ?>

					<?php if ( isset( $field['hint'] ) ) : ?>
						<span class="block text-xs mt-1 <?php echo esc_attr( $hint ); ?>"><?php echo esc_html( $field['hint'] ); ?></span>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>

			<?php $gfw_privacy = get_privacy_policy_url(); ?>
			<p class="sm:col-span-2 text-xs <?php echo esc_attr( $hint ); ?>"><?php esc_html_e( 'We use these details only to reply to your enquiry.', 'goldenfern' ); ?><?php if ( $gfw_privacy ) : ?> <a href="<?php echo esc_url( $gfw_privacy ); ?>" class="underline"><?php esc_html_e( 'Read our Privacy Policy', 'goldenfern' ); ?></a>.<?php endif; ?></p>

			<div class="sm:col-span-2">
				<button type="submit" class="btn btn-primary w-full sm:w-auto">
					<?php esc_html_e( 'Send Enquiry', 'goldenfern' ); ?>
				</button>
			</div>
		</form>
	</div>
	<?php
}

/**
 * Handle a submission.
 */
function gfw_handle_enquiry() {
	$redirect = isset( $_POST['gfw_redirect'] ) ? esc_url_raw( wp_unslash( $_POST['gfw_redirect'] ) ) : home_url( '/' );

	// Keep the redirect on this site so a crafted form cannot bounce a visitor
	// off to somewhere else.
	$redirect = wp_validate_redirect( $redirect, home_url( '/' ) );

	$fail = function ( $code ) use ( $redirect ) {
		wp_safe_redirect( add_query_arg( 'gfw_error', $code, remove_query_arg( 'gfw_sent', $redirect ) ) );
		exit;
	};

	if ( ! isset( $_POST['gfw_enquiry_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['gfw_enquiry_nonce'] ) ), 'gfw_enquiry' ) ) {
		$fail( 'nonce' );
	}

	// Honeypot: a real visitor never sees this field.
	if ( ! empty( $_POST['gfw_website'] ) ) {
		$fail( 'spam' );
	}

	$data = array();
	foreach ( gfw_enquiry_fields() as $key => $field ) {
		$raw = isset( $_POST[ 'gfw_' . $key ] ) ? wp_unslash( $_POST[ 'gfw_' . $key ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitised below.
		$data[ $key ] = 'textarea' === $field['type'] ? sanitize_textarea_field( $raw ) : sanitize_text_field( $raw );
	}

	if ( '' === trim( $data['name'] ) || '' === trim( $data['phone'] ) ) {
		$fail( 'required' );
	}
	if ( '' !== $data['email'] && ! is_email( $data['email'] ) ) {
		$fail( 'email' );
	}

	$source = isset( $_POST['gfw_source'] ) ? sanitize_text_field( wp_unslash( $_POST['gfw_source'] ) ) : '';

	$lines = array(
		__( 'Parent name', 'goldenfern' ) . ': ' . $data['name'],
		__( 'Phone', 'goldenfern' ) . ': ' . $data['phone'],
		__( 'Email', 'goldenfern' ) . ': ' . ( $data['email'] ? $data['email'] : '-' ),
		__( "Child's age", 'goldenfern' ) . ': ' . ( $data['age'] ? $data['age'] : '-' ),
		'',
		__( 'Message', 'goldenfern' ) . ':',
		$data['message'] ? $data['message'] : '-',
		'',
		__( 'Sent from', 'goldenfern' ) . ': ' . ( $source ? $source : home_url( '/' ) ),
		__( 'Received', 'goldenfern' ) . ': ' . current_time( 'j F Y, g:i a' ),
	);
	$body = implode( "\n", $lines );

	// Save first. If wp_mail fails on this host the lead is still in the admin.
	$post_id = wp_insert_post(
		array(
			'post_type'    => 'gfw_enquiry',
			'post_status'  => 'private',
			/* translators: 1: parent name, 2: phone number. */
			'post_title'   => sprintf( __( '%1$s - %2$s', 'goldenfern' ), $data['name'], $data['phone'] ),
			'post_content' => $body,
		),
		true
	);

	if ( ! is_wp_error( $post_id ) ) {
		foreach ( $data as $key => $value ) {
			update_post_meta( $post_id, '_gfw_' . $key, $value );
		}
		update_post_meta( $post_id, '_gfw_source', $source );
	}

	$to = gfw_option( 'enquiry_recipient' );
	if ( ! is_email( $to ) ) {
		$to = get_option( 'admin_email' );
	}

	wp_mail(
		$to,
		/* translators: %s: parent name. */
		sprintf( __( 'New enquiry from %s', 'goldenfern' ), $data['name'] ),
		$body,
		array_filter(
			array(
				'Content-Type: text/plain; charset=UTF-8',
				$data['email'] ? 'Reply-To: ' . $data['email'] : '',
			)
		)
	);

	wp_safe_redirect( add_query_arg( 'gfw_sent', '1', remove_query_arg( 'gfw_error', $redirect ) ) );
	exit;
}
add_action( 'admin_post_nopriv_gfw_enquiry', 'gfw_handle_enquiry' );
add_action( 'admin_post_gfw_enquiry', 'gfw_handle_enquiry' );

/**
 * Show the submitted details on the enquiry edit screen.
 */
function gfw_enquiry_meta_box() {
	add_meta_box(
		'gfw-enquiry-detail',
		__( 'Enquiry', 'goldenfern' ),
		function ( $post ) {
			$fields = gfw_enquiry_fields();
			echo '<table class="widefat striped"><tbody>';
			foreach ( $fields as $key => $field ) {
				printf(
					'<tr><th style="width:12em;">%s</th><td>%s</td></tr>',
					esc_html( $field['label'] ),
					nl2br( esc_html( (string) get_post_meta( $post->ID, '_gfw_' . $key, true ) ) )
				);
			}
			printf(
				'<tr><th>%s</th><td>%s</td></tr>',
				esc_html__( 'Sent from', 'goldenfern' ),
				esc_html( (string) get_post_meta( $post->ID, '_gfw_source', true ) )
			);
			echo '</tbody></table>';
		},
		'gfw_enquiry',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_gfw_enquiry', 'gfw_enquiry_meta_box' );
