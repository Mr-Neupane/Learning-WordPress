<?php
/**
 * Prompt Marketplace functions and definitions
 *
 * @package Prompt Marketplace
 */

if ( ! function_exists( 'prompt_marketplace_setup' ) ) :
function prompt_marketplace_setup() {

	global $content_width;

	if ( ! isset( $content_width ) ) {
		$content_width = 640;
	}

	// Theme version
	if ( ! defined( 'PROMPT_MARKETPLACE_VERSION' ) ) {
		define( 'PROMPT_MARKETPLACE_VERSION', wp_get_theme()->get( 'Version' ) );
	}

	// Load text domain
	load_theme_textdomain( 'prompt-marketplace', get_template_directory() . '/languages' );

	// Theme supports
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'title-tag' );

	add_theme_support( 'custom-logo', array(
		'height'      => 240,
		'width'       => 240,
		'flex-height' => true,
	) );

	add_theme_support( 'custom-background', array(
		'default-color' => 'ffffff',
	) );

	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );

	// WooCommerce
	add_theme_support( 'woocommerce' );

	// Editor styles
	add_editor_style( array( 'assets/css/editor-style.css' ) );
	require get_parent_theme_file_path( '/inc/dashboard/dashboard.php' );

	require get_parent_theme_file_path( '/inc/admin/theme-upsell.php' );

    require get_parent_theme_file_path( '/inc/customizer/customizer.php' );
}
endif;
add_action( 'after_setup_theme', 'prompt_marketplace_setup' );

/**
 * Enqueue scripts and styles
 */
function prompt_marketplace_scripts() {

	$prompt_marketplace_version = PROMPT_MARKETPLACE_VERSION;

	// Main stylesheet
	wp_enqueue_style(
		'prompt-marketplace-basic-style',
		get_stylesheet_uri(),
		array(),
		$prompt_marketplace_version
	);

	// Animate CSS
	wp_enqueue_style(
		'animate-css',
		get_template_directory_uri() . '/assets/css/animate.css',
		array(),
		$prompt_marketplace_version
	);

	// Font Awesome
	wp_enqueue_style(
		'fontawesome',
		get_template_directory_uri() . '/assets/font-awesome/css/all.css',
		array(),
		'7.0.0'
	);

	// Owl Carousel CSS
	wp_enqueue_style(
		'owl-carousel-style',
		get_template_directory_uri() . '/assets/css/owl-carousel.css',
		array(),
		$prompt_marketplace_version
	);

	// WOW JS
	wp_enqueue_script(
		'wow-js',
		get_template_directory_uri() . '/assets/js/wow.js',
		array( 'jquery' ),
		$prompt_marketplace_version,
		true
	);

	// Owl Carousel JS
	wp_enqueue_script(
		'owl-carousel-js',
		get_template_directory_uri() . '/assets/js/owl-carousel.js',
		array( 'jquery' ),
		$prompt_marketplace_version,
		true
	);

	// Main Script
	wp_enqueue_script(
		'prompt-marketplace-main-script',
		get_template_directory_uri() . '/assets/js/script.js',
		array( 'jquery', 'wow-js' ),
		$prompt_marketplace_version,
		true
	);

	// RTL support
	wp_style_add_data( 'prompt-marketplace-basic-style', 'rtl', 'replace' );
}
add_action( 'wp_enqueue_scripts', 'prompt_marketplace_scripts' );



function prompt_marketplace_enqueue_admin_script($hook) {
    // Enqueue admin JS for notices
    wp_enqueue_script('prompt-marketplace-welcome-notice', get_template_directory_uri() . '/inc/dashboard/prompt-marketplace-welcome-notice.js', array('jquery'), '', true);
    
    // Localize script to pass data to JavaScript
    wp_localize_script('prompt-marketplace-welcome-notice', 'prompt_marketplace_localize', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('prompt_marketplace_welcome_nonce'),
        'dismiss_nonce' => wp_create_nonce('prompt_marketplace_welcome_nonce'), // Nonce for dismissal
        'redirect_url' => admin_url('themes.php?page=prompt-marketplace-guide-page')
    ));
}
add_action('admin_enqueue_scripts', 'prompt_marketplace_enqueue_admin_script');

function prompt_marketplace_admin_theme_style() {
   wp_enqueue_style('prompt-marketplace-custom-admin-style', esc_url(get_template_directory_uri()) . '/inc/dashboard/dashboard.css');
   wp_enqueue_style('prompt-marketplace-admin-upsell-style', esc_url(get_template_directory_uri()) . '/assets/css/admin-style.css');
}
add_action('admin_enqueue_scripts', 'prompt_marketplace_admin_theme_style');

add_filter( 'woocommerce_enable_setup_wizard', '__return_false' );

// Block Patterns.
require get_template_directory() . '/block-patterns.php';
require get_template_directory() . '/custom-setting.php';
require get_template_directory() .'/inc/TGM/tgm.php';
require_once get_template_directory() . '/inc/dashboard/welcome-notice.php';

/**
 * Redirect to Pro upsell page after theme activation
 */
add_action('after_switch_theme', 'prompt_marketplace_redirect_after_activation');
function prompt_marketplace_redirect_after_activation() {
    if ( ! get_option( 'prompt_marketplace_activation_redirect', false ) ) {
        update_option( 'prompt_marketplace_activation_redirect', true );
        wp_safe_redirect( admin_url( 'themes.php?page=prompt-marketplace-pro' ) );
        exit;
    }
}

add_action( 'admin_bar_menu', 'prompt_marketplace_add_upgrade_button', 100 );

function prompt_marketplace_add_upgrade_button( $prompt_marketplace_wp_admin_bar ) {

    $prompt_marketplace_theme_name = wp_get_theme()->get( 'Name' );

    $prompt_marketplace_args = array(
        'id'    => 'prompt_marketplace_upgrade',
        'title' => '<span style="color:#fff;font-weight:600;">
            🚀 Upgrade to ' . esc_html( $prompt_marketplace_theme_name ) . ' Pro - 20% OFF 
            <span style="background:#ff5722;color:#fff;padding:2px 8px;border-radius:3px;margin-left:6px;">
                Buy Now
            </span>
        </span>',
        'href'  => esc_url( PROMPT_MARKETPLACE_BUY_PRO ),
        'meta'  => array(
            'class'  => 'prompt-marketplace-upgrade-btn',
            'title'  => 'Upgrade to Pro',
            'target' => '_blank'
        )
    );

    $prompt_marketplace_wp_admin_bar->add_node( $prompt_marketplace_args );
}