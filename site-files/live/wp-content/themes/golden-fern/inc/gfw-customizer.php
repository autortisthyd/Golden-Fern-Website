<?php
/**
 * Customizer - the school's global details.
 *
 * One schema array drives the controls, the sanitising and the defaults, so
 * adding a global setting is a single entry here.
 *
 * @package goldenfern
 */

defined( 'ABSPATH' ) || exit;

/**
 * Global settings schema.
 *
 * Types: text | textarea | email | tel | url
 *
 * @return array<string, array<string, string>>
 */
function gfw_option_schema() {
	return array(
		'address'  => array(
			'label'   => __( 'Street address', 'goldenfern' ),
			'type'    => 'textarea',
			'default' => "Plot #23, Potluri Bhawan, Virginia's Garden Paradise, Road No. 2, Srivani Nagar,\nBesides Coca-Cola, Ameenpur,\nMiyapur, Hyderabad, Telangana 502032",
			'section' => 'gfw_contact',
		),
		'phone'    => array(
			'label'   => __( 'Phone number', 'goldenfern' ),
			'type'    => 'tel',
			'default' => '+91 99122 12382',
			'section' => 'gfw_contact',
			'help'    => __( 'Shown as a click-to-call link. Include the country code, for example +91 98765 43210.', 'goldenfern' ),
		),
		'whatsapp' => array(
			'label'   => __( 'WhatsApp number', 'goldenfern' ),
			'type'    => 'text',
			'default' => '917995122230',
			'section' => 'gfw_contact',
			'help'    => __( 'Digits only, including the country code, for example 919876543210. Leave blank to hide the WhatsApp button.', 'goldenfern' ),
		),
		'whatsapp_message' => array(
			'label'   => __( 'WhatsApp opening message', 'goldenfern' ),
			'type'    => 'text',
			'default' => __( 'Hello, I would like to know more about admissions at Golden Fern School.', 'goldenfern' ),
			'section' => 'gfw_contact',
		),
		'email'    => array(
			'label'   => __( 'Public email address', 'goldenfern' ),
			'type'    => 'email',
			'default' => '[INSERT email]',
			'section' => 'gfw_contact',
		),
		'hours'    => array(
			'label'   => __( 'Office hours', 'goldenfern' ),
			'type'    => 'textarea',
			'default' => "Monday to Friday | 9:00 AM - 4:00 PM\nSaturday | 9:00 AM - 12:00 PM\nSunday | Closed",
			'section' => 'gfw_contact',
			'help'    => __( 'One line per row, written as: days | hours', 'goldenfern' ),
		),

		'enquiry_recipient' => array(
			'label'   => __( 'Send enquiries to', 'goldenfern' ),
			'type'    => 'email',
			'default' => '',
			'section' => 'gfw_forms',
			'help'    => __( 'Where the enquiry form is emailed. Leave blank to use the site admin address. Every enquiry is also saved under Enquiries in the dashboard, so nothing is lost if email fails.', 'goldenfern' ),
		),

		'facebook'  => array(
			'label'   => __( 'Facebook URL', 'goldenfern' ),
			'type'    => 'url',
			'default' => '',
			'section' => 'gfw_social',
		),
		'instagram' => array(
			'label'   => __( 'Instagram URL', 'goldenfern' ),
			'type'    => 'url',
			'default' => 'https://www.instagram.com/goldenfernschool_miyapur/',
			'section' => 'gfw_social',
		),
		'youtube'   => array(
			'label'   => __( 'YouTube URL', 'goldenfern' ),
			'type'    => 'url',
			'default' => '',
			'section' => 'gfw_social',
		),

		'footer_tagline' => array(
			'label'   => __( 'Footer tagline', 'goldenfern' ),
			'type'    => 'textarea',
			'default' => __( 'A nurturing early-years school where curiosity is the curriculum.', 'goldenfern' ),
			'section' => 'gfw_footer',
		),
		'footer_copyright' => array(
			'label'   => __( 'Copyright line', 'goldenfern' ),
			'type'    => 'text',
			'default' => '',
			'section' => 'gfw_footer',
			'help'    => __( 'Leave blank to show "(c) [current year] [site name]. All rights reserved."', 'goldenfern' ),
		),
	);
}

/**
 * Read a global setting, falling back to its schema default.
 *
 * @param string $key Setting key.
 * @return string
 */
function gfw_option( $key ) {
	$schema  = gfw_option_schema();
	$default = isset( $schema[ $key ]['default'] ) ? $schema[ $key ]['default'] : '';
	return (string) get_theme_mod( 'gfw_' . $key, $default );
}

/**
 * True when a setting holds real content rather than an unfilled placeholder.
 *
 * @param string $key Setting key.
 * @return bool
 */
function gfw_has_option( $key ) {
	$value = trim( gfw_option( $key ) );
	return '' !== $value && false === strpos( $value, '[INSERT' );
}

/**
 * Register the Customizer panel.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function gfw_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'gfw_school',
		array(
			'title'       => __( 'School details', 'goldenfern' ),
			'description' => __( 'Contact details, social links and footer text used across every page.', 'goldenfern' ),
			'priority'    => 20,
		)
	);

	$sections = array(
		'gfw_contact' => __( 'Contact and address', 'goldenfern' ),
		'gfw_forms'   => __( 'Enquiry form', 'goldenfern' ),
		'gfw_social'  => __( 'Social links', 'goldenfern' ),
		'gfw_footer'  => __( 'Footer', 'goldenfern' ),
	);

	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section(
			$id,
			array(
				'title' => $title,
				'panel' => 'gfw_school',
			)
		);
	}

	foreach ( gfw_option_schema() as $key => $field ) {
		$sanitize = 'sanitize_text_field';
		$control  = 'text';

		switch ( $field['type'] ) {
			case 'textarea':
				$sanitize = 'sanitize_textarea_field';
				$control  = 'textarea';
				break;
			case 'email':
				$sanitize = 'sanitize_email';
				$control  = 'email';
				break;
			case 'url':
				$sanitize = 'esc_url_raw';
				$control  = 'url';
				break;
			case 'tel':
				$control = 'tel';
				break;
		}

		$wp_customize->add_setting(
			'gfw_' . $key,
			array(
				'default'           => $field['default'],
				'sanitize_callback' => $sanitize,
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			'gfw_' . $key,
			array(
				'label'       => $field['label'],
				'description' => isset( $field['help'] ) ? $field['help'] : '',
				'section'     => $field['section'],
				'type'        => $control,
			)
		);
	}
}
add_action( 'customize_register', 'gfw_customize_register' );
