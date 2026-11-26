<?php
/**
 * Render Template for Blog For Your Boss Block
 *
 * @package SecureCentric
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$eyebrow     = ! empty( $attributes['eyebrow'] ) ? $attributes['eyebrow'] : '// FOR YOUR BOSS';
$line1_label = ! empty( $attributes['line1Label'] ) ? $attributes['line1Label'] : 'What’s required:';
$line1_text  = ! empty( $attributes['line1Text'] ) ? $attributes['line1Text'] : 'CUI must live in an environment that meets DFARS 252.204-7012.';
$line2_label = ! empty( $attributes['line2Label'] ) ? $attributes['line2Label'] : 'The decision:';
$line2_text  = ! empty( $attributes['line2Text'] ) ? $attributes['line2Text'] : 'a smaller enclave or a full company move.';
$line3_label = ! empty( $attributes['line3Label'] ) ? $attributes['line3Label'] : 'Next step:';
$line3_text  = ! empty( $attributes['line3Text'] ) ? $attributes['line3Text'] : 'map CUI flows, then compare both options’ cost.';
?>
<div class="sc-blog-boss-box" data-wp-block="secure-centric/blog-for-boss">
    <p class="sc-blog-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
    <?php if ( ! empty( $line1_text ) ) : ?>
        <p class="sc-blog-boss-line"><strong><?php echo esc_html( $line1_label ); ?></strong> <?php echo esc_html( $line1_text ); ?></p>
    <?php endif; ?>
    <?php if ( ! empty( $line2_text ) ) : ?>
        <p class="sc-blog-boss-line"><strong><?php echo esc_html( $line2_label ); ?></strong> <?php echo esc_html( $line2_text ); ?></p>
    <?php endif; ?>
    <?php if ( ! empty( $line3_text ) ) : ?>
        <p class="sc-blog-boss-line"><strong><?php echo esc_html( $line3_label ); ?></strong> <?php echo esc_html( $line3_text ); ?></p>
    <?php endif; ?>
</div>
