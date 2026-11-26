<?php
/**
 * Render Template for IconBox Highlight Block
 * Strictly matches demo/assets/js/app.js renderIconBox
 *
 * @package SecureCentric
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$eyebrow = isset( $attributes['eyebrow'] ) ? trim( str_replace( array( 'U0026', 'u0026' ), '&', $attributes['eyebrow'] ) ) : '// IN-PERSON VERIFICATION';
$title   = ! empty( $attributes['title'] ) ? $attributes['title'] : 'On-Site Physical & Technical Walkthrough';
$lead    = ! empty( $attributes['lead'] ) ? $attributes['lead'] : 'We inspect real hardware, server rooms, and shop floors.';
$desc    = ! empty( $attributes['description'] ) ? $attributes['description'] : ( ! empty( $attributes['desc'] ) ? $attributes['desc'] : '' );

$points = array();
if ( ! empty( $attributes['pointsData'] ) ) {
    $decoded = function_exists( 'sc_decode_block_json' ) ? sc_decode_block_json( $attributes['pointsData'] ) : json_decode( str_replace( array( '\u0022', 'u0022' ), '"', $attributes['pointsData'] ), true );
    if ( is_array( $decoded ) && ! empty( $decoded ) ) {
        $points = $decoded;
    }
}

if ( empty( $points ) && empty( $desc ) ) {
    $points = array(
        'Physical inspection of server closets, network patch panels, and building ingress points',
        'Direct interviews with shop-floor technicians, CNC machinists, and engineers',
        'Verification of air-gapped test networks, CAD workstations, and OT equipment enclaves',
        'Validation of visitor escort logs, badged entry access readers, and video surveillance'
    );
}
?>

<section class="section-ice py-section wp-block-inspect" data-wp-block="wp:group" data-wp-pattern="secure-centric/iconbox-highlight">
  <div class="site-container">
    <div class="iconbox-clean-wrap">
      <div class="iconbox-clean-header">
        <?php if ( ! empty( $eyebrow ) ) : ?>
          <span class="section-eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
        <?php endif; ?>
        <?php if ( ! empty( $title ) ) : ?>
          <h2 class="iconbox-clean-title"><?php echo esc_html( $title ); ?></h2>
        <?php endif; ?>
        <?php if ( ! empty( $lead ) ) : ?>
          <p class="iconbox-clean-lead"><?php echo esc_html( $lead ); ?></p>
        <?php endif; ?>
        <?php if ( ! empty( $desc ) ) : ?>
          <p class="iconbox-clean-desc"><?php echo esc_html( $desc ); ?></p>
        <?php endif; ?>
      </div>
      <?php if ( ! empty( $points ) ) : ?>
        <div class="iconbox-points-grid">
          <?php foreach ( $points as $pt ) : ?>
            <div class="iconbox-point">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
              <span><?php echo esc_html( $pt ); ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
