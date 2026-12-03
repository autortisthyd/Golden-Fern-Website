<?php
/**
 * Site header — logo left, utility pill centre, menu button right; plus the
 * full-screen mega menu the button opens.
 *
 * The pill is the short utility row (Book a Tour / Admissions / Programs /
 * Campus / Contact Us + search) and the mega menu is the full structure:
 * useful links on the left, every section in the middle, and the selected
 * section's children on the right. That split — and which links live where —
 * comes from SITEMAP.md ("Nav update" and "Utility / footer links"); the
 * sections a reference site has that Golden Fern deliberately doesn't
 * (International, News & Publications, Work With Us) stay absent.
 *
 * Sections are a PHP array rather than wp_nav_menu because the middle/right
 * split needs a parent-and-children shape a flat menu location can't express
 * without a custom walker, and the children here are real content (program
 * and facility CPT entries), so they stay correct on their own. Same pattern
 * front-page.php already uses for its tiles.
 *
 * On the homepage the pill and the menu button are .gf-after-continue: the
 * hero is a full-screen scene with its own Continue step, and chrome sitting
 * over the globe competes with it. They fade in when the grid appears
 * (animations.js -> revealChrome), alongside the persona bar. Inner pages
 * have no such step, so there they render normally. The logo is not gated —
 * something has to identify the page from the first frame.
 *
 * See DESIGN.md §4 and ANIMATION.md §4 ("Sticky header").
 */
defined( 'ABSPATH' ) || exit;

$is_home = is_front_page();

/** Permalink for a page slug, or null when that page does not exist yet. */
$gf_page_url = static function ( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : null;
};

// Utility row: short on purpose. Shown in the pill, and repeated as the
// overlay's "Useful links" column.
$utility_links = array_values( array_filter( array(
	array( 'label' => __( 'Book a Tour', 'golden-fern' ), 'url' => $gf_page_url( 'admissions' ) ? $gf_page_url( 'admissions' ) . '#enquire' : null ),
	array( 'label' => __( 'Admissions', 'golden-fern' ), 'url' => $gf_page_url( 'admissions' ) ),
	array( 'label' => __( 'Programs', 'golden-fern' ), 'url' => $gf_page_url( 'programs' ) ),
	array( 'label' => __( 'Campus', 'golden-fern' ), 'url' => $gf_page_url( 'facilities' ) ),
	array( 'label' => __( 'Contact Us', 'golden-fern' ), 'url' => $gf_page_url( 'contact' ) ),
), static function ( $link ) {
	return ! empty( $link['url'] );
} ) );

