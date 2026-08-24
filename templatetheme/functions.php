<?php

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