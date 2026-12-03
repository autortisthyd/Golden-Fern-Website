<?php
/**
 * Admissions FAQ. One list drives both the visible answers and the FAQPage
 * data, so the two can never drift apart. Only facts the school has already
 * published on this site; age ranges and the teacher ratio are left out until
 * the school confirms them.
 *
 * @package golden-fern
 */
defined( 'ABSPATH' ) || exit;

$gf_phone = gfw_has_option( 'phone' ) ? gfw_option( 'phone' ) : '';
$gf_faqs  = array(
	array(
		__( 'What documents are needed for admission?', 'golden-fern' ),
		__( 'For admission, parents submit a birth certificate or Aadhaar copy, passport-size photographs of the child, the immunization record and an address proof. Keep these ready when you enquire. If you are unsure about any item, call the school office and the team will guide you through the admission steps.', 'golden-fern' ),
	),
	array(
		__( 'What curriculum does the school follow?', 'golden-fern' ),
		__( 'Golden Fern follows a play-way approach aligned to NEP 2020 and NCF-FS 2022, with a focus on Foundational Literacy and Numeracy and no rote memorization. Children meet letters, numbers, early reading and writing through play, storytelling, music and art, so learning stays joyful and builds real confidence.', 'golden-fern' ),
	),
	array(
		__( 'How safe is the campus?', 'golden-fern' ),
		__( 'The campus has CCTV monitoring, a secure single entry and exit, ID-based pickup verification so children only go home with authorised people, and childproofed premises. Teachers are police-verified, and the school follows strict hygiene standards in classrooms and washrooms every day.', 'golden-fern' ),
	),
	array(
		__( 'How do I book a campus visit?', 'golden-fern' ),
		/* translators: %s: school phone number. */
		sprintf( __( 'Use the enquiry form on this page or call %s. The school office is open Monday to Friday 9 AM to 4 PM and Saturday 9 AM to 12 PM, and closed on Sunday. Tell the team your child\'s age and they will help you pick the right program and a convenient time to visit.', 'golden-fern' ), $gf_phone ? $gf_phone : __( 'the school office', 'golden-fern' ) ),
	),
);

$gf_schema = array(
	'@context'   => 'https://schema.org',
	'@type'      => 'FAQPage',
	'mainEntity' => array_map(
		static function ( $row ) {
			return array(
				'@type'          => 'Question',
				'name'           => $row[0],
				'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $row[1] ),
			);
		},
		$gf_faqs
	),
);
?>
<section class="py-16 md:py-24 px-6 bg-offwhite-alt" aria-labelledby="gf-faq-title">
	<div class="max-w-3xl mx-auto">
		<h2 id="gf-faq-title" class="font-serif t-h3 text-forest mb-8"><?php esc_html_e( 'Admission questions parents ask', 'golden-fern' ); ?></h2>
		<div class="divide-y divide-forest/15 border-y border-forest/15">
			<?php foreach ( $gf_faqs as $gf_row ) : ?>
				<details class="py-5 group">
					<summary class="cursor-pointer font-serif text-lg text-forest"><?php echo esc_html( $gf_row[0] ); ?></summary>
					<p class="mt-3 text-ink/80"><?php echo esc_html( $gf_row[1] ); ?></p>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<script type="application/ld+json"><?php echo wp_json_encode( $gf_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>
