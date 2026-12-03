<?php
/**
 * Homepage — a single fixed viewport (body is overflow-hidden/h-screen for
 * is_front_page(), see header.php), matching the reference: dragging pans
 * the grid, the page itself never scrolls. See ANIMATION.md §2.
 */
get_header();

$about_page      = get_page_by_path( 'about' );
$programs_page   = get_page_by_path( 'programs' );
$facilities_page = get_page_by_path( 'facilities' );
$admissions_page = get_page_by_path( 'admissions' );

// Tile grid content. The cards are the Canvas Cards content type (wp-admin >
// Canvas Cards) — the same list the golden-fern-theme build drove its homepage
// from — so the client edits the homepage from one screen instead of this file.
// Each card carries a kicker, an optional date, an optional description and an
// optional link.
//
// Card skins. The canvas mixes the dark greens with the site's cream
// surfaces, so the globe shows both halves of the palette rather than one
// wall of green. Each skin carries its own text colours because the cream
// cards can't keep the dark cards' white-on-green treatment: warm gold on
// cream measures about 2.2:1, well under the readable floor, so on those the
// eyebrow drops to forest green like every other light surface on the site.
//
// Scattered, not shuffled: seven skins against a sixteen-column grid shifts
// the pattern by two every row, so it never lines up into stripes, while a
// given card still looks the same on every visit instead of re-rolling its
// colour under the visitor between page loads.
//
// Solid fills, applied to .tile itself. The *globe* is what's meant to read
// as open — you see the far side of it through the gaps between cards, the
// way the reference does — not the cards themselves. Translucent cards made
// every card a window onto three others and the whole thing turned to mush.
// The card's bow across the sphere is shading (.tile::after in style.css),
// not geometry: a real bend needs 3D-transformed strips inside every card,
// and each one of those forces its own render surface — 8 per card pinned
// this scene at 12fps on integrated graphics against 128fps without them,
// to represent about 5px of actual curvature on screen.
//
// Frames are a hairline set in from the edge (.tile-frame), gold on the dark
// cards, as the reference's text cards have — an edge-hugging white border
// read as a UI panel rather than a printed card.
$card_skins = array(
	array( 'bg' => 'bg-forest-green', 'frame' => 'border-warm-gold/40',    'eyebrow' => 'text-warm-gold',         'title' => 'text-white',        'date' => 'text-white/60' ),
	array( 'bg' => 'bg-primary-bg tile--light', 'frame' => 'border-forest-green/20', 'eyebrow' => 'text-forest-green/70', 'title' => 'text-forest-green', 'date' => 'text-text-dark/55' ),
	array( 'bg' => 'bg-[#0A1F19]',    'frame' => 'border-warm-gold/40',    'eyebrow' => 'text-warm-gold',         'title' => 'text-white',        'date' => 'text-white/60' ),
	array( 'bg' => 'bg-[#1B4B3A]',    'frame' => 'border-warm-gold/40',    'eyebrow' => 'text-warm-gold',         'title' => 'text-white',        'date' => 'text-white/60' ),
	array( 'bg' => 'bg-secondary-bg tile--light', 'frame' => 'border-forest-green/20', 'eyebrow' => 'text-forest-green/70', 'title' => 'text-forest-green', 'date' => 'text-text-dark/55' ),
	array( 'bg' => 'bg-[#0F2C22]',    'frame' => 'border-warm-gold/40',    'eyebrow' => 'text-warm-gold',         'title' => 'text-white',        'date' => 'text-white/60' ),
	array( 'bg' => 'bg-forest-green', 'frame' => 'border-warm-gold/40',    'eyebrow' => 'text-warm-gold',         'title' => 'text-white',        'date' => 'text-white/60' ),
);
$tiles = array();

