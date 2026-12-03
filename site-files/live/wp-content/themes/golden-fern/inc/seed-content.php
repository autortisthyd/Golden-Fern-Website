<?php
/**
 * Seeds the real client-supplied copy on theme activation so the site
 * launches with actual content instead of an empty admin. Idempotent —
 * checks for an existing post with the same slug/title before inserting,
 * so re-activating the theme never creates duplicates. Everything seeded
 * here stays editable in wp-admin afterward; this only sets the starting
 * state.
 *
 * Deliberately does NOT invent content the client hasn't supplied yet
 * (testimonials, gallery photos, address/phone/email) — see the "not
 * filled in" fields left blank in SITEMAP.md. Fabricating placeholder
 * contact details would be actively misleading on a real school site.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Bump this whenever a seed function gains something new to create. It is how
 * an already-active theme finds out it has work to do.
 */
if ( ! defined( 'GOLDEN_FERN_SEED_VERSION' ) ) {
	define( 'GOLDEN_FERN_SEED_VERSION', '3' );
}

function golden_fern_seed_content() {
	golden_fern_seed_pages();
	golden_fern_seed_blog();
	golden_fern_seed_highlights();
	golden_fern_seed_programs();
	golden_fern_seed_facilities();
	golden_fern_seed_events();

	update_option( 'golden_fern_seeded', GOLDEN_FERN_SEED_VERSION );
}
add_action( 'after_switch_theme', 'golden_fern_seed_content' );

/**
 * Re-seed after a theme update, not only after a theme switch.
 *
 * `after_switch_theme` fires when someone activates the theme and never
 * again, so uploading a new version of an already-active theme runs nothing.
 * That is how the blog page came to be missing: the pages were seeded when
 * the theme was first activated, and blog seeding was added afterwards, with
 * no event left to trigger it.
 *
 * Comparing a stored version on each admin request closes that gap. Every
 * seed function already checks for what it is about to create, so running
 * again adds only what is genuinely new and never duplicates.
 */
