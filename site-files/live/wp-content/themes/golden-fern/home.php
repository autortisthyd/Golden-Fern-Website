<?php
/**
 * The blog index.
 *
 * WordPress picks this up for whichever page is set as the Posts page under
 * Settings > Reading — it is not a Template Name, so it never appears in the
 * page editor's template dropdown and cannot be assigned by mistake.
 *
 * The heading comes from that page, so the client renames the blog by
 * renaming the page. Its editor content is shown as an intro above the posts,
 * which is the only place that content would otherwise go: WordPress ignores
 * the body of a Posts page entirely.
 *
 * @package goldenfern
 */

defined( 'ABSPATH' ) || exit;

get_header();

$gfw_blog_id = (int) get_option( 'page_for_posts' );
$gfw_title   = $gfw_blog_id ? get_the_title( $gfw_blog_id ) : __( 'News', 'golden-fern' );

// The page's own excerpt is the subtitle when it has one; the field the rest
// of the site uses for that doesn't apply here, because this page has no
// template assigned to key it off.
$gfw_subtitle = $gfw_blog_id ? get_the_excerpt( $gfw_blog_id ) : '';
$gfw_intro    = $gfw_blog_id ? trim( get_post_field( 'post_content', $gfw_blog_id ) ) : '';

gfw_page_hero( $gfw_title, $gfw_subtitle );
?>

<?php if ( $gfw_intro ) : ?>
	<section class="pt-16 md:pt-20 px-6 bg-offwhite">
		<div class="max-w-3xl mx-auto prose reveal-up">
			<?php echo wp_kses_post( apply_filters( 'the_content', $gfw_intro ) ); ?>
		</div>
	</section>
<?php endif; ?>

<section class="py-16 md:py-24 px-6 bg-offwhite">
	<div class="max-w-6xl mx-auto">
		<?php if ( have_posts() ) : ?>

			<div class="stagger-container grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
				<?php
				while ( have_posts() ) :
					the_post();
					gfw_post_card();
				endwhile;
				?>
			</div>

			<?php gfw_pagination(); ?>

		<?php else : ?>
			<div class="grid">
				<?php
				// 'post' rather than a custom type: the link goes to Add New Post.
				gfw_empty_state( __( 'No posts yet.', 'golden-fern' ), 'post' );
				?>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
