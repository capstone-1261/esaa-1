<?php
/**
 * Reusable Hero Section for Gallery, Events, and Resources
 *
 * Expected $args:
 * - title (string)
 * - subtitle (string)
 * - tagline (string)
 * - bg_url (string)
 * - bg_id (int)
 */

$args = wp_parse_args(
    $args ?? [],
    [
        'title'    => get_the_title() ?: 'Page',
        'subtitle' => 'Students. Voices. Change',
        'tagline'  => 'Building a stronger, more inclusive Edmonton.',
        'bg_url'   => content_url( '/uploads/2026/11/image-27.png' ),
        'bg_id'    => 218,
    ]
);

$bg_url = get_the_post_thumbnail_url( get_the_ID(), 'full' ) ?: $args['bg_url'];

$hero_blocks = sprintf(
    '<!-- wp:group {"metadata":{"name":"Hero"},"align":"full","className":"esaa-resources-hero esaa-page-hero esaa-mobile-hero","style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}},"spacing":{"padding":{"top":"80px","bottom":"80px","left":"24px","right":"24px"},"blockGap":"0"},"background":{"backgroundImage":{"url":"%1$s","id":%2$d,"source":"file","title":"%3$s"},"backgroundSize":"cover"},"dimensions":{"minHeight":"500px"}},"textColor":"white","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group alignfull esaa-resources-hero esaa-page-hero esaa-mobile-hero has-white-color has-text-color has-link-color" style="min-height:500px;padding-top:80px;padding-right:24px;padding-bottom:80px;padding-left:24px"><!-- wp:heading {"level":1,"className":"esaa-hero-title","style":{"typography":{"textAlign":"center"}}} -->
<h1 class="wp-block-heading has-text-align-center esaa-hero-title">%3$s</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"esaa-resources-hero-p","style":{"typography":{"textAlign":"center","fontSize":"18px"}}} -->
<p class="has-text-align-center esaa-resources-hero-p" style="font-size:18px"><strong>%4$s</strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"esaa-resources-hero-p","style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center esaa-resources-hero-p">%5$s</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->',
    esc_url( $bg_url ),
    (int) $args['bg_id'],
    esc_html( $args['title'] ),
    esc_html( $args['subtitle'] ),
    esc_html( $args['tagline'] )
);

echo do_blocks( $hero_blocks );