<?php
/**
 * Render Template for Resources: Videos Section
 *
 * @package SecureCentric
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$tab_label    = isset( $attributes['tabLabel'] ) ? trim( (string) $attributes['tabLabel'] ) : '';
$title        = isset( $attributes['title'] ) ? trim( (string) $attributes['title'] ) : '';
$subtitle     = isset( $attributes['subtitle'] ) ? trim( (string) $attributes['subtitle'] ) : '';
$channel_text = isset( $attributes['channelText'] ) ? trim( (string) $attributes['channelText'] ) : '';
$channel_url  = isset( $attributes['channelUrl'] ) ? trim( (string) $attributes['channelUrl'] ) : '';

$raw_videos = function_exists( 'sc_resources_decode_items' )
    ? sc_resources_decode_items( isset( $attributes['videosData'] ) ? $attributes['videosData'] : '' )
    : array();

$videos = array();
foreach ( $raw_videos as $v ) {
    if ( function_exists( 'sc_resources_video_has_content' ) ) {
        if ( sc_resources_video_has_content( $v ) ) {
            $videos[] = $v;
        }
    } elseif ( is_array( $v ) ) {
        $videos[] = $v;
    }
}

if ( empty( $videos ) ) {
    return;
}

$slug       = function_exists( 'sc_resources_section_slug' ) ? sc_resources_section_slug( $attributes, 'videos' ) : 'videos';
$heading_id = 'h-' . $slug . '-' . wp_unique_id();
$vid_cnt    = count( $videos );
?>

<div class="sc-res-section-block wp-block-inspect" data-wp-block="secure-centric/resources-videos">
  <section class="res-sec" id="<?php echo esc_attr( $slug ); ?>-sec" data-res-sec="<?php echo esc_attr( $slug ); ?>"<?php echo '' !== $tab_label ? ' data-res-label="' . esc_attr( $tab_label ) . '" data-res-count="' . esc_attr( $vid_cnt ) . '"' : ''; ?><?php echo '' !== $title ? ' aria-labelledby="' . esc_attr( $heading_id ) . '"' : ''; ?>>
    <?php if ( '' !== $title || '' !== $subtitle || ( '' !== $channel_text && '' !== $channel_url ) ) : ?>
      <div class="res-sec-head">
        <div>
          <?php if ( '' !== $title ) : ?>
            <h2 id="<?php echo esc_attr( $heading_id ); ?>"><?php echo esc_html( $title ); ?></h2>
          <?php endif; ?>
          <?php if ( '' !== $subtitle ) : ?>
            <p><?php echo esc_html( $subtitle ); ?></p>
          <?php endif; ?>
        </div>
        <?php if ( '' !== $channel_text && '' !== $channel_url ) : ?>
          <a class="res-more-link" href="<?php echo esc_url( $channel_url ); ?>" target="_blank" rel="noopener noreferrer">
            <?php echo esc_html( $channel_text ); ?>
          </a>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <div class="res-grid">
      <?php foreach ( $videos as $v ) : ?>
        <?php
        $v_id     = isset( $v['id'] ) ? trim( (string) $v['id'] ) : '';
        $v_title  = isset( $v['title'] ) ? trim( (string) $v['title'] ) : '';
        $v_dur    = isset( $v['duration'] ) ? trim( (string) $v['duration'] ) : '';
        $v_series = isset( $v['series'] ) ? trim( (string) $v['series'] ) : '';
        $v_url    = isset( $v['url'] ) ? trim( (string) $v['url'] ) : '';
        if ( '' === $v_url && '' !== $v_id ) {
            $v_url = 'https://www.youtube.com/watch?v=' . $v_id;
        }
        $v_thumb  = '' !== $v_id ? 'https://i.ytimg.com/vi/' . $v_id . '/hqdefault.jpg' : '';
        $tag_name = '' !== $v_url ? 'a' : 'div';
        ?>
        <<?php echo $tag_name; ?> class="res-vid-card"<?php echo '' !== $v_url ? ' href="' . esc_url( $v_url ) . '" target="_blank" rel="noopener noreferrer"' : ''; ?>>
          <div class="res-vid-thumb">
            <?php if ( '' !== $v_thumb ) : ?>
              <img src="<?php echo esc_url( $v_thumb ); ?>" alt="<?php echo esc_attr( $v_title ); ?>" loading="lazy" onerror="this.style.display='none';">
            <?php endif; ?>
            <?php if ( '' !== $v_series ) : ?>
              <span class="res-vid-series"><?php echo esc_html( $v_series ); ?></span>
            <?php endif; ?>
            <span class="res-vid-play" aria-hidden="true">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                <path d="M8 5v14l11-7z"></path>
              </svg>
            </span>
            <?php if ( '' !== $v_dur ) : ?>
              <span class="res-vid-dur"><?php echo esc_html( $v_dur ); ?></span>
            <?php endif; ?>
          </div>
          <?php if ( '' !== $v_title ) : ?>
            <div class="res-vid-body">
              <h3><?php echo esc_html( $v_title ); ?></h3>
            </div>
          <?php endif; ?>
        </<?php echo $tag_name; ?>>
      <?php endforeach; ?>
    </div>
  </section>
</div>
