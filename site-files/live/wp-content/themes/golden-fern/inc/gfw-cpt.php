<?php
/**
 * Content types the client manages themselves.
 *
 * Seven lists, all core register_post_type - no plugin. Each one leans on the
 * built-in title, editor and featured image wherever it can; the extra fields
 * reuse the meta box system in fields.php via the gfw_field_schema filter.
 *
 * @package goldenfern
 */

defined( 'ABSPATH' ) || exit;

/**
 * Definitions for every theme content type.
 *
 * @return array<string, array<string, mixed>>
 */
function gfw_post_types() {
	return array(
		'gfw_program'     => array(
			'singular' => __( 'Program', 'goldenfern' ),
			'plural'   => __( 'Programs', 'goldenfern' ),
			'icon'     => 'dashicons-welcome-learn-more',
			'supports' => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			'position' => 21,
		),
		'gfw_highlight'   => array(
			'singular' => __( 'Highlight', 'goldenfern' ),
			'plural'   => __( 'Highlights', 'goldenfern' ),
			'icon'     => 'dashicons-star-filled',
			'supports' => array( 'title', 'page-attributes' ),
			'position' => 22,
		),
		'gfw_facility'    => array(
			'singular' => __( 'Facility', 'goldenfern' ),
			'plural'   => __( 'Facilities', 'goldenfern' ),
			'icon'     => 'dashicons-building',
			'supports' => array( 'title', 'thumbnail', 'page-attributes' ),
			'position' => 23,
		),
		'gfw_team'        => array(
			'singular' => __( 'Team Member', 'goldenfern' ),
			'plural'   => __( 'Team', 'goldenfern' ),
			'icon'     => 'dashicons-groups',
			'supports' => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			'position' => 24,
		),
		'gfw_gallery'     => array(
			'singular' => __( 'Gallery Item', 'goldenfern' ),
			'plural'   => __( 'Gallery', 'goldenfern' ),
			'icon'     => 'dashicons-format-gallery',
			'supports' => array( 'title', 'thumbnail', 'page-attributes' ),
			'position' => 25,
		),
		'gfw_event'       => array(
			'singular' => __( 'Event', 'goldenfern' ),
			'plural'   => __( 'Events', 'goldenfern' ),
			'icon'     => 'dashicons-calendar-alt',
			'supports' => array( 'title', 'editor', 'thumbnail' ),
			'position' => 26,
		),
		'gfw_canvas_card' => array(
			'singular' => __( 'Canvas Card', 'goldenfern' ),
			'plural'   => __( 'Canvas Cards', 'goldenfern' ),
			'icon'     => 'dashicons-screenoptions',
			'supports' => array( 'title', 'thumbnail', 'page-attributes' ),
			'position' => 20,
		),
		'gfw_testimonial' => array(
			'singular' => __( 'Testimonial', 'goldenfern' ),
			'plural'   => __( 'Testimonials', 'goldenfern' ),
			'icon'     => 'dashicons-format-quote',
			'supports' => array( 'title', 'editor', 'page-attributes' ),
			'position' => 27,
		),
	);
}

/**
 * Register the content types.
 */
function gfw_register_post_types() {
	foreach ( gfw_post_types() as $slug => $type ) {
		$labels = array(
			'name'               => $type['plural'],
			'singular_name'      => $type['singular'],
			/* translators: %s: singular content type name. */
			'add_new_item'       => sprintf( __( 'Add %s', 'goldenfern' ), $type['singular'] ),
			/* translators: %s: singular content type name. */
			'edit_item'          => sprintf( __( 'Edit %s', 'goldenfern' ), $type['singular'] ),
			/* translators: %s: plural content type name. */
			'all_items'          => sprintf( __( 'All %s', 'goldenfern' ), $type['plural'] ),
			/* translators: %s: plural content type name. */
			'search_items'       => sprintf( __( 'Search %s', 'goldenfern' ), $type['plural'] ),
			/* translators: %s: plural content type name. */
			'not_found'          => sprintf( __( 'No %s yet.', 'goldenfern' ), strtolower( $type['plural'] ) ),
			'menu_name'          => $type['plural'],
		);

		register_post_type(
			$slug,
			array(
				'labels'          => $labels,
				'public'          => false,
				'show_ui'         => true,
				'show_in_menu'    => true,
				'show_in_rest'    => true,
				'menu_icon'       => $type['icon'],
				'menu_position'   => $type['position'],
				'supports'        => $type['supports'],
				'has_archive'     => false,
				'rewrite'         => false,
				'capability_type' => 'post',
				'hierarchical'    => false,
			)
		);
	}
}
add_action( 'init', 'gfw_register_post_types' );

