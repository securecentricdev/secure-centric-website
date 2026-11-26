<?php
/**
 * Render Template for Blog Key Takeaways Block
 *
 * @package SecureCentric
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$anchor_id = ! empty( $attributes['anchorId'] ) ? sanitize_title( $attributes['anchorId'] ) : 'takeaways';
$eyebrow   = ! empty( $attributes['eyebrow'] ) ? $attributes['eyebrow'] : '// KEY TAKEAWAYS';

$items = array();
for ( $i = 1; $i <= 5; $i++ ) {
    if ( ! empty( $attributes[ 'item' . $i ] ) ) {
        $items[] = $attributes[ 'item' . $i ];
    }
}
if ( empty( $items ) ) {
    $items = array(
        'Scope first: find where CUI is stored, processed and sent before choosing a cloud.',
        'An enclave can keep CUI in a smaller, separate environment instead of moving every user.',
        'Any cloud that stores CUI must meet DFARS 252.204-7012’s cloud requirements.',
        'Verify the boundary in practice: email, file shares and remote access are where scope leaks.',
    );
}
?>
<div class="sc-blog-takeaways-card sc-dark" id="<?php echo esc_attr( $anchor_id ); ?>" data-wp-block="secure-centric/blog-takeaways">
    <p class="sc-blog-eyebrow cyan-accent"><?php echo esc_html( $eyebrow ); ?></p>
    <ul class="sc-blog-takeaways-list">
        <?php foreach ( $items as $item ) : ?>
            <li class="sc-blog-takeaways-item">
                <svg aria-hidden="true" fill="none" height="20" stroke="#1EC8F0" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" class="sc-blog-takeaways-icon" viewBox="0 0 24 24" width="20">
                    <path d="M5 12l5 5L20 7"></path>
                </svg>
                <span><?php echo esc_html( $item ); ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
