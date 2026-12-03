<?php
/**
 * Golden Fern World School theme setup.
 */

defined( 'ABSPATH' ) || exit;

require get_template_directory() . '/inc/cpt-program.php';
require get_template_directory() . '/inc/cpt-facility.php';
require get_template_directory() . '/inc/cpt-event.php';
require get_template_directory() . '/inc/cpt-testimonial.php';
require get_template_directory() . '/inc/meta-boxes.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/seed-content.php';

/**
 * The page templates ported over from the golden-fern-theme build (template-*.php)
 * plus the content types and editable fields they read. Everything in these five
 * files is gfw_*-prefixed, so nothing collides with this theme's golden_fern_*
 * functions or its own CPTs — the two sets sit side by side.
 */
require get_template_directory() . '/inc/gfw-fields.php';
require get_template_directory() . '/inc/gfw-cpt.php';
require get_template_directory() . '/inc/gfw-customizer.php';
require get_template_directory() . '/inc/gfw-template-tags.php';
require get_template_directory() . '/inc/gfw-enquiry.php';

function golden_fern_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );

	// Crops the ported templates ask for by name via gfw_media()/gfw_post_media();
	// without them wp_get_attachment_image() silently serves the full-size file.
	add_image_size( 'gfw-card', 800, 600, true );
	add_image_size( 'gfw-portrait', 600, 750, true );
	add_image_size( 'gfw-hero', 1920, 1080, true );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'golden-fern' ),
	) );
}
add_action( 'after_setup_theme', 'golden_fern_setup' );

/**
 * Fallback menu markup so the header renders correctly before a menu is
 * assigned in Appearance > Menus (matches the prototype's static nav).
 */
function golden_fern_fallback_menu() {
	$links = array(
		'about.html'      => array( 'label' => __( 'Our Story', 'golden-fern' ), 'page' => 'about' ),
		'programs.html'   => array( 'label' => __( 'Programs', 'golden-fern' ), 'page' => 'programs' ),
		'facilities.html' => array( 'label' => __( 'Campus', 'golden-fern' ), 'page' => 'facilities' ),
		'admissions.html' => array( 'label' => __( 'Admissions', 'golden-fern' ), 'page' => 'admissions' ),
	);
	echo '<ul class="flex items-center gap-8">';
	foreach ( $links as $data ) {
		$page = get_page_by_path( $data['page'] );
		$url  = $page ? get_permalink( $page ) : home_url( '/' . $data['page'] . '/' );
		printf( '<li><a href="%s" class="hover:text-warm-gold transition-colors">%s</a></li>', esc_url( $url ), esc_html( $data['label'] ) );
	}
	echo '</ul>';
}

/**
 * Scripts & styles. Tailwind stays on the play-CDN script for launch —
 * see the "why no build step" note in WP-ARCHITECTURE.md — everything
 * else is enqueued normally so WP's dependency graph and cache-busting
 * versioning (filemtime) apply.
 */
/**
 * filemtime() of a theme-relative file, for cache-busting. The theme
 * header's static "Version: 1.0.0" never changes between edits — using it
 * as the enqueue version meant every asset URL stayed identical across
 * every save, so browsers kept serving the first copy they ever cached
 * regardless of what the file on disk said. filemtime() changes the
 * instant the file is saved, which is what actually busts the cache.
 */
function golden_fern_asset_version( $relative_path ) {
	$file = get_template_directory() . $relative_path;
	return file_exists( $file ) ? filemtime( $file ) : wp_get_theme()->get( 'Version' );
}

