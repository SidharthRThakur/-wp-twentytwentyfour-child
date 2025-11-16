<?php
add_action( 'wp_enqueue_scripts', 'enqueue_parent_styles' );
function enqueue_parent_styles() {
    // This enqueues the parent theme's style.css properly
    wp_enqueue_style( 'parent-style', get_parent_theme_file_uri( '/style.css' ) );
}
?>
