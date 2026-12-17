<?php
defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/functions/theme-language.php';
Araz_Gray_Theme_Language::register( 'tips', __DIR__ );

function tips_setup() {
    load_theme_textdomain( 'tips', get_template_directory() . '/languages' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'responsive-embeds' );

}
add_action( 'after_setup_theme', 'tips_setup' );

function tips_assets() {
    $version = wp_get_theme( get_template() )->get( 'Version' );
    $uri = get_template_directory_uri() . '/';
    $dependencies = array();
    wp_enqueue_style( 'tips-bootstrap', $uri . 'css/bootstrap.min.css', $dependencies, $version );
    $dependencies = array( 'tips-bootstrap' );
    wp_enqueue_style( 'tips-bootstrap-theme', $uri . 'css/bootstrap-theme.min.css', $dependencies, $version );
    $dependencies = array( 'tips-bootstrap-theme' );
    wp_enqueue_style( 'tips-font-awesome', $uri . 'css/font-awesome.min.css', $dependencies, $version );
    $dependencies = array( 'tips-font-awesome' );
    wp_enqueue_style( 'tips', $uri . 'style.css', $dependencies, $version );
    wp_enqueue_style( 'tips-layout', $uri . 'css/layout.css', array( 'tips' ), $version );

    if ( is_child_theme() ) {
        wp_enqueue_style( 'tips-child', get_stylesheet_uri(), array( 'tips-layout' ), wp_get_theme()->get( 'Version' ) );
    }
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'tips_assets' );

function tips_head() {
    if ( ! has_site_icon() && is_file( get_theme_file_path( 'favicon.ico' ) ) ) {
        printf( '<link rel="icon" href="%s">' . "\n", esc_url( get_theme_file_uri( 'favicon.ico' ) ) );
    }
    if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' )
        || defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' ) ) {
        return;
    }

    $description = '';
    if ( is_home() || is_front_page() ) {
        $description = get_bloginfo( 'description' );
    } elseif ( is_singular() ) {
        $post = get_queried_object();
        if ( $post instanceof WP_Post && 'publish' === $post->post_status && '' === $post->post_password ) {
            $description = get_the_excerpt( $post );
        }
    } elseif ( is_category() || is_tag() ) {
        $description = term_description();
    }
    $description = apply_filters( 'tips_meta_description', wp_trim_words( strip_shortcodes( $description ), 28 ) );
    if ( is_string( $description ) && '' !== trim( $description ) ) {
        printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
    }
}
add_action( 'wp_head', 'tips_head', 5 );

function tips_widgets() {
    register_sidebar( array(
        'name'          => __( 'Footer', 'tips' ),
        'id'            => 'footer',
        'before_widget' => '<div class="col-md-4">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'tips_widgets' );
