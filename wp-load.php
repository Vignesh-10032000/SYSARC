<?php
/**
 * WordPress Compatibility Layer for Sysarc Infomatix Local Server
 * Provides full compatibility for the frontend pages requiring wp-load.php
 */

if (!defined('ABSPATH')) {
    define('ABSPATH', __DIR__ . '/');
}

class WP_Post_Mock {
    public $ID;
    public $post_title;
    public $post_date;
    public $post_author_name;
    public $permalink;
    public $image;

    public function __construct($id, $title, $date, $author, $permalink, $image) {
        $this->ID = $id;
        $this->post_title = $title;
        $this->post_date = $date;
        $this->post_author_name = $author;
        $this->permalink = $permalink;
        $this->image = $image;
    }
}

global $wp_current_post, $wp_post_index;
$wp_current_post = null;
$wp_post_index = -1;

class WP_Query {
    public $posts = [];
    public $current_post = -1;
    public $post_count = 0;

    public function __construct($args = []) {
        $sample_posts = [
            new WP_Post_Mock(
                101,
                'Transforming Retail Lending with Automated LOS Workflows',
                '15 Oct 2026',
                'Sysarc Editorial',
                'blog.php',
                'images/blog_section_img1.jpg'
            ),
            new WP_Post_Mock(
                102,
                'Agri Lending Innovations: Overcoming STP & Verification Barriers',
                '08 Oct 2026',
                'Sysarc Editorial',
                'blog.php',
                'images/blog_banner_small.jpg'
            ),
            new WP_Post_Mock(
                103,
                'Early Warning Systems (EWS) for Stressed Asset Management in Banking',
                '25 Sep 2026',
                'Sysarc Editorial',
                'blog.php',
                'images/case-studies_1.jpg'
            )
        ];

        $limit = isset($args['posts_per_page']) && $args['posts_per_page'] > 0 ? (int)$args['posts_per_page'] : 3;
        $this->posts = array_slice($sample_posts, 0, $limit);
        $this->post_count = count($this->posts);
    }

    public function have_posts() {
        return ($this->current_post + 1) < $this->post_count;
    }

    public function the_post() {
        global $wp_current_post;
        $this->current_post++;
        $wp_current_post = $this->posts[$this->current_post];
        return $wp_current_post;
    }

    public function rewind_posts() {
        $this->current_post = -1;
    }
}

if (!function_exists('the_post')) {
    function the_post() {
        // handled in query
    }
}

if (!function_exists('get_the_ID')) {
    function get_the_ID() {
        global $wp_current_post;
        return $wp_current_post ? $wp_current_post->ID : 101;
    }
}

if (!function_exists('the_permalink')) {
    function the_permalink() {
        global $wp_current_post;
        echo $wp_current_post ? $wp_current_post->permalink : 'blog.php';
    }
}

if (!function_exists('the_title')) {
    function the_title($before = '', $after = '', $echo = true) {
        global $wp_current_post;
        $title = $before . ($wp_current_post ? $wp_current_post->post_title : 'Sysarc Blog Post') . $after;
        if ($echo) {
            echo $title;
        } else {
            return $title;
        }
    }
}

if (!function_exists('the_title_attribute')) {
    function the_title_attribute() {
        global $wp_current_post;
        echo htmlspecialchars($wp_current_post ? $wp_current_post->post_title : 'Sysarc Blog Post');
    }
}

if (!function_exists('get_the_author')) {
    function get_the_author() {
        global $wp_current_post;
        return $wp_current_post ? $wp_current_post->post_author_name : 'SysArc Editorial';
    }
}

if (!function_exists('get_the_date')) {
    function get_the_date($format = 'd M Y') {
        global $wp_current_post;
        return $wp_current_post ? $wp_current_post->post_date : date($format);
    }
}

if (!function_exists('get_the_post_thumbnail_url')) {
    function get_the_post_thumbnail_url($post_id = null, $size = 'full') {
        global $wp_current_post;
        return $wp_current_post ? $wp_current_post->image : 'images/blog_section_img1.jpg';
    }
}

if (!function_exists('wp_reset_postdata')) {
    function wp_reset_postdata() {
        global $wp_current_post;
        $wp_current_post = null;
    }
}

if (!function_exists('esc_url')) {
    function esc_url($url) {
        return filter_var($url, FILTER_SANITIZE_URL);
    }
}

if (!function_exists('sanitize_title')) {
    function sanitize_title($title) {
        return strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
    }
}

if (!function_exists('get_category_by_slug')) {
    function get_category_by_slug($slug) {
        $cat = new stdClass();
        $cat->term_id = 1;
        $cat->name = ucfirst(str_replace('-', ' ', $slug));
        $cat->slug = $slug;
        return $cat;
    }
}
