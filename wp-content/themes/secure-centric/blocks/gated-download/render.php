<?php
/**
 * Render Template for Gated Resource Download Block
 * Uses the same 3-column inline Lead Magnet Download Band as the checklist pages.
 *
 * @package SecureCentric
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$eyebrow           = isset( $attributes['eyebrow'] ) ? trim( str_replace( array( 'U0026', 'u0026' ), '&', (string) $attributes['eyebrow'] ) ) : '// FREE DOWNLOADABLE RESOURCE';
$title             = ! empty( $attributes['title'] ) ? $attributes['title'] : 'CMMC Level 2 Compliance Checklist & Scoring Engine';
$has_explicit_desc = array_key_exists( 'description', $attributes );
$description       = $has_explicit_desc ? trim( (string) $attributes['description'] ) : 'Assess your readiness against all 110 NIST SP 800-171 controls with automated SPRS scoring formulas, evidence templates, and team milestone tracking.';
$doc_type          = ! empty( $attributes['docType'] ) ? $attributes['docType'] : 'PDF / EXCEL WORKBOOK';
$form_id           = ! empty( $attributes['formId'] ) ? (string) $attributes['formId'] : '102';
$theme             = ! empty( $attributes['theme'] ) ? $attributes['theme'] : 'ice';
$is_ice            = ( 'ice' === $theme );

$ticks = array();
if ( ! empty( $attributes['ticksData'] ) ) {
    $decoded = function_exists( 'sc_decode_block_json' )
        ? sc_decode_block_json( $attributes['ticksData'] )
        : json_decode( str_replace( array( '\u0022', 'u0022' ), '"', $attributes['ticksData'] ), true );
    if ( is_array( $decoded ) && ! empty( $decoded ) ) {
        $ticks = $decoded;
    }
}

if ( function_exists( 'sc_clean_text' ) ) {
    $eyebrow     = sc_clean_text( $eyebrow );
    $title       = sc_clean_text( $title );
    $description = function_exists( 'sc_clean_subtitle' ) ? sc_clean_subtitle( $description ) : sc_clean_text( $description );
    $doc_type    = sc_clean_text( $doc_type );
    $ticks       = sc_clean_text( $ticks );
}

$anchor      = ! empty( $attributes['anchor'] ) ? preg_replace( '/[^a-zA-Z0-9_-]/', '', $attributes['anchor'] ) : ( ! empty( $attributes['id'] ) ? preg_replace( '/[^a-zA-Z0-9_-]/', '', $attributes['id'] ) : '' );
$anchor_attr = $anchor ? ' id="' . esc_attr( $anchor ) . '"' : '';
?>

<section<?php echo $anchor_attr; ?> class="<?php echo $is_ice ? 'section-ice' : 'section-white'; ?> py-section-sm wp-block-inspect wp-pattern-inspect" data-wp-block="wp:group {className:'lead-magnet-block'}" data-wp-pattern="secure-centric/gated-download">
  <div class="site-container">
    <div class="lead-magnet-band">
      <div class="lead-magnet-grid">
        <div>
          <?php if ( ! empty( $eyebrow ) ) : ?>
            <span class="section-eyebrow" style="font-size: 0.6875rem;"><?php echo esc_html( $eyebrow ); ?></span>
          <?php endif; ?>
          <?php if ( ! empty( $title ) ) : ?>
            <h3 style="font-size: 1.25rem; margin-bottom: 8px;"><?php echo esc_html( $title ); ?></h3>
          <?php endif; ?>
          <?php if ( ! empty( $description ) ) : ?>
            <p style="font-size: 0.9375rem; color: var(--color-body-text); margin-bottom: 12px; line-height: 1.55;"><?php echo esc_html( $description ); ?></p>
          <?php endif; ?>
          <?php if ( ! empty( $ticks ) ) : ?>
            <ul class="checklist-bullet-list">
              <?php foreach ( $ticks as $t ) : ?>
                <li><?php echo esc_html( $t ); ?></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </div>

        <div>
          <div class="doc-preview-mock">
            <div class="doc-badge"><?php echo esc_html( $doc_type ); ?></div>
            <div class="doc-title"><?php echo esc_html( $title ); ?></div>
            <div class="doc-skeleton-line"></div>
            <div class="doc-skeleton-line short"></div>
            <div class="doc-skeleton-line medium"></div>
          </div>
        </div>

        <div>
          <?php
          if ( ! empty( $form_id ) && shortcode_exists( 'forminator_form' ) ) :
              echo do_shortcode( '[forminator_form id="' . esc_attr( $form_id ) . '"]' );
          endif;
          ?>
        </div>
      </div>
    </div>
  </div>
</section>
