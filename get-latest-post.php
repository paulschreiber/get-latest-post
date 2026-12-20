<?php
/**
 * Get Latest Post
 *
 * @package     Get_Latest_Post
 * @author      Paul Schreiber
 * @copyright   2011-2026 Paul Schreiber
 * @license     GPL-2.0-or-later
 *
 * @wordpress-plugin
 * Plugin Name:       Get Latest Post
 * Plugin URI:        http://paulschreiber.com/blog/2011/02/04/how-to-display-the-latest-blog-post-on-a-wordpress-page/
 * Description:       Adds a shortcode tag [get_latest_post] to display an excerpt from the latest post.
 * Version:           0.4
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Paul Schreiber
 * Author URI:        http://paulschreiber.com/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       get-latest-post
 */

defined( 'ABSPATH' ) || exit;

/*
 * Include classes.
 */
require_once __DIR__ . '/class-get-latest-post.php';
