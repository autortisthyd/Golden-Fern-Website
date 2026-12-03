<?php
/**
 * Plugin Name: Golden Fern - blog helper
 * Description: Calls the Posts menu "Blog" and puts a short how-to-add-a-post card on the dashboard. Added by CS-2026-11-17-03.
 */
add_filter( 'post_type_labels_post', static function ( $labels ) {
	$labels->name          = 'Blog';
	$labels->singular_name = 'Blog post';
	$labels->menu_name     = 'Blog';
	$labels->all_items     = 'All blog posts';
	$labels->add_new       = 'Add new blog post';
	$labels->add_new_item  = 'Add new blog post';
	$labels->edit_item     = 'Edit blog post';
	$labels->new_item      = 'New blog post';
	return $labels;
} );

add_action( 'wp_dashboard_setup', static function () {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}
	wp_add_dashboard_widget( 'gf_blog_howto', 'Add a blog post', static function () {
		$blog = (int) get_option( 'page_for_posts' );
		echo '<p><a class="button button-primary button-hero" href="' . esc_url( admin_url( 'post-new.php' ) ) . '">Add new blog post</a> ';
		if ( $blog ) {
			echo '<a class="button" href="' . esc_url( get_permalink( $blog ) ) . '" target="_blank" rel="noopener">See the Blog page</a>';
		}
		echo '</p><ol>'
			. '<li>Click <strong>Add new blog post</strong>. Write the title as the question a parent would ask, then the text.</li>'
			. '<li>On the right, set a <strong>Featured image</strong> and pick a <strong>Category</strong>.</li>'
			. '<li>Under the text, in the <strong>Yoast SEO</strong> box: type the main phrase in <em>Focus keyphrase</em> (for example "play school admission Miyapur") and a short <em>Meta description</em> of about 120 to 160 characters. Do not paste labels such as "Copy" or "Focus Keyword".</li>'
			. '<li>On the right, check the web address (<em>Permalink</em>): short words only, no "copy-url-slug".</li>'
			. '<li>Click <strong>Publish</strong>, or choose a date to schedule it. The post shows on the Blog page by itself.</li>'
			. '</ol>';
	} );
} );
