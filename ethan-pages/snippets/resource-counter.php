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
