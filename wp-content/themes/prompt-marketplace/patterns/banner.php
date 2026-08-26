<?php
/**
 * Title: Banner
 * Slug: prompt-marketplace/banner
 * Categories: prompt-marketplace, banner
 */
$prompt_marketplace_pluginsList = get_option( 'active_plugins' );
$prompt_marketplace_plugin = 'search-filter/search-filter.php';
$prompt_marketplace_results = in_array( $prompt_marketplace_plugin , $prompt_marketplace_pluginsList);
if ( $prompt_marketplace_results )  {
?>
    <!-- wp:columns {"className":"banner-main-col-section","style":{"spacing":{"blockGap":{"top":"0","left":"0"}}}} -->
    <div class="wp-block-columns banner-main-col-section"><!-- wp:column {"verticalAlignment":"center","width":""} -->
    <div class="wp-block-column is-vertically-aligned-center"><!-- wp:group {"className":"discover-group","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
    <div class="wp-block-group discover-group"><!-- wp:group {"style":{"css":"display: flex;\n"},"layout":{"type":"constrained","contentSize":"40px"}} -->
    <div class="wp-block-group has-custom-css"><!-- wp:html -->
    <svg width="22" height="18" viewBox="0 0 22 18" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M9.0411 0C9.0411 0 10.9691 3.66976 12.8384 5.49C14.6024 7.2078 18.0822 9 18.0822 9C18.0822 9 14.6024 10.7922 12.8384 12.51C10.9691 14.3302 9.0411 18 9.0411 18C9.0411 18 7.11311 14.3302 5.24384 12.51C3.47976 10.7922 0 9 0 9C0 9 3.47976 7.2078 5.24384 5.49C7.11311 3.66976 9.0411 0 9.0411 0Z" fill="var(--wp--preset--color--primary)"/>
    <path d="M19.2875 0C19.2875 0 19.8659 1.10093 20.4267 1.647C20.9559 2.16234 21.9999 2.7 21.9999 2.7C21.9999 2.7 20.9559 3.23766 20.4267 3.753C19.8659 4.29907 19.2875 5.4 19.2875 5.4C19.2875 5.4 18.7091 4.29907 18.1483 3.753C17.6191 3.23766 16.5752 2.7 16.5752 2.7C16.5752 2.7 17.6191 2.16234 18.1483 1.647C18.7091 1.10093 19.2875 0 19.2875 0Z" fill="var(--wp--preset--color--primary)"/>
    <path d="M19.2875 12.6C19.2875 12.6 19.8659 13.7009 20.4267 14.247C20.9559 14.7623 21.9999 15.3 21.9999 15.3C21.9999 15.3 20.9559 15.8376 20.4267 16.353C19.8659 16.899 19.2875 18 19.2875 18C19.2875 18 18.7091 16.899 18.1483 16.353C17.6191 15.8376 16.5752 15.3 16.5752 15.3C16.5752 15.3 17.6191 14.7623 18.1483 14.247C18.7091 13.7009 19.2875 12.6 19.2875 12.6Z" fill="var(--wp--preset--color--primary)"/>
    </svg>
    <!-- /wp:html --></div>
    <!-- /wp:group -->

    <!-- wp:paragraph {"className":"discover-text","fontFamily":"inter"} -->
    <p class="discover-text has-inter-font-family"><?php echo esc_html__('Discover. Create. Elevate.','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph --></div>
    <!-- /wp:group -->

    <!-- wp:heading {"className":"banner-main-heading","style":{"typography":{"fontStyle":"normal","fontWeight":"700","fontSize":"48px"}},"fontFamily":"space-grotesk"} -->
    <h2 class="wp-block-heading banner-main-heading has-space-grotesk-font-family" style="font-size:48px;font-style:normal;font-weight:700"><?php echo esc_html__('Buy & Sell High-','prompt-marketplace'); ?><br><span class="highlight-text"><?php echo esc_html__('Converting AI Prompts','prompt-marketplace'); ?></span></h2>
    <!-- /wp:heading -->

    <!-- wp:paragraph {"style":{"typography":{"fontSize":"14px"},"css":"width:80%;"},"fontFamily":"inter"} -->
    <p class="has-custom-css has-inter-font-family" style="font-size:14px"><?php echo esc_html__('Explore, buy, and sell high-quality prompts for ChatGPT, Claude, Gemini, Midjourney, and other leading AI tools. Save time, boost productivity, and achieve better results instantly.','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:group {"className":"dynamic-search-group","layout":{"type":"flex","flexWrap":"nowrap"}} -->
    <div class="wp-block-group dynamic-search-group"><!-- wp:icon {"icon":"core/search","className":"dynamic-search-icon","style":{"color":{"text":"#ffffff80"},"elements":{"link":{"color":{"text":"#ffffff80"}}},"dimensions":{"width":"36px"},"layout":{"selfStretch":"fit","flexSize":null}}} /-->

    <!-- wp:shortcode -->
    <!-- /wp:shortcode --></div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap"}} -->
    <div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"15px"}},"fontFamily":"inter"} -->
    <p class="has-inter-font-family" style="font-size:15px"><?php echo esc_html__('Popular','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:paragraph {"className":"popular-tag","style":{"typography":{"fontStyle":"normal","fontWeight":"300","fontSize":"15px"},"spacing":{"padding":{"top":"3px","bottom":"3px","left":"7px","right":"7px"}},"border":{"radius":{"topLeft":"5px","topRight":"5px","bottomLeft":"5px","bottomRight":"5px"}}},"fontFamily":"inter"} -->
    <p class="popular-tag has-inter-font-family" style="border-top-left-radius:5px;border-top-right-radius:5px;border-bottom-left-radius:5px;border-bottom-right-radius:5px;padding-top:3px;padding-right:7px;padding-bottom:3px;padding-left:7px;font-size:15px;font-style:normal;font-weight:300"><a href="#"><?php echo esc_html__('ChatGPT','prompt-marketplace'); ?></a></p>
    <!-- /wp:paragraph -->

    <!-- wp:paragraph {"className":"popular-tag","style":{"typography":{"fontStyle":"normal","fontWeight":"300","fontSize":"15px"},"spacing":{"padding":{"top":"3px","bottom":"3px","left":"7px","right":"7px"}},"border":{"radius":{"topLeft":"5px","topRight":"5px","bottomLeft":"5px","bottomRight":"5px"}}},"fontFamily":"inter"} -->
    <p class="popular-tag has-inter-font-family" style="border-top-left-radius:5px;border-top-right-radius:5px;border-bottom-left-radius:5px;border-bottom-right-radius:5px;padding-top:3px;padding-right:7px;padding-bottom:3px;padding-left:7px;font-size:15px;font-style:normal;font-weight:300"><a href="#"><?php echo esc_html__('Claude','prompt-marketplace'); ?></a></p>
    <!-- /wp:paragraph -->

    <!-- wp:paragraph {"className":"popular-tag","style":{"typography":{"fontStyle":"normal","fontWeight":"300","fontSize":"15px"},"spacing":{"padding":{"top":"3px","bottom":"3px","left":"7px","right":"7px"}},"border":{"radius":{"topLeft":"5px","topRight":"5px","bottomLeft":"5px","bottomRight":"5px"}}},"fontFamily":"inter"} -->
    <p class="popular-tag has-inter-font-family" style="border-top-left-radius:5px;border-top-right-radius:5px;border-bottom-left-radius:5px;border-bottom-right-radius:5px;padding-top:3px;padding-right:7px;padding-bottom:3px;padding-left:7px;font-size:15px;font-style:normal;font-weight:300"><a href="#"><?php echo esc_html__('Gemini','prompt-marketplace'); ?></a></p>
    <!-- /wp:paragraph -->

    <!-- wp:paragraph {"className":"popular-tag","style":{"typography":{"fontStyle":"normal","fontWeight":"300","fontSize":"15px"},"spacing":{"padding":{"top":"3px","bottom":"3px","left":"7px","right":"7px"}},"border":{"radius":{"topLeft":"5px","topRight":"5px","bottomLeft":"5px","bottomRight":"5px"}}},"fontFamily":"inter"} -->
    <p class="popular-tag has-inter-font-family" style="border-top-left-radius:5px;border-top-right-radius:5px;border-bottom-left-radius:5px;border-bottom-right-radius:5px;padding-top:3px;padding-right:7px;padding-bottom:3px;padding-left:7px;font-size:15px;font-style:normal;font-weight:300"><a href="#"><?php echo esc_html__('Midjourney','prompt-marketplace'); ?></a></p>
    <!-- /wp:paragraph --></div>
    <!-- /wp:group -->

    <!-- wp:paragraph {"style":{"typography":{"fontSize":"14px"}},"fontFamily":"inter"} -->
    <p class="has-inter-font-family" style="font-size:14px"><?php echo esc_html__('Trusted by creators, marketers, developers, founders, and AI enthusiasts worldwide.','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph --></div>
    <!-- /wp:column -->

    <!-- wp:column {"width":"570px","className":"banner-right"} -->
    <div class="wp-block-column banner-right" style="flex-basis:570px"><!-- wp:group {"className":"banner-right-top","layout":{"type":"constrained","justifyContent":"right"}} -->
    <div class="wp-block-group banner-right-top"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
    <figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/ellipse.png'); ?>" alt="" /></figure>
    <!-- /wp:image --></div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"banner-right-bottom","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
    <div class="wp-block-group banner-right-bottom"><!-- wp:group {"layout":{"type":"flex","orientation":"vertical"}} -->
    <div class="wp-block-group"><!-- wp:group {"className":"card-box01","layout":{"type":"constrained"}} -->
    <div class="wp-block-group card-box01"><!-- wp:group {"className":"card-top-icon","style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"border":{"radius":{"topLeft":"5px","topRight":"5px","bottomLeft":"5px","bottomRight":"5px"},"width":"0px","style":"none"},"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"primary","textColor":"base","layout":{"type":"constrained","contentSize":"50px","wideSize":"40px"}} -->
    <div class="wp-block-group card-top-icon has-base-color has-primary-background-color has-text-color has-background has-link-color" style="border-style:none;border-width:0px;border-top-left-radius:5px;border-top-right-radius:5px;border-bottom-left-radius:5px;border-bottom-right-radius:5px;margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:html -->
    <i class="fa-brands fa-openai"></i>
    <!-- /wp:html --></div>
    <!-- /wp:group -->

    <!-- wp:group {"style":{"border":{"width":"1px","color":"var(--wp--preset--color--primary)","radius":{"topLeft":"15px","topRight":"15px","bottomLeft":"15px","bottomRight":"15px"}},"spacing":{"padding":{"top":"10px","bottom":"10px","left":"22px","right":"22px"},"margin":{"top":"0","bottom":"0"},"blockGap":"0"}},"layout":{"type":"constrained","contentSize":"282px"}} -->
    <div class="wp-block-group has-border-color" style="border-color:var(--wp--preset--color--primary);border-width:1px;border-top-left-radius:15px;border-top-right-radius:15px;border-bottom-left-radius:15px;border-bottom-right-radius:15px;margin-top:0;margin-bottom:0;padding-top:10px;padding-right:22px;padding-bottom:10px;padding-left:22px"><!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"300"}},"fontSize":"extra-small","fontFamily":"inter"} -->
    <p class="has-inter-font-family has-extra-small-font-size" style="font-style:normal;font-weight:300"><?php echo esc_html__('ChatGPT','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"500","fontSize":"19px"}},"fontFamily":"space-grotesk"} -->
    <p class="has-space-grotesk-font-family" style="font-size:19px;font-style:normal;font-weight:500"><?php echo esc_html__('SEO Content Generator','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:paragraph {"className":"card-text-para","style":{"typography":{"fontStyle":"normal","fontWeight":"300"}},"fontSize":"extra-small","fontFamily":"inter"} -->
    <p class="card-text-para has-inter-font-family has-extra-small-font-size" style="font-style:normal;font-weight:300"><?php echo esc_html__('Create search-optimized blog posts, articles, and landing page content that drives organic traffic.','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20","margin":{"top":"var:preset|spacing|30"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
    <div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--30)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
    <div class="wp-block-group"><!-- wp:group {"style":{"elements":{"link":{"color":{"text":"var:preset|color|primary"}}}},"textColor":"primary","layout":{"type":"constrained","contentSize":"20px"}} -->
    <div class="wp-block-group has-primary-color has-text-color has-link-color"><!-- wp:html -->
    <i class="fa-regular fa-circle-check"></i>
    <!-- /wp:html --></div>
    <!-- /wp:group -->

    <!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"typography":{"fontSize":"14px"}},"textColor":"base","fontFamily":"inter"} -->
    <p class="has-base-color has-text-color has-link-color has-inter-font-family" style="font-size:14px"><?php echo esc_html__('By Joe','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph --></div>
    <!-- /wp:group -->

    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
    <div class="wp-block-group"><!-- wp:group {"style":{"elements":{"link":{"color":{"text":"var:preset|color|luminous-vivid-amber"}}}},"textColor":"luminous-vivid-amber","layout":{"type":"constrained","contentSize":"20px"}} -->
    <div class="wp-block-group has-luminous-vivid-amber-color has-text-color has-link-color"><!-- wp:html -->
    <i class="fa-solid fa-star"></i>
    <!-- /wp:html --></div>
    <!-- /wp:group -->

    <!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"typography":{"fontSize":"14px"}},"textColor":"base","fontFamily":"inter"} -->
    <p class="has-base-color has-text-color has-link-color has-inter-font-family" style="font-size:14px"><?php echo esc_html__('4.9(129)','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph --></div>
    <!-- /wp:group -->

    <!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|primary"}}},"typography":{"fontStyle":"normal","fontWeight":"600","fontSize":"16px"}},"textColor":"primary"} -->
    <p class="has-primary-color has-text-color has-link-color" style="font-size:16px;font-style:normal;font-weight:600"><?php echo esc_html__('$4.99','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph --></div>
    <!-- /wp:group --></div>
    <!-- /wp:group --></div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"card-box02","layout":{"type":"constrained"}} -->
    <div class="wp-block-group card-box02"><!-- wp:group {"className":"card-top-icon","style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"border":{"radius":{"topLeft":"5px","topRight":"5px","bottomLeft":"5px","bottomRight":"5px"},"width":"0px","style":"none"},"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"tertiary","textColor":"base","layout":{"type":"constrained","contentSize":"50px","wideSize":"40px"}} -->
    <div class="wp-block-group card-top-icon has-base-color has-tertiary-background-color has-text-color has-background has-link-color" style="border-style:none;border-width:0px;border-top-left-radius:5px;border-top-right-radius:5px;border-bottom-left-radius:5px;border-bottom-right-radius:5px;margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:html -->
    <i class="fa-solid fa-robot"></i>
    <!-- /wp:html --></div>
    <!-- /wp:group -->

    <!-- wp:group {"style":{"border":{"radius":{"topLeft":"15px","topRight":"15px","bottomLeft":"15px","bottomRight":"15px"},"width":"1px"},"spacing":{"padding":{"top":"10px","bottom":"10px","left":"22px","right":"22px"},"margin":{"top":"0","bottom":"0"},"blockGap":"0"}},"borderColor":"tertiary","layout":{"type":"constrained","contentSize":"285px"}} -->
    <div class="wp-block-group has-border-color has-tertiary-border-color" style="border-width:1px;border-top-left-radius:15px;border-top-right-radius:15px;border-bottom-left-radius:15px;border-bottom-right-radius:15px;margin-top:0;margin-bottom:0;padding-top:10px;padding-right:22px;padding-bottom:10px;padding-left:22px"><!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"300"}},"fontSize":"extra-small","fontFamily":"inter"} -->
    <p class="has-inter-font-family has-extra-small-font-size" style="font-style:normal;font-weight:300"><?php echo esc_html__('Midjourney','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"500","fontSize":"19px"}},"fontFamily":"space-grotesk"} -->
    <p class="has-space-grotesk-font-family" style="font-size:19px;font-style:normal;font-weight:500"><?php echo esc_html__('Product Photography','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:paragraph {"className":"card-text-para","style":{"typography":{"fontStyle":"normal","fontWeight":"300"}},"fontSize":"extra-small","fontFamily":"inter"} -->
    <p class="card-text-para has-inter-font-family has-extra-small-font-size" style="font-style:normal;font-weight:300"><?php echo esc_html__('Generate professional eCommerce product images with realistic lighting and premium compositions.','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20","margin":{"top":"var:preset|spacing|30"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
    <div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--30)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
    <div class="wp-block-group"><!-- wp:group {"style":{"elements":{"link":{"color":{"text":"var:preset|color|tertiary"}}}},"textColor":"tertiary","layout":{"type":"constrained","contentSize":"20px"}} -->
    <div class="wp-block-group has-tertiary-color has-text-color has-link-color"><!-- wp:html -->
    <i class="fa-regular fa-circle-check"></i>
    <!-- /wp:html --></div>
    <!-- /wp:group -->

    <!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"typography":{"fontSize":"14px"}},"textColor":"base","fontFamily":"inter"} -->
    <p class="has-base-color has-text-color has-link-color has-inter-font-family" style="font-size:14px"><?php echo esc_html__('By Joe','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph --></div>
    <!-- /wp:group -->

    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
    <div class="wp-block-group"><!-- wp:group {"style":{"elements":{"link":{"color":{"text":"var:preset|color|luminous-vivid-amber"}}}},"textColor":"luminous-vivid-amber","layout":{"type":"constrained","contentSize":"20px"}} -->
    <div class="wp-block-group has-luminous-vivid-amber-color has-text-color has-link-color"><!-- wp:html -->
    <i class="fa-solid fa-star"></i>
    <!-- /wp:html --></div>
    <!-- /wp:group -->

    <!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"typography":{"fontSize":"14px"}},"textColor":"base","fontFamily":"inter"} -->
    <p class="has-base-color has-text-color has-link-color has-inter-font-family" style="font-size:14px"><?php echo esc_html__('4.9(129)','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph --></div>
    <!-- /wp:group -->

    <!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|tertiary"}}},"typography":{"fontStyle":"normal","fontWeight":"600","fontSize":"16px"}},"textColor":"tertiary"} -->
    <p class="has-tertiary-color has-text-color has-link-color" style="font-size:16px;font-style:normal;font-weight:600"><?php echo esc_html__('$4.99','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph --></div>
    <!-- /wp:group --></div>
    <!-- /wp:group --></div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"card-box03","layout":{"type":"constrained"}} -->
    <div class="wp-block-group card-box03"><!-- wp:group {"className":"card-top-icon","style":{"elements":{"link":{"color":{"text":"var:preset|color|secondary"}}},"border":{"radius":{"topLeft":"5px","topRight":"5px","bottomLeft":"5px","bottomRight":"5px"},"width":"0px","style":"none"},"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"quaternary","textColor":"secondary","layout":{"type":"constrained","contentSize":"50px","wideSize":"40px"}} -->
    <div class="wp-block-group card-top-icon has-secondary-color has-quaternary-background-color has-text-color has-background has-link-color" style="border-style:none;border-width:0px;border-top-left-radius:5px;border-top-right-radius:5px;border-bottom-left-radius:5px;border-bottom-right-radius:5px;margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:html -->
    <svg width="30" height="30" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M6.11208 13.2326L9.47406 11.9221L9.54798 11.7779L9.50711 11.687L9.35548 11.6656L8.83993 11.5616L7.06751 11.262L5.53244 10.98L4.04906 10.6895L3.68283 10.556L3.39528 10.0422L3.46504 9.81534L3.8107 9.64618L4.25995 9.75034C4.83917 9.87277 5.66688 10.0459 6.74221 10.2759L7.82237 10.494L9.41426 10.8881L9.67111 10.9242L9.72303 10.8242L9.64551 10.7471L9.58657 10.6725L8.1783 9.3985L6.65141 8.04785L5.85948 7.28332L5.42858 6.89141L5.22982 6.55422L5.21811 5.8741L5.71833 5.45842L6.29446 5.58041L6.43735 5.64152L6.96139 6.17905L8.08389 7.33086L9.55706 8.77178L9.77017 9.00686L9.87567 8.95226L9.89501 8.90448L9.81192 8.70978L9.14461 6.96871L8.42242 5.19153L8.09414 4.45114L8.04015 4.02699C8.0234 3.85423 8.01556 3.70797 8.03948 3.53777L8.62546 2.93849L8.90996 2.89011L9.55383 3.06896L9.79533 3.34905L10.0725 4.34102L10.5281 5.90402L11.2746 8.04752L11.4912 8.68387L11.5747 9.25732L11.6101 9.43269L11.7153 9.44748L11.7288 9.35154L11.9706 8.23686L12.3198 6.87532L12.7215 5.11724L12.8445 4.62331L13.1765 4.05776L13.7142 3.80198L14.0722 4.03849L14.324 4.53775L14.2393 4.82565L13.8788 6.02148L13.2413 7.88528L12.8194 9.13561L12.9587 9.15518L13.1422 9.01688L13.913 8.24791L15.1941 7.03629L15.7498 6.56215L16.3939 6.04361L16.7929 5.80936L17.4737 5.90504L17.8702 6.7213L17.536 7.4601L16.7087 8.24952L16.0208 8.92284L15.0274 9.92874L14.3814 10.7531L14.4209 10.8312L14.5464 10.8363L16.4876 10.6988L17.5313 10.6593L18.7767 10.6229L19.2914 10.9572L19.3137 11.2254L19.0222 11.7272L17.6773 11.8664L16.1121 11.9557L13.7685 12.1723L13.7376 12.19L13.7629 12.2346L14.7707 12.474L15.2035 12.5601L16.2743 12.7106L18.2463 13.1392L18.7179 13.5558L18.9713 14.0206L18.8735 14.335L18.0146 14.6309C17.551 14.449 16.3872 13.9951 14.5267 13.2665L13.6907 12.9282L13.57 12.9112L13.56 12.9824L14.1819 13.7893L15.3354 15.1695L16.7744 16.9433L16.8045 17.3356L16.5488 17.6058L16.3272 17.5431L15.0267 16.2432L14.5357 15.6725L13.4144 14.423L13.3308 14.4112L13.3151 14.5227L13.5487 14.9941L14.7689 17.5387L14.7493 18.2618L14.6053 18.4782L14.1834 18.5609L13.7553 18.4187L13.0274 17.0194L12.2942 15.4553L11.7196 14.0649L11.6193 14.1044L10.5005 18.8322L10.2588 19.0476L9.75346 19.1627L9.39378 18.8029L9.2494 18.2809L9.59993 17.3361L10.0355 16.1003L10.3851 15.1175L10.7504 13.8877L10.9206 13.4855L10.9183 13.4568L10.8237 13.4562L9.69409 14.6228L7.98154 16.3671L6.67138 17.4263L6.38383 17.4963L5.94472 17.1853L6.04937 16.7551L6.36721 16.4021L8.22418 14.6182L9.34905 13.5077L10.0627 12.8758L10.0744 12.7702L10.0372 12.765L5.46841 14.8936L4.70913 14.8847L4.42948 14.5393L4.53886 14.0529L4.71311 13.9133L6.09438 13.2238L6.09085 13.2265L6.09042 13.2296L6.11208 13.2326Z" fill="#100F27"/>
    </svg>
    <!-- /wp:html --></div>
    <!-- /wp:group -->

    <!-- wp:group {"style":{"border":{"radius":{"topLeft":"15px","topRight":"15px","bottomLeft":"15px","bottomRight":"15px"},"width":"1px"},"spacing":{"padding":{"top":"10px","bottom":"10px","left":"22px","right":"22px"},"margin":{"top":"0","bottom":"0"},"blockGap":"0"}},"borderColor":"quaternary","layout":{"type":"constrained","contentSize":"285px"}} -->
    <div class="wp-block-group has-border-color has-quaternary-border-color" style="border-width:1px;border-top-left-radius:15px;border-top-right-radius:15px;border-bottom-left-radius:15px;border-bottom-right-radius:15px;margin-top:0;margin-bottom:0;padding-top:10px;padding-right:22px;padding-bottom:10px;padding-left:22px"><!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"300"}},"fontSize":"extra-small","fontFamily":"inter"} -->
    <p class="has-inter-font-family has-extra-small-font-size" style="font-style:normal;font-weight:300"><?php echo esc_html__('Claude','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"500","fontSize":"19px"}},"fontFamily":"space-grotesk"} -->
    <p class="has-space-grotesk-font-family" style="font-size:19px;font-style:normal;font-weight:500"><?php echo esc_html__('Business Assistant','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:paragraph {"className":"card-text-para","style":{"typography":{"fontStyle":"normal","fontWeight":"300"}},"fontSize":"extra-small","fontFamily":"inter"} -->
    <p class="card-text-para has-inter-font-family has-extra-small-font-size" style="font-style:normal;font-weight:300"><?php echo esc_html__('Analyze business opportunities, create growth plans, and generate actionable recommendations.','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20","margin":{"top":"var:preset|spacing|30"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
    <div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--30)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
    <div class="wp-block-group"><!-- wp:group {"style":{"elements":{"link":{"color":{"text":"var:preset|color|quaternary"}}}},"textColor":"quaternary","layout":{"type":"constrained","contentSize":"20px"}} -->
    <div class="wp-block-group has-quaternary-color has-text-color has-link-color"><!-- wp:html -->
    <i class="fa-regular fa-circle-check"></i>
    <!-- /wp:html --></div>
    <!-- /wp:group -->

    <!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"typography":{"fontSize":"14px"}},"textColor":"base","fontFamily":"inter"} -->
    <p class="has-base-color has-text-color has-link-color has-inter-font-family" style="font-size:14px"><?php echo esc_html__('By Joe','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph --></div>
    <!-- /wp:group -->

    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
    <div class="wp-block-group"><!-- wp:group {"style":{"elements":{"link":{"color":{"text":"var:preset|color|luminous-vivid-amber"}}}},"textColor":"luminous-vivid-amber","layout":{"type":"constrained","contentSize":"20px"}} -->
    <div class="wp-block-group has-luminous-vivid-amber-color has-text-color has-link-color"><!-- wp:html -->
    <i class="fa-solid fa-star"></i>
    <!-- /wp:html --></div>
    <!-- /wp:group -->

    <!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"typography":{"fontSize":"14px"}},"textColor":"base","fontFamily":"inter"} -->
    <p class="has-base-color has-text-color has-link-color has-inter-font-family" style="font-size:14px"><?php echo esc_html__('4.9(129)','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph --></div>
    <!-- /wp:group -->

    <!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|quaternary"}}},"typography":{"fontStyle":"normal","fontWeight":"600","fontSize":"16px"}},"textColor":"quaternary"} -->
    <p class="has-quaternary-color has-text-color has-link-color" style="font-size:16px;font-style:normal;font-weight:600"><?php echo esc_html__('$4.99','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph --></div>
    <!-- /wp:group --></div>
    <!-- /wp:group --></div>
    <!-- /wp:group --></div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:group {"layout":{"type":"flex","orientation":"vertical"}} -->
    <div class="wp-block-group"><!-- wp:group {"className":"star-group","style":{"color":{"background":"#ffffff1a"}},"layout":{"type":"constrained"}} -->
    <div class="wp-block-group star-group has-background" style="background-color:#ffffff1a"><!-- wp:image {"width":"40px","sizeSlug":"full","linkDestination":"none"} -->
    <figure class="wp-block-image size-full is-resized"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/start-img.png'); ?>" alt="" style="width:40px"/></figure>
    <!-- /wp:image --></div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"code-group","layout":{"type":"constrained"}} -->
    <div class="wp-block-group code-group"><!-- wp:image {"width":"40px","sizeSlug":"full","linkDestination":"none"} -->
    <figure class="wp-block-image size-full is-resized"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/code-img.png'); ?>" alt="" class="" style="width:40px"/></figure>
    <!-- /wp:image --></div>
    <!-- /wp:group --></div>
    <!-- /wp:group --></div>
    <!-- /wp:group --></div>
    <!-- /wp:group --></div>
    <!-- /wp:column --></div>
    <!-- /wp:columns -->

<?php } else { ?>
    
    <!-- wp:columns {"className":"banner-main-col-section","style":{"spacing":{"blockGap":{"top":"0","left":"0"}}}} -->
    <div class="wp-block-columns banner-main-col-section"><!-- wp:column {"verticalAlignment":"center","width":""} -->
    <div class="wp-block-column is-vertically-aligned-center"><!-- wp:group {"className":"discover-group","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
    <div class="wp-block-group discover-group"><!-- wp:group {"style":{"css":"display: flex;\n"},"layout":{"type":"constrained","contentSize":"40px"}} -->
    <div class="wp-block-group has-custom-css"><!-- wp:html -->
    <svg width="22" height="18" viewBox="0 0 22 18" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M9.0411 0C9.0411 0 10.9691 3.66976 12.8384 5.49C14.6024 7.2078 18.0822 9 18.0822 9C18.0822 9 14.6024 10.7922 12.8384 12.51C10.9691 14.3302 9.0411 18 9.0411 18C9.0411 18 7.11311 14.3302 5.24384 12.51C3.47976 10.7922 0 9 0 9C0 9 3.47976 7.2078 5.24384 5.49C7.11311 3.66976 9.0411 0 9.0411 0Z" fill="var(--wp--preset--color--primary)"/>
    <path d="M19.2875 0C19.2875 0 19.8659 1.10093 20.4267 1.647C20.9559 2.16234 21.9999 2.7 21.9999 2.7C21.9999 2.7 20.9559 3.23766 20.4267 3.753C19.8659 4.29907 19.2875 5.4 19.2875 5.4C19.2875 5.4 18.7091 4.29907 18.1483 3.753C17.6191 3.23766 16.5752 2.7 16.5752 2.7C16.5752 2.7 17.6191 2.16234 18.1483 1.647C18.7091 1.10093 19.2875 0 19.2875 0Z" fill="var(--wp--preset--color--primary)"/>
    <path d="M19.2875 12.6C19.2875 12.6 19.8659 13.7009 20.4267 14.247C20.9559 14.7623 21.9999 15.3 21.9999 15.3C21.9999 15.3 20.9559 15.8376 20.4267 16.353C19.8659 16.899 19.2875 18 19.2875 18C19.2875 18 18.7091 16.899 18.1483 16.353C17.6191 15.8376 16.5752 15.3 16.5752 15.3C16.5752 15.3 17.6191 14.7623 18.1483 14.247C18.7091 13.7009 19.2875 12.6 19.2875 12.6Z" fill="var(--wp--preset--color--primary)"/>
    </svg>
    <!-- /wp:html --></div>
    <!-- /wp:group -->

    <!-- wp:paragraph {"className":"discover-text","fontFamily":"inter"} -->
    <p class="discover-text has-inter-font-family"><?php echo esc_html__('Discover. Create. Elevate.','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph --></div>
    <!-- /wp:group -->

    <!-- wp:heading {"className":"banner-main-heading","style":{"typography":{"fontStyle":"normal","fontWeight":"700","fontSize":"48px"}},"fontFamily":"space-grotesk"} -->
    <h2 class="wp-block-heading banner-main-heading has-space-grotesk-font-family" style="font-size:48px;font-style:normal;font-weight:700"><?php echo esc_html__('Buy & Sell High-','prompt-marketplace'); ?><br><span class="highlight-text"><?php echo esc_html__('Converting AI Prompts','prompt-marketplace'); ?></span></h2>
    <!-- /wp:heading -->

    <!-- wp:paragraph {"style":{"typography":{"fontSize":"14px"},"css":"width:80%;"},"fontFamily":"inter"} -->
    <p class="has-custom-css has-inter-font-family" style="font-size:14px"><?php echo esc_html__('Explore, buy, and sell high-quality prompts for ChatGPT, Claude, Gemini, Midjourney, and other leading AI tools. Save time, boost productivity, and achieve better results instantly.','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:group {"className":"banner-search","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
    <div class="wp-block-group banner-search" style="margin-top:var(--wp--preset--spacing--60)"><!-- wp:search {"label":"Search","showLabel":false,"placeholder":"Search prompts, workflows, AI agents, or use cases...","buttonText":"Search","buttonUseIcon":true,"style":{"color":{"text":"#ffffff80"},"elements":{"link":{"color":{"text":"#ffffff80"}}},"typography":{"fontSize":"14px","fontStyle":"normal","fontWeight":"400"}},"fontFamily":"inter"} /-->

    <!-- wp:paragraph {"className":"search-seprator","style":{"color":{"text":"#ffffff80"},"elements":{"link":{"color":{"text":"#ffffff80"}}},"typography":{"fontSize":"23px"}}} -->
    <p class="search-seprator has-text-color has-link-color" style="color:#ffffff80;font-size:23px">|</p>
    <!-- /wp:paragraph -->

    <!-- wp:categories {"displayAsDropdown":true,"showLabel":false,"style":{"color":{"text":"#ffffff80"},"elements":{"link":{"color":{"text":"#ffffff80"}}},"typography":{"fontSize":"14px"}},"fontFamily":"inter"} /-->

    <!-- wp:paragraph {"className":"category-arrow","style":{"spacing":{"margin":{"left":"var:preset|spacing|50"}}}} -->
    <p class="category-arrow" style="margin-left:var(--wp--preset--spacing--50)"><a href="#"><i class="fa-solid fa-arrow-right"></i></a></p>
    <!-- /wp:paragraph --></div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap"}} -->
    <div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"15px"}},"fontFamily":"inter"} -->
    <p class="has-inter-font-family" style="font-size:15px"><?php echo esc_html__('Popular','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:paragraph {"className":"popular-tag","style":{"typography":{"fontStyle":"normal","fontWeight":"300","fontSize":"15px"},"spacing":{"padding":{"top":"3px","bottom":"3px","left":"7px","right":"7px"}},"border":{"radius":{"topLeft":"5px","topRight":"5px","bottomLeft":"5px","bottomRight":"5px"}}},"fontFamily":"inter"} -->
    <p class="popular-tag has-inter-font-family" style="border-top-left-radius:5px;border-top-right-radius:5px;border-bottom-left-radius:5px;border-bottom-right-radius:5px;padding-top:3px;padding-right:7px;padding-bottom:3px;padding-left:7px;font-size:15px;font-style:normal;font-weight:300"><a href="#"><?php echo esc_html__('ChatGPT','prompt-marketplace'); ?></a></p>
    <!-- /wp:paragraph -->

    <!-- wp:paragraph {"className":"popular-tag","style":{"typography":{"fontStyle":"normal","fontWeight":"300","fontSize":"15px"},"spacing":{"padding":{"top":"3px","bottom":"3px","left":"7px","right":"7px"}},"border":{"radius":{"topLeft":"5px","topRight":"5px","bottomLeft":"5px","bottomRight":"5px"}}},"fontFamily":"inter"} -->
    <p class="popular-tag has-inter-font-family" style="border-top-left-radius:5px;border-top-right-radius:5px;border-bottom-left-radius:5px;border-bottom-right-radius:5px;padding-top:3px;padding-right:7px;padding-bottom:3px;padding-left:7px;font-size:15px;font-style:normal;font-weight:300"><a href="#"><?php echo esc_html__('Claude','prompt-marketplace'); ?></a></p>
    <!-- /wp:paragraph -->

    <!-- wp:paragraph {"className":"popular-tag","style":{"typography":{"fontStyle":"normal","fontWeight":"300","fontSize":"15px"},"spacing":{"padding":{"top":"3px","bottom":"3px","left":"7px","right":"7px"}},"border":{"radius":{"topLeft":"5px","topRight":"5px","bottomLeft":"5px","bottomRight":"5px"}}},"fontFamily":"inter"} -->
    <p class="popular-tag has-inter-font-family" style="border-top-left-radius:5px;border-top-right-radius:5px;border-bottom-left-radius:5px;border-bottom-right-radius:5px;padding-top:3px;padding-right:7px;padding-bottom:3px;padding-left:7px;font-size:15px;font-style:normal;font-weight:300"><a href="#"><?php echo esc_html__('Gemini','prompt-marketplace'); ?></a></p>
    <!-- /wp:paragraph -->

    <!-- wp:paragraph {"className":"popular-tag","style":{"typography":{"fontStyle":"normal","fontWeight":"300","fontSize":"15px"},"spacing":{"padding":{"top":"3px","bottom":"3px","left":"7px","right":"7px"}},"border":{"radius":{"topLeft":"5px","topRight":"5px","bottomLeft":"5px","bottomRight":"5px"}}},"fontFamily":"inter"} -->
    <p class="popular-tag has-inter-font-family" style="border-top-left-radius:5px;border-top-right-radius:5px;border-bottom-left-radius:5px;border-bottom-right-radius:5px;padding-top:3px;padding-right:7px;padding-bottom:3px;padding-left:7px;font-size:15px;font-style:normal;font-weight:300"><a href="#"><?php echo esc_html__('Midjourney','prompt-marketplace'); ?></a></p>
    <!-- /wp:paragraph --></div>
    <!-- /wp:group -->

    <!-- wp:paragraph {"style":{"typography":{"fontSize":"14px"}},"fontFamily":"inter"} -->
    <p class="has-inter-font-family" style="font-size:14px"><?php echo esc_html__('Trusted by creators, marketers, developers, founders, and AI enthusiasts worldwide.','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph --></div>
    <!-- /wp:column -->

    <!-- wp:column {"width":"570px","className":"banner-right"} -->
    <div class="wp-block-column banner-right" style="flex-basis:570px"><!-- wp:group {"className":"banner-right-top","layout":{"type":"constrained","justifyContent":"right"}} -->
    <div class="wp-block-group banner-right-top"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
    <figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/ellipse.png'); ?>" alt="" /></figure>
    <!-- /wp:image --></div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"banner-right-bottom","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
    <div class="wp-block-group banner-right-bottom"><!-- wp:group {"layout":{"type":"flex","orientation":"vertical"}} -->
    <div class="wp-block-group"><!-- wp:group {"className":"card-box01","layout":{"type":"constrained"}} -->
    <div class="wp-block-group card-box01"><!-- wp:group {"className":"card-top-icon","style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"border":{"radius":{"topLeft":"5px","topRight":"5px","bottomLeft":"5px","bottomRight":"5px"},"width":"0px","style":"none"},"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"primary","textColor":"base","layout":{"type":"constrained","contentSize":"50px","wideSize":"40px"}} -->
    <div class="wp-block-group card-top-icon has-base-color has-primary-background-color has-text-color has-background has-link-color" style="border-style:none;border-width:0px;border-top-left-radius:5px;border-top-right-radius:5px;border-bottom-left-radius:5px;border-bottom-right-radius:5px;margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:html -->
    <i class="fa-brands fa-openai"></i>
    <!-- /wp:html --></div>
    <!-- /wp:group -->

    <!-- wp:group {"style":{"border":{"width":"1px","color":"var(--wp--preset--color--primary)","radius":{"topLeft":"15px","topRight":"15px","bottomLeft":"15px","bottomRight":"15px"}},"spacing":{"padding":{"top":"10px","bottom":"10px","left":"22px","right":"22px"},"margin":{"top":"0","bottom":"0"},"blockGap":"0"}},"layout":{"type":"constrained","contentSize":"282px"}} -->
    <div class="wp-block-group has-border-color" style="border-color:var(--wp--preset--color--primary);border-width:1px;border-top-left-radius:15px;border-top-right-radius:15px;border-bottom-left-radius:15px;border-bottom-right-radius:15px;margin-top:0;margin-bottom:0;padding-top:10px;padding-right:22px;padding-bottom:10px;padding-left:22px"><!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"300"}},"fontSize":"extra-small","fontFamily":"inter"} -->
    <p class="has-inter-font-family has-extra-small-font-size" style="font-style:normal;font-weight:300"><?php echo esc_html__('ChatGPT','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"500","fontSize":"19px"}},"fontFamily":"space-grotesk"} -->
    <p class="has-space-grotesk-font-family" style="font-size:19px;font-style:normal;font-weight:500"><?php echo esc_html__('SEO Content Generator','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:paragraph {"className":"card-text-para","style":{"typography":{"fontStyle":"normal","fontWeight":"300"}},"fontSize":"extra-small","fontFamily":"inter"} -->
    <p class="card-text-para has-inter-font-family has-extra-small-font-size" style="font-style:normal;font-weight:300"><?php echo esc_html__('Create search-optimized blog posts, articles, and landing page content that drives organic traffic.','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20","margin":{"top":"var:preset|spacing|30"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
    <div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--30)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
    <div class="wp-block-group"><!-- wp:group {"style":{"elements":{"link":{"color":{"text":"var:preset|color|primary"}}}},"textColor":"primary","layout":{"type":"constrained","contentSize":"20px"}} -->
    <div class="wp-block-group has-primary-color has-text-color has-link-color"><!-- wp:html -->
    <i class="fa-regular fa-circle-check"></i>
    <!-- /wp:html --></div>
    <!-- /wp:group -->

    <!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"typography":{"fontSize":"14px"}},"textColor":"base","fontFamily":"inter"} -->
    <p class="has-base-color has-text-color has-link-color has-inter-font-family" style="font-size:14px"><?php echo esc_html__('By Joe','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph --></div>
    <!-- /wp:group -->

    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
    <div class="wp-block-group"><!-- wp:group {"style":{"elements":{"link":{"color":{"text":"var:preset|color|luminous-vivid-amber"}}}},"textColor":"luminous-vivid-amber","layout":{"type":"constrained","contentSize":"20px"}} -->
    <div class="wp-block-group has-luminous-vivid-amber-color has-text-color has-link-color"><!-- wp:html -->
    <i class="fa-solid fa-star"></i>
    <!-- /wp:html --></div>
    <!-- /wp:group -->

    <!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"typography":{"fontSize":"14px"}},"textColor":"base","fontFamily":"inter"} -->
    <p class="has-base-color has-text-color has-link-color has-inter-font-family" style="font-size:14px"><?php echo esc_html__('4.9(129)','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph --></div>
    <!-- /wp:group -->

    <!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|primary"}}},"typography":{"fontStyle":"normal","fontWeight":"600","fontSize":"16px"}},"textColor":"primary"} -->
    <p class="has-primary-color has-text-color has-link-color" style="font-size:16px;font-style:normal;font-weight:600"><?php echo esc_html__('$4.99','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph --></div>
    <!-- /wp:group --></div>
    <!-- /wp:group --></div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"card-box02","layout":{"type":"constrained"}} -->
    <div class="wp-block-group card-box02"><!-- wp:group {"className":"card-top-icon","style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"border":{"radius":{"topLeft":"5px","topRight":"5px","bottomLeft":"5px","bottomRight":"5px"},"width":"0px","style":"none"},"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"tertiary","textColor":"base","layout":{"type":"constrained","contentSize":"50px","wideSize":"40px"}} -->
    <div class="wp-block-group card-top-icon has-base-color has-tertiary-background-color has-text-color has-background has-link-color" style="border-style:none;border-width:0px;border-top-left-radius:5px;border-top-right-radius:5px;border-bottom-left-radius:5px;border-bottom-right-radius:5px;margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:html -->
    <i class="fa-solid fa-robot"></i>
    <!-- /wp:html --></div>
    <!-- /wp:group -->

    <!-- wp:group {"style":{"border":{"radius":{"topLeft":"15px","topRight":"15px","bottomLeft":"15px","bottomRight":"15px"},"width":"1px"},"spacing":{"padding":{"top":"10px","bottom":"10px","left":"22px","right":"22px"},"margin":{"top":"0","bottom":"0"},"blockGap":"0"}},"borderColor":"tertiary","layout":{"type":"constrained","contentSize":"285px"}} -->
    <div class="wp-block-group has-border-color has-tertiary-border-color" style="border-width:1px;border-top-left-radius:15px;border-top-right-radius:15px;border-bottom-left-radius:15px;border-bottom-right-radius:15px;margin-top:0;margin-bottom:0;padding-top:10px;padding-right:22px;padding-bottom:10px;padding-left:22px"><!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"300"}},"fontSize":"extra-small","fontFamily":"inter"} -->
    <p class="has-inter-font-family has-extra-small-font-size" style="font-style:normal;font-weight:300"><?php echo esc_html__('Midjourney','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"500","fontSize":"19px"}},"fontFamily":"space-grotesk"} -->
    <p class="has-space-grotesk-font-family" style="font-size:19px;font-style:normal;font-weight:500"><?php echo esc_html__('Product Photography','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:paragraph {"className":"card-text-para","style":{"typography":{"fontStyle":"normal","fontWeight":"300"}},"fontSize":"extra-small","fontFamily":"inter"} -->
    <p class="card-text-para has-inter-font-family has-extra-small-font-size" style="font-style:normal;font-weight:300"><?php echo esc_html__('Generate professional eCommerce product images with realistic lighting and premium compositions.','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20","margin":{"top":"var:preset|spacing|30"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
    <div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--30)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
    <div class="wp-block-group"><!-- wp:group {"style":{"elements":{"link":{"color":{"text":"var:preset|color|tertiary"}}}},"textColor":"tertiary","layout":{"type":"constrained","contentSize":"20px"}} -->
    <div class="wp-block-group has-tertiary-color has-text-color has-link-color"><!-- wp:html -->
    <i class="fa-regular fa-circle-check"></i>
    <!-- /wp:html --></div>
    <!-- /wp:group -->

    <!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"typography":{"fontSize":"14px"}},"textColor":"base","fontFamily":"inter"} -->
    <p class="has-base-color has-text-color has-link-color has-inter-font-family" style="font-size:14px"><?php echo esc_html__('By Joe','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph --></div>
    <!-- /wp:group -->

    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
    <div class="wp-block-group"><!-- wp:group {"style":{"elements":{"link":{"color":{"text":"var:preset|color|luminous-vivid-amber"}}}},"textColor":"luminous-vivid-amber","layout":{"type":"constrained","contentSize":"20px"}} -->
    <div class="wp-block-group has-luminous-vivid-amber-color has-text-color has-link-color"><!-- wp:html -->
    <i class="fa-solid fa-star"></i>
    <!-- /wp:html --></div>
    <!-- /wp:group -->

    <!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"typography":{"fontSize":"14px"}},"textColor":"base","fontFamily":"inter"} -->
    <p class="has-base-color has-text-color has-link-color has-inter-font-family" style="font-size:14px"><?php echo esc_html__('4.9(129)','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph --></div>
    <!-- /wp:group -->

    <!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|tertiary"}}},"typography":{"fontStyle":"normal","fontWeight":"600","fontSize":"16px"}},"textColor":"tertiary"} -->
    <p class="has-tertiary-color has-text-color has-link-color" style="font-size:16px;font-style:normal;font-weight:600"><?php echo esc_html__('$4.99','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph --></div>
    <!-- /wp:group --></div>
    <!-- /wp:group --></div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"card-box03","layout":{"type":"constrained"}} -->
    <div class="wp-block-group card-box03"><!-- wp:group {"className":"card-top-icon","style":{"elements":{"link":{"color":{"text":"var:preset|color|secondary"}}},"border":{"radius":{"topLeft":"5px","topRight":"5px","bottomLeft":"5px","bottomRight":"5px"},"width":"0px","style":"none"},"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"quaternary","textColor":"secondary","layout":{"type":"constrained","contentSize":"50px","wideSize":"40px"}} -->
    <div class="wp-block-group card-top-icon has-secondary-color has-quaternary-background-color has-text-color has-background has-link-color" style="border-style:none;border-width:0px;border-top-left-radius:5px;border-top-right-radius:5px;border-bottom-left-radius:5px;border-bottom-right-radius:5px;margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:html -->
    <svg width="30" height="30" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M6.11208 13.2326L9.47406 11.9221L9.54798 11.7779L9.50711 11.687L9.35548 11.6656L8.83993 11.5616L7.06751 11.262L5.53244 10.98L4.04906 10.6895L3.68283 10.556L3.39528 10.0422L3.46504 9.81534L3.8107 9.64618L4.25995 9.75034C4.83917 9.87277 5.66688 10.0459 6.74221 10.2759L7.82237 10.494L9.41426 10.8881L9.67111 10.9242L9.72303 10.8242L9.64551 10.7471L9.58657 10.6725L8.1783 9.3985L6.65141 8.04785L5.85948 7.28332L5.42858 6.89141L5.22982 6.55422L5.21811 5.8741L5.71833 5.45842L6.29446 5.58041L6.43735 5.64152L6.96139 6.17905L8.08389 7.33086L9.55706 8.77178L9.77017 9.00686L9.87567 8.95226L9.89501 8.90448L9.81192 8.70978L9.14461 6.96871L8.42242 5.19153L8.09414 4.45114L8.04015 4.02699C8.0234 3.85423 8.01556 3.70797 8.03948 3.53777L8.62546 2.93849L8.90996 2.89011L9.55383 3.06896L9.79533 3.34905L10.0725 4.34102L10.5281 5.90402L11.2746 8.04752L11.4912 8.68387L11.5747 9.25732L11.6101 9.43269L11.7153 9.44748L11.7288 9.35154L11.9706 8.23686L12.3198 6.87532L12.7215 5.11724L12.8445 4.62331L13.1765 4.05776L13.7142 3.80198L14.0722 4.03849L14.324 4.53775L14.2393 4.82565L13.8788 6.02148L13.2413 7.88528L12.8194 9.13561L12.9587 9.15518L13.1422 9.01688L13.913 8.24791L15.1941 7.03629L15.7498 6.56215L16.3939 6.04361L16.7929 5.80936L17.4737 5.90504L17.8702 6.7213L17.536 7.4601L16.7087 8.24952L16.0208 8.92284L15.0274 9.92874L14.3814 10.7531L14.4209 10.8312L14.5464 10.8363L16.4876 10.6988L17.5313 10.6593L18.7767 10.6229L19.2914 10.9572L19.3137 11.2254L19.0222 11.7272L17.6773 11.8664L16.1121 11.9557L13.7685 12.1723L13.7376 12.19L13.7629 12.2346L14.7707 12.474L15.2035 12.5601L16.2743 12.7106L18.2463 13.1392L18.7179 13.5558L18.9713 14.0206L18.8735 14.335L18.0146 14.6309C17.551 14.449 16.3872 13.9951 14.5267 13.2665L13.6907 12.9282L13.57 12.9112L13.56 12.9824L14.1819 13.7893L15.3354 15.1695L16.7744 16.9433L16.8045 17.3356L16.5488 17.6058L16.3272 17.5431L15.0267 16.2432L14.5357 15.6725L13.4144 14.423L13.3308 14.4112L13.3151 14.5227L13.5487 14.9941L14.7689 17.5387L14.7493 18.2618L14.6053 18.4782L14.1834 18.5609L13.7553 18.4187L13.0274 17.0194L12.2942 15.4553L11.7196 14.0649L11.6193 14.1044L10.5005 18.8322L10.2588 19.0476L9.75346 19.1627L9.39378 18.8029L9.2494 18.2809L9.59993 17.3361L10.0355 16.1003L10.3851 15.1175L10.7504 13.8877L10.9206 13.4855L10.9183 13.4568L10.8237 13.4562L9.69409 14.6228L7.98154 16.3671L6.67138 17.4263L6.38383 17.4963L5.94472 17.1853L6.04937 16.7551L6.36721 16.4021L8.22418 14.6182L9.34905 13.5077L10.0627 12.8758L10.0744 12.7702L10.0372 12.765L5.46841 14.8936L4.70913 14.8847L4.42948 14.5393L4.53886 14.0529L4.71311 13.9133L6.09438 13.2238L6.09085 13.2265L6.09042 13.2296L6.11208 13.2326Z" fill="#100F27"/>
    </svg>
    <!-- /wp:html --></div>
    <!-- /wp:group -->

    <!-- wp:group {"style":{"border":{"radius":{"topLeft":"15px","topRight":"15px","bottomLeft":"15px","bottomRight":"15px"},"width":"1px"},"spacing":{"padding":{"top":"10px","bottom":"10px","left":"22px","right":"22px"},"margin":{"top":"0","bottom":"0"},"blockGap":"0"}},"borderColor":"quaternary","layout":{"type":"constrained","contentSize":"285px"}} -->
    <div class="wp-block-group has-border-color has-quaternary-border-color" style="border-width:1px;border-top-left-radius:15px;border-top-right-radius:15px;border-bottom-left-radius:15px;border-bottom-right-radius:15px;margin-top:0;margin-bottom:0;padding-top:10px;padding-right:22px;padding-bottom:10px;padding-left:22px"><!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"300"}},"fontSize":"extra-small","fontFamily":"inter"} -->
    <p class="has-inter-font-family has-extra-small-font-size" style="font-style:normal;font-weight:300"><?php echo esc_html__('Claude','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"500","fontSize":"19px"}},"fontFamily":"space-grotesk"} -->
    <p class="has-space-grotesk-font-family" style="font-size:19px;font-style:normal;font-weight:500"><?php echo esc_html__('Business Assistant','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:paragraph {"className":"card-text-para","style":{"typography":{"fontStyle":"normal","fontWeight":"300"}},"fontSize":"extra-small","fontFamily":"inter"} -->
    <p class="card-text-para has-inter-font-family has-extra-small-font-size" style="font-style:normal;font-weight:300"><?php echo esc_html__('Analyze business opportunities, create growth plans, and generate actionable recommendations.','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20","margin":{"top":"var:preset|spacing|30"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
    <div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--30)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
    <div class="wp-block-group"><!-- wp:group {"style":{"elements":{"link":{"color":{"text":"var:preset|color|quaternary"}}}},"textColor":"quaternary","layout":{"type":"constrained","contentSize":"20px"}} -->
    <div class="wp-block-group has-quaternary-color has-text-color has-link-color"><!-- wp:html -->
    <i class="fa-regular fa-circle-check"></i>
    <!-- /wp:html --></div>
    <!-- /wp:group -->

    <!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"typography":{"fontSize":"14px"}},"textColor":"base","fontFamily":"inter"} -->
    <p class="has-base-color has-text-color has-link-color has-inter-font-family" style="font-size:14px"><?php echo esc_html__('By Joe','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph --></div>
    <!-- /wp:group -->

    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
    <div class="wp-block-group"><!-- wp:group {"style":{"elements":{"link":{"color":{"text":"var:preset|color|luminous-vivid-amber"}}}},"textColor":"luminous-vivid-amber","layout":{"type":"constrained","contentSize":"20px"}} -->
    <div class="wp-block-group has-luminous-vivid-amber-color has-text-color has-link-color"><!-- wp:html -->
    <i class="fa-solid fa-star"></i>
    <!-- /wp:html --></div>
    <!-- /wp:group -->

    <!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"typography":{"fontSize":"14px"}},"textColor":"base","fontFamily":"inter"} -->
    <p class="has-base-color has-text-color has-link-color has-inter-font-family" style="font-size:14px"><?php echo esc_html__('4.9(129)','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph --></div>
    <!-- /wp:group -->

    <!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|quaternary"}}},"typography":{"fontStyle":"normal","fontWeight":"600","fontSize":"16px"}},"textColor":"quaternary"} -->
    <p class="has-quaternary-color has-text-color has-link-color" style="font-size:16px;font-style:normal;font-weight:600"><?php echo esc_html__('$4.99','prompt-marketplace'); ?></p>
    <!-- /wp:paragraph --></div>
    <!-- /wp:group --></div>
    <!-- /wp:group --></div>
    <!-- /wp:group --></div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:group {"layout":{"type":"flex","orientation":"vertical"}} -->
    <div class="wp-block-group"><!-- wp:group {"className":"star-group","style":{"color":{"background":"#ffffff1a"}},"layout":{"type":"constrained"}} -->
    <div class="wp-block-group star-group has-background" style="background-color:#ffffff1a"><!-- wp:image {"width":"40px","sizeSlug":"full","linkDestination":"none"} -->
    <figure class="wp-block-image size-full is-resized"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/start-img.png'); ?>" alt="" style="width:40px"/></figure>
    <!-- /wp:image --></div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"code-group","layout":{"type":"constrained"}} -->
    <div class="wp-block-group code-group"><!-- wp:image {"width":"40px","sizeSlug":"full","linkDestination":"none"} -->
    <figure class="wp-block-image size-full is-resized"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/code-img.png'); ?>" alt="" style="width:40px"/></figure>
    <!-- /wp:image --></div>
    <!-- /wp:group --></div>
    <!-- /wp:group --></div>
    <!-- /wp:group --></div>
    <!-- /wp:group --></div>
    <!-- /wp:column --></div>
    <!-- /wp:columns -->

<?php } ?>        