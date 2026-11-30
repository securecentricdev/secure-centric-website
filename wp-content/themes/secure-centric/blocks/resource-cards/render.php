<?php
/**
 * Render Template for Resource Cards Grid
 *
 * @package SecureCentric
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$title    = ! empty( $attributes['title'] ) ? $attributes['title'] : 'CMMC guides, checklists and tools';
$eyebrow = isset( $attributes['eyebrow'] ) ? trim( str_replace( array( 'U0026', 'u0026' ), '&', $attributes['eyebrow'] ) ) : '';
$subtitle = ! empty( $attributes['subtitle'] ) ? $attributes['subtitle'] : '';
$theme    = ! empty( $attributes['theme'] ) ? $attributes['theme'] : ( ! empty( $attributes['backgroundColor'] ) ? $attributes['backgroundColor'] : 'white' );
$is_dark  = ( 'midnight' === $theme || 'dark' === $theme );
$columns  = ! empty( $attributes['columns'] ) ? (string) $attributes['columns'] : 'auto';
$grid_id  = 'sc-res-grid-' . wp_unique_id();

$grid_css = '';
switch ( $columns ) {
    case '2':
        $grid_css = "
#{$grid_id} {
  display: grid;
  grid-template-columns: 1fr;
  gap: 24px;
}
@media (min-width: 640px) {
  #{$grid_id} {
    grid-template-columns: repeat(2, 1fr);
  }
}";
        break;
    case '3':
        $grid_css = "
#{$grid_id} {
  display: grid;
  grid-template-columns: 1fr;
  gap: 24px;
}
@media (min-width: 640px) {
  #{$grid_id} {
    grid-template-columns: repeat(2, 1fr);
  }
}
@media (min-width: 992px) {
  #{$grid_id} {
    grid-template-columns: repeat(3, 1fr);
  }
}";
        break;
    case '4':
        $grid_css = "
#{$grid_id} {
  display: grid;
  grid-template-columns: 1fr;
  gap: 24px;
}
@media (min-width: 576px) {
  #{$grid_id} {
    grid-template-columns: repeat(2, 1fr);
  }
}
@media (min-width: 860px) {
  #{$grid_id} {
    grid-template-columns: repeat(3, 1fr);
  }
}
@media (min-width: 1100px) {
  #{$grid_id} {
    grid-template-columns: repeat(4, 1fr);
  }
}";
        break;
    case '5':
        $grid_css = "
#{$grid_id} {
  display: grid;
  grid-template-columns: 1fr;
  gap: 20px;
}
@media (min-width: 576px) {
  #{$grid_id} {
    grid-template-columns: repeat(2, 1fr);
  }
}
@media (min-width: 820px) {
  #{$grid_id} {
    grid-template-columns: repeat(3, 1fr);
  }
}
@media (min-width: 1150px) {
  #{$grid_id} {
    grid-template-columns: repeat(5, 1fr);
  }
}";
        break;
    case 'auto':
    default:
        $grid_css = "
#{$grid_id} {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 24px;
}";
        break;
}

// Route "Credentials and badges" sections directly to the badges block template
if ( stripos( $title, 'credentials' ) !== false && stripos( $title, 'badges' ) !== false ) {
    include __DIR__ . '/../credentials-badges/render.php';
    return;
}

$cards = array();

if ( ! empty( $attributes['resourcesData'] ) ) {
    $decoded = function_exists( 'sc_decode_block_json' ) ? sc_decode_block_json( $attributes['resourcesData'] ) : json_decode( str_replace( array( '\u0022', 'u0022' ), '"', $attributes['resourcesData'] ), true );
    if ( is_array( $decoded ) && ! empty( $decoded ) ) {
        $cards = $decoded;
    }
}

if ( empty( $cards ) ) {
    $default_resources = array(
        1 => array(
            'title' => 'CMMC Complete Guide',
            'desc'  => 'The definitive executive and technical overview of CMMC levels, rulemaking, and audits.',
            'link'  => home_url( '/cmmc/' ),
            'icon'  => '📁',
        ),
        2 => array(
            'title' => 'CMMC Level 2 Guide',
            'desc'  => '110 requirements across 14 security families: technical breakdown and scoping rules.',
            'link'  => home_url( '/cmmc/level-2/' ),
            'icon'  => '📘',
        ),
        3 => array(
            'title' => 'NIST SP 800-171 Standard',
            'desc'  => 'The foundational standard behind DFARS 7012 and Level 2 C3PAO certifications.',
            'link'  => home_url( '/nist-800-171/' ),
            'icon'  => '🛡️',
        ),
        4 => array(
            'title' => 'CUI Scoping & Handling Guide',
            'desc'  => 'Controlled Unclassified Information: identification, markings, and boundary isolation.',
            'link'  => home_url( '/cui/' ),
            'icon'  => '🔒',
        ),
        5 => array(
            'title' => 'CMMC Enclave Advisory',
            'desc'  => 'How segregating your CUI network saves months of implementation and audit costs.',
            'link'  => home_url( '/services/cmmc-enclave/' ),
            'icon'  => '🏗️',
        ),
        6 => array(
            'title' => 'Level 2 Compliance Checklist',
            'desc'  => 'Downloadable 110-control Excel checklist with ownership and objective columns.',
            'link'  => home_url( '/resources/checklist/level-2/' ),
            'icon'  => '📊',
        ),
    );

    for ( $i = 1; $i <= 6; $i++ ) {
        $def = $default_resources[ $i ];
        $cards[] = array(
            'title' => ! empty( $attributes[ 'card' . $i . 'Title' ] ) ? $attributes[ 'card' . $i . 'Title' ] : $def['title'],
            'desc'  => ! empty( $attributes[ 'card' . $i . 'Desc' ] ) ? $attributes[ 'card' . $i . 'Desc' ] : $def['desc'],
            'link'  => ! empty( $attributes[ 'card' . $i . 'Link' ] ) ? $attributes[ 'card' . $i . 'Link' ] : $def['link'],
            'icon'  => ! empty( $attributes[ 'card' . $i . 'Icon' ] ) ? $attributes[ 'card' . $i . 'Icon' ] : $def['icon'],
        );
    }
}

if ( function_exists( 'sc_clean_text' ) ) {
    $title    = sc_clean_text( $title );
    $eyebrow  = sc_clean_text( $eyebrow );
    $subtitle = sc_clean_text( $subtitle );
    $cards    = sc_clean_text( $cards );
}
?>

<style><?php echo $grid_css; ?></style>
<section class="<?php echo $is_dark ? 'section-midnight' : 'section-white'; ?> py-section wp-block-inspect" data-wp-block="wp:columns" style="<?php echo $is_dark ? 'border-top: 1px solid var(--color-dark-line); border-bottom: 1px solid var(--color-dark-line);' : ''; ?>">
  <div class="site-container">
    <div style="margin-bottom: 32px;">
      <?php if ( ! empty( $eyebrow ) ) : ?>
        <span class="section-eyebrow <?php echo $is_dark ? 'dark' : ''; ?>" style="margin-bottom: 8px;"><?php echo esc_html( $eyebrow ); ?></span>
      <?php endif; ?>
      <h2 style="<?php echo $is_dark ? 'color: var(--color-white);' : 'color: var(--color-navy);'; ?> margin-bottom: <?php echo ! empty( $subtitle ) ? '10px' : '0'; ?>; font-size: clamp(1.6rem, 2.8vw, 2.25rem);"><?php echo esc_html( $title ); ?></h2>
      <?php if ( ! empty( $subtitle ) ) : ?>
        <p style="<?php echo $is_dark ? 'color: var(--color-text-on-dark);' : 'color: var(--color-body-text);'; ?> font-size: 1.05rem; margin: 0; max-width: 720px; line-height: 1.6;"><?php echo esc_html( $subtitle ); ?></p>
      <?php endif; ?>
    </div>
    <div id="<?php echo esc_attr( $grid_id ); ?>" class="sc-resource-cards-grid">
      <?php foreach ( $cards as $res ) : ?>
        <?php
        $card_title    = is_array( $res ) ? ( ! empty( $res['title'] ) ? $res['title'] : '' ) : (string) $res;
        $card_desc     = is_array( $res ) ? ( ! empty( $res['desc'] ) ? $res['desc'] : ( ! empty( $res['text'] ) ? $res['text'] : '' ) ) : '';
        $card_link     = is_array( $res ) ? ( ! empty( $res['link'] ) ? $res['link'] : ( ! empty( $res['url'] ) ? $res['url'] : '' ) ) : '';
        $card_icon     = ( is_array( $res ) && ! empty( $res['icon'] ) && false === strpos( $res['icon'], 'u00' ) ) ? trim( (string) $res['icon'] ) : '';
        $card_bg_image = is_array( $res ) ? ( ! empty( $res['bgImage'] ) ? trim( (string) $res['bgImage'] ) : ( ! empty( $res['imageUrl'] ) ? trim( (string) $res['imageUrl'] ) : '' ) ) : '';
        $card_cta_raw  = is_array( $res ) ? ( ! empty( $res['cta'] ) ? $res['cta'] : ( ! empty( $res['ctaText'] ) ? $res['ctaText'] : ( ! empty( $res['linkText'] ) ? $res['linkText'] : ( ! empty( $res['btnText'] ) ? $res['btnText'] : 'Explore Resource' ) ) ) ) : 'Explore Resource';
        $card_cta      = trim( str_replace( array( '→', '&rarr;' ), '', (string) $card_cta_raw ) );
        $has_link      = ( '' !== $card_link && '#' !== $card_link );
        $card_tag      = $has_link ? 'a' : 'div';
        $bg_style      = '' !== $card_bg_image
            ? 'background-image: url(\'' . esc_url( $card_bg_image ) . '\'); background-size: cover; background-position: center;'
            : '';
        ?>
        <<?php echo $card_tag; ?> class="sc-s1-card<?php echo '' !== $card_bg_image ? ' has-bg-image' : ''; ?>"<?php echo $has_link ? ' href="' . esc_url( $card_link ) . '"' : ''; ?><?php echo '' !== $bg_style ? ' style="' . esc_attr( $bg_style ) . '"' : ''; ?>>
          <div class="sc-s1-card-top">
            <?php if ( ! empty( $card_icon ) && 'none' !== strtolower( $card_icon ) ) : ?>
              <span class="sc-s1-card-icon" aria-hidden="true"><?php echo esc_html( $card_icon ); ?></span>
            <?php endif; ?>
          </div>
          <div class="sc-s1-card-box">
            <?php if ( '' !== $card_title ) : ?>
              <h4 class="sc-s1-card-title"><?php echo esc_html( $card_title ); ?></h4>
            <?php endif; ?>
            <div class="sc-s1-card-bottom">
              <?php if ( '' !== $card_desc ) : ?>
                <p class="sc-s1-card-desc"><?php echo esc_html( $card_desc ); ?></p>
              <?php endif; ?>
              <?php if ( $has_link ) : ?>
                <span class="sc-s1-card-btn" aria-label="<?php echo esc_attr( $card_cta ); ?>">
                  <span class="sc-s1-btn-label"><?php echo esc_html( $card_cta ); ?></span>
                  <span class="sc-s1-btn-arrow" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                      <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                  </span>
                </span>
              <?php endif; ?>
            </div>
          </div>
        </<?php echo $card_tag; ?>>
      <?php endforeach; ?>
    </div>
  </div>
</section>