/**
 * Extra fields for the content types, merged into the shared field schema.
 *
 * @param array $schema Existing schema.
 * @return array
 */
function gfw_cpt_fields( $schema ) {
	$schema['gfw_program'] = array(
		array(
			'key'   => 'age_range',
			'label' => __( 'Age range', 'goldenfern' ),
			'type'  => 'text',
			'help'  => __( 'For example: 2 to 3 years', 'goldenfern' ),
		),
		array(
			'key'   => 'blurb',
			'label' => __( 'One-line summary', 'goldenfern' ),
			'type'  => 'textarea',
			'help'  => __( 'Used on the homepage and the programs list. The main editor below is shown on the full program.', 'goldenfern' ),
		),
	);

	$schema['gfw_highlight'] = array(
		array(
			'key'   => 'blurb',
			'label' => __( 'One-line summary', 'goldenfern' ),
			'type'  => 'textarea',
		),
	);

	$schema['gfw_facility'] = array(
		array(
			'key'   => 'blurb',
			'label' => __( 'Short description', 'goldenfern' ),
			'type'  => 'textarea',
		),
	);

	$schema['gfw_team'] = array(
		array(
			'key'   => 'role',
			'label' => __( 'Role', 'goldenfern' ),
			'type'  => 'text',
			'help'  => __( 'For example: Lead Teacher, Nursery', 'goldenfern' ),
		),
		array(
			'key'   => 'qualification',
			'label' => __( 'Qualification', 'goldenfern' ),
			'type'  => 'text',
		),
	);

	$schema['gfw_gallery'] = array(
		array(
			'key'   => 'caption',
			'label' => __( 'Caption', 'goldenfern' ),
			'type'  => 'text',
			'help'  => __( 'Optional. The title is used as the image alt text, so describe what is in the photo.', 'goldenfern' ),
		),
	);

	$schema['gfw_event'] = array(
		array(
			'key'   => 'event_date',
			'label' => __( 'Date', 'goldenfern' ),
			'type'  => 'date',
			'help'  => __( 'Events on or after today show under Upcoming; earlier ones move to Past automatically.', 'goldenfern' ),
		),
		array(
			'key'   => 'event_time',
			'label' => __( 'Time', 'goldenfern' ),
			'type'  => 'text',
			'help'  => __( 'For example: 9:00 AM to 12:00 PM', 'goldenfern' ),
		),
		array(
			'key'   => 'location',
			'label' => __( 'Location', 'goldenfern' ),
			'type'  => 'text',
		),
	);

	$schema['gfw_canvas_card'] = array(
		array(
			'key'   => 'kicker',
			'label' => __( 'Kicker', 'goldenfern' ),
			'type'  => 'text',
			'help'  => __( 'Small label above the title, for example: School Life', 'goldenfern' ),
		),
		array(
			'key'   => 'description',
			'label' => __( 'Description', 'goldenfern' ),
			'type'  => 'textarea',
			'help'  => __( 'A few sentences. If you fill this in, clicking the card opens a pop-up with the photo, the title and this text, instead of jumping straight to a page.', 'goldenfern' ),
		),
		array(
			'key'   => 'date',
			'label' => __( 'Date', 'goldenfern' ),
			'type'  => 'text',
			'help'  => __( 'Optional, for event cards. Free text, for example: 14 November 2026, or Every Friday.', 'goldenfern' ),
		),
		array(
			'key'   => 'link',
			'label' => __( 'Links to', 'goldenfern' ),
			'type'  => 'url',
			'help'  => __( 'The page this card opens. With a description above, this becomes the pop-up\'s button instead. Leave both blank to make the card decorative.', 'goldenfern' ),
		),
		array(
			'key'     => 'size',
			'label'   => __( 'Card size', 'goldenfern' ),
			'type'    => 'select',
			'default' => 'medium',
			'options' => array(
				'small'  => __( 'Small', 'goldenfern' ),
				'medium' => __( 'Medium', 'goldenfern' ),
				'large'  => __( 'Large', 'goldenfern' ),
				'tall'   => __( 'Tall', 'goldenfern' ),
			),
			'help'    => __( 'Mixing sizes is what makes the canvas feel alive. Order the cards with the Order field below.', 'goldenfern' ),
		),
	);

	$schema['gfw_testimonial'] = array(
		array(
			'key'   => 'relation',
			'label' => __( 'Relationship', 'goldenfern' ),
			'type'  => 'text',
			'help'  => __( 'For example: Parent of Aarav, Nursery', 'goldenfern' ),
		),
	);

	return $schema;
}
add_filter( 'gfw_field_schema', 'gfw_cpt_fields' );

