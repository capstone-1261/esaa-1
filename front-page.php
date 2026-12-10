<<<<<<< HEAD
<?php get_header(); ?>

<main id="primary" class="site-main">
<?php
$events_url  = esc_url( home_url( '/events/' ) );
$about_url   = esc_url( home_url( '/about-us/' ) );
$gallery_url = esc_url( home_url( '/gallery/' ) );

echo do_shortcode( do_blocks( <<<HTML
<!-- wp:cover {"customOverlayColor":"#1B2742","isUserOverlayColor":true,"sizeSlug":"full","align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim" style="background-color:#1B2742"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"textAlign":"center","level":1} -->
<h1 class="wp-block-heading has-text-align-center">Your <mark>Voices</mark> Matter</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><strong>Students. Voices. Change.</strong><br>Building a stronger, more inclusive Edmonton.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"esaa-center-btn","layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons esaa-center-btn"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="{$events_url}">Get Involved →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:heading {"textAlign":"center","level":2} -->
<h2 class="wp-block-heading has-text-align-center">Our mission and impact</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","className":"esaa-mission-intro"} -->
<p class="has-text-align-center esaa-mission-intro">ESAA is a student-led organization that amplifies student voices, supports meaningful advocacy, and works to create a stronger, more inclusive Edmonton where students feel heard, represented, supported, and empowered to make a difference.</p>
<!-- /wp:paragraph -->

<!-- wp:columns {"className":"esaa-pillars"} -->
<div class="wp-block-columns esaa-pillars"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"id":135,"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="http://emk-essa.local/wp-content/uploads/2026/11/speaker.svg" alt="Advocacy" class="wp-image-135"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Advocacy</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Amplifying student voices to positive change.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"id":86,"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="http://emk-essa.local/wp-content/uploads/2026/11/image-19.png" alt="Community" class="wp-image-86"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Community</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Amplifying student voices to positive change.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"id":87,"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="http://emk-essa.local/wp-content/uploads/2026/11/graduation-cap-1.png" alt="Student Support" class="wp-image-87"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Student Support</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Amplifying student voices to positive change.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:buttons {"className":"esaa-center-btn","layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons esaa-center-btn"><!-- wp:button {"className":"is-style-navy"} -->
<div class="wp-block-button is-style-navy"><a class="wp-block-button__link wp-element-button" href="{$about_url}">Learn More</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"esaa-team","layout":{"type":"constrained"}} -->
<div class="wp-block-group esaa-team"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Meet Our Advocacy Team</h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":37,"query":{"perPage":4,"pages":0,"offset":0,"postType":"team_member","order":"asc","orderBy":"date","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"layout":{"type":"grid","columnCount":4}} -->
<!-- wp:group {"className":"esaa-team-card","layout":{"inherit":false}} -->
<div class="wp-block-group esaa-team-card"><!-- wp:post-featured-image /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:shortcode -->
[esaa_team_meta]
<!-- /wp:shortcode --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:heading {"textAlign":"center","level":2} -->
<h2 class="wp-block-heading has-text-align-center">Featured Showcase</h2>
<!-- /wp:heading -->

<!-- wp:columns {"className":"esaa-showcase"} -->
<div class="wp-block-columns esaa-showcase"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:cover {"customOverlayColor":"#1B2742","dimRatio":40,"isDark":false} -->
<div class="wp-block-cover is-light"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-40 has-background-dim" style="background-color:#1B2742"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Voices in Colour</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>A visual exploration of identity and belonging through mixed media.</p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:cover {"customOverlayColor":"#1B2742","dimRatio":40,"isDark":false} -->
<div class="wp-block-cover is-light"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-40 has-background-dim" style="background-color:#1B2742"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Voices in Colour</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>A visual exploration of identity and belonging through mixed media.</p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:cover {"customOverlayColor":"#1B2742","dimRatio":40,"isDark":false} -->
<div class="wp-block-cover is-light"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-40 has-background-dim" style="background-color:#1B2742"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Voices in Colour</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>A visual exploration of identity and belonging through mixed media.</p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:buttons {"className":"esaa-center-btn","layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons esaa-center-btn"><!-- wp:button {"className":"is-style-navy"} -->
<div class="wp-block-button is-style-navy"><a class="wp-block-button__link wp-element-button" href="{$gallery_url}">View Gallery →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:heading {"textAlign":"center","level":2} -->
<h2 class="wp-block-heading has-text-align-center">Upcoming Events</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><span class="esaa-month-pill">September 2026</span></p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div class="esaa-events-list">
    <div class="esaa-event-row">
        <div class="esaa-event-date">
            <span class="esaa-event-day">18</span>
            <span class="esaa-event-month">SEP</span>
        </div>
        <div class="esaa-event-info">
            <h3>Art Show</h3>
            <p>A visual exploration of identity, belonging through mixed media.</p>
        </div>
    </div>

    <div class="esaa-event-row">
        <div class="esaa-event-date">
            <span class="esaa-event-day">25</span>
            <span class="esaa-event-month">SEP</span>
        </div>
        <div class="esaa-event-info">
            <h3>Rally</h3>
            <p>Meet us at the Legislature building to make your voice heard!</p>
        </div>
    </div>
</div>
<!-- /wp:html -->

<!-- wp:buttons {"className":"esaa-center-btn","layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons esaa-center-btn"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="{$events_url}">See Events →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:block {"ref":70} /-->
HTML
) );
?>
</main>

<?php get_footer(); ?>
=======
<?php get_header(); ?>
>>>>>>> 2cc1dc7b3045f4d5a700a6df5e3948041c47187e
