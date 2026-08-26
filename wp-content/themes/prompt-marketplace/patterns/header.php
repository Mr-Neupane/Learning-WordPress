<?php
/**
 * Title: Header
 * Slug: prompt-marketplace/header
 * Categories: prompt-marketplace, header
 */
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"}},"border":{"bottom":{"style":"none","width":"0px"},"top":[],"right":[],"left":[]}},"backgroundColor":"background","layout":{"type":"constrained","contentSize":"80%"}} -->
<div class="wp-block-group has-background-background-color has-background" style="border-bottom-style:none;border-bottom-width:0px;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:columns {"className":"middle-header","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"},"margin":{"top":"0","bottom":"0"}}}} -->
<div class="wp-block-columns middle-header" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)"><!-- wp:column {"verticalAlignment":"center","width":"20%","className":"logo-text"} -->
<div class="wp-block-column is-vertically-aligned-center logo-text" style="flex-basis:20%"><!-- wp:site-title {"textAlign":"left","className":"header-logo","style":{"elements":{"link":{"color":{"text":"var:preset|color|text-color"}}},"typography":{"fontStyle":"normal","fontWeight":"600","fontSize":"25px","textTransform":"capitalize"}},"textColor":"text-color","fontFamily":"poppins"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":""} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:navigation {"textColor":"base","metadata":{"ignoredHookedBlocks":["woocommerce/customer-account","woocommerce/mini-cart"]},"style":{"typography":{"fontSize":"15px","textTransform":"capitalize","fontStyle":"normal","fontWeight":"600","letterSpacing":"0px"},"spacing":{"blockGap":"var:preset|spacing|50"}},"fontFamily":"inter","layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:navigation-link {"label":"<?php echo esc_html__('Home','prompt-marketplace'); ?>","type":"","url":"#","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_html__('All Prompts','prompt-marketplace'); ?>","type":"","url":"#","kind":"custom","isTopLevelLink":true} /-->

<!-- wp:navigation-link {"label":"<?php echo esc_html__('Trending','prompt-marketplace'); ?>","type":"","url":"#","kind":"custom","isTopLevelLink":true} /-->
	
<!-- wp:navigation-link {"label":"<?php echo esc_html__('Best Sellers','prompt-marketplace'); ?>","type":"","url":"#","kind":"custom","isTopLevelLink":true} /-->

<!-- wp:navigation-link {"label":"<?php esc_html_e('Buy Now','prompt-marketplace'); ?>","type":"link","opensInNewTab":true,"url":"https://www.ovationthemes.com/products/ai-prompt-marketplace-wordpress-theme","kind":"custom","className":"buynow"} /-->

<!-- /wp:navigation -->
</div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"20%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:20%"><!-- wp:buttons {"layout":{"type":"flex","justifyContent":"right"}} -->
<div class="wp-block-buttons"><!-- wp:button {"gradient":"primary-gradient","className":"header-button","style":{"border":{"radius":{"topLeft":"6px","topRight":"6px","bottomLeft":"6px","bottomRight":"6px"}},"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}}},"fontFamily":"inter"} -->
<div class="wp-block-button header-button"><a class="wp-block-button__link has-primary-gradient-gradient-background has-background has-inter-font-family wp-element-button" href="#" style="border-top-left-radius:6px;border-top-right-radius:6px;border-bottom-left-radius:6px;border-bottom-right-radius:6px;padding-top:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20)"><?php echo esc_html__('Login','prompt-marketplace'); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->