/** Published entries of a CPT as label/url pairs — empty when none exist. */
$gf_cpt_children = static function ( $post_type, $section_url ) {
	$children = array();
	foreach ( get_posts( array( 'post_type' => $post_type, 'numberposts' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' ) ) as $entry ) {
		// Programs and facilities have their own pages; other types stay on the section page.
		$children[] = array( 'label' => $entry->post_title, 'url' => in_array( $post_type, array( 'program', 'facility' ), true ) ? get_permalink( $entry ) : $section_url );
	}
	return $children;
};

// Middle column. 'children' drives both the chevron and the right-hand
// panel, so a section with nothing real to list renders as a plain link —
// no invented sub-pages.
$nav_sections = array();
foreach ( array(
	array( 'slug' => 'about', 'label' => __( 'Our Story', 'golden-fern' ), 'type' => null ),
	array( 'slug' => 'programs', 'label' => __( 'Programs', 'golden-fern' ), 'type' => 'program' ),
	array( 'slug' => 'facilities', 'label' => __( 'Campus', 'golden-fern' ), 'type' => 'facility' ),
	array( 'slug' => 'teachers', 'label' => __( 'Teachers', 'golden-fern' ), 'type' => null ),
	array( 'slug' => 'admissions', 'label' => __( 'Admissions', 'golden-fern' ), 'type' => 'admissions' ),
	array( 'slug' => 'gallery', 'label' => __( 'Gallery', 'golden-fern' ), 'type' => null ),
	array( 'slug' => 'events', 'label' => __( 'Events', 'golden-fern' ), 'type' => 'gf_event' ),
	array( 'slug' => 'blog', 'label' => __( 'Blog', 'golden-fern' ), 'type' => null ),
	array( 'slug' => 'testimonials', 'label' => __( 'What Parents Say', 'golden-fern' ), 'type' => null ),
	array( 'slug' => 'contact', 'label' => __( 'Contact Us', 'golden-fern' ), 'type' => null ),
) as $section ) {
	$url = $gf_page_url( $section['slug'] );
	if ( ! $url ) {
		continue;
	}
	$children = array();
	if ( 'admissions' === $section['type'] ) {
		$children = array(
			array( 'label' => __( 'Enquire Now', 'golden-fern' ), 'url' => $url . '#enquire' ),
			array( 'label' => __( 'Book a Tour', 'golden-fern' ), 'url' => $url . '#enquire' ),
		);
	} elseif ( $section['type'] ) {
		$children = $gf_cpt_children( $section['type'], $url );
	}
	$nav_sections[ $section['slug'] ] = array( 'label' => $section['label'], 'url' => $url, 'children' => $children );
}

// The right-hand panel opens on the first section that actually has
// children, so it is never an empty column on open.
$default_panel = '';
foreach ( $nav_sections as $slug => $section ) {
	if ( $section['children'] ) {
		$default_panel = $slug;
		break;
	}
}
?>
<header id="site-header"
	data-transparent="<?php echo $is_home ? 'true' : 'false'; ?>"
	class="fixed w-full top-0 z-50 flex justify-between items-center gap-4 transition-colors duration-500 <?php echo $is_home ? 'py-6 px-6 md:px-10 bg-transparent text-white' : 'py-4 px-6 md:px-10 bg-primary-bg/95 backdrop-blur-md shadow-sm text-forest-green'; ?>">

	<!-- White logo over the homepage's dark scene, colour logo on the cream header everywhere else. -->
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="shrink-0 transition-transform hover:scale-105">
		<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/' . ( $is_home ? 'logo-white.png' : 'logo.png' ) ); ?>" width="640" height="268" class="h-12 md:h-16 w-auto" alt="<?php esc_attr_e( 'Golden Fern School', 'golden-fern' ); ?>">
	</a>

	<?php if ( $utility_links ) : ?>
		<!--
			Utility pill, centred on the header rather than laid out in it:
			as a flex child between a wide logo and a narrow button it sits
			visibly off-centre, and only absolute positioning puts it in the
			middle of the viewport where the eye expects it.

			Hidden below lg: five links plus a field cannot fit a phone
			without wrapping to a second row, and on those widths the same
			links are the overlay's first column instead.
		-->
		<nav aria-label="<?php esc_attr_e( 'Quick links', 'golden-fern' ); ?>" class="hidden lg:flex absolute left-1/2 -translate-x-1/2 items-center gap-1 rounded-full px-3 py-2 <?php echo $is_home ? 'gf-after-continue ' : ''; ?><?php echo $is_home ? 'bg-black/40 backdrop-blur-lg border border-white/10 shadow-2xl' : 'bg-forest-green/5 border border-forest-green/10'; ?>">
			<?php foreach ( $utility_links as $link ) : ?>
				<a href="<?php echo esc_url( $link['url'] ); ?>" class="px-4 py-1.5 rounded-full text-sm font-semibold whitespace-nowrap transition-colors <?php echo $is_home ? 'text-white/75 hover:text-white hover:bg-white/10' : 'text-forest-green/75 hover:text-forest-green hover:bg-forest-green/10'; ?>"><?php echo esc_html( $link['label'] ); ?></a>
			<?php endforeach; ?>

			<!--
				A real search field rather than a decorative magnifier: an
				icon on its own either submits an empty query or needs a
				whole expanding-input behaviour to avoid doing so.
			-->
			<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center pl-2 ml-1 <?php echo $is_home ? 'border-l border-white/10' : 'border-l border-forest-green/10'; ?>">
				<label class="sr-only" for="nav-search"><?php esc_html_e( 'Search', 'golden-fern' ); ?></label>
				<input id="nav-search" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search', 'golden-fern' ); ?>" class="w-24 bg-transparent text-sm outline-none <?php echo $is_home ? 'text-white placeholder:text-white/40' : 'text-forest-green placeholder:text-forest-green/40'; ?>">
				<button type="submit" aria-label="<?php esc_attr_e( 'Search', 'golden-fern' ); ?>" class="p-1.5 rounded-full transition-colors <?php echo $is_home ? 'hover:bg-white/10' : 'hover:bg-forest-green/10'; ?>">
					<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"></path></svg>
				</button>
			</form>
		</nav>
	<?php endif; ?>

	<button id="mobile-menu-btn" aria-label="<?php esc_attr_e( 'Open menu', 'golden-fern' ); ?>" aria-expanded="false" aria-controls="mobile-menu" class="w-12 h-12 shrink-0 rounded-full flex items-center justify-center border transition-colors <?php echo $is_home ? 'gf-after-continue ' : ''; ?><?php echo $is_home ? 'border-white/25 bg-white/10 hover:bg-white/20 text-white' : 'border-forest-green/15 bg-forest-green/5 hover:bg-forest-green/10 text-forest-green'; ?>">
		<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 7h16M4 12h16M4 17h16"></path></svg>
	</button>
</header>

<div id="mobile-menu" class="fixed inset-0 z-[60] bg-primary-bg text-forest-green overflow-y-auto">
	<button id="close-menu-btn" class="fixed top-6 right-6 z-10 w-12 h-12 rounded-full bg-forest-green text-primary-bg flex items-center justify-center hover:bg-forest-green/90 transition-colors" aria-label="<?php esc_attr_e( 'Close menu', 'golden-fern' ); ?>">
		<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
	</button>

	<div class="min-h-full max-w-7xl mx-auto px-6 md:px-10 py-16 flex flex-col">
		<div class="grid gap-12 lg:grid-cols-[minmax(0,14rem)_minmax(0,1fr)_minmax(0,18rem)] lg:gap-16 flex-1">

			<!-- Left: identity, then the same utility links the pill carries -->
			<div>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="block mb-10">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo.png' ); ?>" width="640" height="268" class="h-20 w-auto" alt="<?php esc_attr_e( 'Golden Fern School', 'golden-fern' ); ?>">
				</a>
				<?php if ( $utility_links ) : ?>
					<p class="text-xs uppercase tracking-[0.25em] text-forest-green/50 mb-4"><?php esc_html_e( 'Useful links', 'golden-fern' ); ?></p>
					<ul class="flex flex-col gap-3 text-base">
						<?php foreach ( $utility_links as $link ) : ?>
							<li><a href="<?php echo esc_url( $link['url'] ); ?>" class="hover:text-warm-gold transition-colors"><?php echo esc_html( $link['label'] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>

			<!-- Middle: every section, divided -->
			<nav aria-label="<?php esc_attr_e( 'Main menu', 'golden-fern' ); ?>">
				<ul>
					<?php foreach ( $nav_sections as $slug => $section ) : ?>
						<li class="border-b border-forest-green/15">
							<a href="<?php echo esc_url( $section['url'] ); ?>"<?php if ( $section['children'] ) : ?> data-section="<?php echo esc_attr( $slug ); ?>"<?php echo $slug === $default_panel ? ' data-active="true"' : ''; ?><?php endif; ?> class="mm-section flex items-center justify-between gap-4 py-5 font-serif text-2xl md:text-3xl transition-colors hover:text-warm-gold">
								<span><?php echo esc_html( $section['label'] ); ?></span>
								<?php if ( $section['children'] ) : ?>
									<svg class="w-5 h-5 shrink-0 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
								<?php endif; ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</nav>

			<!--
				Right: the selected section's children. Every panel is
				rendered and hidden, and JS only flips which one is shown, so
				no part of the menu structure is duplicated in JavaScript.
			-->
			<div>
				<?php foreach ( $nav_sections as $slug => $section ) : ?>
					<?php if ( ! $section['children'] ) { continue; } ?>
					<ul data-panel="<?php echo esc_attr( $slug ); ?>" class="flex flex-col gap-5"<?php echo $slug === $default_panel ? '' : ' hidden'; ?>>
						<?php foreach ( $section['children'] as $child ) : ?>
							<li><a href="<?php echo esc_url( $child['url'] ); ?>" class="text-xl md:text-2xl font-serif underline decoration-warm-gold/60 decoration-1 underline-offset-8 hover:decoration-warm-gold hover:text-warm-gold transition-colors"><?php echo esc_html( $child['label'] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				<?php endforeach; ?>
			</div>
		</div>

		<!--
			Footer row: the social pair plus legal. LinkedIn and the
			reference's regulatory links are deliberately absent — see
			SITEMAP.md "Utility / footer links".
		-->
		<div class="mt-16 pt-8 border-t border-forest-green/15 flex flex-wrap gap-x-8 gap-y-3 justify-between text-sm text-forest-green/70">
			<div class="flex gap-6">
				<?php // Only real links: an unset network is not shown (it used to link to "#"). ?>
				<?php foreach ( array( 'instagram' => 'Instagram', 'facebook' => 'Facebook' ) as $gf_net => $gf_net_label ) : ?>
					<?php if ( gfw_has_option( $gf_net ) ) : ?>
						<a href="<?php echo esc_url( gfw_option( $gf_net ) ); ?>" rel="noopener" class="hover:text-warm-gold transition-colors"><?php echo esc_html( $gf_net_label ); ?></a>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
			<?php if ( get_privacy_policy_url() ) : ?>
				<a href="<?php echo esc_url( get_privacy_policy_url() ); ?>" class="hover:text-warm-gold transition-colors"><?php esc_html_e( 'Privacy Policy', 'golden-fern' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</div>