foreach ( gfw_get_items( 'gfw_canvas_card' ) as $card ) {
	$link = (string) get_post_meta( $card->ID, '_gfw_link', true );
	$desc = (string) get_post_meta( $card->ID, '_gfw_description', true );

	// A card that only links somewhere still has something to say before you
	// commit to going there — borrow the destination page's own subtitle
	// rather than inventing a blurb for it.
	if ( '' === $desc && $link ) {
		$linked_id = url_to_postid( $link );
		if ( $linked_id ) {
			$desc = (string) gfw_field( 'page_subtitle', $linked_id );
		}
	}

	$thumb = (int) get_post_thumbnail_id( $card->ID );

	$tiles[] = array(
		'title'   => get_the_title( $card ),
		'eyebrow' => (string) get_post_meta( $card->ID, '_gfw_kicker', true ),
		'date'    => (string) get_post_meta( $card->ID, '_gfw_date', true ),
		'desc'    => $desc,
		'href'    => $link,
		'image'   => $thumb ? (string) wp_get_attachment_image_url( $thumb, 'gfw-hero' ) : '',
	);
}

// Fallback, only when no Canvas Cards exist: the nav destinations and the real
// Program entries, so a fresh install still gets a populated globe rather than
// an empty one.
if ( ! $tiles ) {
	$pages = array(
		array( $about_page, __( 'Our Story', 'golden-fern' ), __( 'Discover Golden Fern', 'golden-fern' ) ),
		array( $programs_page, __( 'Curriculum', 'golden-fern' ), __( 'Playgroup to UKG', 'golden-fern' ) ),
		array( $admissions_page, __( 'Admissions', 'golden-fern' ), __( 'Start Your Journey', 'golden-fern' ) ),
		array( $facilities_page, __( 'Campus', 'golden-fern' ), __( 'Masterplan', 'golden-fern' ) ),
	);
	foreach ( $pages as $entry ) {
		if ( ! $entry[0] ) {
			continue;
		}
		$tiles[] = array(
			'title'   => $entry[2],
			'eyebrow' => $entry[1],
			'date'    => '',
			'desc'    => (string) gfw_field( 'page_subtitle', $entry[0]->ID ),
			'href'    => get_permalink( $entry[0] ),
			'image'   => '',
		);
	}
	foreach ( gfw_get_items( 'gfw_program' ) as $program ) {
		$tiles[] = array(
			'title'   => get_the_title( $program ),
			'eyebrow' => __( 'Program', 'golden-fern' ),
			'date'    => (string) get_post_meta( $program->ID, '_gfw_age_range', true ),
			'desc'    => (string) get_post_meta( $program->ID, '_gfw_blurb', true ),
			'href'    => $programs_page ? get_permalink( $programs_page ) : '',
			'image'   => '',
		);
	}
}

// Blog cards. Every published article joins the globe (newest first), with the
// page and program cards spread evenly between them, so the globe is made of
// real, different pages instead of the same eight cards repeated. Fewer than 80
// cards is fine: the page script repeats cards only to fill what is left, so
// every new article that goes live replaces one repeat.
$blog_tiles = array();
foreach ( get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 80, 'orderby' => 'date', 'order' => 'DESC', 'no_found_rows' => true ) ) as $blog_post ) {
	$blog_cats    = get_the_category( $blog_post->ID );
	$blog_tiles[] = array(
		'title'   => get_the_title( $blog_post ),
		'eyebrow' => ( $blog_cats && 'uncategorized' !== $blog_cats[0]->slug ) ? $blog_cats[0]->name : __( 'Blog', 'golden-fern' ),
		'date'    => get_the_date( 'j M Y', $blog_post ),
		'desc'    => has_excerpt( $blog_post ) ? wp_strip_all_tags( get_the_excerpt( $blog_post ) ) : '',
		'href'    => get_permalink( $blog_post ),
		'image'   => '',
		'post'    => true,
	);
}
// The page and program cards are the important ones: they get their own look (gold) so they stand out among the articles.
foreach ( $tiles as $key_i => $key_tile ) {
	$tiles[ $key_i ]['key'] = true;
}
if ( $blog_tiles ) {
	$page_tiles = $tiles;
	$tiles      = array();
	$gap        = max( 1, (int) floor( count( $blog_tiles ) / max( 1, count( $page_tiles ) ) ) );
	foreach ( $blog_tiles as $blog_i => $blog_tile ) {
		$tiles[] = $blog_tile;
		if ( 0 === ( $blog_i + 1 ) % $gap && $page_tiles ) {
			$tiles[] = array_shift( $page_tiles );
		}
	}
	$tiles = array_slice( array_merge( $tiles, $page_tiles ), 0, 80 );
}