function golden_fern_assets() {
	$theme_uri = get_template_directory_uri();

	wp_enqueue_style( 'google-fonts', 'https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300..900;1,9..144,300..900&family=Nunito:wght@400;600;700&display=swap', array(), null );

	wp_enqueue_script( 'gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js', array(), '3.12.2', true );
	wp_enqueue_script( 'gsap-scrolltrigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js', array( 'gsap' ), '3.12.2', true );
	// No GSAP Draggable: the sphere hero rotates via plain pointer events
	// (see animations.js → initSphereScene) — Draggable's drag-to-position
	// API doesn't map cleanly onto "drag rotates a 3D group", so a dependency
	// we'd only use for its event listeners wasn't worth adding.

	wp_enqueue_style( 'golden-fern-style', get_stylesheet_uri(), array(), golden_fern_asset_version( '/style.css' ) );
	// Tailwind utilities, built once from the theme (assets/css/tailwind.css) instead of the in-browser
	// CDN script. Loads after style.css, as the CDN's injected style did, so the cascade is unchanged.
	// Rebuild after adding new Tailwind classes: npx tailwindcss@3 -c tailwind.config.js -i in.css -o assets/css/tailwind.css --minify
	wp_enqueue_style( 'golden-fern-tailwind', $theme_uri . '/assets/css/tailwind.css', array( 'golden-fern-style' ), golden_fern_asset_version( '/assets/css/tailwind.css' ) );
	wp_enqueue_script( 'golden-fern-main', $theme_uri . '/assets/js/main.js', array(), golden_fern_asset_version( '/assets/js/main.js' ), true );
	// The bent-card globe is homepage-only; animations.js checks for it and
	// keeps the flat DOM globe when it isn't loaded (or WebGL2 isn't there).
	$animation_deps = array( 'gsap', 'gsap-scrolltrigger' );
	if ( is_front_page() ) {
		wp_enqueue_script( 'golden-fern-sphere-gl', $theme_uri . '/assets/js/sphere-gl.js', array(), golden_fern_asset_version( '/assets/js/sphere-gl.js' ), true );
		$animation_deps[] = 'golden-fern-sphere-gl';
	}
	wp_enqueue_script( 'golden-fern-animations', $theme_uri . '/assets/js/animations.js', $animation_deps, golden_fern_asset_version( '/assets/js/animations.js' ), true );
	// Tabs, carousel, lightbox and the card pop-up used by the ported pages and
	// by the homepage tiles. No GSAP dependency — it is all native <dialog> and
	// scroll-snap, so it works even if the CDN copy of GSAP never arrives.
	wp_enqueue_script( 'golden-fern-pages', $theme_uri . '/assets/js/pages.js', array(), golden_fern_asset_version( '/assets/js/pages.js' ), true );
}
add_action( 'wp_enqueue_scripts', 'golden_fern_assets' );

/**
 * Drop the ported build's homepage fields from the editor.
 *
 * That schema describes *its* homepage — a centre card with its own title and
 * two CTA buttons. This theme's homepage is the card globe: it takes its
 * content from Canvas Cards, and the headline lives in front-page.php. Leaving
 * the fields on the Home page would put eight boxes in wp-admin that change
 * nothing on the site, which is worse than having none.
 */
function golden_fern_drop_front_page_fields( $schema ) {
	unset( $schema['front-page'] );
	return $schema;
}
add_filter( 'gfw_field_schema', 'golden_fern_drop_front_page_fields', 20 );

/**
 * Preschool structured data on the home and contact pages, so Google can show
 * the school's address, phone and office hours. Built from the Customizer's
 * contact settings (gfw_option), the same values the contact page prints.
 */
