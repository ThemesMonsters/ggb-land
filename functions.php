<?php
/**
 * Theme setup and assets.
 *
 * @package LastLanding
 */

if (!defined('ABSPATH')) {
	exit;
}

function last_landing_setup() {
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));

	register_nav_menus(
		array(
			'primary' => __('Primary Menu', 'last-landing'),
			'footer'  => __('Footer Menu', 'last-landing'),
		)
	);
}
add_action('after_setup_theme', 'last_landing_setup');

function last_landing_widgets_init() {
	register_sidebar(
		array(
			'name'          => __('Header Widget Area', 'last-landing'),
			'id'            => 'header-widget',
			'description'   => __('Widgets in this area appear in the site header.', 'last-landing'),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);

	for ($i = 1; $i <= 4; $i++) {
		register_sidebar(
			array(
				/* translators: %d: footer column number */
				'name'          => sprintf(__('Footer Column %d', 'last-landing'), $i),
				'id'            => 'footer-' . $i,
				'description'   => __('Widgets in this area appear in the footer columns.', 'last-landing'),
				'before_widget' => '<div id="%1$s" class="widget %2$s">',
				'after_widget'  => '</div>',
				'before_title'  => '<h6 class="widget-title">',
				'after_title'   => '</h6>',
			)
		);
	}
}
add_action('widgets_init', 'last_landing_widgets_init');

function last_landing_scripts() {
	wp_enqueue_style('google-fonts-last-landing', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Jost:wght@400;500;600;700;800&display=swap', array(), null);
	wp_enqueue_style('bootstrap-last-landing', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css', array(), '5.3.3');
	wp_enqueue_style('bootstrap-icons-last-landing', 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css', array(), '1.11.3');
	wp_enqueue_style('last-landing-styles', get_template_directory_uri() . '/styles.css', array('bootstrap-last-landing'), wp_get_theme()->get('Version'));
	wp_enqueue_style('last-landing-style', get_stylesheet_uri(), array('last-landing-styles'), wp_get_theme()->get('Version'));

	wp_enqueue_script('bootstrap-js-last-landing', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', array(), '5.3.3', true);
	wp_enqueue_script('last-landing-app', get_template_directory_uri() . '/app.js', array(), wp_get_theme()->get('Version'), true);

	wp_localize_script('last-landing-app', 'themeData', array(
        'themeUrl' => get_template_directory_uri()
    ));
    
}
add_action('wp_enqueue_scripts', 'last_landing_scripts');
