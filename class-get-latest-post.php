<?php
/**
 * Get_Latest_Post class.
 *
 * @package Get_Latest_Post
 */

defined( 'ABSPATH' ) || exit;

/**
 * Shortcode handler for displaying the latest post.
 */
class Get_Latest_Post {
	/**
	 * Renders the latest post's title and excerpt.
	 *
	 * @return string The HTML, or an empty string if there are no posts.
	 */
	public static function show() {
		$query = new WP_Query(
			[
				'posts_per_page'      => 1,
				'no_found_rows'       => true,
				'ignore_sticky_posts' => true,
			]
		);

		if ( ! $query->have_posts() ) {
			return '';
		}

		$query->the_post();
		ob_start();
		?>
<div class='latest-post'>
<p class='title'><a href='<?php echo esc_url( get_permalink() ); ?>'><?php echo wp_kses_post( get_the_title() ); ?></a></p>
<p class='excerpt'><?php echo wp_kses_post( get_the_excerpt() ); ?></p>
</div>
		<?php
		wp_reset_postdata();

		return trim( ob_get_clean() );
	}
}

add_shortcode( 'get_latest_post', [ 'Get_Latest_Post', 'show' ] );
