<?php
/**
 * A single program page (Playgroup, Nursery, LKG, UKG).
 *
 * Without this file the four program pages fell through to single.php, the
 * blog-post layout: a post date, "Previous post / Next post" and one sentence.
 *
 * Text comes only from what the school already publishes (the program blurbs,
 * the Admissions FAQ and the Programs page). Age, timings and class size are
 * read from the program entry in the admin, so there is one place to correct
 * them. One list per page drives both the visible questions and the FAQPage
 * data, so the two can never drift apart. A typical-day section is left out
 * until the school confirms its timetable.
 *
 * @package golden-fern
 */
defined( 'ABSPATH' ) || exit;

get_header();

// ponytail: four fixed pages, so a plain array keyed by slug instead of a
// meta box; move it into the program entry if the school adds more programs.
$gf_all = array(
	'playgroup-pre-nursery'    => array(
		'label'  => __( 'Playgroup', 'golden-fern' ),
		'anchor' => __( 'Playgroup in Miyapur', 'golden-fern' ),
		'h1'     => __( 'Playgroup & Pre-Nursery in Miyapur', 'golden-fern' ),
		'lead'   => __( 'Our playgroup in Miyapur, Hyderabad, is a gentle first step into school life. Children enjoy sensory play and socialization, get support with toilet training and build comfort away from home.', 'golden-fern' ),
		'learn'  => array(
			__( 'Sensory play', 'golden-fern' ),
			__( 'Socialization with other children', 'golden-fern' ),
			__( 'Toilet training support', 'golden-fern' ),
			__( 'Comfort and confidence away from home', 'golden-fern' ),
		),
		'q1'     => __( 'Children in Playgroup enjoy sensory play, learn to socialize with other children, get support with toilet training and build comfort away from home. The school follows a play-way approach aligned to NEP 2020 and NCF-FS 2022, with no rote memorization.', 'golden-fern' ),
		'q2'     => __( 'After Playgroup, children move on to Nursery, which builds independence through structured play, storytelling, music, art and motor-skill activities. From there the path continues to Lower Kindergarten (LKG) and Upper Kindergarten (UKG), so one school covers every stage from Playgroup to UKG.', 'golden-fern' ),
	),
	'nursery'                  => array(
		'label'  => __( 'Nursery', 'golden-fern' ),
		'anchor' => __( 'Nursery school in Miyapur', 'golden-fern' ),
		'h1'     => __( 'Nursery School in Miyapur', 'golden-fern' ),
		'lead'   => __( 'Our nursery school in Miyapur, Hyderabad, builds independence through structured play, storytelling, music, art and motor-skill activities, in a play-way setting aligned to NEP 2020.', 'golden-fern' ),
		'learn'  => array(
			__( 'Independence through structured play', 'golden-fern' ),
			__( 'Storytelling and music', 'golden-fern' ),
			__( 'Art', 'golden-fern' ),
			__( 'Motor-skill activities', 'golden-fern' ),
		),
		'q1'     => __( 'Nursery children build independence through structured play, storytelling, music, art and motor-skill activities. The school follows a play-way approach aligned to NEP 2020 and NCF-FS 2022, with a Foundational Literacy and Numeracy focus and no rote memorization, so learning stays joyful.', 'golden-fern' ),
		'q2'     => __( 'After Nursery, children move on to Lower Kindergarten (LKG), which introduces letters, numbers and group activities with continued play-based exploration. Upper Kindergarten (UKG) follows, preparing children for Grade 1, so one school covers every stage from Playgroup to UKG.', 'golden-fern' ),
	),
	'lower-kindergarten-lkg'   => array(
		'label'  => __( 'LKG', 'golden-fern' ),
		'anchor' => __( 'LKG admission in Miyapur', 'golden-fern' ),
		'h1'     => __( 'LKG School in Miyapur', 'golden-fern' ),
		'lead'   => __( 'Parents looking for LKG admission in Miyapur, Hyderabad, will find a class that introduces letters, numbers and group activities, blended with continued play-based exploration and early Foundational Literacy and Numeracy (FLN) building.', 'golden-fern' ),
		'learn'  => array(
			__( 'Letters and numbers', 'golden-fern' ),
			__( 'Group activities', 'golden-fern' ),
			__( 'Continued play-based exploration', 'golden-fern' ),
			__( 'Early Foundational Literacy and Numeracy (FLN)', 'golden-fern' ),
		),
		'q1'     => __( 'LKG children are introduced to letters, numbers and group activities, blended with continued play-based exploration and early Foundational Literacy and Numeracy (FLN) building. The school follows a play-way approach aligned to NEP 2020 and NCF-FS 2022, with no rote memorization.', 'golden-fern' ),
		'q2'     => __( 'After LKG, children move on to Upper Kindergarten (UKG), a school-readiness program covering reading, writing, numeracy and social skills that prepares children confidently for Grade 1. The whole preschool journey, from Playgroup to UKG, happens in one place in Miyapur, Hyderabad.', 'golden-fern' ),
	),
	'upper-kindergarten-ukg'   => array(
		'label'  => __( 'UKG', 'golden-fern' ),
		'anchor' => __( 'UKG school in Miyapur', 'golden-fern' ),
		'h1'     => __( 'UKG School in Miyapur', 'golden-fern' ),
		'lead'   => __( 'Our UKG school in Miyapur, Hyderabad, is a school-readiness program covering reading, writing, numeracy and social skills, so children step into Grade 1 with confidence.', 'golden-fern' ),
		'learn'  => array(
			__( 'Reading and writing', 'golden-fern' ),
			__( 'Numeracy', 'golden-fern' ),
			__( 'Social skills', 'golden-fern' ),
			__( 'Readiness for Grade 1', 'golden-fern' ),
		),
		'q1'     => __( 'UKG is a school-readiness program covering reading, writing, numeracy and social skills to prepare children confidently for Grade 1. The school follows a play-way approach aligned to NEP 2020 and NCF-FS 2022, with a Foundational Literacy and Numeracy focus and no rote memorization.', 'golden-fern' ),
		'q2'     => __( 'UKG prepares children for Grade 1. Reading, writing, numeracy and social skills are built step by step, so children are ready for the move to big school. Call the school office if you would like to talk about whether your child is ready for the next stage.', 'golden-fern' ),
	),
);

