<?php
/**
 * Theme setup and custom functionality.
 *
 * @package Education_Resource_Hub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Configure theme features and register navigation menus.
 */
function erh_theme_setup() {
	load_theme_textdomain( 'education-resource-hub', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support(
		'editor-color-palette',
		array(
			array( 'name' => __( 'Navy', 'education-resource-hub' ), 'slug' => 'navy', 'color' => '#12304a' ),
			array( 'name' => __( 'Teal', 'education-resource-hub' ), 'slug' => 'teal', 'color' => '#087e8b' ),
			array( 'name' => __( 'Gold', 'education-resource-hub' ), 'slug' => 'gold', 'color' => '#e9b44c' ),
			array( 'name' => __( 'Cloud', 'education-resource-hub' ), 'slug' => 'cloud', 'color' => '#f3f6f8' ),
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'education-resource-hub' ),
			'footer'  => __( 'Footer Navigation', 'education-resource-hub' ),
		)
	);
}
add_action( 'after_setup_theme', 'erh_theme_setup' );

/**
 * Load theme assets.
 */
function erh_enqueue_assets() {
	$version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style(
		'erh-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array(),
		$version
	);

	wp_enqueue_script(
		'erh-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		$version,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'erh_enqueue_assets' );

/**
 * Register the Programs content type.
 *
 * Editors can create and update program pages without editing PHP.
 */
function erh_register_program_post_type() {
	$labels = array(
		'name'               => __( 'Programs', 'education-resource-hub' ),
		'singular_name'      => __( 'Program', 'education-resource-hub' ),
		'add_new_item'       => __( 'Add New Program', 'education-resource-hub' ),
		'edit_item'          => __( 'Edit Program', 'education-resource-hub' ),
		'new_item'           => __( 'New Program', 'education-resource-hub' ),
		'view_item'          => __( 'View Program', 'education-resource-hub' ),
		'search_items'       => __( 'Search Programs', 'education-resource-hub' ),
		'not_found'          => __( 'No programs found', 'education-resource-hub' ),
		'not_found_in_trash' => __( 'No programs found in Trash', 'education-resource-hub' ),
		'all_items'          => __( 'All Programs', 'education-resource-hub' ),
		'menu_name'          => __( 'Programs', 'education-resource-hub' ),
	);

	register_post_type(
		'program',
		array(
			'labels'             => $labels,
			'public'             => true,
			'has_archive'        => true,
			'menu_icon'          => 'dashicons-welcome-learn-more',
			'rewrite'            => array( 'slug' => 'programs' ),
			'show_in_rest'       => true,
			'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
			'publicly_queryable' => true,
		)
	);
}
add_action( 'init', 'erh_register_program_post_type' );

/**
 * Add an optional program category taxonomy.
 */
function erh_register_program_taxonomy() {
	register_taxonomy(
		'program_area',
		array( 'program' ),
		array(
			'label'             => __( 'Program Areas', 'education-resource-hub' ),
			'hierarchical'      => true,
			'public'            => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'program-area' ),
		)
	);
}
add_action( 'init', 'erh_register_program_taxonomy' );

/**
 * Add a helpful excerpt length for cards.
 *
 * @param int $length Current excerpt length.
 * @return int
 */
function erh_excerpt_length( $length ) {
	return 24;
}
add_filter( 'excerpt_length', 'erh_excerpt_length' );

/**
 * Add a custom body class to help identify the theme in browser tools.
 *
 * @param array $classes Existing body classes.
 * @return array
 */
function erh_body_classes( $classes ) {
	$classes[] = 'education-resource-hub';
	return $classes;
}
add_filter( 'body_class', 'erh_body_classes' );