// Gallery cards: a Gallery photo (wp-admin > Gallery) shown picture only, placed
// after every fourth card so about one card in five is a photo. Each opens the
// Gallery page. Photos are used in turn, so adding more Gallery photos means
// fewer repeats. Only Gallery photos are used on the globe.
$gallery_cards = array();
foreach ( gfw_get_items( 'gfw_gallery' ) as $gallery_item ) {
	$gallery_thumb = (int) get_post_thumbnail_id( $gallery_item->ID );
	if ( $gallery_thumb ) {
		$gallery_cards[] = array(
			'title' => get_the_title( $gallery_item ),
			'photo' => (string) wp_get_attachment_image_url( $gallery_thumb, 'gfw-portrait' ),
		);
	}
}
$gallery_page = get_page_by_path( 'gallery' );
if ( $gallery_cards && $gallery_page ) {
	$with_gallery = array();
	$gallery_n    = 0;
	foreach ( $tiles as $tile_i => $tile_item ) {
		$with_gallery[] = $tile_item;
		if ( 3 === $tile_i % 4 ) {
			$gallery_card   = $gallery_cards[ $gallery_n % count( $gallery_cards ) ];
			$with_gallery[] = array(
				'title'   => $gallery_card['title'],
				'eyebrow' => __( 'Gallery', 'golden-fern' ),
				'date'    => '',
				'desc'    => '',
				'href'    => get_permalink( $gallery_page ),
				'image'   => '',
				'photo'   => $gallery_card['photo'],
			);
			++$gallery_n;
		}
	}
	$tiles = array_slice( $with_gallery, 0, 80 );
}

// The globe settles on the card nearest the middle of the grid when the visitor
// taps Continue. Put the Admissions card ("Start Your Journey") there, so
// the first card they land on is an important one rather than a random article.
$centre_i = 40;
if ( count( $tiles ) > $centre_i ) {
	foreach ( $tiles as $adm_i => $adm_tile ) {
		if ( ! empty( $adm_tile['key'] ) && false !== strpos( $adm_tile['href'], '/admissions' ) ) {
			$swap                = $tiles[ $centre_i ];
			$tiles[ $centre_i ]  = $adm_tile;
			$tiles[ $adm_i ]     = $swap;
			break;
		}
	}
}

// The sphere reads as a filled globe with cards covering its surface,
// spaced with visible gaps (and glimpses of the cards behind) rather than
// packed edge-to-edge; repeating the real tiles to hit a fixed target is
// cheaper and more honest than inventing filler copy. animations.js splits
// this count into rows and columns itself, from the card's proportions, so
// it just needs to match the mesh animations.js builds — 80 is 6 rows on 16
// shared meridians, the middle four rows using all 16 and the two polar
// rows every other one. Tighter column spacing needs more columns, so the
// count follows from that rather than being picked first.
//
// The markup prints each card once. animations.js (initHeroScene) clones them
// up to this count, in the same order the old array_merge() repeat used, so
// the page no longer carries the same eight cards ten times over.
$sphere_tile_count = 80;
?>

