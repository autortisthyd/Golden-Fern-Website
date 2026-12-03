<?php
/**
 * Homepage-only intro: the fern-frond preloader draws in and slides away,
 * then #intro-video plays once, then the card sphere takes over (see
 * animations.js -> playIntroVideo). Two overlays in one part because they're
 * one sequence. See ANIMATION.md §1 for the timeline this markup drives.
 */
defined( 'ABSPATH' ) || exit;
?>
<div id="preloader" class="!bg-forest-green">
	<button id="skip-intro" class="absolute top-6 right-6 text-sm font-semibold tracking-wider text-warm-gold uppercase hover:opacity-70 transition-opacity"><?php esc_html_e( 'Skip Intro', 'golden-fern' ); ?></button>
	<!-- White logo with a gold copy over it that animations.js wipes in from the left. -->
	<div class="relative w-72 md:w-96">
		<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo-white.png' ); ?>" width="640" height="268" fetchpriority="high" decoding="async" class="block w-full h-auto" alt="<?php esc_attr_e( 'Golden Fern School', 'golden-fern' ); ?>">
		<span class="preloader-logo-fill" aria-hidden="true"></span>
	</div>
</div>

<!--
	Intro video, shown between the preloader and the sphere. `muted` is not
	a style choice: an unmuted video can't autoplay in any current browser,
	so without it this would sit on frame one waiting for a click. Hidden
	until animations.js starts it, and skippable — see playIntroVideo for
	the ways it bails out (autoplay refused, decode error, stalled load)
	rather than leaving a black screen.
-->
<div id="intro-video" aria-hidden="true">
	<video muted playsinline preload="metadata" src="<?php echo esc_url( get_template_directory_uri() . '/assets/video/intro.mp4?v=2' ); ?>"></video>
	<button id="skip-video" class="absolute top-6 right-6 text-sm font-semibold tracking-wider text-warm-gold uppercase hover:opacity-70 transition-opacity"><?php esc_html_e( 'Skip Intro', 'golden-fern' ); ?></button>
</div>
