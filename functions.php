<?php
/**
 * Rounders Theme Functions
 */

function rounders_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'automatic-feed-links' );
}
add_action( 'after_setup_theme', 'rounders_theme_setup' );

function rounders_enqueue_assets() {
    wp_enqueue_style( 'rounders-style', get_stylesheet_uri(), array(), '2.0.0' );
    wp_enqueue_style( 'prism-style', get_template_directory_uri() . '/assets/css/prism.css', array(), null );
    wp_enqueue_script( 'prism-script', get_template_directory_uri() . '/assets/js/prism.js', array(), null, true );
}
add_action( 'wp_enqueue_scripts', 'rounders_enqueue_assets' );

function rounders_register_sidebars() {
    register_sidebar(
        array(
            'id'            => 'sidebartop',
            'name'          => __( 'Primary Sidebar' ),
            'description'   => __( 'Top colored sidebar area.' ),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="sidebar-title">',
            'after_title'   => '</h3>',
        )
    );

    register_sidebar(
        array(
            'id'            => 'sidebarbottom',
            'name'          => __( 'Secondary Sidebar' ),
            'description'   => __( 'Main white sidebar area.' ),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="sidebar-title">',
            'after_title'   => '</h3>',
        )
    );
}
add_action( 'widgets_init', 'rounders_register_sidebars' );

function rounders_comment_form_cookies( $fields ) {
    $commenter = wp_get_current_commenter();
    $consent   = empty( $commenter['comment_author_email'] ) ? '' : ' checked="checked"';

    $fields['cookies'] = '<p class="comment-form-cookies-consent">'
        . '<label for="wp-comment-cookies-consent">'
        . '<input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes"' . $consent . ' /> '
        . esc_html__( 'Remember me in this browser.', 'rounders1' )
        . '</label></p>';

    return $fields;
}
add_filter( 'comment_form_default_fields', 'rounders_comment_form_cookies' );
