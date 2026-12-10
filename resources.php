<?php
/**
 * Template Name: Resources Page
 */

get_header();

get_template_part(
    'template-parts/hero',
    null,
    [
        'title'    => 'Resources',
        'subtitle' => 'Students. Voices. Change',
        'tagline'  => 'Building a stronger, more inclusive Edmonton.',
        'bg_url'   => 'http://emk-essa.local/wp-content/uploads/2026/11/image-27.png',
        'bg_id'    => 218,
    ]
);

$resources_content = <<<'HTML'
<!-- wp:group {"className":"esaa-resources-content","style":{"spacing":{"margin":{"top":"0px","bottom":"0px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group esaa-resources-content" style="margin-top:0px;margin-bottom:0px"><!-- wp:group {"className":"esaa-resources-intro","layout":{"type":"default"}} -->
<div class="wp-block-group esaa-resources-intro"><!-- wp:heading -->
<h2 class="wp-block-heading">Info</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Find information, tools, and support to help you navigate student life and make your voice heard. Explore resources on advocacy, inclusion, health and wellness, academics, and community support. Whether you’re looking for guidance, need someone to turn to, or want to get involved, ESAA is here to help you feel informed, supported, and empowered.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"esaa-resources-browser","layout":{"type":"default"}} -->
<div class="wp-block-group esaa-resources-browser"><!-- wp:heading -->
<h2 class="wp-block-heading">Browse all Resources</h2>
<!-- /wp:heading -->

<!-- wp:details {"metadata":{"name":"ESAA Resource Category"},"className":"esaa-resource-category advocacy"} -->
<details class="wp-block-details esaa-resource-category advocacy"><summary>Advocacy</summary><!-- wp:paragraph {"metadata":{"name":"ESAA Resource Link"},"className":"esaa-resource-link"} -->
<p class="esaa-resource-link"><a href="https://www.ualberta.ca/en/current-students/social-work-team/index.html">Social Work Team</a><br>Support for students navigating personal, social and academic challenges.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"categories":["my-patterns"],"patternName":"core/block/168","name":"ESAA Resource Link"},"className":"esaa-resource-link"} -->
<p class="esaa-resource-link"><a href="https://www.ualberta.ca/en/current-students/accessibility-resources/index.html">Advocacy UofA</a><br>The Academic Success Centre served as an umbrella for two services.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"esaa-resource-category inclusion","allowedBlocks":["core/paragraph"]} -->
<details class="wp-block-details esaa-resource-category inclusion"><summary>Inclusion &amp; Equality</summary><!-- wp:paragraph {"className":"esaa-resource-link"} -->
<p class="esaa-resource-link">Advocacy help 1</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"esaa-resource-category wellness","allowedBlocks":["core/paragraph"]} -->
<details class="wp-block-details esaa-resource-category wellness"><summary>Health &amp; Wellness</summary><!-- wp:paragraph {"className":"esaa-resource-link"} -->
<p class="esaa-resource-link">Advocacy help 1</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"esaa-resource-category community","allowedBlocks":["core/paragraph"]} -->
<details class="wp-block-details esaa-resource-category community"><summary>Community Support</summary><!-- wp:paragraph {"className":"esaa-resource-link"} -->
<p class="esaa-resource-link">Advocacy help 1</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"esaa-resource-category academic","allowedBlocks":["core/paragraph"]} -->
<details class="wp-block-details esaa-resource-category academic"><summary>Academic Support</summary><!-- wp:paragraph {"className":"esaa-resource-link"} -->
<p class="esaa-resource-link">Advocacy help 1</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"esaa-resource-category crisis","allowedBlocks":["core/paragraph"]} -->
<details class="wp-block-details esaa-resource-category crisis"><summary>Crisis Support</summary><!-- wp:paragraph {"className":"esaa-resource-link"} -->
<p class="esaa-resource-link">Advocacy help 1</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"esaa-resources-contact","layout":{"type":"constrained"}} -->
<div class="wp-block-group esaa-resources-contact"><!-- wp:heading -->
<h2 class="wp-block-heading">Contact Info</h2>
<!-- /wp:heading -->

<!-- wp:social-links {"customIconColor":"#000000e3","iconColorValue":"#000000e3","openInNewTab":true,"showLabels":true,"className":"is-style-logos-only","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30"},"margin":{"top":"0","bottom":"0"}},"css":"font-family: \u0022Poppins\u0022, sans-serif;"},"layout":{"type":"flex","orientation":"vertical"}} -->
<ul class="wp-block-social-links has-visible-labels has-icon-color is-style-logos-only has-custom-css" style="margin-top:0;margin-bottom:0"><!-- wp:social-link {"url":"info@esaa-students.ca","service":"mail"} /-->

<!-- wp:social-link {"url":"https://www.instagram.com/esaa.ab/","service":"instagram","label":""} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
HTML;

echo do_blocks( $resources_content );

get_footer();