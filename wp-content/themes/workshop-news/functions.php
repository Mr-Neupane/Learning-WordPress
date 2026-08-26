<?php
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'workshop-news-parent', get_template_directory_uri() . '/style.css', array(), wp_get_theme()->parent()->get( 'Version' ) );
} );
