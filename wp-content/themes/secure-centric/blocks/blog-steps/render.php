<?php
/**
 * Render Template for Blog Steps Block
 *
 * @package SecureCentric
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$steps = array();
for ( $i = 1; $i <= 5; $i++ ) {
    if ( ! empty( $attributes[ 'step' . $i ] ) ) {
        $steps[] = $attributes[ 'step' . $i ];
    }
}

if ( empty( $steps ) ) {
    $steps = array(
        'List every path CUI takes into your company.',
        'Count the people who need to work with it.',
        'Price an enclave and a full move side by side before you buy.',
    );
}
?>
<ol class="sc-blog-steps-list" data-wp-block="secure-centric/blog-steps">
    <?php foreach ( $steps as $idx => $step ) : 
        $num = str_pad( (string) ( $idx + 1 ), 2, '0', STR_PAD_LEFT );
    ?>
        <li class="sc-blog-step-item">
            <span class="sc-blog-step-badge"><?php echo esc_html( $num ); ?></span>
            <span class="sc-blog-step-text"><?php echo esc_html( $step ); ?></span>
        </li>
    <?php endforeach; ?>
</ol>
