<?php
/**
 * Title: Project Section
 * Slug: prompt-marketplace/project-section
 * Categories: prompt-marketplace, project-section
 */
?>
<!-- wp:spacer {"height":"40px","className":"banner-seprator","style":{"spacing":{"margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}}} -->
<div style="margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--60);height:40px" aria-hidden="true" class="wp-block-spacer banner-seprator"></div>
<!-- /wp:spacer -->

<!-- wp:group {"className":"featured-prompt-section","layout":{"type":"constrained","contentSize":"80%"}} -->
<div class="wp-block-group featured-prompt-section"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"className":"featured-left-section","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column featured-left-section"><!-- wp:paragraph {"className":"highlight-text","style":{"typography":{"fontSize":"19px","fontStyle":"normal","fontWeight":"600"},"spacing":{"margin":{"top":"0","bottom":"0","left":"0","right":"0"}}},"fontFamily":"space-grotesk"} -->
<p class="highlight-text has-space-grotesk-font-family" style="margin-top:0;margin-right:0;margin-bottom:0;margin-left:0;font-size:19px;font-style:normal;font-weight:600"><?php echo esc_html__('Featured Prompts','prompt-marketplace'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"22px"}}} -->
<p style="font-size:22px"><?php echo esc_html__('Top-Rated Prompts This Week','prompt-marketplace'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"featured-row-box","style":{"spacing":{"margin":{"top":"30px","bottom":"var:preset|spacing|20"}}},"layout":{"type":"constrained","contentSize":"100%"}} -->
<div class="wp-block-group featured-row-box" style="margin-top:30px;margin-bottom:var(--wp--preset--spacing--20)"><!-- wp:group {"className":"featured-row-box-inner","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"blockGap":"15px"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group featured-row-box-inner" style="margin-top:0;margin-bottom:0"><!-- wp:group {"className":"featured-row-grp","style":{"border":{"width":"1px","color":"var(--wp--preset--color--primary)","radius":{"topLeft":"8px","topRight":"8px","bottomLeft":"8px","bottomRight":"8px"}},"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"backgroundColor":"secondary","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group featured-row-grp has-border-color has-secondary-background-color has-background" style="border-color:var(--wp--preset--color--primary);border-width:1px;border-top-left-radius:8px;border-top-right-radius:8px;border-bottom-left-radius:8px;border-bottom-right-radius:8px;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"featured-left-section-icon","style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"border":{"radius":{"topLeft":"8px","topRight":"8px","bottomLeft":"8px","bottomRight":"8px"},"width":"0px","style":"none"}},"textColor":"base","layout":{"type":"constrained","contentSize":"60px"}} -->
<div class="wp-block-group featured-left-section-icon has-base-color has-text-color has-link-color" style="border-style:none;border-width:0px;border-top-left-radius:8px;border-top-right-radius:8px;border-bottom-left-radius:8px;border-bottom-right-radius:8px"><!-- wp:html -->
<i class="fa-brands fa-openai"></i>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"600"}},"fontFamily":"space-grotesk"} -->
<p class="has-space-grotesk-font-family" style="font-style:normal;font-weight:600"><?php echo esc_html__('ChatGPT','prompt-marketplace'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small","fontFamily":"inter"} -->
<p class="has-inter-font-family has-small-font-size"><?php echo esc_html__('SEO Blog Writer Pro Assist ','prompt-marketplace'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"featured-arrow","style":{"spacing":{"margin":{"left":"var:preset|spacing|50"}},"elements":{"link":{"color":{"text":"var:preset|color|secondary"}}}},"textColor":"secondary"} -->
<p class="featured-arrow has-secondary-color has-text-color has-link-color" style="margin-left:var(--wp--preset--spacing--50)"><a href="#"><i class="fa-solid fa-arrow-right"></i></a></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"featured-review","style":{"spacing":{"margin":{"top":"10px"}}},"layout":{"type":"constrained","contentSize":"95px"}} -->
<div class="wp-block-group featured-review" style="margin-top:10px"><!-- wp:html -->
<svg viewBox="0 0 60 12" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M5.52447 1.46353C5.67415 1.00287 6.32585 1.00287 6.47553 1.46353L7.23483 3.80041C7.30176 4.00642 7.49374 4.1459 7.71036 4.1459H10.1675C10.6519 4.1459 10.8532 4.76571 10.4614 5.05041L8.47352 6.49468C8.29828 6.622 8.22495 6.84768 8.29188 7.0537L9.05118 9.39058C9.20086 9.85123 8.67362 10.2343 8.28176 9.94959L6.29389 8.50532C6.11865 8.378 5.88135 8.378 5.70611 8.50532L3.71824 9.94959C3.32638 10.2343 2.79914 9.85123 2.94882 9.39058L3.70812 7.0537C3.77505 6.84768 3.70172 6.622 3.52648 6.49468L1.53861 5.05041C1.14675 4.76571 1.34814 4.1459 1.8325 4.1459H4.28964C4.50626 4.1459 4.69824 4.00642 4.76517 3.80041L5.52447 1.46353Z" fill="#FFEC19"></path>
<path d="M17.5245 1.46353C17.6741 1.00287 18.3259 1.00287 18.4755 1.46353L19.2348 3.80041C19.3018 4.00642 19.4937 4.1459 19.7104 4.1459H22.1675C22.6519 4.1459 22.8532 4.76571 22.4614 5.05041L20.4735 6.49468C20.2983 6.622 20.2249 6.84768 20.2919 7.0537L21.0512 9.39058C21.2009 9.85123 20.6736 10.2343 20.2818 9.94959L18.2939 8.50532C18.1186 8.378 17.8814 8.378 17.7061 8.50532L15.7182 9.94959C15.3264 10.2343 14.7991 9.85123 14.9488 9.39058L15.7081 7.0537C15.7751 6.84768 15.7017 6.622 15.5265 6.49468L13.5386 5.05041C13.1468 4.76571 13.3481 4.1459 13.8325 4.1459H16.2896C16.5063 4.1459 16.6982 4.00642 16.7652 3.80041L17.5245 1.46353Z" fill="#FFEC19"></path>
<path d="M29.5245 1.46353C29.6741 1.00287 30.3259 1.00287 30.4755 1.46353L31.2348 3.80041C31.3018 4.00642 31.4937 4.1459 31.7104 4.1459H34.1675C34.6519 4.1459 34.8532 4.76571 34.4614 5.05041L32.4735 6.49468C32.2983 6.622 32.2249 6.84768 32.2919 7.0537L33.0512 9.39058C33.2009 9.85123 32.6736 10.2343 32.2818 9.94959L30.2939 8.50532C30.1186 8.378 29.8814 8.378 29.7061 8.50532L27.7182 9.94959C27.3264 10.2343 26.7991 9.85123 26.9488 9.39058L27.7081 7.0537C27.7751 6.84768 27.7017 6.622 27.5265 6.49468L25.5386 5.05041C25.1468 4.76571 25.3481 4.1459 25.8325 4.1459H28.2896C28.5063 4.1459 28.6982 4.00642 28.7652 3.80041L29.5245 1.46353Z" fill="#FFEC19"></path>
<path d="M41.5245 1.46353C41.6741 1.00287 42.3259 1.00287 42.4755 1.46353L43.2348 3.80041C43.3018 4.00642 43.4937 4.1459 43.7104 4.1459H46.1675C46.6519 4.1459 46.8532 4.76571 46.4614 5.05041L44.4735 6.49468C44.2983 6.622 44.2249 6.84768 44.2919 7.0537L45.0512 9.39058C45.2009 9.85123 44.6736 10.2343 44.2818 9.94959L42.2939 8.50532C42.1186 8.378 41.8814 8.378 41.7061 8.50532L39.7182 9.94959C39.3264 10.2343 38.7991 9.85123 38.9488 9.39058L39.7081 7.0537C39.7751 6.84768 39.7017 6.622 39.5265 6.49468L37.5386 5.05041C37.1468 4.76571 37.3481 4.1459 37.8325 4.1459H40.2896C40.5063 4.1459 40.6982 4.00642 40.7652 3.80041L41.5245 1.46353Z" fill="#FFEC19"></path>
<path d="M53.5245 1.46353C53.6741 1.00287 54.3259 1.00287 54.4755 1.46353L55.2348 3.80041C55.3018 4.00642 55.4937 4.1459 55.7104 4.1459H58.1675C58.6519 4.1459 58.8532 4.76571 58.4614 5.05041L56.4735 6.49468C56.2983 6.622 56.2249 6.84768 56.2919 7.0537L57.0512 9.39058C57.2009 9.85123 56.6736 10.2343 56.2818 9.94959L54.2939 8.50532C54.1186 8.378 53.8814 8.378 53.7061 8.50532L51.7182 9.94959C51.3264 10.2343 50.7991 9.85123 50.9488 9.39058L51.7081 7.0537C51.7751 6.84768 51.7017 6.622 51.5265 6.49468L49.5386 5.05041C49.1468 4.76571 49.3481 4.1459 49.8325 4.1459H52.2896C52.5063 4.1459 52.6982 4.00642 52.7652 3.80041L53.5245 1.46353Z" fill="#FFEC19"></path>
</svg>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"featured-row-grp","style":{"border":{"width":"1px","color":"var(--wp--preset--color--primary)","radius":{"topLeft":"8px","topRight":"8px","bottomLeft":"8px","bottomRight":"8px"}},"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"backgroundColor":"secondary","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group featured-row-grp has-border-color has-secondary-background-color has-background" style="border-color:var(--wp--preset--color--primary);border-width:1px;border-top-left-radius:8px;border-top-right-radius:8px;border-bottom-left-radius:8px;border-bottom-right-radius:8px;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"featured-left-section-icon","style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"border":{"radius":{"topLeft":"8px","topRight":"8px","bottomLeft":"8px","bottomRight":"8px"},"width":"0px","style":"none"}},"textColor":"base","layout":{"type":"constrained","contentSize":"60px"}} -->
<div class="wp-block-group featured-left-section-icon has-base-color has-text-color has-link-color" style="border-style:none;border-width:0px;border-top-left-radius:8px;border-top-right-radius:8px;border-bottom-left-radius:8px;border-bottom-right-radius:8px"><!-- wp:html -->
<svg width="29" height="29" viewBox="0 0 29 29" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M7.44914 18.3289L12.0121 15.7687L12.0891 15.5467L12.0121 15.4244H11.7901L11.0288 15.379L8.42336 15.3065L6.16227 15.2114L3.97367 15.0936L3.42086 14.9758L2.9043 14.2961L2.95867 13.9562L3.42086 13.6436L4.08695 13.7025C4.94336 13.7614 6.1668 13.8429 7.75727 13.9562L9.35226 14.0514L11.7176 14.2961H12.0937L12.148 14.142L12.0212 14.0469L11.9215 13.9517L9.64227 12.4065L7.17727 10.7753L5.88586 9.83732L5.18805 9.36154L4.83461 8.91748L4.68055 7.94326L5.31492 7.24545L6.1668 7.30436L6.3843 7.36326L7.24523 8.02936L9.08945 9.4567L11.4955 11.2284L11.849 11.5229L11.9895 11.4233L12.0076 11.3508L11.849 11.0879L10.5395 8.72264L9.14383 6.31654L8.52305 5.31967L8.35992 4.72154C8.30102 4.47686 8.26023 4.26842 8.26023 4.0192L8.9807 3.04045L9.37945 2.91357L10.3401 3.04045L10.7434 3.39389L11.3415 4.76232L12.3112 6.91467L13.8155 9.84186L14.2551 10.7119L14.4907 11.5184L14.5768 11.7631H14.7309V11.6226L14.8532 9.97326L15.0798 7.94779L15.3018 5.34232L15.3788 4.60826L15.7413 3.7292L16.4618 3.25342L17.0237 3.52076L17.4859 4.18686L17.4224 4.61732L17.146 6.40717L16.6068 9.21201L16.2534 11.0925H16.4573L16.6929 10.8569L17.6445 9.59717L19.2395 7.59889L19.9418 6.80592L20.762 5.93139L21.2876 5.51451H22.2845L23.0185 6.60654L22.6877 7.73482L21.6591 9.03529L20.8073 10.1409L19.5838 11.7858L18.8226 13.0998L18.8951 13.204L19.0763 13.1859L21.8359 12.5969L23.3266 12.3295L25.1074 12.0259L25.914 12.402L26.0001 12.7826L25.6829 13.562L23.7798 14.0333L21.5504 14.4773L18.229 15.2612L18.1882 15.2929L18.2335 15.3519L19.7288 15.4923L20.3677 15.5286H21.9355L24.8537 15.7461L25.6149 16.249L26.0726 16.8653L25.9955 17.3365L24.822 17.9347C24.1196 17.767 22.357 17.3501 19.5385 16.6795L18.2698 16.3623H18.093V16.4665L19.1488 17.4997L21.0837 19.2487L23.5079 21.5053L23.6302 22.0626L23.3176 22.5022L22.9868 22.4569L20.8571 20.8528L20.037 20.1323L18.1746 18.5645H18.0523V18.7276L18.4827 19.3575L20.7484 22.765L20.8662 23.8072L20.703 24.147L20.114 24.3509L19.4705 24.2331L18.1429 22.3708L16.7745 20.2728L15.6688 18.3923L15.5329 18.4694L14.8804 25.4837L14.5768 25.8417L13.8745 26.109L13.2854 25.665L12.9727 24.9445L13.2854 23.5172L13.6615 21.6548L13.9651 20.1731L14.2415 18.3334L14.4046 17.7217L14.3955 17.6809L14.2596 17.699L12.873 19.6022L10.766 22.4523L9.09852 24.2376L8.69977 24.3962L8.00648 24.0383L8.06992 23.3994L8.45508 22.8284L10.7615 19.8922L12.1526 18.0706L13.0498 17.0194L13.0452 16.8653H12.9909L6.86008 20.8437L5.76805 20.9842L5.2968 20.5447L5.3557 19.8242L5.57773 19.5886L7.42195 18.3198L7.41742 18.3244V18.3289H7.44914Z" fill="white"/>
</svg>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"600"}},"fontFamily":"space-grotesk"} -->
<p class="has-space-grotesk-font-family" style="font-style:normal;font-weight:600"><?php echo esc_html__('Claude ai','prompt-marketplace'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small","fontFamily":"inter"} -->
<p class="has-inter-font-family has-small-font-size"><?php echo esc_html__('Business Strategy Assistant','prompt-marketplace'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"featured-arrow","style":{"spacing":{"margin":{"left":"var:preset|spacing|50"}},"elements":{"link":{"color":{"text":"var:preset|color|secondary"}}}},"textColor":"secondary"} -->
<p class="featured-arrow has-secondary-color has-text-color has-link-color" style="margin-left:var(--wp--preset--spacing--50)"><a href="#"><i class="fa-solid fa-arrow-right"></i></a></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"featured-review","style":{"spacing":{"margin":{"top":"10px"}}},"layout":{"type":"constrained","contentSize":"95px"}} -->
<div class="wp-block-group featured-review" style="margin-top:10px"><!-- wp:html -->
<svg viewBox="0 0 60 12" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M5.52447 1.46353C5.67415 1.00287 6.32585 1.00287 6.47553 1.46353L7.23483 3.80041C7.30176 4.00642 7.49374 4.1459 7.71036 4.1459H10.1675C10.6519 4.1459 10.8532 4.76571 10.4614 5.05041L8.47352 6.49468C8.29828 6.622 8.22495 6.84768 8.29188 7.0537L9.05118 9.39058C9.20086 9.85123 8.67362 10.2343 8.28176 9.94959L6.29389 8.50532C6.11865 8.378 5.88135 8.378 5.70611 8.50532L3.71824 9.94959C3.32638 10.2343 2.79914 9.85123 2.94882 9.39058L3.70812 7.0537C3.77505 6.84768 3.70172 6.622 3.52648 6.49468L1.53861 5.05041C1.14675 4.76571 1.34814 4.1459 1.8325 4.1459H4.28964C4.50626 4.1459 4.69824 4.00642 4.76517 3.80041L5.52447 1.46353Z" fill="#FFEC19"></path>
<path d="M17.5245 1.46353C17.6741 1.00287 18.3259 1.00287 18.4755 1.46353L19.2348 3.80041C19.3018 4.00642 19.4937 4.1459 19.7104 4.1459H22.1675C22.6519 4.1459 22.8532 4.76571 22.4614 5.05041L20.4735 6.49468C20.2983 6.622 20.2249 6.84768 20.2919 7.0537L21.0512 9.39058C21.2009 9.85123 20.6736 10.2343 20.2818 9.94959L18.2939 8.50532C18.1186 8.378 17.8814 8.378 17.7061 8.50532L15.7182 9.94959C15.3264 10.2343 14.7991 9.85123 14.9488 9.39058L15.7081 7.0537C15.7751 6.84768 15.7017 6.622 15.5265 6.49468L13.5386 5.05041C13.1468 4.76571 13.3481 4.1459 13.8325 4.1459H16.2896C16.5063 4.1459 16.6982 4.00642 16.7652 3.80041L17.5245 1.46353Z" fill="#FFEC19"></path>
<path d="M29.5245 1.46353C29.6741 1.00287 30.3259 1.00287 30.4755 1.46353L31.2348 3.80041C31.3018 4.00642 31.4937 4.1459 31.7104 4.1459H34.1675C34.6519 4.1459 34.8532 4.76571 34.4614 5.05041L32.4735 6.49468C32.2983 6.622 32.2249 6.84768 32.2919 7.0537L33.0512 9.39058C33.2009 9.85123 32.6736 10.2343 32.2818 9.94959L30.2939 8.50532C30.1186 8.378 29.8814 8.378 29.7061 8.50532L27.7182 9.94959C27.3264 10.2343 26.7991 9.85123 26.9488 9.39058L27.7081 7.0537C27.7751 6.84768 27.7017 6.622 27.5265 6.49468L25.5386 5.05041C25.1468 4.76571 25.3481 4.1459 25.8325 4.1459H28.2896C28.5063 4.1459 28.6982 4.00642 28.7652 3.80041L29.5245 1.46353Z" fill="#FFEC19"></path>
<path d="M41.5245 1.46353C41.6741 1.00287 42.3259 1.00287 42.4755 1.46353L43.2348 3.80041C43.3018 4.00642 43.4937 4.1459 43.7104 4.1459H46.1675C46.6519 4.1459 46.8532 4.76571 46.4614 5.05041L44.4735 6.49468C44.2983 6.622 44.2249 6.84768 44.2919 7.0537L45.0512 9.39058C45.2009 9.85123 44.6736 10.2343 44.2818 9.94959L42.2939 8.50532C42.1186 8.378 41.8814 8.378 41.7061 8.50532L39.7182 9.94959C39.3264 10.2343 38.7991 9.85123 38.9488 9.39058L39.7081 7.0537C39.7751 6.84768 39.7017 6.622 39.5265 6.49468L37.5386 5.05041C37.1468 4.76571 37.3481 4.1459 37.8325 4.1459H40.2896C40.5063 4.1459 40.6982 4.00642 40.7652 3.80041L41.5245 1.46353Z" fill="#FFEC19"></path>
<path d="M53.5245 1.46353C53.6741 1.00287 54.3259 1.00287 54.4755 1.46353L55.2348 3.80041C55.3018 4.00642 55.4937 4.1459 55.7104 4.1459H58.1675C58.6519 4.1459 58.8532 4.76571 58.4614 5.05041L56.4735 6.49468C56.2983 6.622 56.2249 6.84768 56.2919 7.0537L57.0512 9.39058C57.2009 9.85123 56.6736 10.2343 56.2818 9.94959L54.2939 8.50532C54.1186 8.378 53.8814 8.378 53.7061 8.50532L51.7182 9.94959C51.3264 10.2343 50.7991 9.85123 50.9488 9.39058L51.7081 7.0537C51.7751 6.84768 51.7017 6.622 51.5265 6.49468L49.5386 5.05041C49.1468 4.76571 49.3481 4.1459 49.8325 4.1459H52.2896C52.5063 4.1459 52.6982 4.00642 52.7652 3.80041L53.5245 1.46353Z" fill="#FFEC19"></path>
</svg>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"featured-row-grp","style":{"border":{"width":"1px","color":"var(--wp--preset--color--primary)","radius":{"topLeft":"8px","topRight":"8px","bottomLeft":"8px","bottomRight":"8px"}},"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"backgroundColor":"secondary","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group featured-row-grp has-border-color has-secondary-background-color has-background" style="border-color:var(--wp--preset--color--primary);border-width:1px;border-top-left-radius:8px;border-top-right-radius:8px;border-bottom-left-radius:8px;border-bottom-right-radius:8px;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"featured-left-section-icon","style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"border":{"radius":{"topLeft":"8px","topRight":"8px","bottomLeft":"8px","bottomRight":"8px"},"width":"0px","style":"none"}},"textColor":"base","layout":{"type":"constrained","contentSize":"60px"}} -->
<div class="wp-block-group featured-left-section-icon has-base-color has-text-color has-link-color" style="border-style:none;border-width:0px;border-top-left-radius:8px;border-top-right-radius:8px;border-bottom-left-radius:8px;border-bottom-right-radius:8px"><!-- wp:html -->
<svg width="29" height="29" viewBox="0 0 29 29" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M14.5 0C14.5 0 16.2475 6.73406 19.2455 9.66667C22.0747 12.4342 29 14.5 29 14.5C29 14.5 22.0747 16.5658 19.2455 19.3333C16.2475 22.2659 14.5 29 14.5 29C14.5 29 12.6206 22.2659 9.62273 19.3333C6.79353 16.5658 0 14.5 0 14.5C0 14.5 6.79353 12.4342 9.62273 9.66667C12.6206 6.73406 14.5 0 14.5 0Z" fill="white"/>
</svg>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"600"}},"fontFamily":"space-grotesk"} -->
<p class="has-space-grotesk-font-family" style="font-style:normal;font-weight:600"><?php echo esc_html__('Gemini','prompt-marketplace'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small","fontFamily":"inter"} -->
<p class="has-inter-font-family has-small-font-size"><?php echo esc_html__('Research & Insights Generator','prompt-marketplace'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"featured-arrow","style":{"spacing":{"margin":{"left":"var:preset|spacing|50"}},"elements":{"link":{"color":{"text":"var:preset|color|secondary"}}}},"textColor":"secondary"} -->
<p class="featured-arrow has-secondary-color has-text-color has-link-color" style="margin-left:var(--wp--preset--spacing--50)"><a href="#"><i class="fa-solid fa-arrow-right"></i></a></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"featured-review","style":{"spacing":{"margin":{"top":"10px"}}},"layout":{"type":"constrained","contentSize":"95px"}} -->
<div class="wp-block-group featured-review" style="margin-top:10px"><!-- wp:html -->
<svg viewBox="0 0 60 12" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M5.52447 1.46353C5.67415 1.00287 6.32585 1.00287 6.47553 1.46353L7.23483 3.80041C7.30176 4.00642 7.49374 4.1459 7.71036 4.1459H10.1675C10.6519 4.1459 10.8532 4.76571 10.4614 5.05041L8.47352 6.49468C8.29828 6.622 8.22495 6.84768 8.29188 7.0537L9.05118 9.39058C9.20086 9.85123 8.67362 10.2343 8.28176 9.94959L6.29389 8.50532C6.11865 8.378 5.88135 8.378 5.70611 8.50532L3.71824 9.94959C3.32638 10.2343 2.79914 9.85123 2.94882 9.39058L3.70812 7.0537C3.77505 6.84768 3.70172 6.622 3.52648 6.49468L1.53861 5.05041C1.14675 4.76571 1.34814 4.1459 1.8325 4.1459H4.28964C4.50626 4.1459 4.69824 4.00642 4.76517 3.80041L5.52447 1.46353Z" fill="#FFEC19"></path>
<path d="M17.5245 1.46353C17.6741 1.00287 18.3259 1.00287 18.4755 1.46353L19.2348 3.80041C19.3018 4.00642 19.4937 4.1459 19.7104 4.1459H22.1675C22.6519 4.1459 22.8532 4.76571 22.4614 5.05041L20.4735 6.49468C20.2983 6.622 20.2249 6.84768 20.2919 7.0537L21.0512 9.39058C21.2009 9.85123 20.6736 10.2343 20.2818 9.94959L18.2939 8.50532C18.1186 8.378 17.8814 8.378 17.7061 8.50532L15.7182 9.94959C15.3264 10.2343 14.7991 9.85123 14.9488 9.39058L15.7081 7.0537C15.7751 6.84768 15.7017 6.622 15.5265 6.49468L13.5386 5.05041C13.1468 4.76571 13.3481 4.1459 13.8325 4.1459H16.2896C16.5063 4.1459 16.6982 4.00642 16.7652 3.80041L17.5245 1.46353Z" fill="#FFEC19"></path>
<path d="M29.5245 1.46353C29.6741 1.00287 30.3259 1.00287 30.4755 1.46353L31.2348 3.80041C31.3018 4.00642 31.4937 4.1459 31.7104 4.1459H34.1675C34.6519 4.1459 34.8532 4.76571 34.4614 5.05041L32.4735 6.49468C32.2983 6.622 32.2249 6.84768 32.2919 7.0537L33.0512 9.39058C33.2009 9.85123 32.6736 10.2343 32.2818 9.94959L30.2939 8.50532C30.1186 8.378 29.8814 8.378 29.7061 8.50532L27.7182 9.94959C27.3264 10.2343 26.7991 9.85123 26.9488 9.39058L27.7081 7.0537C27.7751 6.84768 27.7017 6.622 27.5265 6.49468L25.5386 5.05041C25.1468 4.76571 25.3481 4.1459 25.8325 4.1459H28.2896C28.5063 4.1459 28.6982 4.00642 28.7652 3.80041L29.5245 1.46353Z" fill="#FFEC19"></path>
<path d="M41.5245 1.46353C41.6741 1.00287 42.3259 1.00287 42.4755 1.46353L43.2348 3.80041C43.3018 4.00642 43.4937 4.1459 43.7104 4.1459H46.1675C46.6519 4.1459 46.8532 4.76571 46.4614 5.05041L44.4735 6.49468C44.2983 6.622 44.2249 6.84768 44.2919 7.0537L45.0512 9.39058C45.2009 9.85123 44.6736 10.2343 44.2818 9.94959L42.2939 8.50532C42.1186 8.378 41.8814 8.378 41.7061 8.50532L39.7182 9.94959C39.3264 10.2343 38.7991 9.85123 38.9488 9.39058L39.7081 7.0537C39.7751 6.84768 39.7017 6.622 39.5265 6.49468L37.5386 5.05041C37.1468 4.76571 37.3481 4.1459 37.8325 4.1459H40.2896C40.5063 4.1459 40.6982 4.00642 40.7652 3.80041L41.5245 1.46353Z" fill="#FFEC19"></path>
<path d="M53.5245 1.46353C53.6741 1.00287 54.3259 1.00287 54.4755 1.46353L55.2348 3.80041C55.3018 4.00642 55.4937 4.1459 55.7104 4.1459H58.1675C58.6519 4.1459 58.8532 4.76571 58.4614 5.05041L56.4735 6.49468C56.2983 6.622 56.2249 6.84768 56.2919 7.0537L57.0512 9.39058C57.2009 9.85123 56.6736 10.2343 56.2818 9.94959L54.2939 8.50532C54.1186 8.378 53.8814 8.378 53.7061 8.50532L51.7182 9.94959C51.3264 10.2343 50.7991 9.85123 50.9488 9.39058L51.7081 7.0537C51.7751 6.84768 51.7017 6.622 51.5265 6.49468L49.5386 5.05041C49.1468 4.76571 49.3481 4.1459 49.8325 4.1459H52.2896C52.5063 4.1459 52.6982 4.00642 52.7652 3.80041L53.5245 1.46353Z" fill="#FFEC19"></path>
</svg>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"featured-row-grp","style":{"border":{"width":"1px","color":"var(--wp--preset--color--primary)","radius":{"topLeft":"8px","topRight":"8px","bottomLeft":"8px","bottomRight":"8px"}},"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"backgroundColor":"secondary","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group featured-row-grp has-border-color has-secondary-background-color has-background" style="border-color:var(--wp--preset--color--primary);border-width:1px;border-top-left-radius:8px;border-top-right-radius:8px;border-bottom-left-radius:8px;border-bottom-right-radius:8px;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"featured-left-section-icon","style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"border":{"radius":{"topLeft":"8px","topRight":"8px","bottomLeft":"8px","bottomRight":"8px"},"width":"0px","style":"none"}},"textColor":"base","layout":{"type":"constrained","contentSize":"60px"}} -->
<div class="wp-block-group featured-left-section-icon has-base-color has-text-color has-link-color" style="border-style:none;border-width:0px;border-top-left-radius:8px;border-top-right-radius:8px;border-bottom-left-radius:8px;border-bottom-right-radius:8px"><!-- wp:html -->
<i class="fa-solid fa-robot"></i>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"600"}},"fontFamily":"space-grotesk"} -->
<p class="has-space-grotesk-font-family" style="font-style:normal;font-weight:600"><?php echo esc_html__('Deepseek','prompt-marketplace'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small","fontFamily":"inter"} -->
<p class="has-inter-font-family has-small-font-size"><?php echo esc_html__('Deep Research Framework','prompt-marketplace'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"featured-arrow","style":{"spacing":{"margin":{"left":"var:preset|spacing|50"}},"elements":{"link":{"color":{"text":"var:preset|color|secondary"}}}},"textColor":"secondary"} -->
<p class="featured-arrow has-secondary-color has-text-color has-link-color" style="margin-left:var(--wp--preset--spacing--50)"><a href="#"><i class="fa-solid fa-arrow-right"></i></a></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"featured-review","style":{"spacing":{"margin":{"top":"10px"}}},"layout":{"type":"constrained","contentSize":"95px"}} -->
<div class="wp-block-group featured-review" style="margin-top:10px"><!-- wp:html -->
<svg viewBox="0 0 60 12" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M5.52447 1.46353C5.67415 1.00287 6.32585 1.00287 6.47553 1.46353L7.23483 3.80041C7.30176 4.00642 7.49374 4.1459 7.71036 4.1459H10.1675C10.6519 4.1459 10.8532 4.76571 10.4614 5.05041L8.47352 6.49468C8.29828 6.622 8.22495 6.84768 8.29188 7.0537L9.05118 9.39058C9.20086 9.85123 8.67362 10.2343 8.28176 9.94959L6.29389 8.50532C6.11865 8.378 5.88135 8.378 5.70611 8.50532L3.71824 9.94959C3.32638 10.2343 2.79914 9.85123 2.94882 9.39058L3.70812 7.0537C3.77505 6.84768 3.70172 6.622 3.52648 6.49468L1.53861 5.05041C1.14675 4.76571 1.34814 4.1459 1.8325 4.1459H4.28964C4.50626 4.1459 4.69824 4.00642 4.76517 3.80041L5.52447 1.46353Z" fill="#FFEC19"></path>
<path d="M17.5245 1.46353C17.6741 1.00287 18.3259 1.00287 18.4755 1.46353L19.2348 3.80041C19.3018 4.00642 19.4937 4.1459 19.7104 4.1459H22.1675C22.6519 4.1459 22.8532 4.76571 22.4614 5.05041L20.4735 6.49468C20.2983 6.622 20.2249 6.84768 20.2919 7.0537L21.0512 9.39058C21.2009 9.85123 20.6736 10.2343 20.2818 9.94959L18.2939 8.50532C18.1186 8.378 17.8814 8.378 17.7061 8.50532L15.7182 9.94959C15.3264 10.2343 14.7991 9.85123 14.9488 9.39058L15.7081 7.0537C15.7751 6.84768 15.7017 6.622 15.5265 6.49468L13.5386 5.05041C13.1468 4.76571 13.3481 4.1459 13.8325 4.1459H16.2896C16.5063 4.1459 16.6982 4.00642 16.7652 3.80041L17.5245 1.46353Z" fill="#FFEC19"></path>
<path d="M29.5245 1.46353C29.6741 1.00287 30.3259 1.00287 30.4755 1.46353L31.2348 3.80041C31.3018 4.00642 31.4937 4.1459 31.7104 4.1459H34.1675C34.6519 4.1459 34.8532 4.76571 34.4614 5.05041L32.4735 6.49468C32.2983 6.622 32.2249 6.84768 32.2919 7.0537L33.0512 9.39058C33.2009 9.85123 32.6736 10.2343 32.2818 9.94959L30.2939 8.50532C30.1186 8.378 29.8814 8.378 29.7061 8.50532L27.7182 9.94959C27.3264 10.2343 26.7991 9.85123 26.9488 9.39058L27.7081 7.0537C27.7751 6.84768 27.7017 6.622 27.5265 6.49468L25.5386 5.05041C25.1468 4.76571 25.3481 4.1459 25.8325 4.1459H28.2896C28.5063 4.1459 28.6982 4.00642 28.7652 3.80041L29.5245 1.46353Z" fill="#FFEC19"></path>
<path d="M41.5245 1.46353C41.6741 1.00287 42.3259 1.00287 42.4755 1.46353L43.2348 3.80041C43.3018 4.00642 43.4937 4.1459 43.7104 4.1459H46.1675C46.6519 4.1459 46.8532 4.76571 46.4614 5.05041L44.4735 6.49468C44.2983 6.622 44.2249 6.84768 44.2919 7.0537L45.0512 9.39058C45.2009 9.85123 44.6736 10.2343 44.2818 9.94959L42.2939 8.50532C42.1186 8.378 41.8814 8.378 41.7061 8.50532L39.7182 9.94959C39.3264 10.2343 38.7991 9.85123 38.9488 9.39058L39.7081 7.0537C39.7751 6.84768 39.7017 6.622 39.5265 6.49468L37.5386 5.05041C37.1468 4.76571 37.3481 4.1459 37.8325 4.1459H40.2896C40.5063 4.1459 40.6982 4.00642 40.7652 3.80041L41.5245 1.46353Z" fill="#FFEC19"></path>
<path d="M53.5245 1.46353C53.6741 1.00287 54.3259 1.00287 54.4755 1.46353L55.2348 3.80041C55.3018 4.00642 55.4937 4.1459 55.7104 4.1459H58.1675C58.6519 4.1459 58.8532 4.76571 58.4614 5.05041L56.4735 6.49468C56.2983 6.622 56.2249 6.84768 56.2919 7.0537L57.0512 9.39058C57.2009 9.85123 56.6736 10.2343 56.2818 9.94959L54.2939 8.50532C54.1186 8.378 53.8814 8.378 53.7061 8.50532L51.7182 9.94959C51.3264 10.2343 50.7991 9.85123 50.9488 9.39058L51.7081 7.0537C51.7751 6.84768 51.7017 6.622 51.5265 6.49468L49.5386 5.05041C49.1468 4.76571 49.3481 4.1459 49.8325 4.1459H52.2896C52.5063 4.1459 52.6982 4.00642 52.7652 3.80041L53.5245 1.46353Z" fill="#FFEC19"></path>
</svg>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"featured-row-grp","style":{"border":{"width":"1px","color":"var(--wp--preset--color--primary)","radius":{"topLeft":"8px","topRight":"8px","bottomLeft":"8px","bottomRight":"8px"}},"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"backgroundColor":"secondary","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group featured-row-grp has-border-color has-secondary-background-color has-background" style="border-color:var(--wp--preset--color--primary);border-width:1px;border-top-left-radius:8px;border-top-right-radius:8px;border-bottom-left-radius:8px;border-bottom-right-radius:8px;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"featured-left-section-icon","style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"border":{"radius":{"topLeft":"8px","topRight":"8px","bottomLeft":"8px","bottomRight":"8px"},"width":"0px","style":"none"}},"textColor":"base","layout":{"type":"constrained","contentSize":"60px"}} -->
<div class="wp-block-group featured-left-section-icon has-base-color has-text-color has-link-color" style="border-style:none;border-width:0px;border-top-left-radius:8px;border-top-right-radius:8px;border-bottom-left-radius:8px;border-bottom-right-radius:8px"><!-- wp:html -->
<i class="fa-brands fa-android"></i>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"600"}},"fontFamily":"space-grotesk"} -->
<p class="has-space-grotesk-font-family" style="font-style:normal;font-weight:600"><?php echo esc_html__('ChatGPT','prompt-marketplace'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small","fontFamily":"inter"} -->
<p class="has-inter-font-family has-small-font-size"><?php echo esc_html__('SEO Blog Writer Pro','prompt-marketplace'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"featured-arrow","style":{"spacing":{"margin":{"left":"var:preset|spacing|50"}},"elements":{"link":{"color":{"text":"var:preset|color|secondary"}}}},"textColor":"secondary"} -->
<p class="featured-arrow has-secondary-color has-text-color has-link-color" style="margin-left:var(--wp--preset--spacing--50)"><a href="#"><i class="fa-solid fa-arrow-right"></i></a></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"featured-review","style":{"spacing":{"margin":{"top":"10px"}}},"layout":{"type":"constrained","contentSize":"95px"}} -->
<div class="wp-block-group featured-review" style="margin-top:10px"><!-- wp:html -->
<svg viewBox="0 0 60 12" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M5.52447 1.46353C5.67415 1.00287 6.32585 1.00287 6.47553 1.46353L7.23483 3.80041C7.30176 4.00642 7.49374 4.1459 7.71036 4.1459H10.1675C10.6519 4.1459 10.8532 4.76571 10.4614 5.05041L8.47352 6.49468C8.29828 6.622 8.22495 6.84768 8.29188 7.0537L9.05118 9.39058C9.20086 9.85123 8.67362 10.2343 8.28176 9.94959L6.29389 8.50532C6.11865 8.378 5.88135 8.378 5.70611 8.50532L3.71824 9.94959C3.32638 10.2343 2.79914 9.85123 2.94882 9.39058L3.70812 7.0537C3.77505 6.84768 3.70172 6.622 3.52648 6.49468L1.53861 5.05041C1.14675 4.76571 1.34814 4.1459 1.8325 4.1459H4.28964C4.50626 4.1459 4.69824 4.00642 4.76517 3.80041L5.52447 1.46353Z" fill="#FFEC19"></path>
<path d="M17.5245 1.46353C17.6741 1.00287 18.3259 1.00287 18.4755 1.46353L19.2348 3.80041C19.3018 4.00642 19.4937 4.1459 19.7104 4.1459H22.1675C22.6519 4.1459 22.8532 4.76571 22.4614 5.05041L20.4735 6.49468C20.2983 6.622 20.2249 6.84768 20.2919 7.0537L21.0512 9.39058C21.2009 9.85123 20.6736 10.2343 20.2818 9.94959L18.2939 8.50532C18.1186 8.378 17.8814 8.378 17.7061 8.50532L15.7182 9.94959C15.3264 10.2343 14.7991 9.85123 14.9488 9.39058L15.7081 7.0537C15.7751 6.84768 15.7017 6.622 15.5265 6.49468L13.5386 5.05041C13.1468 4.76571 13.3481 4.1459 13.8325 4.1459H16.2896C16.5063 4.1459 16.6982 4.00642 16.7652 3.80041L17.5245 1.46353Z" fill="#FFEC19"></path>
<path d="M29.5245 1.46353C29.6741 1.00287 30.3259 1.00287 30.4755 1.46353L31.2348 3.80041C31.3018 4.00642 31.4937 4.1459 31.7104 4.1459H34.1675C34.6519 4.1459 34.8532 4.76571 34.4614 5.05041L32.4735 6.49468C32.2983 6.622 32.2249 6.84768 32.2919 7.0537L33.0512 9.39058C33.2009 9.85123 32.6736 10.2343 32.2818 9.94959L30.2939 8.50532C30.1186 8.378 29.8814 8.378 29.7061 8.50532L27.7182 9.94959C27.3264 10.2343 26.7991 9.85123 26.9488 9.39058L27.7081 7.0537C27.7751 6.84768 27.7017 6.622 27.5265 6.49468L25.5386 5.05041C25.1468 4.76571 25.3481 4.1459 25.8325 4.1459H28.2896C28.5063 4.1459 28.6982 4.00642 28.7652 3.80041L29.5245 1.46353Z" fill="#FFEC19"></path>
<path d="M41.5245 1.46353C41.6741 1.00287 42.3259 1.00287 42.4755 1.46353L43.2348 3.80041C43.3018 4.00642 43.4937 4.1459 43.7104 4.1459H46.1675C46.6519 4.1459 46.8532 4.76571 46.4614 5.05041L44.4735 6.49468C44.2983 6.622 44.2249 6.84768 44.2919 7.0537L45.0512 9.39058C45.2009 9.85123 44.6736 10.2343 44.2818 9.94959L42.2939 8.50532C42.1186 8.378 41.8814 8.378 41.7061 8.50532L39.7182 9.94959C39.3264 10.2343 38.7991 9.85123 38.9488 9.39058L39.7081 7.0537C39.7751 6.84768 39.7017 6.622 39.5265 6.49468L37.5386 5.05041C37.1468 4.76571 37.3481 4.1459 37.8325 4.1459H40.2896C40.5063 4.1459 40.6982 4.00642 40.7652 3.80041L41.5245 1.46353Z" fill="#FFEC19"></path>
<path d="M53.5245 1.46353C53.6741 1.00287 54.3259 1.00287 54.4755 1.46353L55.2348 3.80041C55.3018 4.00642 55.4937 4.1459 55.7104 4.1459H58.1675C58.6519 4.1459 58.8532 4.76571 58.4614 5.05041L56.4735 6.49468C56.2983 6.622 56.2249 6.84768 56.2919 7.0537L57.0512 9.39058C57.2009 9.85123 56.6736 10.2343 56.2818 9.94959L54.2939 8.50532C54.1186 8.378 53.8814 8.378 53.7061 8.50532L51.7182 9.94959C51.3264 10.2343 50.7991 9.85123 50.9488 9.39058L51.7081 7.0537C51.7751 6.84768 51.7017 6.622 51.5265 6.49468L49.5386 5.05041C49.1468 4.76571 49.3481 4.1459 49.8325 4.1459H52.2896C52.5063 4.1459 52.6982 4.00642 52.7652 3.80041L53.5245 1.46353Z" fill="#FFEC19"></path>
</svg>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"feature-right-img","layout":{"type":"constrained"}} -->
<div class="wp-block-group feature-right-img"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","style":{"spacing":{"margin":{"right":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<figure class="wp-block-image size-full" style="margin-right:var(--wp--preset--spacing--40);margin-left:var(--wp--preset--spacing--40)"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/featured-right-img.png'); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"feature-right-grp-content","style":{"border":{"width":"1px","color":"var(--wp--preset--color--quaternary)","radius":{"topLeft":"8px","topRight":"8px","bottomLeft":"8px","bottomRight":"8px"}},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group feature-right-grp-content has-border-color" style="border-color:var(--wp--preset--color--quaternary);border-width:1px;border-top-left-radius:8px;border-top-right-radius:8px;border-bottom-left-radius:8px;border-bottom-right-radius:8px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--50)"><!-- wp:heading {"level":1,"style":{"typography":{"fontSize":"20px"}},"fontFamily":"space-grotesk"} -->
<h1 class="wp-block-heading has-space-grotesk-font-family" style="font-size:20px"><?php echo esc_html__('Featured Prompts For UI/UX Design Assistant','prompt-marketplace'); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"300","fontSize":"14px"}},"fontFamily":"inter"} -->
<p class="has-inter-font-family" style="font-size:14px;font-style:normal;font-weight:300"><?php echo esc_html__('Discover the most popular AI prompts across leading platforms, trusted by thousands of creators and professionals.','prompt-marketplace'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:spacer {"height":"30px"} -->
<div style="height:30px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->