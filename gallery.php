<?php get_header(); ?>

<!-- wp:cover {"customOverlayColor":"#1B2742","isUserOverlayColor":true,"sizeSlug":"full","align":"full","className":"esaa-page-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull esaa-page-hero">
    <span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim" style="background-color:#1B2742"></span>
    <div class="wp-block-cover__inner-container">
        <h1 class="wp-block-heading has-text-align-center">Gallery</h1>
        <p class="has-text-align-center"><strong>Students. Voices. Change.</strong><br>Building a stronger, more inclusive Edmonton.</p>
    </div>
</div>
<!-- /wp:cover -->

<!-- wp:group {"className":"esaa-featured-work","layout":{"type":"constrained"}} -->
<div class="wp-block-group esaa-featured-work">
    <h2 class="wp-block-heading">Featured Student Work</h2>
    <div class="wp-block-cover is-light esaa-featured-banner">
        <span aria-hidden="true" class="wp-block-cover__background has-background-dim-45 has-background-dim" style="background-color:#1B2742"></span>
        <div class="wp-block-cover__inner-container">
            <h3 class="wp-block-heading">Voices in Colour</h3>
            <p>A visual exploration of identity and belonging through mixed media.</p>
        </div>
    </div>
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"esaa-gallery-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group esaa-gallery-section">
    <h2 class="wp-block-heading">Explore the Gallery</h2>

    <?php
    $possible_types = [ 'gallery', 'galleries', 'gallery_item', 'esaa_gallery' ];
    $active_type    = 'gallery';

    foreach ( $possible_types as $type ) {
        if ( post_type_exists( $type ) ) {
            $counts = wp_count_posts( $type );
            if ( ! empty( $counts->publish ) && (int) $counts->publish > 0 ) {
                $active_type = $type;
                break;
            }
            $active_type = $type;
        }
    }

    $gallery_query = new WP_Query( [
        'post_type'      => $active_type,
        'posts_per_page' => -1,
        'post_status'    => 'publish',
    ] );

    if ( ! $gallery_query->have_posts() ) {
        $gallery_query = new WP_Query( [
            'post_type'      => 'post',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
        ] );
    }

    $terms = get_terms( [
        'taxonomy'   => 'category',
        'hide_empty' => true,
        'exclude'    => [ get_cat_ID( 'Uncategorized' ) ],
    ] );
    ?>

    <!-- Filter Toolbar -->
    <div class="wp-block-group esaa-gallery-toolbar is-layout-flex" style="justify-content: space-between; flex-wrap: wrap;">
        <div class="wp-block-buttons esaa-filter-tabs is-layout-flex">
            <div class="wp-block-button is-active">
                <a href="#" class="wp-block-button__link wp-element-button" data-filter="all">All</a>
            </div>
            <?php if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) : ?>
                <?php foreach ( $terms as $term ) : ?>
                    <div class="wp-block-button">
                        <a href="#" class="wp-block-button__link wp-element-button" data-filter="<?php echo esc_attr( $term->slug ); ?>">
                            <?php echo esc_html( $term->name ); ?>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="wp-block-buttons esaa-filter-trigger is-layout-flex">
            <div class="wp-block-button">
                <a href="#" class="wp-block-button__link wp-element-button" data-sort="newest">Filter &rsaquo;</a>
            </div>
        </div>
    </div>

    <!-- Dynamic 3-Column Gallery Grid -->
    <div class="wp-block-group esaa-gallery-grid is-layout-grid" style="grid-template-columns: repeat(3, 1fr);">
        <?php if ( $gallery_query->have_posts() ) : ?>
            <?php while ( $gallery_query->have_posts() ) : $gallery_query->the_post();
                $slugs    = wp_get_post_terms( get_the_ID(), 'category', [ 'fields' => 'slugs' ] );
                $slug_str = ( ! is_wp_error( $slugs ) ) ? implode( ' ', $slugs ) : '';
                ?>
                <div class="wp-block-group esaa-gallery-card" data-cats="<?php echo esc_attr( $slug_str ); ?>">
                    <a href="<?php the_permalink(); ?>" style="text-decoration: none; color: inherit; display: block;">
                        <figure class="wp-block-image">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail( 'medium_large', [ 'alt' => get_the_title() ] ); ?>
                            <?php endif; ?>
                        </figure>

                        <div class="wp-block-group esaa-gallery-card-meta is-layout-flex" style="justify-content: space-between; align-items: center;">
                            <div class="wp-block-group">
                                <h4 class="wp-block-heading"><?php the_title(); ?></h4>
                                <p class="esaa-gallery-author">by <?php the_author(); ?></p>
                            </div>
                            <p class="esaa-gallery-arrow">&rsaquo;</p>
                        </div>
                    </a>
                </div>
            <?php endwhile; wp_reset_postdata(); ?>
        <?php else : ?>
            <p>No gallery items published yet.</p>
        <?php endif; ?>
    </div>

    <!-- Load More Button -->
    <div class="wp-block-buttons esaa-center-btn is-layout-flex" style="justify-content: center;">
        <div class="wp-block-button">
            <a href="#" id="esaa-load-more" class="wp-block-button__link wp-element-button">Load More</a>
        </div>
    </div>
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"esaa-cta-banner","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull esaa-cta-banner">
    <h2 class="wp-block-heading has-text-align-center">Get Involved</h2>
    <p class="has-text-align-center">At Student Advocacy, we believe that every child has worth, every child has potential,<br>and every child deserves an excellent education.</p>
    <div class="wp-block-buttons esaa-center-btn is-layout-flex" style="justify-content: center;">
        <div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/events/">See Events →</a></div>
    </div>
</div>
<!-- /wp:group -->

<!-- wp:block {"ref":70} /-->

<script>
document.addEventListener('DOMContentLoaded', () => {
    const cards = Array.from(document.querySelectorAll('.esaa-gallery-card'));
    const loadMoreBtn = document.getElementById('esaa-load-more');
    const perPage = 9;
    let currentFilter = 'all';
    let visibleLimit = perPage;

    function renderGallery() {
        const matching = cards.filter(card => {
            const cats = (card.dataset.cats || '').split(/\s+/).filter(Boolean);
            return currentFilter === 'all' || cats.includes(currentFilter);
        });

        cards.forEach(card => card.style.display = 'none');
        matching.slice(0, visibleLimit).forEach(card => card.style.display = '');

        if (loadMoreBtn) {
            loadMoreBtn.parentElement.style.display = matching.length > visibleLimit ? '' : 'none';
        }
    }

    document.querySelectorAll('.esaa-filter-tabs a').forEach(btn => {
        btn.addEventListener('click', e => {
            e.preventDefault();
            document.querySelectorAll('.esaa-filter-tabs .wp-block-button').forEach(b => b.classList.remove('is-active'));
            btn.parentElement.classList.add('is-active');

            currentFilter = btn.dataset.filter;
            visibleLimit = perPage;
            renderGallery();
        });
    });

    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', e => {
            e.preventDefault();
            visibleLimit += perPage;
            renderGallery();
        });
    }

    renderGallery();
});
</script>

<?php get_footer(); ?>