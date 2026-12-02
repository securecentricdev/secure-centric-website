<?php
/**
 * WordPress Admin: Clone / Duplicate Pages, Posts & Blogs (sc_blog)
 *
 * Adds a "Clone" row action and bulk action on Pages, Posts, and Blog posts,
 * duplicating all Gutenberg block content, taxonomies, featured image,
 * page template, and custom meta into a new Draft.
 *
 * @package SecureCentric
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Supported post types for cloning.
 *
 * @return string[]
 */
function sc_clone_supported_post_types() {
    return array( 'page', 'post', 'sc_blog' );
}

/**
 * Duplicate a post/page/blog into a new Draft and return the new post ID.
 *
 * @param int $source_id Source post ID.
 * @return int|WP_Error New post ID or WP_Error on failure.
 */
function sc_duplicate_post_as_draft( $source_id ) {
    $post = get_post( $source_id );
    if ( ! $post || ! in_array( $post->post_type, sc_clone_supported_post_types(), true ) ) {
        return new WP_Error( 'invalid_post', 'Source item cannot be cloned.' );
    }

    $current_user = wp_get_current_user();
    $author_id    = ( $current_user && $current_user->ID ) ? $current_user->ID : $post->post_author;

    $new_post_args = array(
        'post_author'    => $author_id,
        'post_content'   => wp_slash( $post->post_content ),
        'post_excerpt'   => wp_slash( $post->post_excerpt ),
        'post_title'     => $post->post_title . ' (Copy)',
        'post_status'    => 'draft',
        'post_type'      => $post->post_type,
        'post_parent'    => $post->post_parent,
        'menu_order'     => $post->menu_order,
        'comment_status' => $post->comment_status,
        'ping_status'    => $post->ping_status,
        'post_password'  => $post->post_password,
    );

    $new_post_id = wp_insert_post( $new_post_args, true );
    if ( is_wp_error( $new_post_id ) ) {
        return $new_post_id;
    }

    // Copy all taxonomies and terms
    $taxonomies = get_object_taxonomies( $post->post_type );
    if ( ! empty( $taxonomies ) && ! is_wp_error( $taxonomies ) ) {
        foreach ( $taxonomies as $taxonomy ) {
            $term_ids = wp_get_object_terms( $post->ID, $taxonomy, array( 'fields' => 'ids' ) );
            if ( ! is_wp_error( $term_ids ) && ! empty( $term_ids ) ) {
                wp_set_object_terms( $new_post_id, $term_ids, $taxonomy, false );
            }
        }
    }

    // Copy post meta (excluding internal transient/lock keys)
    $skip_meta_keys = array(
        '_edit_lock',
        '_edit_last',
        '_wp_old_slug',
        '_wp_trash_meta_status',
        '_wp_trash_meta_time',
        '_wp_desired_post_slug',
    );
    $all_meta = get_post_meta( $post->ID );
    if ( is_array( $all_meta ) ) {
        foreach ( $all_meta as $meta_key => $values ) {
            if ( in_array( $meta_key, $skip_meta_keys, true ) ) {
                continue;
            }
            foreach ( (array) $values as $meta_val ) {
                add_post_meta( $new_post_id, $meta_key, wp_slash( maybe_unserialize( $meta_val ) ) );
            }
        }
    }

    return (int) $new_post_id;
}

/**
 * Add "Clone" link to row actions in Pages, Posts, and Blog admin tables.
 */
function sc_add_clone_row_action( $actions, $post ) {
    if ( ! $post instanceof WP_Post ) {
        return $actions;
    }
    if ( ! in_array( $post->post_type, sc_clone_supported_post_types(), true ) ) {
        return $actions;
    }
    $pt_obj = get_post_type_object( $post->post_type );
    $cap    = ( $pt_obj && isset( $pt_obj->cap->create_posts ) ) ? $pt_obj->cap->create_posts : 'edit_posts';
    if ( ! current_user_can( $cap ) || ! current_user_can( 'edit_post', $post->ID ) ) {
        return $actions;
    }

    $url = wp_nonce_url(
        admin_url( 'admin.php?action=sc_clone_post&post=' . $post->ID ),
        'sc_clone_post_' . $post->ID
    );

    $actions['sc_clone'] = '<a href="' . esc_url( $url ) . '" title="' . esc_attr__( 'Clone this item as a new draft', 'secure-centric' ) . '">' . esc_html__( 'Clone', 'secure-centric' ) . '</a>';
    return $actions;
}
add_filter( 'post_row_actions', 'sc_add_clone_row_action', 10, 2 );
add_filter( 'page_row_actions', 'sc_add_clone_row_action', 10, 2 );

