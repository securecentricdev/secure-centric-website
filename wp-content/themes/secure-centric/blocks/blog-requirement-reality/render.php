<?php
/**
 * Render Template for Blog Requirement -> Reality Block
 *
 * @package SecureCentric
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$eyebrow            = ! empty( $attributes['eyebrow'] ) ? $attributes['eyebrow'] : '// REQUIREMENT → REALITY';
$citation           = ! empty( $attributes['citation'] ) ? $attributes['citation'] : 'NIST SP 800-171 Rev. 2 · 3.13.11';
$plain_title        = ! empty( $attributes['plainEnglishTitle'] ) ? $attributes['plainEnglishTitle'] : 'In plain English';
$plain_text         = ! empty( $attributes['plainEnglishText'] ) ? $attributes['plainEnglishText'] : 'When encryption protects CUI, it must use FIPS-validated cryptography.';
$onsite_title       = ! empty( $attributes['onSiteTitle'] ) ? $attributes['onSiteTitle'] : 'What we check on site';
$onsite_text        = ! empty( $attributes['onSiteText'] ) ? $attributes['onSiteText'] : 'That the module in use is validated, not just that encryption is turned on.';
?>
<div class="sc-blog-req-reality-card" data-wp-block="secure-centric/blog-requirement-reality">
    <div class="sc-blog-req-reality-header">
        <span class="sc-blog-eyebrow" style="margin: 0; color: #0A6F95;"><?php echo esc_html( $eyebrow ); ?></span>
        <span class="sc-blog-req-reality-citation"><?php echo esc_html( $citation ); ?></span>
    </div>
    <div class="sc-blog-req-reality-grid">
        <div>
            <p class="sc-blog-req-col-title"><?php echo esc_html( $plain_title ); ?></p>
            <p class="sc-blog-req-col-text"><?php echo esc_html( $plain_text ); ?></p>
        </div>
        <div>
            <p class="sc-blog-req-col-title"><?php echo esc_html( $onsite_title ); ?></p>
            <p class="sc-blog-req-col-text"><?php echo esc_html( $onsite_text ); ?></p>
        </div>
    </div>
</div>