<!--
	Sphere-to-grid hero, click-and-drag only — no page scroll (see
	ANIMATION.md §2). On load, tiles auto-animate from a 3D sphere into
	their flat CSS grid positions (#scene). After that settles, dragging
	pans the grid to bring other tiles to center; the centered tile gets a
	small focus zoom. The headline/Continue overlay (#hero-intro) fades out
	as part of the same intro animation — it doesn't navigate or scroll.

	Clicking a card opens the pop-up below rather than navigating: on a
	canvas you move through, a card that yanks you off the page costs you
	your place in it. Anything with somewhere to go offers the link inside
	the pop-up instead, once you have read what it is.
-->
<section id="hero-scene-section" class="relative h-dvh w-screen overflow-hidden flex items-center justify-center">
	<?php
	// A circle below md: an `ellipse` takes the viewport's proportions, and on
	// a portrait phone that squeezes the clear centre to ~60px wide, so the
	// focused card came out dark down both sides.
	?>
	<div id="hero-vignette" class="absolute inset-0 pointer-events-none z-40 bg-[radial-gradient(circle_at_center,_transparent_35%,_#12352B_100%)] md:bg-[radial-gradient(ellipse_at_center,_transparent_22%,_#12352B_100%)]"></div>

	<script>try { if ( window.localStorage.getItem( 'gfIntroSeen' ) === '1' ) { document.documentElement.classList.add( 'intro-seen' ); } } catch ( e ) {}</script>
	<style>
		/* Returning visitors skip the intro: no logo screen, no video. */
		.intro-seen #preloader, .intro-seen #intro-video { display: none !important; }
		/* Cards with a photo: white text on the darkened picture (the page script re-colours repeated cards, so this wins with !important). */
		/* Article cards have long titles: smaller type, at most five lines. */
		.tile--post .tile-content .font-serif { font-size: 1.3rem; line-height: 1.25; display: -webkit-box; -webkit-line-clamp: 5; -webkit-box-orient: vertical; overflow: hidden; }
		/* Important cards (pages and programs): gold with dark green text and a stronger frame, so they stand out from the articles. */
		.tile--key { background-color: #E0B655 !important; }
		.tile--key .tile-frame { border-color: #12352B !important; border-width: 2px; }
		.tile--key .tile-content span { color: #12352B !important; }
		.tile--key .tile-content .uppercase { color: rgba(18, 53, 43, .8) !important; font-weight: 700; }
		.tile--photo .tile-content span { color: #fff !important; text-shadow: 0 1px 10px rgba(0, 0, 0, .5); }
		/* Gallery photo cards: the photo with a short dark caption strip at the bottom (card name in white). */
		.tile--photo .tile-content { inset: auto 0 0 0; height: auto; padding: 3rem 1rem 1.1rem; justify-content: flex-end; background: linear-gradient(to top, rgba(10, 31, 25, .9), rgba(10, 31, 25, 0)); border-radius: 0 0 0.75rem 0.75rem; }
		.tile--photo .tile-content .font-serif { font-size: 1.3rem; line-height: 1.2; }
	</style>
	<?php // Headline and school text come first in the page source; the globe's 80 article links follow. ?>
	<!-- Intro overlay: headline + Continue. Fades out in place; it doesn't scroll. -->
	<div id="hero-intro">
		<h1 class="font-serif text-4xl md:text-6xl text-white mb-6 drop-shadow-lg px-6">
			<span class="hero-word inline-block">Where</span>
			<span class="hero-word inline-block">Little</span>
			<span class="hero-word inline-block">Steps</span>
			<span class="hero-word inline-block">Begin</span>
			<span class="hero-word inline-block text-warm-gold italic">Big</span>
			<span class="hero-word inline-block text-warm-gold italic">Journeys</span>
			<span class="sr-only"> - Play School and Preschool in Ameenpur, Miyapur</span>
		</h1>
		<p class="hero-interactive text-white/80 max-w-md mx-auto text-sm leading-relaxed mb-6 px-6">
			<?php esc_html_e( 'A nurturing play school and preschool in Miyapur, Hyderabad, where every child is encouraged to explore, play, and grow through an NEP 2020-aligned, play-way curriculum.', 'golden-fern' ); ?>
		</p>
		<button id="hero-continue" class="hero-interactive pointer-events-auto border border-warm-gold text-warm-gold uppercase tracking-widest text-xs font-bold px-6 py-3 rounded-full hover:text-white">
			<?php esc_html_e( 'Continue', 'golden-fern' ); ?>
		</button>
	</div>

	<?php
	// Text for screen readers and search engines. The homepage is one fixed
	// viewport with no scrolling, so the school's plain-language description
	// lives here rather than on screen. Facts come from the school's details sheet.
	$gf_programs   = $programs_page ? get_permalink( $programs_page ) : '';
	$gf_admissions = $admissions_page ? get_permalink( $admissions_page ) : '';
	$gf_contact    = get_page_by_path( 'contact' );
	$gf_contact    = $gf_contact ? get_permalink( $gf_contact ) : '';
	?>
	<div class="sr-only">
		<p>Where little steps begin big journeys: Golden Fern School is a play school and preschool in Miyapur, Hyderabad, for children from 2.5 to 6.5 years. Children start with Playgroup and move through Nursery, LKG and UKG, so every big journey begins on a happy, confident foundation.</p>
		<p>We believe every child is unique and deserves a nurturing environment to learn, explore and grow. Our joyful learning atmosphere helps children develop confidence, creativity, curiosity and essential life skills, through interactive learning experiences and a play-way curriculum aligned with NEP 2020.</p>
		<p>Our teacher-to-child ratio is 1:20, so every child receives individual attention in a caring, safe environment where they feel valued and encouraged. Our dedicated teachers work closely with parents to build a strong foundation for lifelong learning.</p>
		<p>Playgroup is for children from 2.5 years, Nursery for 3.5 to 4.5 years, LKG for 4.5 to 5.5 years and UKG for 5.5 to 6.5 years. Read about our <a href="<?php echo esc_url( $gf_programs ); ?>">programs</a>, our <a href="<?php echo esc_url( home_url( '/day-care-in-ameenpur-miyapur/' ) ); ?>">day care</a> and the <a href="<?php echo esc_url( $gf_admissions ); ?>">admissions process</a>, or <a href="<?php echo esc_url( $gf_contact ); ?>">contact the school</a> to book a campus visit.</p>
		<p>Find us at Plot #23, Potluri Bhawan, Virginia's Garden Paradise, Road No. 2, Srivani Nagar, Besides Coca-Cola, Ameenpur, Miyapur, Hyderabad, Telangana 502032. The office is open from 9:00 AM to 4:00 PM, Monday to Friday, and from 9:00 AM to 12:00 PM on Saturday, and is closed on Sunday. Call the school on <a href="tel:+919912212382">+91 99122 12382</a> or message the school on <a href="https://wa.me/917995122230">WhatsApp at +91 79951 22230</a>.</p>
	</div>

	<div id="scene" class="tile-grid relative z-10" data-tile-count="<?php echo (int) $sphere_tile_count; ?>" data-skins="<?php echo esc_attr( wp_json_encode( $card_skins ) ); ?>">
		<?php foreach ( $tiles as $i => $tile ) :
			$skin  = $card_skins[ $i % count( $card_skins ) ];
			$photo = ! empty( $tile['photo'] ) ? $tile['photo'] : '';
			if ( $photo ) {
				$skin = $card_skins[0]; // photo cards always take the dark card's white text
			}
			?>
			<?php
			// No colour transition on the card itself: nothing changes its fill,
			// and a transition there is only more work for every card in the
			// scene to carry through the globe and the flatten.
			//
			// A card that points at a page IS a link, and goes there when you
			// tap it — a pop-up in front of a destination you already named on
			// the card is a step that asks to be dismissed. Cards with nowhere
			// to go (an event, a notice) keep the pop-up: it is the only place
			// their copy can be read.
			$tile_linked = '' !== $tile['href'];
			$tile_tag    = $tile_linked ? 'a' : 'button';
			// draggable="false" as well as the stylesheet's -webkit-user-drag:
			// that property is WebKit-only, and a link is natively draggable,
			// so in Firefox a drag begun on a card would tear off a link ghost
			// instead of panning the scene.
			$tile_attrs  = $tile_linked
				? ' href="' . esc_url( $tile['href'] ) . '" draggable="false"'
				: ' type="button" data-card-detail';
			if ( $photo ) {
				// Picture only; the card's words stay in the page for screen readers and search.
				$tile_attrs .= ' style="background-image:url(' . esc_url( $photo ) . ');background-size:cover;background-position:center"';
			}
			?>
			<<?php echo esc_attr( $tile_tag ); ?><?php echo $tile_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped per branch above. ?> class="tile group cursor-pointer<?php echo $photo ? ' tile--photo' : ''; ?><?php echo ! empty( $tile['post'] ) ? ' tile--post' : ''; ?><?php echo ! empty( $tile['key'] ) ? ' tile--key' : ''; ?> <?php echo esc_attr( $skin['bg'] ); ?>">
				<span class="tile-frame border <?php echo esc_attr( $skin['frame'] ); ?> group-hover:border-warm-gold transition-colors duration-300"></span>
				<span class="tile-content flex flex-col items-center justify-center text-center p-6">
					<?php if ( $tile['eyebrow'] ) : ?>
						<span class="<?php echo esc_attr( $skin['eyebrow'] ); ?> text-[0.6rem] uppercase tracking-[0.2em] mb-2"><?php echo esc_html( $tile['eyebrow'] ); ?></span>
					<?php endif; ?>
					<span class="font-serif text-2xl md:text-3xl leading-tight <?php echo esc_attr( $skin['title'] ); ?> block"><?php echo esc_html( $tile['title'] ); ?></span>
					<?php if ( $tile['date'] ) : ?>
						<span class="<?php echo esc_attr( $skin['date'] ); ?> text-[0.65rem] mt-2"><?php echo esc_html( $tile['date'] ); ?></span>
					<?php endif; ?>
				</span>
				<?php
				// The pop-up's copy travels inside the card rather than in a
				// data- attribute, so quotes and line breaks survive intact.
				// .card-detail is display:none — it is only ever read by JS.
				?>
				<span class="card-detail"
					data-title="<?php echo esc_attr( $tile['title'] ); ?>"
					data-kicker="<?php echo esc_attr( $tile['eyebrow'] ); ?>"
					data-date="<?php echo esc_attr( $tile['date'] ); ?>"
					data-link="<?php echo esc_url( $tile['href'] ); ?>"
					data-full="<?php echo esc_url( $tile['image'] ); ?>"><?php echo esc_html( $tile['desc'] ); ?></span>
			</<?php echo esc_attr( $tile_tag ); ?>>
		<?php endforeach; ?>
	</div>




	<?php
	/*
	 * Persona picker. "I am a …" and "Exploring …" each open a stack of
	 * choices above the bar, like the reference. Picking a topic glides the
	 * canvas to the nearest card that links to it (animations.js ->
	 * focusLink) rather than leaving the page; a topic no card links to is a
	 * plain link and goes there. Picking a persona swaps in that persona's
	 * topics and goes to its starting one.
	 *
	 * Topics are pages, looked up by slug like the header's, so a missing
	 * page just drops out of the list. Welcome is here because this bar is
	 * the only route to that page (nothing else links to it). Lists are
	 * alphabetical, top to bottom, as the reference's are.
	 */
	$page_link = static function ( $slug ) {
		$page = get_page_by_path( $slug );
		return $page ? get_permalink( $page ) : '';
	};
	$welcome_url = gfw_page_url( 'template-welcome.php' );
	$topics      = array(
		'admissions'  => array( __( 'Admissions', 'golden-fern' ), $page_link( 'admissions' ) ),
		'campus'      => array( __( 'Campus', 'golden-fern' ), $page_link( 'facilities' ) ),
		'contact'     => array( __( 'Contact', 'golden-fern' ), $page_link( 'contact' ) ),
		'events'      => array( __( 'Events', 'golden-fern' ), $page_link( 'events' ) ),
		'gallery'     => array( __( 'Gallery', 'golden-fern' ), $page_link( 'gallery' ) ),
		'story'       => array( __( 'Our Story', 'golden-fern' ), $page_link( 'about' ) ),
		'programs'    => array( __( 'Programs', 'golden-fern' ), $page_link( 'programs' ) ),
		'teachers'    => array( __( 'Teachers', 'golden-fern' ), $page_link( 'teachers' ) ),
		// gfw_page_url falls back to the home URL; that isn't a Welcome page.
		'welcome'     => array( __( 'Welcome Guide', 'golden-fern' ), untrailingslashit( $welcome_url ) === untrailingslashit( home_url( '/' ) ) ? '' : $welcome_url ),
		'parents-say' => array( __( 'What Parents Say', 'golden-fern' ), $page_link( 'testimonials' ) ),
	);
	$personas = array(
		'current-parent' => array( 'label' => __( 'Current Parent', 'golden-fern' ), 'start' => 'events', 'topics' => array( 'contact', 'events', 'gallery', 'teachers' ) ),
		'new-parent'     => array( 'label' => __( 'New Parent', 'golden-fern' ), 'start' => 'programs', 'topics' => array( 'admissions', 'campus', 'story', 'programs', 'welcome', 'parents-say' ) ),
		'visitor'        => array( 'label' => __( 'Visitor', 'golden-fern' ), 'start' => 'story', 'topics' => array( 'campus', 'contact', 'gallery', 'story' ) ),
	);
	$start_persona = 'new-parent';
	foreach ( $personas as $key => $persona ) {
		$personas[ $key ]['topics'] = array_values( array_filter( $persona['topics'], static function ( $topic ) use ( $topics ) {
			return '' !== $topics[ $topic ][1];
		} ) );
	}
	$start_topic = $personas[ $start_persona ]['start'];
	?>

	<!-- Behind the bar while a picker is open: blurs the canvas, and a click on it closes the picker. -->
	<div id="persona-scrim" class="persona-scrim" aria-hidden="true"></div>

	<!--
		Bottom persona selector — fixed to the viewport, not part of the scene.
		Deliberately NOT .hero-interactive: that group comes in with the
		headline over the globe, and this bar belongs to the flat canvas, so
		it stays hidden until the flatten finishes — same .gf-after-continue
		group as the header's pill and menu button.
	-->
	<div id="persona-bar" data-open="" class="gf-after-continue fixed bottom-6 md:bottom-10 left-1/2 -translate-x-1/2 z-50 flex items-center gap-2 md:gap-4 bg-[#0A1F19]/85 md:bg-black/40 md:backdrop-blur-lg p-2 rounded-full border border-white/10 shadow-2xl pointer-events-auto">
	<?php
	// Below md the prefix stacks over the label: side by side the bar is
	// wider than a phone, and the flex row crushed "I am a" onto three
	// lines and the fern badge into an oval.
	//
	// And no backdrop blur below md, a near-opaque fill instead: a blur has
	// to be recomputed every frame anything moves behind it, which is every
	// frame of every drag on this canvas — a cost a phone pays in stutter.
	?>
	<div class="persona-pick persona-pick--start">
		<div id="persona-menu-who" class="persona-menu">
			<ul aria-label="<?php esc_attr_e( 'I am a', 'golden-fern' ); ?>">
				<?php $n = count( $personas ); foreach ( $personas as $key => $persona ) : $n--; ?>
					<li><button type="button" class="persona-option" style="--n: <?php echo (int) $n; ?>" data-persona="<?php echo esc_attr( $key ); ?>" aria-current="<?php echo $key === $start_persona ? 'true' : 'false'; ?>"><?php echo esc_html( $persona['label'] ); ?></button></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<button type="button" data-picker="who" aria-expanded="false" aria-controls="persona-menu-who" class="persona-pill px-4 md:px-6 py-1.5 md:py-2.5 rounded-full text-sm font-semibold leading-tight whitespace-nowrap flex flex-col md:flex-row items-center md:gap-2">
			<span class="persona-pill__prefix text-xs md:text-sm"><?php esc_html_e( 'I am a', 'golden-fern' ); ?></span> <span data-value><?php echo esc_html( $personas[ $start_persona ]['label'] ); ?></span>
		</button>
	</div>
	<?php
	// The badge's fern is fern.svg's frond, inline so it can draw itself in,
	// sway, and lean toward whichever link you point at (style.css, "Persona
	// bar badge"). Every other leaflet pair: at 26px the full ten close up
	// into a solid blob. Right leaflets mirror the left across the stem.
	$fern_rows = array(
		array( 128.0, 39.5, 127.1, 29.0, 116.5 ),
		array( 104.8, 32.6, 103.3, 15.3, 85.7 ),
		array( 81.6, 36.4, 80.4, 22.8, 66.6 ),
		array( 58.4, 40.4, 57.6, 30.7, 47.8 ),
		array( 35.2, 44.7, 34.7, 39.3, 29.3 ),
	);
	?>
	<span class="persona-badge" aria-hidden="true">
		<span class="persona-badge__lean">
			<svg class="persona-badge__fern" viewBox="0 0 100 144" fill="none" stroke="currentColor" stroke-width="8" stroke-linecap="round" stroke-linejoin="round">
				<path pathLength="1" style="--i: 0" d="M50 138V14"/>
				<?php foreach ( $fern_rows as $n => $r ) : ?>
					<path pathLength="1" style="--i: <?php echo (int) $n + 1; ?>" d="<?php echo esc_attr( "M50 {$r[0]} Q{$r[1]} {$r[2]} {$r[3]} {$r[4]}" ); ?>"/>
					<path pathLength="1" style="--i: <?php echo (int) $n + 1; ?>" d="<?php echo esc_attr( 'M50 ' . $r[0] . ' Q' . ( 100 - $r[1] ) . ' ' . $r[2] . ' ' . ( 100 - $r[3] ) . ' ' . $r[4] ); ?>"/>
				<?php endforeach; ?>
			</svg>
		</span>
		<span class="persona-badge__sheen"></span>
	</span>
	<div class="persona-pick persona-pick--end">
		<div id="persona-menu-topic" class="persona-menu">
			<?php foreach ( $personas as $key => $persona ) : ?>
				<ul data-topics-for="<?php echo esc_attr( $key ); ?>" aria-label="<?php esc_attr_e( 'Exploring', 'golden-fern' ); ?>"<?php echo $key === $start_persona ? '' : ' hidden'; ?>>
					<?php $n = count( $persona['topics'] ); foreach ( $persona['topics'] as $topic ) : $n--; ?>
						<li><a class="persona-option" style="--n: <?php echo (int) $n; ?>" href="<?php echo esc_url( $topics[ $topic ][1] ); ?>" aria-current="<?php echo $topic === $persona['start'] ? 'true' : 'false'; ?>"><?php echo esc_html( $topics[ $topic ][0] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endforeach; ?>
		</div>
		<button type="button" data-picker="topic" aria-expanded="false" aria-controls="persona-menu-topic" class="persona-pill px-4 md:px-6 py-1.5 md:py-2.5 rounded-full text-sm font-semibold leading-tight whitespace-nowrap flex flex-col md:flex-row items-center md:gap-2">
			<span class="persona-pill__prefix text-xs md:text-sm"><?php esc_html_e( 'Exploring', 'golden-fern' ); ?></span> <span data-value><?php echo esc_html( $topics[ $start_topic ][0] ); ?></span>
		</button>
	</div>
	</div>
</section>

<?php
/**
 * The canvas's own cursor (animations.js -> initCanvasCursor). Outside the
 * section so it isn't caught in the scene's perspective, and hidden until the
 * flat canvas exists and a mouse is confirmed — touch never sees it.
 */
?>
<div id="canvas-cursor" class="canvas-cursor" data-state="hidden" aria-hidden="true" hidden>
	<span class="canvas-cursor__fill"></span>
	<span class="canvas-cursor__glyph">
		<svg class="canvas-cursor__icon" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
			<path class="canvas-cursor__axes" d="M2 12h20M12 2v20"/>
			<path class="canvas-cursor__head" style="--dx: 0px; --dy: -1px" d="M9 5l3-3 3 3"/>
			<path class="canvas-cursor__head" style="--dx: 1px; --dy: 0px" d="M19 9l3 3-3 3"/>
			<path class="canvas-cursor__head" style="--dx: 0px; --dy: 1px" d="M15 19l-3 3-3-3"/>
			<path class="canvas-cursor__head" style="--dx: -1px; --dy: 0px" d="M5 9l-3 3 3 3"/>
		</svg>
		<span class="canvas-cursor__label"><?php esc_html_e( 'View', 'golden-fern' ); ?></span>
	</span>
</div>

<?php
/**
 * The card pop-up. Outside #hero-scene-section on purpose: that section is
 * overflow-hidden and carries the scene's `perspective`, and a dialog is
 * cleaner to reason about when it is neither clipped nor inside a 3D context.
 * showModal() promotes it to the top layer either way.
 */
?>
<dialog id="card-dialog" class="card-dialog" aria-labelledby="card-dialog-title">
	<button type="button" class="card-dialog__close" data-close>
		<?php gfw_the_icon( 'close', 'w-6 h-6' ); ?>
		<span class="sr-only"><?php esc_html_e( 'Close', 'golden-fern' ); ?></span>
	</button>

	<img class="card-dialog__image" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="" hidden>

	<div class="card-dialog__body">
		<p class="card-dialog__kicker eyebrow text-forest mb-2" hidden></p>
		<h2 id="card-dialog-title" class="card-dialog__title font-serif t-h3 text-forest"></h2>
		<p class="card-dialog__date text-sm text-ink/75 mt-1" hidden></p>
		<p class="card-dialog__text text-ink/80 mt-4"></p>
		<a class="card-dialog__link btn btn-primary mt-6" href="#" hidden>
			<?php esc_html_e( 'Find out more', 'golden-fern' ); ?>
		</a>
	</div>
</dialog>

<?php
/**
 * No footer, no sections below the fold: the homepage is a single fixed
 * viewport (body has overflow-hidden/h-screen for is_front_page(), see
 * header.php), matching the reference — dragging pans the grid, it never
 * scrolls the page.
 */
get_footer();
