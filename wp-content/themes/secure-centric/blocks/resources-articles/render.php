<?php
/**
 * Render Template for Resources: Articles / Blog Section
 *
 * @package SecureCentric
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$posts_count    = isset( $attributes['postsCount'] ) ? (int) $attributes['postsCount'] : 3;
$articles_posts = function_exists( 'sc_resources_get_articles' ) ? sc_resources_get_articles( $posts_count ) : array();

if ( empty( $articles_posts ) ) {
    return;
}

$tab_label    = isset( $attributes['tabLabel'] ) ? trim( (string) $attributes['tabLabel'] ) : '';
$title        = isset( $attributes['title'] ) ? trim( (string) $attributes['title'] ) : '';
$subtitle     = isset( $attributes['subtitle'] ) ? trim( (string) $attributes['subtitle'] ) : '';
$archive_text = isset( $attributes['archiveText'] ) ? trim( (string) $attributes['archiveText'] ) : '';
$archive_url  = isset( $attributes['archiveUrl'] ) ? trim( (string) $attributes['archiveUrl'] ) : '';
if ( '' !== $archive_url && function_exists( 'sc_resolve_page_url' ) ) {
    $archive_url = sc_resolve_page_url( $archive_url );
}
$cta_text      = isset( $attributes['ctaText'] ) ? trim( (string) $attributes['ctaText'] ) : '';
$show_category = ! isset( $attributes['showCategory'] ) || ! empty( $attributes['showCategory'] );
$show_excerpt  = ! isset( $attributes['showExcerpt'] ) || ! empty( $attributes['showExcerpt'] );
$show_meta     = ! isset( $attributes['showMeta'] ) || ! empty( $attributes['showMeta'] );

$slug       = function_exists( 'sc_resources_section_slug' ) ? sc_resources_section_slug( $attributes, 'articles' ) : 'articles';
$heading_id = 'h-' . $slug . '-' . wp_unique_id();
$art_cnt    = count( $articles_posts );
?>

<div class="sc-res-section-block wp-block-inspect" data-wp-block="secure-centric/resources-articles">
  <section class="res-sec" id="<?php echo esc_attr( $slug ); ?>-sec" data-res-sec="<?php echo esc_attr( $slug ); ?>"<?php echo '' !== $tab_label ? ' data-res-label="' . esc_attr( $tab_label ) . '" data-res-count="' . esc_attr( $art_cnt ) . '"' : ''; ?><?php echo '' !== $title ? ' aria-labelledby="' . esc_attr( $heading_id ) . '"' : ''; ?>>
    <?php if ( '' !== $title || '' !== $subtitle || ( '' !== $archive_text && '' !== $archive_url ) ) : ?>
      <div class="res-sec-head">
        <div>
          <?php if ( '' !== $title ) : ?>
            <h2 id="<?php echo esc_attr( $heading_id ); ?>"><?php echo esc_html( $title ); ?></h2>
          <?php endif; ?>
          <?php if ( '' !== $subtitle ) : ?>
            <p><?php echo esc_html( $subtitle ); ?></p>
          <?php endif; ?>
        </div>
        <?php if ( '' !== $archive_text && '' !== $archive_url ) : ?>
          <a class="res-more-link" href="<?php echo esc_url( $archive_url ); ?>">
            <?php echo esc_html( $archive_text ); ?>
          </a>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <div class="res-grid">
      <?php foreach ( $articles_posts as $art_post ) : ?>
        <?php
        $art_id    = $art_post->ID;
        $art_title = get_the_title( $art_id );
        $art_link  = get_permalink( $art_id );
        $art_date  = get_the_date( 'M j, Y', $art_id );
        $pb_list   = has_blocks( $art_post->post_content ) ? parse_blocks( $art_post->post_content ) : array();

        $art_category = '';
        if ( $show_category ) {
            $terms = get_the_terms( $art_id, 'blog_category' );
            if ( empty( $terms ) || is_wp_error( $terms ) ) {
                $terms = get_the_category( $art_id );
            }
            if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
                $art_category = $terms[0]->name;
            }
            if ( empty( $art_category ) && ! empty( $pb_list ) ) {
                foreach ( $pb_list as $pb ) {
                    if ( 'secure-centric/blog-hero' === $pb['blockName'] && ! empty( $pb['attrs']['category'] ) ) {
                        $art_category = $pb['attrs']['category'];
                        break;
                    }
                }
            }
            if ( empty( $art_category ) ) {
                $art_category = 'Article';
            }
        }

        $art_excerpt = '';
        if ( $show_excerpt ) {
            $art_excerpt = get_the_excerpt( $art_id );
            if ( empty( $art_excerpt ) && ! empty( $pb_list ) ) {
                foreach ( $pb_list as $pb ) {
                    if ( 'secure-centric/blog-hero' === $pb['blockName'] && ! empty( $pb['attrs']['excerpt'] ) ) {
                        $art_excerpt = $pb['attrs']['excerpt'];
                        break;
                    }
                }
            }
            if ( empty( $art_excerpt ) ) {
                $clean_c     = wp_strip_all_tags( strip_shortcodes( $art_post->post_content ) );
                $art_excerpt = wp_trim_words( $clean_c, 24, '...' );
            }
        }

        $art_read_time = '';
        if ( $show_meta ) {
            if ( ! empty( $pb_list ) ) {
                foreach ( $pb_list as $pb ) {
                    if ( 'secure-centric/blog-hero' === $pb['blockName'] && ! empty( $pb['attrs']['readTime'] ) ) {
                        $art_read_time = $pb['attrs']['readTime'];
                        break;
                    }
                }
            }
            if ( empty( $art_read_time ) ) {
                $w_cnt         = str_word_count( wp_strip_all_tags( $art_post->post_content ) );
                $art_read_time = max( 1, (int) ceil( $w_cnt / 200 ) ) . ' min read';
            }
        }
        ?>
        <a class="res-check-card res-article-card" href="<?php echo esc_url( $art_link ); ?>">
          <span class="res-card-ico" aria-hidden="true" style="background: rgba(0, 212, 255, 0.12); color: #0077B6;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
              <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
              <path d="M8 7h8M8 11h6"></path>
            </svg>
          </span>
          <?php if ( $show_category && '' !== $art_category ) : ?>
            <p class="res-card-type"><?php echo esc_html( $art_category ); ?></p>
          <?php endif; ?>
          <?php if ( '' !== $art_title ) : ?>
            <h3><?php echo esc_html( $art_title ); ?></h3>
          <?php endif; ?>
          <?php if ( $show_excerpt && '' !== $art_excerpt ) : ?>
            <p class="res-card-desc"><?php echo esc_html( $art_excerpt ); ?></p>
          <?php endif; ?>
          <?php if ( $show_meta && ( '' !== $art_date || '' !== $art_read_time ) ) : ?>
            <div class="res-card-meta">
              <?php if ( '' !== $art_date ) : ?>
                <span><?php echo esc_html( $art_date ); ?></span>
              <?php endif; ?>
              <?php if ( '' !== $art_read_time ) : ?>
                <span><?php echo esc_html( $art_read_time ); ?></span>
              <?php endif; ?>
            </div>
          <?php endif; ?>
          <?php if ( '' !== $cta_text ) : ?>
            <span class="res-card-cta">
              <?php echo esc_html( $cta_text ); ?>
              <?php if ( false === strpos( $cta_text, '→' ) ) : ?>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M5 12h14M13 6l6 6-6 6"></path>
                </svg>
              <?php endif; ?>
            </span>
          <?php endif; ?>
        </a>
      <?php endforeach; ?>
    </div>
  </section>
</div>