/**
 * Handle single-item Clone action and redirect straight to the new draft's editor.
 */
function sc_handle_clone_post_action() {
    $post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0;
    if ( ! $post_id ) {
        wp_die( esc_html__( 'No item selected to clone.', 'secure-centric' ) );
    }

    check_admin_referer( 'sc_clone_post_' . $post_id );

    $post = get_post( $post_id );
    if ( ! $post || ! in_array( $post->post_type, sc_clone_supported_post_types(), true ) ) {
        wp_die( esc_html__( 'Unsupported item type.', 'secure-centric' ) );
    }

    $pt_obj = get_post_type_object( $post->post_type );
    $cap    = ( $pt_obj && isset( $pt_obj->cap->create_posts ) ) ? $pt_obj->cap->create_posts : 'edit_posts';
    if ( ! current_user_can( $cap ) || ! current_user_can( 'edit_post', $post_id ) ) {
        wp_die( esc_html__( 'You do not have permission to clone this item.', 'secure-centric' ) );
    }

    $new_id = sc_duplicate_post_as_draft( $post_id );
    if ( is_wp_error( $new_id ) ) {
        wp_die( esc_html( $new_id->get_error_message() ) );
    }

    wp_safe_redirect(
        add_query_arg(
            array(
                'action'          => 'edit',
                'post'            => $new_id,
                'sc_cloned_from'  => $post_id,
            ),
            admin_url( 'post.php' )
        )
    );
    exit;
}
add_action( 'admin_action_sc_clone_post', 'sc_handle_clone_post_action' );

/**
 * Register "Clone as Draft" bulk action on Pages, Posts, and Blog lists.
 */
function sc_register_clone_bulk_action( $bulk_actions ) {
    $bulk_actions['sc_bulk_clone'] = __( 'Clone as Draft', 'secure-centric' );
    return $bulk_actions;
}
add_filter( 'bulk_actions-edit-page', 'sc_register_clone_bulk_action' );
add_filter( 'bulk_actions-edit-post', 'sc_register_clone_bulk_action' );
add_filter( 'bulk_actions-edit-sc_blog', 'sc_register_clone_bulk_action' );

/**
 * Handle "Clone as Draft" bulk action.
 */
function sc_handle_clone_bulk_action( $redirect_to, $doaction, $post_ids ) {
    if ( 'sc_bulk_clone' !== $doaction || empty( $post_ids ) ) {
        return $redirect_to;
    }

    $cloned_count = 0;
    foreach ( $post_ids as $pid ) {
        $pid = absint( $pid );
        if ( ! $pid || ! current_user_can( 'edit_post', $pid ) ) {
            continue;
        }
        $res = sc_duplicate_post_as_draft( $pid );
        if ( ! is_wp_error( $res ) ) {
            $cloned_count++;
        }
    }

    return add_query_arg( 'sc_bulk_cloned', $cloned_count, $redirect_to );
}
add_filter( 'handle_bulk_actions-edit-page', 'sc_handle_clone_bulk_action', 10, 3 );
add_filter( 'handle_bulk_actions-edit-post', 'sc_handle_clone_bulk_action', 10, 3 );
add_filter( 'handle_bulk_actions-edit-sc_blog', 'sc_handle_clone_bulk_action', 10, 3 );

/**
 * Display confirmation notice after single or bulk cloning.
 */
function sc_clone_admin_notices() {
    if ( ! empty( $_GET['sc_cloned_from'] ) ) {
        $orig_id    = absint( $_GET['sc_cloned_from'] );
        $orig_title = $orig_id ? get_the_title( $orig_id ) : '';
        echo '<div class="notice notice-success is-dismissible"><p>'
            . sprintf(
                esc_html__( 'Cloned from "%s" as a new draft. You can now edit and publish it when ready.', 'secure-centric' ),
                esc_html( $orig_title ?: '#' . $orig_id )
            )
            . '</p></div>';
    }
    if ( isset( $_GET['sc_bulk_cloned'] ) ) {
        $count = absint( $_GET['sc_bulk_cloned'] );
        echo '<div class="notice notice-success is-dismissible"><p>'
            . sprintf(
                esc_html__( 'Cloned %d item(s) as new drafts.', 'secure-centric' ),
                $count
            )
            . '</p></div>';
    }
}
add_action( 'admin_notices', 'sc_clone_admin_notices' );
