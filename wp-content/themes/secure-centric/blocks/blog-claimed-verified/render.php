<?php
/**
 * Render Template for Blog Claimed vs. Verified Table
 *
 * @package SecureCentric
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$col1_header = ! empty( $attributes['col1Header'] ) ? $attributes['col1Header'] : 'CLAIMED (ON PAPER)';
$col2_header = ! empty( $attributes['col2Header'] ) ? $attributes['col2Header'] : 'VERIFIED (IN PRACTICE)';

$rows = array();
for ( $i = 1; $i <= 4; $i++ ) {
    if ( ! empty( $attributes[ 'row' . $i . 'Claim' ] ) || ! empty( $attributes[ 'row' . $i . 'Verify' ] ) ) {
        $rows[] = array(
            'claim'  => ! empty( $attributes[ 'row' . $i . 'Claim' ] ) ? $attributes[ 'row' . $i . 'Claim' ] : '',
            'verify' => ! empty( $attributes[ 'row' . $i . 'Verify' ] ) ? $attributes[ 'row' . $i . 'Verify' ] : '',
        );
    }
}

if ( empty( $rows ) ) {
    $rows = array(
        array(
            'claim'  => '“All CUI stays in our enclave.”',
            'verify' => 'Check where drawings land when a buyer emails them.',
        ),
        array(
            'claim'  => '“MFA is on for everyone.”',
            'verify' => 'Check the VPN, the remote-support tool and admin logins too.',
        ),
        array(
            'claim'  => '“Only engineering handles CUI.”',
            'verify' => 'Check purchasing, quality and shipping inboxes.',
        ),
    );
}
?>
<div class="sc-blog-comparison-wrapper" data-wp-block="secure-centric/blog-claimed-verified">
    <table class="sc-blog-comparison-table">
        <thead>
            <tr>
                <th scope="col" class="sc-blog-th-claimed"><?php echo esc_html( $col1_header ); ?></th>
                <th scope="col" class="sc-blog-th-verified"><?php echo esc_html( $col2_header ); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ( $rows as $row ) : ?>
                <tr>
                    <td class="sc-blog-td-claimed"><?php echo esc_html( $row['claim'] ); ?></td>
                    <td class="sc-blog-td-verified"><?php echo esc_html( $row['verify'] ); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
