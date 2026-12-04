<?php

// Theme features
function esaa_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('block-templates');
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('wp-block-styles');
    add_theme_support('editor-styles');

    register_nav_menus(array(
        'main-menu' => 'Main Menu'
    ));
}
add_action('after_setup_theme', 'esaa_setup');


// CSS
function esaa_styles() {
    wp_enqueue_style(
        'esaa-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get('Version'),
        'all'
    );
}
add_action('wp_enqueue_scripts', 'esaa_styles', 20);


// Team Meta Shortcode Filter
add_filter( 'render_block', function ( $block_content, $block ) {
    if ( strpos( $block_content, '[esaa_team_meta]' ) === false ) {
        return $block_content;
    }

    $post_id = ! empty( $block['context']['postId'] ) ? (int) $block['context']['postId'] : get_the_ID();
    if ( ! $post_id ) {
        return str_replace( '[esaa_team_meta]', '', $block_content );
    }

    $position = function_exists( 'get_field' ) ? get_field( 'position', $post_id ) : get_post_meta( $post_id, 'position', true );
    $school   = function_exists( 'get_field' ) ? get_field( 'school', $post_id ) : get_post_meta( $post_id, 'school', true );

    ob_start();
    if ( $position ) : ?>
        <p class="esaa-role-badge"><?php echo esc_html( $position ); ?></p>
    <?php endif;

    if ( $school ) : ?>
        <p class="esaa-school">
            <img src="http://emk-essa.local/wp-content/uploads/2026/11/graduation-cap-1.png" alt="" aria-hidden="true" class="esaa-school-icon" />
            <span><?php echo esc_html( $school ); ?></span>
        </p>
    <?php endif;

    $output = ob_get_clean();

    return str_replace( '[esaa_team_meta]', $output, $block_content );
}, 10, 2 );


// Gallery Shortcode ([esaa_gallery])
function esaa_gallery_shortcode() {
    $query = new WP_Query( [
        'post_type'      => 'esaa_gallery',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
    ] );

    $terms = get_terms( [
        'taxonomy'   => 'category',
        'hide_empty' => true,
        'exclude'    => [ get_cat_ID( 'Uncategorized' ) ],
    ] );

    ob_start(); ?>
    <div class="esaa-gallery-toolbar">
        <div class="esaa-filter-tabs">
            <button type="button" class="esaa-pill-btn is-active" data-filter="all">All</button>
            <?php if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) : ?>
                <?php foreach ( $terms as $term ) : ?>
                    <button type="button" class="esaa-pill-btn" data-filter="<?php echo esc_attr( $term->slug ); ?>">
                        <?php echo esc_html( $term->name ); ?>
                    </button>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="esaa-filter-sort-wrap">
            <button type="button" id="esaa-sort-toggle" class="esaa-pill-btn esaa-filter-trigger">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                </svg>
                <span>Filter &rsaquo;</span>
            </button>
            <div id="esaa-sort-menu" class="esaa-sort-dropdown" hidden>
                <button type="button" data-sort="newest">Newest First</button>
                <button type="button" data-sort="oldest">Oldest First</button>
                <button type="button" data-sort="az">Title (A–Z)</button>
            </div>
        </div>
    </div>

    <div class="esaa-gallery-grid" id="esaa-gallery-grid">
        <?php if ( $query->have_posts() ) :
            $index = 0;
            while ( $query->have_posts() ) : $query->the_post();
                $index++;
                $slugs    = wp_get_post_terms( get_the_ID(), 'category', [ 'fields' => 'slugs' ] );
                $slug_str = ( ! is_wp_error( $slugs ) ) ? implode( ' ', $slugs ) : '';
                ?>
                <a href="<?php the_permalink(); ?>"
                   class="esaa-gallery-card"
                   data-cats="<?php echo esc_attr( $slug_str ); ?>"
                   data-order="<?php echo esc_attr( $index ); ?>"
                   data-title="<?php echo esc_attr( strtolower( get_the_title() ) ); ?>">
                    <div class="esaa-gallery-thumb">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <?php the_post_thumbnail( 'medium_large' ); ?>
                        <?php else : ?>
                            <div class="esaa-thumb-placeholder"></div>
                        <?php endif; ?>
                    </div>
                    <div class="esaa-gallery-card-meta">
                        <div class="esaa-gallery-card-text">
                            <h4><?php the_title(); ?></h4>
                            <p class="esaa-gallery-author">by <?php the_author(); ?></p>
                        </div>
                        <span class="esaa-gallery-arrow">&rsaquo;</span>
                    </div>
                </a>
            <?php endwhile; wp_reset_postdata(); ?>
        <?php else : ?>
            <p>No published gallery items found.</p>
        <?php endif; ?>
    </div>

    <div class="esaa-load-more-wrap">
        <button type="button" id="esaa-load-more" class="esaa-gold-btn">Load More</button>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const grid = document.getElementById('esaa-gallery-grid');
        const cards = Array.from(document.querySelectorAll('.esaa-gallery-card'));
        const loadMoreBtn = document.getElementById('esaa-load-more');
        const sortToggle = document.getElementById('esaa-sort-toggle');
        const sortMenu = document.getElementById('esaa-sort-menu');

        const perPage = 9;
        let currentFilter = 'all';
        let visibleLimit = perPage;

        function renderGallery() {
            const matching = cards.filter(card => {
                const cats = (card.dataset.cats || '').split(/\s+/).filter(Boolean);
                return currentFilter === 'all' || cats.includes(currentFilter);
            });

            cards.forEach(card => card.style.display = 'none');
            matching.slice(0, visibleLimit).forEach(card => card.style.display = 'block');

            if (loadMoreBtn) {
                loadMoreBtn.parentElement.style.display = matching.length > visibleLimit ? 'flex' : 'none';
            }
        }

        document.querySelectorAll('.esaa-filter-tabs .esaa-pill-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.esaa-filter-tabs .esaa-pill-btn').forEach(b => b.classList.remove('is-active'));
                btn.classList.add('is-active');
                currentFilter = btn.dataset.filter;
                visibleLimit = perPage;
                renderGallery();
            });
        });

        if (sortToggle && sortMenu) {
            sortToggle.addEventListener('click', () => {
                sortMenu.hidden = !sortMenu.hidden;
            });

            sortMenu.querySelectorAll('button').forEach(opt => {
                opt.addEventListener('click', () => {
                    const mode = opt.dataset.sort;
                    cards.sort((a, b) => {
                        if (mode === 'oldest') return Number(b.dataset.order) - Number(a.dataset.order);
                        if (mode === 'az') return a.dataset.title.localeCompare(b.dataset.title);
                        return Number(a.dataset.order) - Number(b.dataset.order);
                    });
                    cards.forEach(c => grid.appendChild(c));
                    sortMenu.hidden = true;
                    renderGallery();
                });
            });

            document.addEventListener('click', e => {
                if (!sortToggle.contains(e.target) && !sortMenu.contains(e.target)) {
                    sortMenu.hidden = true;
                }
            });
        }

        if (loadMoreBtn) {
            loadMoreBtn.addEventListener('click', () => {
                visibleLimit += perPage;
                renderGallery();
            });
        }

        renderGallery();
    });
    </script>
    <?php
    return ob_get_clean();
}
add_shortcode( 'esaa_gallery', 'esaa_gallery_shortcode' );

