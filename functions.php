<?php
/**
 * Demo Store — functions.php
 *
 * Theme setup, menus, widget areas, asset enqueueing and small helpers.
 * Built from scratch by Mayank Chandel.
 *
 * @package Demo_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Prevent direct access.
}

/**
 * Theme version — used for cache-busting enqueued assets.
 */
define( 'DEMO_STORE_VERSION', '1.0.0' );

/**
 * Set up theme defaults and register support for various WordPress features.
 */
function demo_store_setup() {
	// Let WordPress manage the <title> tag.
	add_theme_support( 'title-tag' );

	// Featured images on posts and pages.
	add_theme_support( 'post-thumbnails' );
	add_image_size( 'demo-store-featured', 1140, 480, true );

	// HTML5 markup for search forms, comment forms/lists, galleries and captions.
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	// Custom logo (header branding).
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 52,
			'width'       => 200,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// Custom background colour.
	add_theme_support( 'custom-background', array( 'default-color' => 'ffffff' ) );

	// Automatic feed links in <head>.
	add_theme_support( 'automatic-feed-links' );

	// Enable selective refresh for widgets in the Customizer.
	add_theme_support( 'customize-selective-refresh-widgets' );

	// Translation-ready.
	load_theme_textdomain( 'demo-store', get_template_directory() . '/languages' );

	// Navigation menus.
	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'demo-store' ),
			'footer'  => __( 'Footer Menu', 'demo-store' ),
		)
	);
}
add_action( 'after_setup_theme', 'demo_store_setup' );

/**
 * Set the content width (used by oEmbeds and responsive images).
 */
function demo_store_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'demo_store_content_width', 780 );
}
add_action( 'after_setup_theme', 'demo_store_content_width', 0 );

/**
 * Enqueue the theme stylesheet and JavaScript.
 */
function demo_store_enqueue_assets() {
	// Main stylesheet (style.css carries the theme header).
	wp_enqueue_style(
		'demo-store-style',
		get_stylesheet_uri(),
		array(),
		DEMO_STORE_VERSION
	);

	// Small front-end script: mobile menu toggle.
	wp_enqueue_script(
		'demo-store-main',
		get_template_directory_uri() . '/js/main.js',
		array(),
		DEMO_STORE_VERSION,
		true
	);

	// Threaded comments reply script, only where it is needed.
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'demo_store_enqueue_assets' );

/**
 * Register widget areas: one sidebar plus three footer columns.
 */
function demo_store_register_widgets() {
	register_sidebar(
		array(
			'name'          => __( 'Sidebar', 'demo-store' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Widgets shown beside posts and pages.', 'demo-store' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);

	for ( $i = 1; $i <= 3; $i++ ) {
		register_sidebar(
			array(
				/* translators: %d: footer column number. */
				'name'          => sprintf( __( 'Footer %d', 'demo-store' ), $i ),
				'id'            => 'footer-' . $i,
				'description'   => sprintf(
					/* translators: %d: footer column number. */
					__( 'Footer widget column %d.', 'demo-store' ),
					$i
				),
				'before_widget' => '<section id="%1$s" class="widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h3 class="widget-title">',
				'after_title'   => '</h3>',
			)
		);
	}
}
add_action( 'widgets_init', 'demo_store_register_widgets' );

/**
 * Custom excerpt length (55 words is the WordPress default; 28 keeps cards tidy).
 */
function demo_store_excerpt_length( $length ) {
	return 28;
}
add_filter( 'excerpt_length', 'demo_store_excerpt_length' );

/**
 * Replace the excerpt "read more" ellipsis with a link to the post.
 */
function demo_store_excerpt_more( $more ) {
	return sprintf(
		' &hellip; <a class="read-more" href="%1$s">%2$s</a>',
		esc_url( get_permalink() ),
		__( 'Continue reading', 'demo-store' )
	);
}
add_filter( 'excerpt_more', 'demo_store_excerpt_more' );

/**
 * Add a "demo" body class on the front page so the hero can be styled.
 */
function demo_store_body_classes( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'front-page';
	}
	return $classes;
}
add_filter( 'body_class', 'demo_store_body_classes' );