function golden_fern_school_schema() {
	if ( ! is_front_page() && ! is_page( 'contact' ) ) {
		return;
	}
	$home = home_url( '/' );
	$data = array(
		'@context' => 'https://schema.org',
		'@type'    => 'Preschool',
		'@id'      => $home . '#school',
		'name'     => get_bloginfo( 'name' ),
		'url'      => $home,
		'logo'     => get_template_directory_uri() . '/assets/img/logo.png',
	);
	if ( gfw_has_option( 'phone' ) ) {
		$data['telephone'] = preg_replace( '/[^0-9+]/', '', gfw_option( 'phone' ) );
	}
	if ( gfw_has_option( 'email' ) ) {
		$data['email'] = gfw_option( 'email' );
	}
	if ( gfw_has_option( 'address' ) ) {
		// "street, ..., locality, Region 502033" -> PostalAddress; anything else stays one line.
		$parts   = array_values( array_filter( array_map( 'trim', preg_split( '/,|\n/', gfw_option( 'address' ) ) ) ) );
		$address = array( '@type' => 'PostalAddress', 'addressCountry' => 'IN' );
		if ( count( $parts ) >= 3 && preg_match( '/^(.+?)\s+(\d{6})$/u', end( $parts ), $m ) ) {
			array_pop( $parts );
			$address['addressRegion']   = $m[1];
			$address['postalCode']      = $m[2];
			$address['addressLocality'] = array_pop( $parts );
		}
		$address['streetAddress'] = implode( ', ', $parts );
		$data['address']          = $address;
	}
	// Office hours rows: "Monday to Friday | 8:00 AM - 4:00 PM"; "Closed" rows are skipped.
	$week  = array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' );
	$hours = array();
	foreach ( gfw_hours_rows() as $row ) {
		if ( ! preg_match( '/(\d{1,2}:\d{2}\s*[AP]M)\s*[-–]\s*(\d{1,2}:\d{2}\s*[AP]M)/i', $row[1], $t ) ) {
			continue;
		}
		$range = array_map( 'ucfirst', array_map( 'strtolower', preg_split( '/\s+to\s+|\s*[-–]\s*/i', trim( $row[0] ) ) ) );
		$from  = array_search( $range[0], $week, true );
		$to    = array_search( end( $range ), $week, true );
		if ( false === $from || false === $to || $to < $from ) {
			continue;
		}
		$hours[] = array(
			'@type'     => 'OpeningHoursSpecification',
			'dayOfWeek' => array_slice( $week, $from, $to - $from + 1 ),
			'opens'     => gmdate( 'H:i', strtotime( '2000-01-01 ' . $t[1] . ' UTC' ) ),
			'closes'    => gmdate( 'H:i', strtotime( '2000-01-01 ' . $t[2] . ' UTC' ) ),
		);
	}
	if ( $hours ) {
		$data['openingHoursSpecification'] = $hours;
	}
	$data['description'] = 'Play-way preschool in Miyapur, Hyderabad for ages 2.5 to 6.5: Playgroup, Nursery, LKG and UKG on an NEP 2020 curriculum.';
	$data['areaServed']  = array( 'Miyapur', 'Ameenpur', 'Beeramguda', 'Bachupally', 'Madinaguda', 'Hyderabad' );
	$same = array();
	foreach ( array( 'facebook', 'instagram' ) as $key ) {
		if ( gfw_has_option( $key ) ) {
			$same[] = gfw_option( $key );
		}
	}
	if ( $same ) {
		$data['sameAs'] = $same;
	}
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}
add_action( 'wp_head', 'golden_fern_school_schema' );

/**
 * Sharing type: "website" for the school's own pages, "article" only for blog
 * posts (Yoast labels every page an article by default).
 */
add_filter( 'wpseo_opengraph_type', static function ( $type ) {
	return is_singular( 'post' ) ? 'article' : 'website';
} );

/**
 * Conversion events for Google Analytics (via Site Kit's gtag): phone taps,
 * "Book a Tour" clicks and enquiry-form submits. Mark them as key events in
 * GA4 once Site Kit is reconnected. Does nothing if gtag is not on the page.
 */
function golden_fern_conversion_events() {
	?>
<script>
document.addEventListener('click', function (e) {
	var a = e.target.closest && e.target.closest('a');
	if (!a || typeof gtag !== 'function') { return; }
	if (a.href.indexOf('tel:') === 0) { gtag('event', 'phone_click', { link_url: a.href }); }
	else if (a.href.indexOf('#enquire') > -1) { gtag('event', 'book_tour_click', { link_text: (a.textContent || '').trim().slice(0, 40) }); }
});
document.addEventListener('submit', function (e) {
	if (typeof gtag === 'function' && e.target.closest && e.target.closest('#enquire')) { gtag('event', 'generate_lead', { form_id: 'enquire' }); }
});
</script>
	<?php
}
add_action( 'wp_footer', 'golden_fern_conversion_events', 99 );
