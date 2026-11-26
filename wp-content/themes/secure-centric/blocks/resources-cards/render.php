<?php
/**
 * Render Template for Resources: Cards Section
 *
 * @package SecureCentric
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$tab_label      = isset( $attributes['tabLabel'] ) ? trim( (string) $attributes['tabLabel'] ) : '';
$title          = isset( $attributes['title'] ) ? trim( (string) $attributes['title'] ) : '';
$subtitle       = isset( $attributes['subtitle'] ) ? trim( (string) $attributes['subtitle'] ) : '';
$more_link_text = isset( $attributes['moreLinkText'] ) ? trim( (string) $attributes['moreLinkText'] ) : '';
$more_link_url  = isset( $attributes['moreLinkUrl'] ) ? trim( (string) $attributes['moreLinkUrl'] ) : '';
if ( '' !== $more_link_url && function_exists( 'sc_resolve_page_url' ) ) {
    $more_link_url = sc_resolve_page_url( $more_link_url );
}

$raw_items = function_exists( 'sc_resources_decode_items' )
    ? sc_resources_decode_items( isset( $attributes['itemsData'] ) ? $attributes['itemsData'] : '' )
    : array();

$items = array();
foreach ( $raw_items as $item ) {
    if ( function_exists( 'sc_resources_card_has_content' ) ) {
        if ( sc_resources_card_has_content( $item ) ) {
            $items[] = $item;
        }
    } elseif ( is_array( $item ) ) {
        $items[] = $item;
    }
}

if ( empty( $items ) ) {
    return;
}

$slug       = function_exists( 'sc_resources_section_slug' ) ? sc_resources_section_slug( $attributes, 'cards' ) : sanitize_title( $tab_label ?: 'cards' );
$heading_id = 'h-' . $slug . '-' . wp_unique_id();
$items_cnt  = count( $items );
?>

<div class="sc-res-section-block wp-block-inspect" data-wp-block="secure-centric/resources-cards">
  <section class="res-sec" id="<?php echo esc_attr( $slug ); ?>-sec" data-res-sec="<?php echo esc_attr( $slug ); ?>"<?php echo '' !== $tab_label ? ' data-res-label="' . esc_attr( $tab_label ) . '" data-res-count="' . esc_attr( $items_cnt ) . '"' : ''; ?><?php echo '' !== $title ? ' aria-labelledby="' . esc_attr( $heading_id ) . '"' : ''; ?>>
    <?php if ( '' !== $title || '' !== $subtitle || ( '' !== $more_link_text && '' !== $more_link_url ) ) : ?>
      <div class="res-sec-head">
        <div>
          <?php if ( '' !== $title ) : ?>
            <h2 id="<?php echo esc_attr( $heading_id ); ?>"><?php echo esc_html( $title ); ?></h2>
          <?php endif; ?>
          <?php if ( '' !== $subtitle ) : ?>
            <p><?php echo esc_html( $subtitle ); ?></p>
          <?php endif; ?>
        </div>
        <?php if ( '' !== $more_link_text && '' !== $more_link_url ) : ?>
          <a class="res-more-link" href="<?php echo esc_url( $more_link_url ); ?>">
            <?php echo esc_html( $more_link_text ); ?>
          </a>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <div class="res-grid">
      <?php foreach ( $items as $item ) : ?>
        <?php
        $c_type  = isset( $item['type'] ) ? trim( (string) $item['type'] ) : '';
        $c_title = isset( $item['title'] ) ? trim( (string) $item['title'] ) : '';
        $c_desc  = isset( $item['desc'] ) ? trim( (string) $item['desc'] ) : '';
        $c_link  = isset( $item['link'] ) ? trim( (string) $item['link'] ) : '';
        if ( '' !== $c_link && function_exists( 'sc_resolve_page_url' ) ) {
            $c_link = sc_resolve_page_url( $c_link );
        }
        $c_cta   = isset( $item['ctaText'] ) ? trim( (string) $item['ctaText'] ) : '';
        $c_icon  = isset( $item['icon'] ) ? trim( (string) $item['icon'] ) : '';
        $c_tags  = ! empty( $item['tags'] )
            ? array_values( array_filter( array_map( 'trim', explode( '·', str_replace( array( ',', '|' ), '·', (string) $item['tags'] ) ) ) ) )
            : array();

        $tag_name = '' !== $c_link ? 'a' : 'div';
        ?>
        <<?php echo $tag_name; ?> class="res-check-card"<?php echo '' !== $c_link ? ' href="' . esc_url( $c_link ) . '"' : ''; ?>>
          <?php if ( '' !== $c_icon && 'none' !== strtolower( $c_icon ) ) : ?>
            <span class="res-card-ico" aria-hidden="true">
              <?php if ( 'document' === $c_icon || ( '' !== $c_title && false !== strpos( strtolower( $c_title ), 'level 1' ) ) ) : ?>
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="5" y="3" width="14" height="18" rx="2"></rect>
                  <path d="M9 8h6M9 12h6M9 16h4"></path>
                </svg>
              <?php elseif ( 'search' === $c_icon || ( '' !== $c_title && false !== strpos( strtolower( $c_title ), 'unmarked' ) ) ) : ?>
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="11" cy="11" r="7"></circle>
                  <path d="M20 20l-3.5-3.5"></path>
                </svg>
              <?php elseif ( 'book' === $c_icon ) : ?>
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                  <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                  <path d="M8 7h8M8 11h6"></path>
                </svg>
              <?php else : ?>
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M9 11l3 3 8-8"></path>
                  <path d="M20 12v7a2 2 0 01-2 2H6a2 2 0 01-2-2V5a2 2 0 012-2h9"></path>
                </svg>
              <?php endif; ?>
            </span>
          <?php endif; ?>

          <?php if ( '' !== $c_type ) : ?>
            <p class="res-card-type"><?php echo esc_html( $c_type ); ?></p>
          <?php endif; ?>

          <?php if ( '' !== $c_title ) : ?>
            <h3><?php echo esc_html( $c_title ); ?></h3>
          <?php endif; ?>

          <?php if ( '' !== $c_desc ) : ?>
            <p class="res-card-desc"><?php echo esc_html( $c_desc ); ?></p>
          <?php endif; ?>

          <?php if ( ! empty( $c_tags ) ) : ?>
            <div class="res-card-meta">
              <?php foreach ( $c_tags as $tag_text ) : ?>
                <span><?php echo esc_html( $tag_text ); ?></span>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

          <?php if ( '' !== $c_cta ) : ?>
            <span class="res-card-cta">
              <?php echo esc_html( $c_cta ); ?>
              <?php if ( false === strpos( $c_cta, '→' ) ) : ?>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M5 12h14M13 6l6 6-6 6"></path>
                </svg>
              <?php endif; ?>
            </span>
          <?php endif; ?>
        </<?php echo $tag_name; ?>>
      <?php endforeach; ?>
    </div>
  </section>
</div>