<?php
function esaa_count_resources( $content, $block ) {

    // Get the dropdown's CSS classes.
    $classes = preg_split(
        '/\s+/',
        $block['attrs']['className'] ?? '',
        -1,
        PREG_SPLIT_NO_EMPTY
    );

    // Only target ESAA resource dropdowns.
    if ( ! in_array( 'esaa-resource-category', $classes, true ) ) {
        return $content;
    }

    // Count resources inside the dropdown.
    $count = 0;

    foreach ( $block['innerBlocks'] ?? [] as $child ) {

        if ( $child['blockName'] !== 'core/paragraph' ) {
            continue;
        }

        // Ignore empty paragraphs.
        $text = trim(
            html_entity_decode(
                wp_strip_all_tags( $child['innerHTML'] ?? '' )
            )
        );

        if ( $text !== '' ) {
            $count++;
        }
    }

    // Add the resource count beside the category title.
    $content = preg_replace_callback(
        '~(<summary\b[^>]*>)(.*?)(</summary>)~is',
        function ( $matches ) use ( $count ) {

            return $matches[1]
                . '<span class="esaa-resource-title">'
                . $matches[2]
                . '<span class="esaa-resource-count"> ('
                . $count
                . ')</span>'
                . '</span>'
                . $matches[3];
        },
        $content,
        1
    );

    return $content;
}

add_filter(
    'render_block_core/details',
    'esaa_count_resources',
    10,
    2
);

<?php
add_filter( 'render_block_core/paragraph', function( $content, $block ) {

    $classes = explode( ' ', $block['attrs']['className'] ?? '' );

    if ( ! in_array( 'esaa-resource-link', $classes, true ) ) {
        return $content;
    }

    $html = new WP_HTML_Tag_Processor( $content );

    while ( $html->next_tag( 'a' ) ) {
        $html->set_attribute( 'target', '_blank' );
        $html->set_attribute( 'rel', 'noopener noreferrer' );
    }

    return $html->get_updated_html();

}, 10, 2 );