function golden_fern_maybe_seed() {
	if ( GOLDEN_FERN_SEED_VERSION === get_option( 'golden_fern_seeded' ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	golden_fern_seed_content();
}
add_action( 'admin_init', 'golden_fern_maybe_seed' );

function golden_fern_seed_pages() {
	// The template is what fills these pages: every template-*.php renders
	// from its own fields, and a page left on the default template shows
	// nothing but its (empty) title and content.
	$pages = array(
		'about'        => array( __( 'Our Story', 'golden-fern' ), 'template-about.php' ),
		'programs'     => array( __( 'Programs', 'golden-fern' ), 'template-programs.php' ),
		'facilities'   => array( __( 'Campus', 'golden-fern' ), 'template-facilities.php' ),
		'admissions'   => array( __( 'Admissions', 'golden-fern' ), 'template-admissions.php' ),
		'gallery'      => array( __( 'Gallery', 'golden-fern' ), 'template-gallery.php' ),
		'events'       => array( __( 'Events', 'golden-fern' ), 'template-events.php' ),
		'contact'      => array( __( 'Contact Us', 'golden-fern' ), 'template-contact.php' ),
		'teachers'     => array( __( 'Teachers', 'golden-fern' ), 'template-teachers.php' ),
		'welcome'      => array( __( 'Welcome', 'golden-fern' ), 'template-welcome.php' ),
		'testimonials' => array( __( 'What Parents Say', 'golden-fern' ), 'template-testimonials.php' ),
	);

	foreach ( $pages as $slug => $page ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			// Pages seeded before templates were assigned are stuck on the
			// default; fix those, but never override a template someone chose.
			if ( in_array( get_page_template_slug( $existing ), array( '', 'default' ), true ) ) {
				update_post_meta( $existing->ID, '_wp_page_template', $page[1] );
			}
			continue;
		}
		wp_insert_post( array(
			'post_title'    => $page[0],
			'post_name'     => $slug,
			'post_type'     => 'page',
			'post_status'   => 'publish',
			'page_template' => $page[1],
		) );
	}
}

/**
 * The blog: a page for the posts index, and the Reading settings that make
 * WordPress use it.
 *
 * A posts page only works in "static front page" mode — left on the default
 * "your latest posts", WordPress ignores page_for_posts entirely and there is
 * no blog URL at all. So this sets both halves, and only together: a
 * half-applied pair would leave the front page pointing at nothing.
 *
 * front-page.php keeps rendering the home page either way; it outranks both
 * home.php and the front page's own content, so the homepage is untouched.
 */
function golden_fern_seed_blog() {
	$blog = get_page_by_path( 'blog' );
	if ( ! $blog ) {
		$blog_id = wp_insert_post( array(
			'post_title'  => __( 'News', 'golden-fern' ),
			'post_name'   => 'blog',
			'post_type'   => 'page',
			'post_status' => 'publish',
		) );
		if ( is_wp_error( $blog_id ) || ! $blog_id ) {
			return;
		}
	} else {
		$blog_id = $blog->ID;
	}

	// Never take over a front page someone has already chosen.
	if ( 'page' === get_option( 'show_on_front' ) && (int) get_option( 'page_for_posts' ) ) {
		return;
	}

	$home = get_page_by_path( 'home' );
	if ( ! $home ) {
		$home_id = wp_insert_post( array(
			'post_title'  => __( 'Home', 'golden-fern' ),
			'post_name'   => 'home',
			'post_type'   => 'page',
			'post_status' => 'publish',
		) );
		if ( is_wp_error( $home_id ) || ! $home_id ) {
			return;
		}
	} else {
		$home_id = $home->ID;
	}

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', (int) $home_id );
	update_option( 'page_for_posts', (int) $blog_id );
}

/**
 * Insert items of one content type, unless that type already has any.
 *
 * The templates read the gfw_* types (see inc/gfw-cpt.php). The original
 * seeder filled the older program/facility/gf_event types instead, which
 * nothing renders, so the Programs and Campus pages came up empty.
 *
 * @param string $type   Post type.
 * @param array  $items  Each: title, optional content, status, meta (key => value, stored as _gfw_key).
 */
function golden_fern_seed_items( $type, $items ) {
	if ( ! empty( get_posts( array( 'post_type' => $type, 'numberposts' => 1, 'post_status' => 'any' ) ) ) ) {
		return;
	}

	foreach ( $items as $order => $item ) {
		$post_id = wp_insert_post( array(
			'post_title'   => $item['title'],
			'post_content' => isset( $item['content'] ) ? $item['content'] : '',
			'post_type'    => $type,
			'post_status'  => isset( $item['status'] ) ? $item['status'] : 'publish',
			'menu_order'   => $order,
		) );
		if ( ! $post_id || is_wp_error( $post_id ) || empty( $item['meta'] ) ) {
			continue;
		}
		foreach ( $item['meta'] as $key => $value ) {
			update_post_meta( $post_id, '_gfw_' . $key, $value );
		}
	}
}

function golden_fern_seed_highlights() {
	golden_fern_seed_items( 'gfw_highlight', array(
		array( 'title' => __( 'NEP 2020 / NCF-FS Aligned Curriculum', 'golden-fern' ), 'meta' => array( 'blurb' => __( 'Play-based, experiential learning designed to build strong Foundational Literacy and Numeracy (FLN).', 'golden-fern' ) ) ),
		array( 'title' => __( 'Safe & Secure Campus', 'golden-fern' ), 'meta' => array( 'blurb' => __( 'CCTV-monitored premises, verified staff, and childproofed classrooms.', 'golden-fern' ) ) ),
		array( 'title' => __( 'Low Teacher-to-Child Ratio 1:10', 'golden-fern' ), 'meta' => array( 'blurb' => __( 'Personal attention for every child, guided by trained early-childhood educators.', 'golden-fern' ) ) ),
		array( 'title' => __( 'Holistic Development Focus', 'golden-fern' ), 'meta' => array( 'blurb' => __( 'Cognitive, social-emotional, physical, and creative growth, not just academics.', 'golden-fern' ) ) ),
	) );
}

function golden_fern_seed_programs() {
	$programs = array(
		array( __( 'Playgroup / Pre-Nursery', 'golden-fern' ), __( '2.5 Years', 'golden-fern' ), __( 'A gentle first step into school life. Focus on sensory play, socialization, toilet training support, and building comfort away from home.', 'golden-fern' ), __( '9:00 AM - 12:00 PM & 1:00 PM - 4:00 PM', 'golden-fern' ), __( '15-20 students', 'golden-fern' ) ),
		array( __( 'Nursery', 'golden-fern' ), __( '2.5 - 3.5 Years', 'golden-fern' ), __( 'Building independence through structured play, storytelling, music, art, and motor-skill activities.', 'golden-fern' ), __( '9:00 AM - 12:00 PM & 1:00 PM - 4:00 PM', 'golden-fern' ), __( '15-20 students', 'golden-fern' ) ),
		array( __( 'Lower Kindergarten (LKG)', 'golden-fern' ), __( '3.5 - 4.5 Years', 'golden-fern' ), __( 'Introduction to letters, numbers, and group activities, blended with continued play-based exploration and early Foundational Literacy and Numeracy (FLN) building.', 'golden-fern' ), __( '9:00 AM - 12:30 PM', 'golden-fern' ), __( '20 students', 'golden-fern' ) ),
		array( __( 'Upper Kindergarten (UKG)', 'golden-fern' ), __( '4.5 - 5.5 Years', 'golden-fern' ), __( 'School-readiness program covering reading, writing, numeracy, and social skills to prepare children confidently for Grade 1.', 'golden-fern' ), __( '9:00 AM - 2:30 PM', 'golden-fern' ), __( '20 students', 'golden-fern' ) ),
	);

	$items = array();
	foreach ( $programs as $p ) {
		// gfw_program has no timings/class-size fields, so they live in the
		// body, where the client can still edit them.
		$items[] = array(
			'title'   => $p[0],
			'content' => $p[2] . "\n\n<strong>" . __( 'Timings:', 'golden-fern' ) . '</strong> ' . $p[3] . "\n<strong>" . __( 'Class size:', 'golden-fern' ) . '</strong> ' . $p[4],
			'meta'    => array( 'age_range' => $p[1], 'blurb' => $p[2] ),
		);
	}
	golden_fern_seed_items( 'gfw_program', $items );
}

function golden_fern_seed_facilities() {
	golden_fern_seed_items( 'gfw_facility', array(
		array( 'title' => __( 'Bright Classrooms', 'golden-fern' ), 'meta' => array( 'blurb' => __( 'Bright, spacious, and equipped with age-appropriate learning materials and activity corners.', 'golden-fern' ) ) ),
		array( 'title' => __( 'Outdoor Play Area', 'golden-fern' ), 'meta' => array( 'blurb' => __( 'Safe, cushioned play zones with swings, slides, and sand pits.', 'golden-fern' ) ) ),
		array( 'title' => __( 'Safety & Security', 'golden-fern' ), 'meta' => array( 'blurb' => __( 'CCTV monitoring, secure single-entry/exit, biometric or ID-based pickup verification, and fully childproofed premises.', 'golden-fern' ) ) ),
		array( 'title' => __( 'Hygiene Standards', 'golden-fern' ), 'meta' => array( 'blurb' => __( 'Regular sanitization, child-friendly washrooms, and clean, nutritious snack options.', 'golden-fern' ) ) ),
	) );
}

function golden_fern_seed_events() {
	// Titles are real; dates weren't supplied yet, so these stay drafts for
	// the school to date and publish from the Events screen.
	$items = array();
	foreach ( array(
		__( 'Open House', 'golden-fern' ),
		__( 'Orientation Day', 'golden-fern' ),
		__( 'Annual Day / Sports Day', 'golden-fern' ),
		__( 'Festival Celebrations (Diwali, Independence Day, Republic Day)', 'golden-fern' ),
	) as $title ) {
		$items[] = array( 'title' => $title, 'status' => 'draft' );
	}
	golden_fern_seed_items( 'gfw_event', $items );
}
