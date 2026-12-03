<?php
/**
 * Shared components. Every repeated piece of markup lives here once.
 *
 * @package goldenfern
 */

defined( 'ABSPATH' ) || exit;

/**
 * Inline SVG icons.
 *
 * @param string $name  Icon name.
 * @param string $class CSS classes.
 * @return string
 */
function gfw_icon( $name, $class = 'w-5 h-5' ) {
	$stroke = '<svg class="%1$s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%2$s</svg>';
	$solid  = '<svg class="%1$s" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">%2$s</svg>';

	$icons = array(
		'menu'      => array( $stroke, '<path d="M4 7h16M4 12h16M4 17h16"/>' ),
		'move'      => array( $stroke, '<path d="M12 3v18M3 12h18"/><path d="M12 3 9.5 5.5M12 3l2.5 2.5M12 21l-2.5-2.5M12 21l2.5-2.5M3 12l2.5-2.5M3 12l2.5 2.5M21 12l-2.5-2.5M21 12l-2.5 2.5"/>' ),
		'close'     => array( $stroke, '<path d="M6 6l12 12M18 6L6 18"/>' ),
		'arrow-up'  => array( $stroke, '<path d="M12 19V5M5 12l7-7 7 7"/>' ),
		'arrow-right' => array( $stroke, '<path d="M5 12h14M12 5l7 7-7 7"/>' ),
		'chevron-left'  => array( $stroke, '<path d="M15 5l-7 7 7 7"/>' ),
		'chevron-right' => array( $stroke, '<path d="M9 5l7 7-7 7"/>' ),
		'chevron-down'  => array( $stroke, '<path d="M6 9l6 6 6-6"/>' ),
		'phone'     => array( $stroke, '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.2-1.2a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2z"/>' ),
		'mail'      => array( $stroke, '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m2 7 10 6 10-6"/>' ),
		'pin'       => array( $stroke, '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/>' ),
		'clock'     => array( $stroke, '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>' ),
		'whatsapp'  => array( $solid, '<path d="M12.04 2C6.6 2 2.2 6.4 2.2 11.84c0 1.74.46 3.44 1.32 4.94L2 22l5.36-1.4a9.8 9.8 0 0 0 4.68 1.2h.01c5.43 0 9.84-4.4 9.84-9.84S17.47 2 12.04 2zm0 17.96c-1.5 0-2.97-.4-4.25-1.16l-.3-.18-3.18.83.85-3.1-.2-.32a8.14 8.14 0 0 1-1.25-4.35c0-4.52 3.68-8.2 8.2-8.2 2.2 0 4.26.86 5.81 2.4a8.16 8.16 0 0 1 2.4 5.8c0 4.53-3.68 8.2-8.2 8.2zm4.5-6.14c-.25-.13-1.46-.72-1.68-.8-.23-.08-.4-.12-.56.13-.16.24-.63.79-.78.96-.14.16-.29.18-.53.06-.25-.12-1.04-.38-1.98-1.22-.73-.65-1.23-1.46-1.37-1.7-.15-.25-.02-.38.1-.5.11-.12.25-.3.37-.44.13-.15.17-.25.25-.42.09-.16.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.4-.41-.56-.42h-.47c-.16 0-.43.06-.65.31-.22.25-.85.84-.85 2.04s.87 2.37 1 2.53c.12.17 1.72 2.62 4.16 3.68.58.25 1.03.4 1.39.51.58.19 1.11.16 1.53.1.47-.07 1.46-.6 1.66-1.18.21-.58.21-1.07.15-1.17-.06-.11-.23-.17-.48-.29z"/>' ),
		'facebook'  => array( $solid, '<path d="M22 12.06C22 6.5 17.52 2 12 2S2 6.5 2 12.06c0 5.02 3.66 9.18 8.44 9.94v-7.03H7.9v-2.91h2.54V9.85c0-2.52 1.5-3.91 3.77-3.91 1.1 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.78-1.63 1.57v1.89h2.78l-.45 2.91h-2.33V22c4.78-.76 8.44-4.92 8.44-9.94z"/>' ),
		'instagram' => array( $stroke, '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="3.8"/><circle cx="17.5" cy="6.5" r="1.1" fill="currentColor" stroke="none"/>' ),
		'youtube'   => array( $solid, '<path d="M21.6 7.2a2.5 2.5 0 0 0-1.77-1.77C18.25 5 12 5 12 5s-6.25 0-7.83.43A2.5 2.5 0 0 0 2.4 7.2 26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.77 1.77C5.75 19 12 19 12 19s6.25 0 7.83-.43a2.5 2.5 0 0 0 1.77-1.77A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8zM10 15.02V8.98L15.2 12 10 15.02z"/>' ),
		'shield'    => array( $stroke, '<path d="M12 3l7 3v5c0 4.4-2.9 8.4-7 10-4.1-1.6-7-5.6-7-10V6l7-3z"/><path d="m9 12 2 2 4-4"/>' ),
		'heart'     => array( $stroke, '<path d="M12 20.5S3.5 15.4 3.5 9.7A4.7 4.7 0 0 1 12 7a4.7 4.7 0 0 1 8.5 2.7c0 5.7-8.5 10.8-8.5 10.8z"/>' ),
		'book'      => array( $stroke, '<path d="M12 6.5C10.8 5.6 9.2 5 7.5 5S4.2 5.6 3 6.5v13C4.2 18.6 5.8 18 7.5 18s3.3.6 4.5 1.5m0-13c1.2-.9 2.8-1.5 4.5-1.5s3.3.6 4.5 1.5v13c-1.2-.9-2.8-1.5-4.5-1.5s-3.3.6-4.5 1.5m0-13v13"/>' ),
		'users'     => array( $stroke, '<path d="M16 19v-1.5a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4V19"/><circle cx="9" cy="7" r="3.2"/><path d="M22 19v-1.5a4 4 0 0 0-3-3.87M16.5 4.13a4 4 0 0 1 0 7.75"/>' ),
		'sun'       => array( $stroke, '<circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.2 4.2l1.5 1.5m12.6 12.6 1.5 1.5M2 12h2m16 0h2M4.2 19.8l1.5-1.5M18.3 5.7l1.5-1.5"/>' ),
		'quote'     => array( $solid, '<path d="M7.5 6C5 6 3 8 3 10.5S5 15 7.5 15c.3 0 .6 0 .9-.1-.5 1.6-1.9 2.8-3.6 3.1v2c3.9-.4 6.9-3.7 6.9-7.7V10.5C11.7 8 9.9 6 7.5 6zm11 0C16 6 14 8 14 10.5s2 4.5 4.5 4.5c.3 0 .6 0 .9-.1-.5 1.6-1.9 2.8-3.6 3.1v2c3.9-.4 6.9-3.7 6.9-7.7V10.5C22.7 8 20.9 6 18.5 6z"/>' ),
	);

	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}

	return sprintf( $icons[ $name ][0], esc_attr( $class ), $icons[ $name ][1] );
}

