<?php
	
load_template( get_template_directory() . '/inc/TGM/class-tgm-plugin-activation.php' );

/**
 * Recommended plugins.
 */
function prompt_marketplace_register_recommended_plugins() {
	$plugins = array(
		array(
			'name'             => __( 'Search & Filter', 'prompt-marketplace' ),
			'slug'             => 'search-filter',
			'required'         => false,
			'force_activation' => false,
		),
		array(
			'name'             => __( 'Ovation Elements', 'prompt-marketplace' ),
			'slug'             => 'ovation-elements',
			'required'         => false,
			'force_activation' => false,
		)
	);
	$config = array();
	prompt_marketplace_tgmpa( $plugins, $config );
}
add_action( 'tgmpa_register', 'prompt_marketplace_register_recommended_plugins' );