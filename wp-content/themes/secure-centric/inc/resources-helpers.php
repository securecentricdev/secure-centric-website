<?php
/**
 * Helper functions for modular Resources page blocks.
 *
 * @package SecureCentric
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Safely decode a JSON array attribute used by Resources blocks.
 *
 * @param mixed $raw Raw attribute value.
 * @return array
 */
function sc_resources_decode_items( $raw ) {
    if ( empty( $raw ) ) {
        return array();
    }
    if ( is_array( $raw ) ) {
        return $raw;
    }
    if ( function_exists( 'sc_decode_block_json' ) ) {
        $decoded = sc_decode_block_json( $raw );
        if ( is_array( $decoded ) ) {
            return $decoded;
        }
    }
    $clean   = str_replace( array( '\u0022', 'u0022' ), '"', (string) $raw );
    $decoded = json_decode( $clean, true );
    return is_array( $decoded ) ? $decoded : array();
}

/**
 * Derive a deterministic section slug for filter tabs and anchor IDs.
 *
 * @param array  $attrs           Block attributes.
 * @param string $fallback_prefix Fallback prefix if no label/title provided.
 * @return string
 */
function sc_resources_section_slug( $attrs, $fallback_prefix = 'section' ) {
    if ( ! empty( $attrs['sectionId'] ) ) {
        $slug = sanitize_title( $attrs['sectionId'] );
        if ( '' !== $slug ) {
            return $slug;
        }
    }
    if ( ! empty( $attrs['tabLabel'] ) ) {
        $slug = sanitize_title( $attrs['tabLabel'] );
        if ( '' !== $slug ) {
            return $slug;
        }
    }
    if ( ! empty( $attrs['title'] ) ) {
        $slug = sanitize_title( $attrs['title'] );
        if ( '' !== $slug ) {
            return $slug;
        }
    }
    return sanitize_title( $fallback_prefix );
}

/**
 * Query latest published blog posts for Resources Articles block.
 *
 * @param int $posts_count Max posts to fetch.
 * @return WP_Post[]
 */
function sc_resources_get_articles( $posts_count = 3 ) {
    $limit = max( 1, min( 12, (int) $posts_count ) );
    $query = new WP_Query(
        array(
            'post_type'           => array( 'sc_blog', 'post' ),
            'post_status'         => 'publish',
            'posts_per_page'      => $limit,
            'orderby'             => 'date',
            'order'               => 'DESC',
            'ignore_sticky_posts' => true,
        )
    );
    $posts = $query->have_posts() ? $query->posts : array();
    wp_reset_postdata();
    return $posts;
}

/**
 * Recursively flatten parsed blocks.
 *
 * @param array $blocks Parsed blocks tree.
 * @return array
 */
function sc_resources_flatten_blocks( $blocks ) {
    $flat = array();
    if ( ! is_array( $blocks ) ) {
        return $flat;
    }
    foreach ( $blocks as $block ) {
        $flat[] = $block;
        if ( ! empty( $block['innerBlocks'] ) && is_array( $block['innerBlocks'] ) ) {
            $flat = array_merge( $flat, sc_resources_flatten_blocks( $block['innerBlocks'] ) );
        }
    }
    return $flat;
}

/**
 * Check if a card item has any visible content.
 *
 * @param array $item Card item array.
 * @return bool
 */
function sc_resources_card_has_content( $item ) {
    if ( ! is_array( $item ) ) {
        return false;
    }
    $fields = array( 'title', 'desc', 'type', 'tags', 'ctaText', 'link' );
    foreach ( $fields as $f ) {
        if ( isset( $item[ $f ] ) && '' !== trim( (string) $item[ $f ] ) ) {
            return true;
        }
    }
    return false;
}

/**
 * Check if a video item has any visible content.
 *
 * @param array $item Video item array.
 * @return bool
 */
function sc_resources_video_has_content( $item ) {
    if ( ! is_array( $item ) ) {
        return false;
    }
    $fields = array( 'id', 'title', 'url' );
    foreach ( $fields as $f ) {
        if ( isset( $item[ $f ] ) && '' !== trim( (string) $item[ $f ] ) ) {
            return true;
        }
    }
    return false;
}

/**
 * Collect filter tab pills ("bulbs") from all Resources section blocks in a post.
 *
 * @param int $post_id Optional post ID.
 * @return array List of tabs: [ [ 'id' => string, 'label' => string, 'count' => int ], ... ]
 */
function sc_resources_collect_tabs( $post_id = 0 ) {
    if ( ! $post_id ) {
        $post_id = get_the_ID();
    }
    if ( ! $post_id && ! empty( $_REQUEST['post_id'] ) ) {
        $post_id = absint( $_REQUEST['post_id'] );
    }
    if ( ! $post_id ) {
        return array();
    }

    $post = get_post( $post_id );
    if ( ! $post || empty( $post->post_content ) ) {
        return array();
    }

    $blocks = sc_resources_flatten_blocks( parse_blocks( $post->post_content ) );
    $tabs   = array();

    foreach ( $blocks as $block ) {
        $name  = isset( $block['blockName'] ) ? $block['blockName'] : '';
        $attrs = isset( $block['attrs'] ) && is_array( $block['attrs'] ) ? $block['attrs'] : array();

        if ( 'secure-centric/resources-cards' === $name ) {
            $label = isset( $attrs['tabLabel'] ) ? trim( (string) $attrs['tabLabel'] ) : '';
            if ( '' === $label ) {
                continue;
            }
            $items = sc_resources_decode_items( isset( $attrs['itemsData'] ) ? $attrs['itemsData'] : '' );
            $valid = array_filter( $items, 'sc_resources_card_has_content' );
            if ( empty( $valid ) ) {
                continue;
            }
            $tabs[] = array(
                'id'    => sc_resources_section_slug( $attrs, 'cards' ),
                'label' => $label,
                'count' => count( $valid ),
            );
        } elseif ( 'secure-centric/resources-articles' === $name ) {
            $label = isset( $attrs['tabLabel'] ) ? trim( (string) $attrs['tabLabel'] ) : 'Articles';
            if ( '' === $label ) {
                continue;
            }
            $posts_count = isset( $attrs['postsCount'] ) ? (int) $attrs['postsCount'] : 3;
            $articles    = sc_resources_get_articles( $posts_count );
            if ( empty( $articles ) ) {
                continue;
            }
            $tabs[] = array(
                'id'    => sc_resources_section_slug( $attrs, 'articles' ),
                'label' => $label,
                'count' => count( $articles ),
            );
        } elseif ( 'secure-centric/resources-videos' === $name ) {
            $label = isset( $attrs['tabLabel'] ) ? trim( (string) $attrs['tabLabel'] ) : 'Videos';
            if ( '' === $label ) {
                continue;
            }
            $videos = sc_resources_decode_items( isset( $attrs['videosData'] ) ? $attrs['videosData'] : '' );
            $valid  = array_filter( $videos, 'sc_resources_video_has_content' );
            if ( empty( $valid ) ) {
                continue;
            }
            $tabs[] = array(
                'id'    => sc_resources_section_slug( $attrs, 'videos' ),
                'label' => $label,
                'count' => count( $valid ),
            );
        }
    }

    return $tabs;
}
