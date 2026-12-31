<?php
/**
 * Mojave WP setup and customization.
 *
 * @package Mojave_WP
 */

function mojave_wp_setup() {
    load_theme_textdomain( 'mojave-wp', get_template_directory() . '/languages' );
    register_nav_menu( 'footer', __( 'Footer links', 'mojave-wp' ) );
    add_theme_support( 'title-tag' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'align-wide' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
}
add_action( 'after_setup_theme', 'mojave_wp_setup' );

function mojave_wp_enqueue() {
    $version = wp_get_theme( get_template() )->get( 'Version' );
    wp_enqueue_style( 'mojave-wp', get_stylesheet_uri(), array(), $version );
    wp_enqueue_script( 'mojave-wp', get_theme_file_uri( 'mojave.js' ), array(), $version, true );
    wp_localize_script( 'mojave-wp', 'mojaveWpLabels', array(
        'palettes' => array( __( 'Olive', 'mojave-wp' ), __( 'Field', 'mojave-wp' ), __( 'Night', 'mojave-wp' ) ),
    ) );
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'mojave_wp_enqueue' );

function mojave_wp_customize( $customizer ) {
    $fields = array(
        'bio'        => __( 'Introduction', 'mojave-wp' ),
        'location'   => __( 'Location', 'mojave-wp' ),
        'newsletter' => __( 'Newsletter signup URL', 'mojave-wp' ),
    );
    foreach ( $fields as $key => $label ) {
        $customizer->add_setting( 'mojave_' . $key, array(
            'sanitize_callback' => 'newsletter' === $key ? 'esc_url_raw' : 'sanitize_textarea_field',
        ) );
        $customizer->add_control( 'mojave_' . $key, array(
            'section' => 'title_tagline',
            'label'   => $label,
            'type'    => 'bio' === $key ? 'textarea' : ( 'newsletter' === $key ? 'url' : 'text' ),
        ) );
    }
    $customizer->add_setting( 'mojave_photo', array( 'sanitize_callback' => 'absint' ) );
    $customizer->add_control( new WP_Customize_Media_Control( $customizer, 'mojave_photo', array(
        'section'   => 'title_tagline',
        'label'     => __( 'Portrait', 'mojave-wp' ),
        'mime_type' => 'image',
    ) ) );
}
add_action( 'customize_register', 'mojave_wp_customize' );

function mojave_wp_content_width() {
    $GLOBALS['content_width'] = apply_filters( 'mojave_wp_content_width', 650 );
}
add_action( 'after_setup_theme', 'mojave_wp_content_width', 0 );
