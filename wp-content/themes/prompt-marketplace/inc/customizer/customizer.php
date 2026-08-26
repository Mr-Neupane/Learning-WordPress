<?php
/**
 * Prompt Marketplace: Customizer
 *
 * @subpackage Prompt Marketplace
 * @since 1.0
 */

function prompt_marketplace_customize_register( $wp_customize ) {

	wp_enqueue_style('customizercustom_css', esc_url( get_template_directory_uri() ). '/inc/customizer/customizer.css');

	$wp_customize->add_section('prompt_marketplace_premium_features_section', array(
		'title'    => __('🔒 Unlock Premium Features', 'prompt-marketplace'),
		'priority' => 2,
	));
	
	$wp_customize->add_setting('prompt_marketplace_premium_features');
	$wp_customize->add_control(
		new WP_Customize_Control(
			$wp_customize,
			'prompt_marketplace_premium_features',
			array(
				'section'     => 'prompt_marketplace_premium_features_section',
				'type'        => 'hidden',
				'description' => '<div style="background: linear-gradient(135deg, #2B136B 0%, #A47AE2 100%); padding: 20px; border-radius: 8px; text-align: center; color: #fff;">
									<h3 style="margin-top: 0; color: #fff;">' . __('Unlock Advanced Features', 'prompt-marketplace') . '</h3>
									<p style="margin: 15px 0;">' . __('Upgrade to Pro to get:', 'prompt-marketplace') . '</p>
									<ul style="list-style: none; padding: 0; text-align: left; max-width: 300px; margin: 20px auto;">
										<li style="margin-bottom: 10px;">✓ ' . __('12+ Premium Header Layouts', 'prompt-marketplace') . '</li>
										<li style="margin-bottom: 10px;">✓ ' . __('Advanced Footer Builder', 'prompt-marketplace') . '</li>
										<li style="margin-bottom: 10px;">✓ ' . __('Typography Controls', 'prompt-marketplace') . '</li>
										<li style="margin-bottom: 10px;">✓ ' . __('WooCommerce Styling Options', 'prompt-marketplace') . '</li>
										<li style="margin-bottom: 10px;">✓ ' . __('Priority Support', 'prompt-marketplace') . '</li>
										<li style="margin-bottom: 10px;">✓ ' . __('One-Click Demo Import', 'prompt-marketplace') . '</li>
									</ul>
									<a href="' . esc_url(admin_url('themes.php?page=prompt-marketplace-pro')) . '" 
									   style="display: inline-block; background: #fff; color: #667eea; padding: 12px 30px; text-decoration: none; border-radius: 4px; font-weight: 600; margin: 10px 5px; transition: all 0.3s;">
									   ' . __('View All Features', 'prompt-marketplace') . '
									</a>
									<a href="' . esc_url(PROMPT_MARKETPLACE_BUY_PRO) . '" target="_blank" 
									   style="display: inline-block; background: #ffc107; color: #333; padding: 12px 30px; text-decoration: none; border-radius: 4px; font-weight: 600; margin: 10px 5px;">
									   ' . __('Upgrade Now 🚀', 'prompt-marketplace') . '
									</a>
									<a href="' . esc_url(PROMPT_MARKETPLACE_BUNDLE_LINK) . '" target="_blank" 
									   style="display: inline-block; background: #28a745; color: #fff; padding: 12px 30px; text-decoration: none; border-radius: 4px; font-weight: 600; margin: 10px 5px;">
									   ' . __('WordPress Bundle 🎁', 'prompt-marketplace') . '
									</a>
								  </div>',
			)
		)
	);
}
add_action( 'customize_register', 'prompt_marketplace_customize_register' );