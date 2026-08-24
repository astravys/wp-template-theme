<?php

function templatetheme_setup_theme() {

    add_theme_support(
        'title-tag'
    );


    add_theme_support(
        'post-thumbnails'
    );

}

add_action(
    'after_setup_theme',
    'templatetheme_setup_theme'
);

function templatetheme_enqueue_styles() {
    wp_enqueue_style(
        'templatetheme-style',
        get_stylesheet_uri()
    );

    wp_enqueue_style(
        'tailwind-templatetheme-style',
        get_template_directory_uri() . '/assets/css/tailwind.css',
        [],
        null
    );
}

add_action(
    'wp_enqueue_scripts',
    'templatetheme_enqueue_styles'
);