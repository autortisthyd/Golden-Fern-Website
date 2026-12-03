<?php
/**
 * Editable page fields.
 *
 * Replaces ACF with core meta boxes. One schema array drives the admin UI, the
 * sanitising, the saving and the front-end fallbacks, so adding an editable
 * slot to a page is a one-line change here and a gfw_field() call in the
 * template.
 *
 * Every field has a `default`. Templates render the default when the field is
 * empty, so a freshly activated theme looks finished and the client edits copy
 * in place rather than filling in a blank site.
 *
 * @package goldenfern
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field schema, keyed by page template file (or 'front-page' for the homepage).
 *
 * Field types: text | textarea | url | image | date
 *
 * @return array<string, array<int, array<string, string>>>
 */
function gfw_field_schema() {
	static $schema = null;
	if ( null !== $schema ) {
		return $schema;
	}

	$schema = array(

		// The spatial canvas front page. The cards themselves are their own
		// content type; these are the fixed pieces layered over them.
		'front-page' => array(
			array(
				'key'     => 'canvas_title',
				'label'   => __( 'Centre card - headline', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'Shaping learners who inspire', 'goldenfern' ),
			),
			array(
				'key'     => 'canvas_subtitle',
				'label'   => __( 'Centre card - line underneath', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'A nurturing early-years world', 'goldenfern' ),
			),
			array(
				'key'   => 'canvas_image',
				'label' => __( 'Centre card - background image', 'goldenfern' ),
				'type'  => 'image',
			),
			array(
				'key'     => 'canvas_hint',
				'label'   => __( 'Explore hint', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'Drag to explore', 'goldenfern' ),
				'help'    => __( 'Shown briefly until the visitor moves the canvas. Leave blank to hide it.', 'goldenfern' ),
			),
			array(
				'key'     => 'canvas_cta_1_text',
				'label'   => __( 'Button 1 - text', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'I am a New Parent', 'goldenfern' ),
			),
			array(
				'key'   => 'canvas_cta_1_url',
				'label' => __( 'Button 1 - link', 'goldenfern' ),
				'type'  => 'url',
				'help'  => __( 'Leave blank to link to the Welcome page.', 'goldenfern' ),
			),
			array(
				'key'     => 'canvas_cta_2_text',
				'label'   => __( 'Button 2 - text', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'Explore Programs', 'goldenfern' ),
			),
			array(
				'key'   => 'canvas_cta_2_url',
				'label' => __( 'Button 2 - link', 'goldenfern' ),
				'type'  => 'url',
				'help'  => __( 'Leave blank to link to the Programs page.', 'goldenfern' ),
			),
		),

		'template-welcome.php' => array(
			array(
				'key'     => 'hero_eyebrow',
				'label'   => __( 'Hero eyebrow', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'Admissions Open', 'goldenfern' ),
			),
			array(
				'key'     => 'hero_title',
				'label'   => __( 'Hero headline', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'Where Little Steps Begin Big Journeys', 'goldenfern' ),
				'help'    => __( 'Each word animates in one at a time. Keep it to 4-6 words.', 'goldenfern' ),
			),
			array(
				'key'     => 'hero_subtitle',
				'label'   => __( 'Hero subtitle', 'goldenfern' ),
				'type'    => 'textarea',
				'default' => __( 'Golden Fern School is a nurturing pre-KG and playschool where every child is encouraged to explore, play, and grow through an NEP 2020-aligned, play-way curriculum in a safe and loving environment.', 'goldenfern' ),
			),
			array(
				'key'     => 'hero_cta_primary_text',
				'label'   => __( 'Primary button text', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'Book a Visit', 'goldenfern' ),
			),
			array(
				'key'   => 'hero_cta_primary_url',
				'label' => __( 'Primary button link', 'goldenfern' ),
				'type'  => 'url',
				'help'  => __( 'Leave blank to link to the Admissions page.', 'goldenfern' ),
			),
			array(
				'key'     => 'hero_cta_secondary_text',
				'label'   => __( 'Secondary button text', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'Explore Programs', 'goldenfern' ),
			),
			array(
				'key'   => 'hero_cta_secondary_url',
				'label' => __( 'Secondary button link', 'goldenfern' ),
				'type'  => 'url',
				'help'  => __( 'Leave blank to link to the Programs page.', 'goldenfern' ),
			),
			array(
				'key'   => 'hero_image',
				'label' => __( 'Hero background image', 'goldenfern' ),
				'type'  => 'image',
				'help'  => __( 'Wide landscape photo, at least 1920px across. A dark overlay sits on top so the headline stays readable.', 'goldenfern' ),
			),
			array(
				'key'   => 'hero_video',
				'label' => __( 'Hero background video (optional)', 'goldenfern' ),
				'type'  => 'url',
				'help'  => __( 'Direct link to an MP4 under 3MB. The image above is used as the poster and as the fallback on mobile.', 'goldenfern' ),
			),

			array(
				'key'     => 'highlights_title',
				'label'   => __( 'Highlights - section heading', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'Why families choose us', 'goldenfern' ),
			),

			array(
				'key'     => 'about_eyebrow',
				'label'   => __( 'About teaser - eyebrow', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'Our Story', 'goldenfern' ),
			),
			array(
				'key'     => 'about_title',
				'label'   => __( 'About teaser - heading', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'A second home for early years', 'goldenfern' ),
			),
			array(
				'key'     => 'about_text',
				'label'   => __( 'About teaser - text', 'goldenfern' ),
				'type'    => 'textarea',
				'default' => __( 'Golden Fern School was founded with one simple belief: early childhood should be filled with wonder, warmth, and the freedom to play.', 'goldenfern' ),
			),
			array(
				'key'   => 'about_image',
				'label' => __( 'About teaser - image', 'goldenfern' ),
				'type'  => 'image',
			),

			array(
				'key'     => 'programs_title',
				'label'   => __( 'Programs teaser - heading', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'Programs for every stage', 'goldenfern' ),
			),
			array(
				'key'     => 'programs_intro',
				'label'   => __( 'Programs teaser - intro', 'goldenfern' ),
				'type'    => 'textarea',
				'default' => __( 'From first steps away from home to confident readiness for big school.', 'goldenfern' ),
			),

			array(
				'key'     => 'admissions_band_title',
				'label'   => __( 'Admissions band - heading', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'Admissions Open - November 2026', 'goldenfern' ),
			),
			array(
				'key'     => 'admissions_band_text',
				'label'   => __( 'Admissions band - text', 'goldenfern' ),
				'type'    => 'textarea',
				'default' => __( 'Seats are limited so we can keep our groups small. Visit the campus, meet the teachers, and see a morning in progress.', 'goldenfern' ),
			),
			array(
				'key'     => 'admissions_band_cta',
				'label'   => __( 'Admissions band - button text', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'Start an Enquiry', 'goldenfern' ),
			),

			array(
				'key'     => 'testimonials_title',
				'label'   => __( 'Testimonials - heading', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'What parents say', 'goldenfern' ),
			),
			array(
				'key'     => 'gallery_title',
				'label'   => __( 'Gallery preview - heading', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'Life at Golden Fern', 'goldenfern' ),
			),
			array(
				'key'     => 'contact_title',
				'label'   => __( 'Contact band - heading', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'Come and see us', 'goldenfern' ),
			),
			array(
				'key'     => 'contact_text',
				'label'   => __( 'Contact band - text', 'goldenfern' ),
				'type'    => 'textarea',
				'default' => __( 'Tell us a little about your child and we will call you back to arrange a visit.', 'goldenfern' ),
			),
		),

		'template-about.php' => array(
			array(
				'key'     => 'page_subtitle',
				'label'   => __( 'Page subtitle', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'Rooted in care, growing with purpose.', 'goldenfern' ),
			),
			array(
				'key'     => 'story_title',
				'label'   => __( 'Our Story - heading', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'Our Story', 'goldenfern' ),
			),
			array(
				'key'     => 'story_text',
				'label'   => __( 'Our Story - text', 'goldenfern' ),
				'type'    => 'textarea',
				'default' => __( 'Golden Fern School was founded with one simple belief: early childhood should be filled with wonder, warmth, and the freedom to play.', 'goldenfern' ),
			),
			array(
				'key'   => 'story_image',
				'label' => __( 'Our Story - image', 'goldenfern' ),
				'type'  => 'image',
			),
			array(
				'key'     => 'mission_title',
				'label'   => __( 'Our Mission - heading', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'Our Mission', 'goldenfern' ),
			),
			array(
				'key'     => 'mission_text',
				'label'   => __( 'Our Mission - text', 'goldenfern' ),
				'type'    => 'textarea',
				'default' => __( 'To provide a safe, joyful, and stimulating environment where every child develops socially, emotionally, physically, and intellectually, one step at a time.', 'goldenfern' ),
			),
			array(
				'key'     => 'philosophy_title',
				'label'   => __( 'Philosophy - heading', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'Our Philosophy', 'goldenfern' ),
			),
			array(
				'key'     => 'philosophy_text',
				'label'   => __( 'Philosophy - text', 'goldenfern' ),
				'type'    => 'textarea',
				'default' => __( 'We follow a play-way, experiential learning approach, in line with India\'s National Education Policy 2020 and the National Curriculum Framework for the Foundational Stage (NCF-FS 2022).', 'goldenfern' ),
			),
			array(
				'key'     => 'founder_title',
				'label'   => __( 'Founder message - heading', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'A message from the Founder', 'goldenfern' ),
			),
			array(
				'key'     => 'founder_message',
				'label'   => __( 'Founder message - text', 'goldenfern' ),
				'type'    => 'textarea',
				'default' => __( '[INSERT founder message - a warm, personal greeting outlining the school commitment to early childhood development, safety and a nurturing environment for every family.]', 'goldenfern' ),
			),
			array(
				'key'   => 'founder_image',
				'label' => __( 'Founder photo', 'goldenfern' ),
				'type'  => 'image',
			),
		),

		'template-programs.php' => array(
			array(
				'key'     => 'page_subtitle',
				'label'   => __( 'Page subtitle', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'A stage for every step, from first goodbye to big-school ready.', 'goldenfern' ),
			),
			array(
				'key'     => 'curriculum_title',
				'label'   => __( 'Curriculum section - heading', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'What makes our curriculum different', 'goldenfern' ),
			),
			array(
				'key'     => 'curriculum_text',
				'label'   => __( 'Curriculum section - text', 'goldenfern' ),
				'type'    => 'textarea',
				'default' => __( "Play-way and activity-based learning, with no rote memorization.\n\nA Foundational Literacy and Numeracy (FLN) focus, as recommended by NEP 2020.\n\nSkill zones: language, numeracy, art and craft, music and movement, outdoor exploration.\n\nLocal language and cultural exposure alongside English.\n\nRegular parent-teacher interaction and progress updates.", 'goldenfern' ),
			),
			array(
				'key'     => 'day_title',
				'label'   => __( 'Day in the life - heading', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'A day in the life', 'goldenfern' ),
			),
			array(
				'key'     => 'day_schedule',
				'label'   => __( 'Day in the life - schedule', 'goldenfern' ),
				'type'    => 'textarea',
				'default' => "8:30 AM | Welcome and free play\n9:00 AM | Circle time\n9:30 AM | Learning activity\n10:30 AM | Snack break\n11:00 AM | Outdoor play\n11:45 AM | Story time\n12:15 PM | Home time",
				'help'    => __( 'One line per moment, written as: time | what happens', 'goldenfern' ),
			),
		),

		'template-facilities.php' => array(
			array(
				'key'     => 'page_subtitle',
				'label'   => __( 'Page subtitle', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'Built around how small children actually move, play and rest.', 'goldenfern' ),
			),
			array(
				'key'     => 'safety_title',
				'label'   => __( 'Safety section - heading', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'Safety, first and always', 'goldenfern' ),
			),
			array(
				'key'     => 'safety_text',
				'label'   => __( 'Safety section - text', 'goldenfern' ),
				'type'    => 'textarea',
				'default' => __( 'CCTV monitoring, secure single-entry/exit, biometric or ID-based pickup verification, and fully childproofed premises.', 'goldenfern' ),
			),
		),

		'template-admissions.php' => array(
			array(
				'key'     => 'page_subtitle',
				'label'   => __( 'Page subtitle', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'Four simple steps from first enquiry to first day.', 'goldenfern' ),
			),
			array(
				'key'     => 'steps',
				'label'   => __( 'Admission steps', 'goldenfern' ),
				'type'    => 'textarea',
				'default' => "Enquire | Fill out our enquiry form or call us directly.\nVisit | Book a campus tour to meet our teachers and see our classrooms.\nApply | Submit the admission form along with the required documents.\nConfirm | Complete the fee payment to secure your child's seat.",
				'help'    => __( 'One line per step, written as: step name | description', 'goldenfern' ),
			),
			array(
				'key'     => 'documents',
				'label'   => __( 'Documents required', 'goldenfern' ),
				'type'    => 'textarea',
				'default' => "Child's birth certificate / Aadhaar copy\nPassport-size photographs\nImmunization record\nAddress proof",
				'help'    => __( 'One document per line.', 'goldenfern' ),
			),
			array(
				'key'     => 'age_criteria',
				'label'   => __( 'Age criteria', 'goldenfern' ),
				'type'    => 'textarea',
				'default' => "Playgroup | 2.5 years\nNursery | 3.5 to 4.5 years\nLKG | 4.5 to 5.5 years\nUKG | 5.5 to 6.5 years",
				'help'    => __( 'One line per stage, written as: stage | age range', 'goldenfern' ),
			),
			array(
				'key'     => 'fees_note',
				'label'   => __( 'Fees note', 'goldenfern' ),
				'type'    => 'textarea',
				'default' => __( 'Please refer to the front office for fee details.', 'goldenfern' ),
			),
		),

		'template-teachers.php' => array(
			array(
				'key'     => 'page_subtitle',
				'label'   => __( 'Page subtitle', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'The people your child will spend the morning with.', 'goldenfern' ),
			),
			array(
				'key'     => 'ratio',
				'label'   => __( 'Teacher to child ratio', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( '1:20', 'goldenfern' ),
			),
			array(
				'key'     => 'assurances',
				'label'   => __( 'Assurances', 'goldenfern' ),
				'type'    => 'textarea',
				'default' => "Qualified educators | All teachers are qualified in Early Childhood Care & Education (ECCE) or Montessori-trained.\nBackground verified | Every staff member undergoes police verification and background checks before joining.\nOngoing training | Ongoing teacher training programs keep us up to date with NEP 2020 / NCF-FS methods.",
				'help'    => __( 'One line per assurance, written as: heading | description', 'goldenfern' ),
			),
			array(
				'key'     => 'team_title',
				'label'   => __( 'Team section - heading', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'Meet the team', 'goldenfern' ),
			),
		),

		'template-gallery.php' => array(
			array(
				'key'     => 'page_subtitle',
				'label'   => __( 'Page subtitle', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'A glimpse into everyday moments at Golden Fern School', 'goldenfern' ),
			),
		),

		'template-events.php' => array(
			array(
				'key'     => 'page_subtitle',
				'label'   => __( 'Page subtitle', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'Festivals, sports days, and the small celebrations in between.', 'goldenfern' ),
			),
		),

		'template-testimonials.php' => array(
			array(
				'key'     => 'page_subtitle',
				'label'   => __( 'Page subtitle', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'In the words of the families who chose us.', 'goldenfern' ),
			),
		),

		'template-contact.php' => array(
			array(
				'key'     => 'page_subtitle',
				'label'   => __( 'Page subtitle', 'goldenfern' ),
				'type'    => 'text',
				'default' => __( 'We would love to hear from you.', 'goldenfern' ),
			),
			array(
				'key'   => 'map_embed',
				'label' => __( 'Google Maps embed URL', 'goldenfern' ),
				'type'  => 'url',
				'help'  => __( 'In Google Maps choose Share, then Embed a map, then copy only the src="..." address from the code.', 'goldenfern' ),
			),
		),
	);

	/**
	 * Filter the editable field schema.
	 *
	 * @param array $schema Field definitions keyed by template.
	 */
	return apply_filters( 'gfw_field_schema', $schema );
}

/**
 * Resolve the schema key for a post.
 *
 * Pages key off their template (or 'front-page' for the homepage); every other
 * post type keys off the post type name, so content types and pages share one
 * meta box implementation.
 *
 * @param int $post_id Post ID.
 * @return string Schema key, or '' when the post has no editable fields.
 */
function gfw_schema_key_for_post( $post_id ) {
	$post_id = (int) $post_id;

	if ( 'page' !== get_post_type( $post_id ) ) {
		return (string) get_post_type( $post_id );
	}
	if ( (int) get_option( 'page_on_front' ) === $post_id ) {
		return 'front-page';
	}
	$template = get_page_template_slug( $post_id );
	return $template ? $template : '';
}

/**
 * Look up a single field definition.
 *
 * @param string $key       Field key.
 * @param string $schema_key Schema key. Defaults to the current post's.
 * @return array|null
 */
function gfw_field_def( $key, $schema_key = '' ) {
	if ( '' === $schema_key ) {
		$schema_key = gfw_schema_key_for_post( get_the_ID() );
	}
	$schema = gfw_field_schema();
	if ( ! isset( $schema[ $schema_key ] ) ) {
		return null;
	}
	foreach ( $schema[ $schema_key ] as $field ) {
		if ( $field['key'] === $key ) {
			return $field;
		}
	}
	return null;
}

/**
 * Get a field value, falling back to the schema default.
 *
 * @param string   $key     Field key.
 * @param int|null $post_id Post ID. Defaults to the current post.
 * @return string
 */
function gfw_field( $key, $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$value   = get_post_meta( $post_id, '_gfw_' . $key, true );

	if ( '' === $value || null === $value ) {
		$def = gfw_field_def( $key, gfw_schema_key_for_post( $post_id ) );
		return isset( $def['default'] ) ? $def['default'] : '';
	}
	return $value;
}

/**
 * Echo a field, escaped for HTML text.
 *
 * @param string $key Field key.
 */
function gfw_the_field( $key ) {
	echo esc_html( gfw_field( $key ) );
}

/**
 * Get a field as paragraphs, safe for output.
 *
 * @param string $key Field key.
 * @return string
 */
function gfw_field_html( $key ) {
	return wpautop( wp_kses_post( gfw_field( $key ) ) );
}

/**
 * Parse a multi-line "a | b" field into rows.
 *
 * Used by the schedule, steps, age criteria and assurance fields so the client
 * edits a plain list instead of a repeater UI.
 *
 * @param string $key   Field key.
 * @param int    $parts Expected columns per row.
 * @return array<int, array<int, string>>
 */
function gfw_field_rows( $key, $parts = 2 ) {
	$rows  = array();
	$lines = preg_split( '/\r\n|\r|\n/', (string) gfw_field( $key ) );

	foreach ( $lines as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		$cols = array_map( 'trim', explode( '|', $line, $parts ) );
		$rows[] = array_pad( $cols, $parts, '' );
	}
	return $rows;
}

/**
 * Get a field that holds an attachment ID, as an image URL.
 *
 * @param string $key  Field key.
 * @param string $size Image size.
 * @return string URL, or '' when unset.
 */
function gfw_field_image( $key, $size = 'full' ) {
	$id = absint( gfw_field( $key ) );
	if ( ! $id ) {
		return '';
	}
	$src = wp_get_attachment_image_src( $id, $size );
	return $src ? $src[0] : '';
}

/* -------------------------------------------------------------------------
 * Admin
 * ---------------------------------------------------------------------- */

/**
 * Register the meta box for whichever template the page currently uses.
 */
function gfw_add_field_meta_box() {
	global $post;
	if ( ! $post ) {
		return;
	}
	$schema_key = gfw_schema_key_for_post( $post->ID );
	$schema     = gfw_field_schema();

	if ( ! $schema_key || empty( $schema[ $schema_key ] ) ) {
		return;
	}

	add_meta_box(
		'gfw-page-fields',
		'page' === $post->post_type ? __( 'Page content', 'goldenfern' ) : __( 'Details', 'goldenfern' ),
		'gfw_render_field_meta_box',
		$post->post_type,
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'gfw_add_field_meta_box' );

/**
 * Render the meta box.
 *
 * @param WP_Post $post Current post.
 */
function gfw_render_field_meta_box( $post ) {
	$schema_key = gfw_schema_key_for_post( $post->ID );
	$schema     = gfw_field_schema();
	$fields     = isset( $schema[ $schema_key ] ) ? $schema[ $schema_key ] : array();

	wp_nonce_field( 'gfw_save_fields', 'gfw_fields_nonce' );

	if ( 'page' === $post->post_type ) {
		echo '<p class="description">' . esc_html__( 'These fields fill the designed sections on this page. Leave one blank to keep the wording the theme ships with. If you change the page template, save and reload to see its fields.', 'goldenfern' ) . '</p>';
	} else {
		echo '<p class="description">' . esc_html__( 'Leave a field blank to keep the wording the theme ships with.', 'goldenfern' ) . '</p>';
	}

	foreach ( $fields as $field ) {
		$id    = 'gfw_' . $field['key'];
		$value = get_post_meta( $post->ID, '_gfw_' . $field['key'], true );
		$help  = isset( $field['help'] ) ? $field['help'] : '';

		echo '<div style="margin:0 0 1.5em;">';
		printf( '<label for="%1$s" style="display:block;font-weight:600;margin-bottom:.35em;">%2$s</label>', esc_attr( $id ), esc_html( $field['label'] ) );

		switch ( $field['type'] ) {
			case 'textarea':
				printf(
					'<textarea id="%1$s" name="%1$s" rows="5" class="large-text" placeholder="%2$s">%3$s</textarea>',
					esc_attr( $id ),
					esc_attr( isset( $field['default'] ) ? $field['default'] : '' ),
					esc_textarea( $value )
				);
				break;

			case 'image':
				$preview = $value ? wp_get_attachment_image_url( absint( $value ), 'medium' ) : '';
				printf(
					'<div class="gfw-image-field"><input type="hidden" id="%1$s" name="%1$s" value="%2$s">'
					. '<img src="%3$s" alt="" style="max-width:220px;height:auto;display:%4$s;border-radius:8px;margin-bottom:.5em;">'
					. '<p><button type="button" class="button gfw-image-pick">%5$s</button> '
					. '<button type="button" class="button-link gfw-image-clear" style="color:#b32d2e;display:%4$s;">%6$s</button></p></div>',
					esc_attr( $id ),
					esc_attr( $value ),
					esc_url( $preview ),
					$preview ? 'block' : 'none',
					esc_html__( 'Choose image', 'goldenfern' ),
					esc_html__( 'Remove', 'goldenfern' )
				);
				break;

			case 'date':
				printf(
					'<input type="date" id="%1$s" name="%1$s" value="%2$s">',
					esc_attr( $id ),
					esc_attr( $value )
				);
				break;

			case 'select':
				$current = '' === $value && isset( $field['default'] ) ? $field['default'] : $value;
				printf( '<select id="%1$s" name="%1$s">', esc_attr( $id ) );
				foreach ( $field['options'] as $option_value => $option_label ) {
					printf(
						'<option value="%s"%s>%s</option>',
						esc_attr( $option_value ),
						selected( $current, $option_value, false ),
						esc_html( $option_label )
					);
				}
				echo '</select>';
				break;

			case 'url':
			case 'text':
			default:
				printf(
					'<input type="%4$s" id="%1$s" name="%1$s" value="%2$s" class="large-text" placeholder="%3$s">',
					esc_attr( $id ),
					esc_attr( $value ),
					esc_attr( isset( $field['default'] ) ? $field['default'] : '' ),
					'url' === $field['type'] ? 'url' : 'text'
				);
				break;
		}

		if ( $help ) {
			echo '<p class="description">' . esc_html( $help ) . '</p>';
		}
		echo '</div>';
	}
}

/**
 * Save the meta box.
 *
 * @param int $post_id Post ID.
 */
function gfw_save_fields( $post_id ) {
	if ( ! isset( $_POST['gfw_fields_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['gfw_fields_nonce'] ) ), 'gfw_save_fields' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$schema_key = gfw_schema_key_for_post( $post_id );
	$schema     = gfw_field_schema();
	if ( ! $schema_key || empty( $schema[ $schema_key ] ) ) {
		return;
	}

	foreach ( $schema[ $schema_key ] as $field ) {
		$input = 'gfw_' . $field['key'];
		if ( ! isset( $_POST[ $input ] ) ) {
			continue;
		}
		$raw = wp_unslash( $_POST[ $input ] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitised per type below.

		switch ( $field['type'] ) {
			case 'textarea':
				$value = sanitize_textarea_field( $raw );
				break;
			case 'url':
				$value = esc_url_raw( $raw );
				break;
			case 'image':
				$value = absint( $raw );
				$value = $value ? (string) $value : '';
				break;
			case 'select':
				// Only ever store one of the values we offered.
				$value = isset( $field['options'][ $raw ] ) ? (string) $raw : '';
				break;
			default:
				$value = sanitize_text_field( $raw );
				break;
		}

		if ( '' === $value ) {
			delete_post_meta( $post_id, '_gfw_' . $field['key'] );
		} else {
			update_post_meta( $post_id, '_gfw_' . $field['key'], $value );
		}
	}
}
add_action( 'save_post', 'gfw_save_fields' );

/**
 * Media picker for image fields.
 *
 * @param string $hook Current admin page.
 */
function gfw_admin_assets( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	wp_enqueue_media();
	wp_add_inline_script(
		'media-editor',
		"jQuery(function($){
			$(document).on('click','.gfw-image-pick',function(e){
				e.preventDefault();
				var wrap=$(this).closest('.gfw-image-field');
				var frame=wp.media({title:'Choose image',multiple:false,library:{type:'image'}});
				frame.on('select',function(){
					var a=frame.state().get('selection').first().toJSON();
					var url=(a.sizes&&a.sizes.medium)?a.sizes.medium.url:a.url;
					wrap.find('input[type=hidden]').val(a.id);
					wrap.find('img').attr('src',url).show();
					wrap.find('.gfw-image-clear').show();
				});
				frame.open();
			});
			$(document).on('click','.gfw-image-clear',function(e){
				e.preventDefault();
				var wrap=$(this).closest('.gfw-image-field');
				wrap.find('input[type=hidden]').val('');
				wrap.find('img').hide();
				$(this).hide();
			});
		});"
	);
}
add_action( 'admin_enqueue_scripts', 'gfw_admin_assets' );