/**
 * Fetch items of a content type in the client's chosen order.
 *
 * @param string $type  Post type slug.
 * @param int    $limit Number of items, -1 for all.
 * @param array  $args  Extra WP_Query args.
 * @return WP_Post[]
 */
function gfw_get_items( $type, $limit = -1, $args = array() ) {
	$defaults = array(
		'post_type'              => $type,
		'post_status'            => 'publish',
		'posts_per_page'         => $limit,
		'orderby'                => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
		'no_found_rows'          => true,
		'update_post_term_cache' => false,
	);

	$query = new WP_Query( wp_parse_args( $args, $defaults ) );
	$posts = $query->posts;

	// Events sort by their own date rather than the publish date. Done in PHP,
	// not with a meta_key orderby: that adds a JOIN which would silently drop
	// any event the client has not dated yet.
	if ( 'gfw_event' === $type ) {
		usort(
			$posts,
			function ( $a, $b ) {
				$date_a = (string) get_post_meta( $a->ID, '_gfw_event_date', true );
				$date_b = (string) get_post_meta( $b->ID, '_gfw_event_date', true );

				// Undated events sort to the front so they stay visible.
				if ( '' === $date_a || '' === $date_b ) {
					return ( '' === $date_a ? 0 : 1 ) - ( '' === $date_b ? 0 : 1 );
				}
				return strcmp( $date_a, $date_b );
			}
		);
	}

	return $posts;
}

/**
 * Split events into upcoming and past on today's date.
 *
 * @return array{upcoming: WP_Post[], past: WP_Post[]}
 */
function gfw_get_events() {
	$today    = current_time( 'Y-m-d' );
	$upcoming = array();
	$past     = array();

	foreach ( gfw_get_items( 'gfw_event' ) as $event ) {
		$date = get_post_meta( $event->ID, '_gfw_event_date', true );

		// Undated events are treated as upcoming so a half-filled entry stays
		// visible to the client instead of silently dropping into the archive.
		if ( ! $date || $date >= $today ) {
			$upcoming[] = $event;
		} else {
			$past[] = $event;
		}
	}

	$past = array_reverse( $past ); // Most recent first.

	return array(
		'upcoming' => $upcoming,
		'past'     => $past,
	);
}

/**
 * Show the extra fields as columns in the admin list tables.
 *
 * @param array  $columns Existing columns.
 * @param string $type    Post type.
 * @return array
 */
function gfw_admin_columns( $columns, $type ) {
	$extra = array(
		'gfw_program'     => array( 'gfw_age_range' => __( 'Age range', 'goldenfern' ) ),
		'gfw_team'        => array( 'gfw_role' => __( 'Role', 'goldenfern' ) ),
		'gfw_event'       => array( 'gfw_event_date' => __( 'Date', 'goldenfern' ) ),
		'gfw_testimonial' => array( 'gfw_relation' => __( 'Relationship', 'goldenfern' ) ),
	);

	if ( ! isset( $extra[ $type ] ) ) {
		return $columns;
	}

	$date = isset( $columns['date'] ) ? array( 'date' => $columns['date'] ) : array();
	unset( $columns['date'] );

	return array_merge( $columns, $extra[ $type ], $date );
}

/**
 * Wire the column filters for each type that needs them.
 */
function gfw_register_admin_columns() {
	foreach ( array( 'gfw_program', 'gfw_team', 'gfw_event', 'gfw_testimonial' ) as $type ) {
		add_filter(
			"manage_{$type}_posts_columns",
			function ( $columns ) use ( $type ) {
				return gfw_admin_columns( $columns, $type );
			}
		);
		add_action(
			"manage_{$type}_posts_custom_column",
			function ( $column, $post_id ) {
				if ( 0 === strpos( $column, 'gfw_' ) ) {
					echo esc_html( get_post_meta( $post_id, '_' . $column, true ) );
				}
			},
			10,
			2
		);
	}
}
add_action( 'admin_init', 'gfw_register_admin_columns' );
