<?php
/**
 * The handful of site-wide settings that don't belong to any one page —
 * social links and the enquiry form shortcode. Native Customizer API,
 * no options-page library needed for three fields.
 */

defined( 'ABSPATH' ) || exit;

function golden_fern_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'golden_fern_options', array(
		'title'    => __( 'Golden Fern', 'golden-fern' ),
		'priority' => 30,
	) );

	$fields = array(
		'golden_fern_facebook_url'           => __( 'Facebook URL', 'golden-fern' ),
		'golden_fern_instagram_url'          => __( 'Instagram URL', 'golden-fern' ),
		'golden_fern_enquiry_form_shortcode' => __( 'Enquiry Form Shortcode', 'golden-fern' ),
		'golden_fern_address'                => __( 'Campus Address', 'golden-fern' ),
		'golden_fern_phone'                  => __( 'Phone Number', 'golden-fern' ),
		'golden_fern_email'                  => __( 'Email Address', 'golden-fern' ),
	);

	foreach ( $fields as $id => $label ) {
		$wp_customize->add_setting( $id, array( 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( $id, array(
			'section' => 'golden_fern_options',
			'label'   => $label,
			'type'    => 'text',
		) );
	}
}
add_action( 'customize_register', 'golden_fern_customize_register' );