/**
 * Echo an icon.
 *
 * @param string $name  Icon name.
 * @param string $class CSS classes.
 */
function gfw_the_icon( $name, $class = 'w-5 h-5' ) {
	echo gfw_icon( $name, $class ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Trusted inline SVG.
}

/**
 * The fern glyph, as an <img>.
 *
 * @param string $class CSS classes.
 * @return string
 */
function gfw_fern_mark( $class = 'w-6 h-8' ) {
	return sprintf(
		'<img src="%s" alt="" class="%s" aria-hidden="true">',
		esc_url( get_template_directory_uri() . '/assets/img/fern.svg' ),
		esc_attr( $class )
	);
}

/**
 * A hairline gold rule with a fern in the middle - the recurring motif.
 *
 * @param string $class Extra classes.
 */
function gfw_fern_rule( $class = 'my-10' ) {
	printf(
		'<div class="fern-rule %s" aria-hidden="true">%s</div>',
		esc_attr( $class ),
		gfw_fern_mark( 'w-5 h-7 opacity-70' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	);
}

/**
 * Section heading block.
 *
 * @param array $args eyebrow, title, intro, align, class, tone, level.
 */
function gfw_section_head( $args = array() ) {
	$a = wp_parse_args(
		$args,
		array(
			'eyebrow' => '',
			'title'   => '',
			'intro'   => '',
			'align'   => 'center',
			'class'   => 'mb-14',
			'tone'    => 'light', // light background, or 'dark' for forest bands.
			'level'   => 'h2',
		)
	);

	$align_class = 'center' === $a['align'] ? 'text-center mx-auto max-w-3xl' : 'max-w-3xl';
	$title_color = 'dark' === $a['tone'] ? 'text-white' : 'text-forest';
	$intro_color = 'dark' === $a['tone'] ? 'text-white/75' : 'text-ink/75';
	// Gold on off-white measures 2.24:1 — below AA for body text and below the
	// 3:1 large-text floor too, so it is never text on a light surface. Forest
	// green is the palette's other sanctioned eyebrow colour and reads 9.99:1.
	// Gold stays for icons, dividers and button fills, where it belongs.
	$eye_color   = 'dark' === $a['tone'] ? 'text-gold-light' : 'text-forest';
	$tag         = in_array( $a['level'], array( 'h1', 'h2', 'h3' ), true ) ? $a['level'] : 'h2';
	$size        = 'h1' === $tag ? 't-h1' : 't-h2';

	printf( '<div class="reveal-up %s %s">', esc_attr( $align_class ), esc_attr( $a['class'] ) );

	if ( $a['eyebrow'] ) {
		printf( '<p class="eyebrow %s mb-3">%s</p>', esc_attr( $eye_color ), esc_html( $a['eyebrow'] ) );
	}
	if ( $a['title'] ) {
		printf(
			'<%1$s class="font-serif %2$s %3$s text-balance">%4$s</%1$s>',
			esc_attr( $tag ),
			esc_attr( $size ),
			esc_attr( $title_color ),
			esc_html( $a['title'] )
		);
	}
	if ( $a['intro'] ) {
		printf( '<p class="t-lead %s mt-4">%s</p>', esc_attr( $intro_color ), esc_html( $a['intro'] ) );
	}

	echo '</div>';
}

/**
 * An image, or a labelled placeholder when there is none.
 *
 * Keeps every "photo pending from the client" slot consistent and greppable.
 *
 * @param array $args id, size, class, alt, label, ratio.
 */
function gfw_media( $args = array() ) {
	$a = wp_parse_args(
		$args,
		array(
			'id'    => 0,
			'size'  => 'gfw-card',
			'class' => '',
			'alt'   => '',
			'label' => '[INSERT photo]',
			'ratio' => 'aspect-[4/3]',
		)
	);

	$id      = absint( $a['id'] );
	$classes = trim( $a['ratio'] . ' w-full object-cover rounded-2xl ' . $a['class'] );

	if ( $id && wp_attachment_is_image( $id ) ) {
		echo wp_get_attachment_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes.
			$id,
			$a['size'],
			false,
			array(
				'class'   => $classes,
				'alt'     => $a['alt'],
				'loading' => 'lazy',
			)
		);
		return;
	}

	// No photo yet: show nothing rather than an "[INSERT photo]" box parents can see.
	// Add the photo and it appears; $a['label'] still tells editors what is missing.
}

/**
 * Featured image of a post, or a placeholder.
 *
 * @param int   $post_id Post ID.
 * @param array $args    Passed through to gfw_media().
 */
function gfw_post_media( $post_id, $args = array() ) {
	gfw_media(
		wp_parse_args(
			$args,
			array(
				'id'    => (int) get_post_thumbnail_id( $post_id ),
				'alt'   => get_the_title( $post_id ),
				'label' => '[INSERT photo: ' . get_the_title( $post_id ) . ']',
			)
		)
	);
}

/**
 * Inner-page hero band.
 *
 * @param string $title    Page title.
 * @param string $subtitle Subtitle.
 */
function gfw_page_hero( $title, $subtitle = '' ) {
	?>
	<section class="bg-offwhite-alt pt-36 pb-16 md:pt-44 md:pb-20 px-6">
		<div class="max-w-4xl mx-auto text-center reveal-up">
			<h1 class="font-serif t-h1 text-forest text-balance"><?php echo esc_html( $title ); ?></h1>
			<?php if ( $subtitle ) : ?>
				<p class="t-lead text-ink/70 mt-5 text-balance"><?php echo esc_html( $subtitle ); ?></p>
			<?php endif; ?>
			<?php gfw_fern_rule( 'mt-10' ); ?>
		</div>
	</section>
	<?php
}

/* -------------------------------------------------------------------------
 * Contact helpers
 * ---------------------------------------------------------------------- */

/**
 * tel: href for the school phone number.
 *
 * @return string
 */
function gfw_tel_href() {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', gfw_option( 'phone' ) );
}

/**
 * wa.me link with the prefilled opening message.
 *
 * @return string Empty when no number is configured.
 */
function gfw_whatsapp_url() {
	$number = preg_replace( '/[^0-9]/', '', gfw_option( 'whatsapp' ) );
	if ( ! $number ) {
		return '';
	}
	return 'https://wa.me/' . $number . '?text=' . rawurlencode( gfw_option( 'whatsapp_message' ) );
}

/**
 * Office hours as rows.
 *
 * @return array<int, array<int, string>>
 */
function gfw_hours_rows() {
	$rows = array();
	foreach ( preg_split( '/\r\n|\r|\n/', gfw_option( 'hours' ) ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		$rows[] = array_pad( array_map( 'trim', explode( '|', $line, 2 ) ), 2, '' );
	}
	return $rows;
}

/* -------------------------------------------------------------------------
 * Cards
 * ---------------------------------------------------------------------- */

/**
 * Program card.
 *
 * @param WP_Post $program Program post.
 * @param string  $link    Optional URL for the whole card.
 */
function gfw_program_card( $program, $link = '' ) {
	$age   = get_post_meta( $program->ID, '_gfw_age_range', true );
	$blurb = get_post_meta( $program->ID, '_gfw_blurb', true );
	?>
	<article class="stagger-item card overflow-hidden flex flex-col">
		<?php gfw_post_media( $program->ID, array( 'ratio' => 'aspect-[4/3]', 'class' => 'rounded-none' ) ); ?>
		<div class="p-6 flex flex-col flex-1">
			<?php if ( $age ) : ?>
				<p class="eyebrow text-forest mb-2"><?php echo esc_html( $age ); ?></p>
			<?php endif; ?>
			<h3 class="font-serif text-xl text-forest mb-2"><?php echo esc_html( get_the_title( $program ) ); ?></h3>
			<?php if ( $blurb ) : ?>
				<p class="text-sm text-ink/75 flex-1"><?php echo esc_html( $blurb ); ?></p>
			<?php endif; ?>
			<?php if ( $link ) : ?>
				<a href="<?php echo esc_url( $link ); ?>" class="nav-link inline-flex items-center gap-2 mt-4 font-bold text-sm text-forest self-start">
					<?php esc_html_e( 'See the program', 'goldenfern' ); ?>
					<?php gfw_the_icon( 'arrow-right', 'w-4 h-4' ); ?>
				</a>
			<?php endif; ?>
		</div>
	</article>
	<?php
}

/**
 * Highlight card - fern icon, heading, one line.
 *
 * @param WP_Post $item Highlight post.
 */
function gfw_highlight_card( $item ) {
	$blurb = get_post_meta( $item->ID, '_gfw_blurb', true );
	?>
	<article class="stagger-item card p-7 text-center">
		<div class="flex justify-center mb-4 text-gold"><?php echo gfw_fern_mark( 'w-7 h-10' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		<h3 class="font-serif text-lg text-forest mb-2"><?php echo esc_html( get_the_title( $item ) ); ?></h3>
		<?php if ( $blurb ) : ?>
			<p class="text-sm text-ink/75"><?php echo esc_html( $blurb ); ?></p>
		<?php endif; ?>
	</article>
	<?php
}

/**
 * Facility card.
 *
 * @param WP_Post $item Facility post.
 */
function gfw_facility_card( $item ) {
	$blurb = get_post_meta( $item->ID, '_gfw_blurb', true );
	?>
	<article class="stagger-item card overflow-hidden">
		<?php gfw_post_media( $item->ID, array( 'ratio' => 'aspect-[4/3]', 'class' => 'rounded-none' ) ); ?>
		<div class="p-6">
			<h3 class="font-serif text-lg text-forest mb-2"><?php echo esc_html( get_the_title( $item ) ); ?></h3>
			<p class="text-sm text-ink/75"><?php echo esc_html( $blurb ? $blurb : '[content pending from client]' ); ?></p>
		</div>
	</article>
	<?php
}

/**
 * Team member card.
 *
 * @param WP_Post $item Team post.
 */
function gfw_team_card( $item ) {
	$role = get_post_meta( $item->ID, '_gfw_role', true );
	$qual = get_post_meta( $item->ID, '_gfw_qualification', true );
	?>
	<article class="stagger-item text-center">
		<?php gfw_post_media( $item->ID, array( 'ratio' => 'aspect-[4/5]', 'size' => 'gfw-portrait' ) ); ?>
		<h3 class="font-serif text-lg text-forest mt-4"><?php echo esc_html( get_the_title( $item ) ); ?></h3>
		<?php if ( $role ) : ?>
			<p class="eyebrow text-forest mt-1"><?php echo esc_html( $role ); ?></p>
		<?php endif; ?>
		<?php if ( $qual ) : ?>
			<p class="text-sm text-ink/70 mt-2"><?php echo esc_html( $qual ); ?></p>
		<?php endif; ?>
	</article>
	<?php
}

/**
 * Testimonial slide.
 *
 * @param WP_Post $item Testimonial post.
 */
function gfw_testimonial_card( $item ) {
	$relation = get_post_meta( $item->ID, '_gfw_relation', true );
	?>
	<figure class="card p-8 md:p-10 flex flex-col h-full">
		<div class="text-gold mb-4"><?php gfw_the_icon( 'quote', 'w-9 h-9' ); ?></div>
		<blockquote class="font-serif text-lg md:text-xl text-forest leading-relaxed flex-1">
			<?php echo wp_kses_post( wp_strip_all_tags( get_the_content( null, false, $item ) ) ); ?>
		</blockquote>
		<figcaption class="mt-6 pt-6 border-t border-forest/10">
			<span class="block font-bold text-forest"><?php echo esc_html( get_the_title( $item ) ); ?></span>
			<?php if ( $relation ) : ?>
				<span class="block text-sm text-ink/65"><?php echo esc_html( $relation ); ?></span>
			<?php endif; ?>
		</figcaption>
	</figure>
	<?php
}

/**
 * Empty testimonial slot, so the carousel reads as intentional before the
 * client has collected real quotes.
 */
function gfw_testimonial_placeholder() {
	return; // Hidden until real parent quotes exist.
	?>
	<figure class="card p-8 md:p-10 flex flex-col h-full border-2 border-dashed border-forest/15 shadow-none bg-transparent">
		<div class="text-forest/25 mb-4"><?php gfw_the_icon( 'quote', 'w-9 h-9' ); ?></div>
		<p class="font-serif text-lg text-forest/40 flex-1">[INSERT parent testimonial]</p>
		<figcaption class="mt-6 pt-6 border-t border-forest/10 text-sm text-ink/40">
			[INSERT parent name and relationship]
		</figcaption>
	</figure>
	<?php
}

/**
 * Gallery tile. Opens the full-size image in the lightbox dialog.
 *
 * @param WP_Post $item Gallery post.
 */
function gfw_gallery_tile( $item ) {
	$thumb_id = (int) get_post_thumbnail_id( $item->ID );
	$full     = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'full' ) : '';
	$title    = get_the_title( $item );
	$caption  = get_post_meta( $item->ID, '_gfw_caption', true );

	if ( ! $thumb_id ) {
		?>
		<div class="gallery-item stagger-item">
			<?php gfw_media( array( 'ratio' => 'aspect-[4/3]', 'label' => '[INSERT photo: ' . $title . ']' ) ); ?>
		</div>
		<?php
		return;
	}
	?>
	<button type="button"
		class="gallery-item stagger-item block w-full overflow-hidden rounded-2xl text-left"
		data-full="<?php echo esc_url( $full ); ?>"
		data-caption="<?php echo esc_attr( $caption ? $caption : $title ); ?>">
		<?php
		echo wp_get_attachment_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			$thumb_id,
			'gfw-card',
			false,
			array(
				'class'   => 'w-full h-auto',
				'alt'     => $title,
				'loading' => 'lazy',
			)
		);
		?>
	</button>
	<?php
}

/**
 * Event card.
 *
 * @param WP_Post $item Event post.
 * @param bool    $past Whether this is a past event.
 */
function gfw_event_card( $item, $past = false ) {
	$date     = get_post_meta( $item->ID, '_gfw_event_date', true );
	$time     = get_post_meta( $item->ID, '_gfw_event_time', true );
	$location = get_post_meta( $item->ID, '_gfw_location', true );
	$stamp    = $date ? strtotime( $date ) : 0;
	?>
	<article class="stagger-item card overflow-hidden flex flex-col <?php echo $past ? 'opacity-90' : ''; ?>">
		<?php gfw_post_media( $item->ID, array( 'ratio' => 'aspect-[16/9]', 'class' => 'rounded-none' ) ); ?>
		<div class="p-6 flex flex-col flex-1">
			<p class="eyebrow text-forest mb-2">
				<?php
				echo esc_html( $stamp ? wp_date( 'j F Y', $stamp ) : '[INSERT date]' );
				?>
			</p>
			<h3 class="font-serif text-xl text-forest mb-3"><?php echo esc_html( get_the_title( $item ) ); ?></h3>

			<div class="text-sm text-ink/75 flex-1 prose">
				<?php echo wp_kses_post( apply_filters( 'the_content', get_the_content( null, false, $item ) ) ); ?>
			</div>

			<?php if ( $time || $location ) : ?>
				<ul class="mt-5 pt-5 border-t border-forest/10 space-y-2 text-sm text-ink/75">
					<?php if ( $time ) : ?>
						<li class="flex items-center gap-2"><span class="text-gold"><?php gfw_the_icon( 'clock', 'w-4 h-4' ); ?></span><?php echo esc_html( $time ); ?></li>
					<?php endif; ?>
					<?php if ( $location ) : ?>
						<li class="flex items-center gap-2"><span class="text-gold"><?php gfw_the_icon( 'pin', 'w-4 h-4' ); ?></span><?php echo esc_html( $location ); ?></li>
					<?php endif; ?>
				</ul>
			<?php endif; ?>
		</div>
	</article>
	<?php
}

/**
 * A blog post, as a card in a listing.
 *
 * Mirrors gfw_event_card so the blog reads as part of the same site rather
 * than as WordPress's default loop wearing the theme's colours. The whole
 * card is not a link: the title and the image are, which keeps the excerpt
 * selectable and gives screen readers one meaningful link per card instead
 * of a block of text announced as one.
 *
 * @param WP_Post|null $item Post. Defaults to the one in the loop.
 */
function gfw_post_card( $item = null ) {
	$item = get_post( $item );
	if ( ! $item ) {
		return;
	}

	$permalink = get_permalink( $item );
	$cats      = get_the_category( $item->ID );
	?>
	<article <?php post_class( 'stagger-item card overflow-hidden flex flex-col', $item->ID ); ?>>
		<a href="<?php echo esc_url( $permalink ); ?>" tabindex="-1" aria-hidden="true" class="block">
			<?php gfw_post_media( $item->ID, array( 'ratio' => 'aspect-[16/9]', 'class' => 'rounded-none' ) ); ?>
		</a>

		<div class="p-6 flex flex-col flex-1">
			<p class="eyebrow text-forest mb-2">
				<time datetime="<?php echo esc_attr( get_the_date( 'c', $item ) ); ?>">
					<?php echo esc_html( get_the_date( 'j F Y', $item ) ); ?>
				</time>
				<?php if ( $cats ) : ?>
					<span aria-hidden="true"> &middot; </span><?php echo esc_html( $cats[0]->name ); ?>
				<?php endif; ?>
			</p>

			<h2 class="font-serif text-xl text-forest mb-3">
				<a href="<?php echo esc_url( $permalink ); ?>" class="nav-link"><?php echo esc_html( get_the_title( $item ) ); ?></a>
			</h2>

			<div class="text-sm text-ink/75 flex-1">
				<?php echo esc_html( gfw_post_excerpt( $item, 28 ) ); ?>
			</div>

			<p class="mt-5 pt-5 border-t border-forest/10">
				<a href="<?php echo esc_url( $permalink ); ?>" class="inline-flex items-center gap-2 text-sm font-semibold text-forest nav-link">
					<?php esc_html_e( 'Read this post', 'golden-fern' ); ?>
					<span class="text-gold"><?php gfw_the_icon( 'arrow-right', 'w-4 h-4' ); ?></span>
					<span class="sr-only">: <?php echo esc_html( get_the_title( $item ) ); ?></span>
				</a>
			</p>
		</div>
	</article>
	<?php
}

/**
 * A post's excerpt, trimmed to a word count.
 *
 * get_the_excerpt() runs the_excerpt filters, which on a fresh install append
 * a "[...]" that reads as a broken character rather than as an invitation.
 * This takes the hand-written excerpt when there is one and falls back to the
 * content, stripped of shortcodes and blocks.
 *
 * @param WP_Post|null $item  Post.
 * @param int          $words Word limit.
 * @return string
 */
function gfw_post_excerpt( $item = null, $words = 28 ) {
	$item = get_post( $item );
	if ( ! $item ) {
		return '';
	}

	$text = $item->post_excerpt;
	if ( '' === trim( $text ) ) {
		$text = strip_shortcodes( $item->post_content );
		$text = excerpt_remove_blocks( $text );
	}

	$text = wp_strip_all_tags( $text );
	return wp_trim_words( $text, $words, '&hellip;' );
}

/**
 * Numbered pagination for any listing.
 *
 * Wrapped so every archive gets the same markup and the same styling hooks,
 * and so the links say where they go: "Older posts" reads as a place, "2"
 * alone does not, which is all a screen reader would otherwise announce.
 */
function gfw_pagination() {
	the_posts_pagination(
		array(
			'mid_size'           => 1,
			'prev_text'          => esc_html__( 'Newer', 'golden-fern' ),
			'next_text'          => esc_html__( 'Older', 'golden-fern' ),
			'screen_reader_text' => esc_html__( 'Posts navigation', 'golden-fern' ),
			'class'              => 'gfw-pagination',
		)
	);
}

/**
 * An empty-state note for a content type the client has not filled in yet.
 *
 * @param string $message What is missing.
 * @param string $type    Post type slug, to link straight to the add screen.
 */
function gfw_empty_state( $message, $type = '' ) {
	printf(
		'<div class="col-span-full border-2 border-dashed border-forest/15 rounded-2xl p-10 text-center text-ink/50">%s%s</div>',
		esc_html( $message ),
		( $type && current_user_can( 'edit_posts' ) )
			? sprintf(
				' <a class="underline text-forest" href="%s">%s</a>',
				esc_url( admin_url( 'post-new.php?post_type=' . $type ) ),
				esc_html__( 'Add the first one.', 'goldenfern' )
			)
			: ''
	);
}

/**
 * Give every nav menu link the underline-sweep treatment, and mark the current
 * page so its underline stays drawn.
 *
 * @param array    $atts Link attributes.
 * @param WP_Post  $item Menu item.
 * @return array
 */
function gfw_nav_link_attributes( $atts, $item ) {
	$classes = array( 'nav-link', 'transition-colors' );

	if ( ! empty( $item->classes ) && is_array( $item->classes ) ) {
		if ( array_intersect( $item->classes, array( 'current-menu-item', 'current_page_item', 'current-menu-ancestor', 'current_page_parent' ) ) ) {
			$classes[] = 'is-current';
		}
	}

	$atts['class'] = trim( ( isset( $atts['class'] ) ? $atts['class'] . ' ' : '' ) . implode( ' ', $classes ) );
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'gfw_nav_link_attributes', 10, 2 );

/**
 * Look up a page by the template it uses, so links survive slug changes.
 *
 * @param string $template Template file name.
 * @return string URL, or the home URL when no such page exists.
 */
function gfw_page_url( $template ) {
	$cache = wp_cache_get( 'gfw_page_urls', 'goldenfern' );
	if ( ! is_array( $cache ) ) {
		$cache = array();
	}
	if ( isset( $cache[ $template ] ) ) {
		return $cache[ $template ];
	}

	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'meta_key'       => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'     => $template, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			'fields'         => 'ids',
		)
	);

	$url               = $pages ? get_permalink( $pages[0] ) : home_url( '/' );
	$cache[ $template ] = $url;
	wp_cache_set( 'gfw_page_urls', $cache, 'goldenfern' );

	return $url;
}
