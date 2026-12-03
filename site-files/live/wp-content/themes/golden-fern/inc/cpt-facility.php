<?php
/**
 * Facility CPT — powers the campus grid on the Facilities page.
 * Title + content + featured image is all this needs; menu_order drives
 * the grid sequence (drag to reorder in the admin list).
 */

defined( 'ABSPATH' ) || exit;

function golden_fern_register_facility_cpt() {
	register_post_type( 'facility', array(
		'labels' => array(
			'name'          => __( 'Facilities', 'golden-fern' ),
			'singular_name' => __( 'Facility', 'golden-fern' ),
			'add_new_item'  => __( 'Add New Facility', 'golden-fern' ),
		),
		'public'       => true,
		'has_archive'  => false,
		'menu_icon'    => 'dashicons-building',
		'supports'     => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
		'rewrite'      => array( 'slug' => 'facilities' ),
		'show_in_rest' => true,
	) );
}
add_action( 'init', 'golden_fern_register_facility_cpt' );
