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
