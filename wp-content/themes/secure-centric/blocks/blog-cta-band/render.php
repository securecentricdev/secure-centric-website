<?php
/**
 * Render Template for Blog Consultation CTA Band
 *
 * @package SecureCentric
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$title       = ! empty( $attributes['title'] ) ? $attributes['title'] : 'Your CMMC Requirements Are Defined. Let’s Address Them.';
$description = ! empty( $attributes['description'] ) ? $attributes['description'] : 'Talk with Secure-Centric about your contract requirements, current security posture, and the steps toward CMMC compliance.';
$btn_text    = ! empty( $attributes['btnText'] ) ? $attributes['btnText'] : 'Schedule a 30-Minute Consultation';
$btn_url     = ! empty( $attributes['btnUrl'] ) ? $attributes['btnUrl'] : ( function_exists( 'sc_get_booking_url' ) ? sc_get_booking_url() : 'https://api.leadconnectorhq.com/widget/booking/nZAjs4Kt86aEyfpwhcll' );
?>
<section class="sc-blog-final-cta-section sc-dark" data-wp-block="secure-centric/blog-cta-band">
    <div class="sc-blog-final-cta-inner">
        <h2 class="sc-blog-final-cta-title"><?php echo esc_html( $title ); ?></h2>
        <?php if ( ! empty( $description ) ) : ?>
            <p class="sc-blog-final-cta-desc"><?php echo esc_html( $description ); ?></p>
        <?php endif; ?>
        <?php if ( ! empty( $btn_text ) ) : ?>
            <a href="<?php echo esc_url( $btn_url ); ?>" class="sc-blog-final-cta-btn" target="_blank" rel="noopener noreferrer">
                <?php echo esc_html( $btn_text ); ?>
            </a>
        <?php endif; ?>
    </div>
</section>
