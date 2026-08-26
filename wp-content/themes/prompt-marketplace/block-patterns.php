<?php
/**
 * Prompt Marketplace: Block Patterns
 *
 * @since Prompt Marketplace 1.0
 */

/**
 * Registers block patterns and categories.
 *
 * @since Prompt Marketplace 1.0
 *
 * @return void
 */
function prompt_marketplace_register_block_patterns() {
	$prompt_marketplace_block_pattern_categories = array(
		'prompt-marketplace'    => array( 'label' => esc_html__( 'Prompt Marketplace', 'prompt-marketplace' ) ),
	);

	$prompt_marketplace_block_pattern_categories = apply_filters( 'prompt_marketplace_block_pattern_categories', $prompt_marketplace_block_pattern_categories );

	foreach ( $prompt_marketplace_block_pattern_categories as $name => $properties ) {
		if ( ! WP_Block_Pattern_Categories_Registry::get_instance()->is_registered( $name ) ) {
			register_block_pattern_category( $name, $properties );
		}
	}
}
add_action( 'init', 'prompt_marketplace_register_block_patterns', 9 );