while ( have_posts() ) :
	the_post();

	$gf_slug = get_post_field( 'post_name' );
	$gf      = isset( $gf_all[ $gf_slug ] ) ? $gf_all[ $gf_slug ] : null;
	if ( ! $gf ) {
		// A program added later still gets a clean page, just without the extras.
		$gf = array(
			'label'  => get_the_title(),
			'anchor' => get_the_title(),
			'h1'     => get_the_title(),
			'lead'   => '',
			'learn'  => array(),
			'q1'     => '',
			'q2'     => '',
		);
	}

	$gf_age   = (string) get_post_meta( get_the_ID(), 'age_range', true );
	$gf_time  = (string) get_post_meta( get_the_ID(), 'timings', true );
	$gf_size  = (string) get_post_meta( get_the_ID(), 'class_size', true );
	$gf_phone = gfw_has_option( 'phone' ) ? gfw_option( 'phone' ) : '';
	$gf_visit = gfw_page_url( 'template-admissions.php' ) . '#enquire';

	$gf_faqs = array();
	if ( $gf['q1'] && $gf['q2'] ) {
		$gf_faqs = array(
			array(
				/* translators: %s: program name, for example Nursery. */
				sprintf( __( 'What will my child learn in %s?', 'golden-fern' ), $gf['label'] ),
				$gf['q1'],
			),
			array(
				/* translators: %s: program name, for example Nursery. */
				sprintf( __( 'What comes after %s?', 'golden-fern' ), $gf['label'] ),
				$gf['q2'],
			),
		);
	}

	gfw_page_hero( $gf['h1'], $gf['lead'] );
	?>

	<section class="py-16 md:py-24 px-6 bg-offwhite">
		<div class="max-w-6xl mx-auto grid gap-10 md:grid-cols-2">
			<?php if ( $gf['learn'] ) : ?>
				<div class="reveal-up">
					<h2 class="font-serif t-h3 text-forest mb-6"><?php esc_html_e( 'What your child learns', 'golden-fern' ); ?></h2>
					<ul class="space-y-4">
						<?php foreach ( $gf['learn'] as $gf_item ) : ?>
							<li class="flex gap-3 items-start">
								<span class="text-gold shrink-0 mt-1"><?php gfw_the_icon( 'book', 'w-5 h-5' ); ?></span>
								<span class="text-ink/85"><?php echo esc_html( $gf_item ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>

			<div class="reveal-up">
				<h2 class="font-serif t-h3 text-forest mb-6"><?php esc_html_e( 'At a glance', 'golden-fern' ); ?></h2>
				<ul class="space-y-4">
					<?php if ( $gf_age ) : ?>
						<li class="text-ink/85"><strong><?php esc_html_e( 'Age:', 'golden-fern' ); ?></strong> <?php echo esc_html( $gf_age ); ?></li>
					<?php endif; ?>
					<?php if ( $gf_time ) : ?>
						<li class="text-ink/85"><strong><?php esc_html_e( 'Timings:', 'golden-fern' ); ?></strong> <?php echo esc_html( $gf_time ); ?></li>
					<?php endif; ?>
					<?php if ( $gf_size ) : ?>
						<li class="text-ink/85"><strong><?php esc_html_e( 'Class size:', 'golden-fern' ); ?></strong> <?php echo esc_html( $gf_size ); ?></li>
					<?php endif; ?>
				</ul>
				<a href="<?php echo esc_url( $gf_visit ); ?>" class="btn btn-primary mt-8"><?php esc_html_e( 'Book a Tour', 'golden-fern' ); ?></a>
				<?php if ( $gf_phone ) : ?>
					<p class="mt-6 text-ink/80">
						<?php esc_html_e( 'Prefer to talk? Call', 'golden-fern' ); ?>
						<a href="<?php echo esc_url( gfw_tel_href() ); ?>" class="text-forest font-bold"><?php echo esc_html( $gf_phone ); ?></a>
					</p>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<?php if ( $gf_faqs ) : ?>
		<section class="py-16 md:py-24 px-6 bg-offwhite-alt" aria-labelledby="gf-faq-title">
			<div class="max-w-3xl mx-auto">
				<h2 id="gf-faq-title" class="font-serif t-h3 text-forest mb-8">
					<?php
					/* translators: %s: program name, for example Nursery. */
					echo esc_html( sprintf( __( '%s questions parents ask', 'golden-fern' ), $gf['label'] ) );
					?>
				</h2>
				<div class="divide-y divide-forest/15 border-y border-forest/15">
					<?php foreach ( $gf_faqs as $gf_row ) : ?>
						<details class="py-5 group">
							<summary class="cursor-pointer font-serif text-lg text-forest"><?php echo esc_html( $gf_row[0] ); ?></summary>
							<p class="mt-3 text-ink/80"><?php echo esc_html( $gf_row[1] ); ?></p>
						</details>
					<?php endforeach; ?>
				</div>
				<p class="mt-6 text-ink/80"><?php esc_html_e( 'Documents, fees and campus visits are the same for every program.', 'golden-fern' ); ?> <a href="<?php echo esc_url( gfw_page_url( 'template-admissions.php' ) ); ?>" class="text-forest font-bold"><?php esc_html_e( 'See the admissions page', 'golden-fern' ); ?></a>.</p>
			</div>
		</section>
		<?php
		$gf_home = home_url( '/' );
		$gf_ld   = array(
			array(
				'@context'    => 'https://schema.org',
				'@type'       => 'FAQPage',
				'mainEntity'  => array_map(
					static function ( $row ) {
						return array(
							'@type'          => 'Question',
							'name'           => $row[0],
							'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $row[1] ),
						);
					},
					$gf_faqs
				),
			),
			array(
				'@context'    => 'https://schema.org',
				'@type'       => 'Course',
				'name'        => $gf['h1'],
				'description' => $gf['lead'],
				'url'         => get_permalink(),
				'provider'    => array(
					'@type' => 'Preschool',
					'@id'   => $gf_home . '#school',
					'name'  => get_bloginfo( 'name' ),
					'url'   => $gf_home,
				),
			),
		);
		foreach ( $gf_ld as $gf_block ) :
			?>
			<script type="application/ld+json"><?php echo wp_json_encode( $gf_block, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>
		<?php endforeach; ?>
	<?php endif; ?>

	<section class="py-16 md:py-24 px-6 bg-offwhite">
		<div class="max-w-3xl mx-auto">
			<h2 class="font-serif t-h3 text-forest mb-6"><?php esc_html_e( 'More about Golden Fern', 'golden-fern' ); ?></h2>
			<ul class="space-y-4">
				<?php
				$gf_others = get_posts(
					array(
						'post_type'      => 'program',
						'post_status'    => 'publish',
						'posts_per_page' => 10,
						'orderby'        => 'menu_order date',
						'order'          => 'ASC',
						'post__not_in'   => array( get_the_ID() ),
					)
				);
				foreach ( $gf_others as $gf_other ) :
					$gf_other_slug = $gf_other->post_name;
					$gf_other_text = isset( $gf_all[ $gf_other_slug ] ) ? $gf_all[ $gf_other_slug ]['anchor'] : get_the_title( $gf_other );
					?>
					<li><a href="<?php echo esc_url( get_permalink( $gf_other ) ); ?>" class="text-forest font-bold"><?php echo esc_html( $gf_other_text ); ?></a></li>
				<?php endforeach; ?>
				<li><a href="<?php echo esc_url( gfw_page_url( 'template-programs.php' ) ); ?>" class="text-forest font-bold"><?php esc_html_e( 'All preschool programs in Miyapur', 'golden-fern' ); ?></a></li>
				<li><a href="<?php echo esc_url( gfw_page_url( 'template-admissions.php' ) ); ?>" class="text-forest font-bold"><?php esc_html_e( 'Play school admissions in Miyapur', 'golden-fern' ); ?></a></li>
				<li><a href="<?php echo esc_url( gfw_page_url( 'template-facilities.php' ) ); ?>" class="text-forest font-bold"><?php esc_html_e( 'Campus, safety and facilities', 'golden-fern' ); ?></a></li>
				<li><a href="<?php echo esc_url( gfw_page_url( 'template-contact.php' ) ); ?>" class="text-forest font-bold"><?php esc_html_e( 'Contact the school', 'golden-fern' ); ?></a></li>
			</ul>
		</div>
	</section>

	<?php
endwhile;

get_footer();
