<?php
/**
 * Render Template for Blog Inline CTA Block
 *
 * @package SecureCentric
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$title       = ! empty( $attributes['title'] ) ? $attributes['title'] : 'Not sure if you handle CUI?';
$description = ! empty( $attributes['description'] ) ? $attributes['description'] : 'Find out where it’s likely showing up before you spend time and money on CMMC.';
$btn_text    = ! empty( $attributes['btnText'] ) ? $attributes['btnText'] : 'Book my free CUI session';
$btn_url     = ! empty( $attributes['btnUrl'] ) ? $attributes['btnUrl'] : home_url( '/cui-session/' );
$subtext     = ! empty( $attributes['subtext'] ) ? $attributes['subtext'] : 'No cost and no obligation.';

if ( strpos( $btn_url, 'http' ) !== 0 ) {
    $btn_url = home_url( $btn_url );
}
?>
<div class="sc-blog-inline-cta sc-dark" data-wp-block="secure-centric/blog-inline-cta">
    <div class="sc-blog-inline-cta-text">
        <p class="sc-blog-inline-cta-title"><?php echo esc_html( $title ); ?></p>
        <p class="sc-blog-inline-cta-desc"><?php echo esc_html( $description ); ?></p>
    </div>
    <div class="sc-blog-inline-cta-action">
        <a href="<?php echo esc_url( $btn_url ); ?>" class="sc-blog-inline-cta-btn"><?php echo esc_html( $btn_text ); ?></a>
        <?php if ( ! empty( $subtext ) ) : ?>
            <span class="sc-blog-inline-cta-subtext"><?php echo esc_html( $subtext ); ?></span>
        <?php endif; ?>
    </div>
</div>
