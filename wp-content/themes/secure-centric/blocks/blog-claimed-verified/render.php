<?php
/**
 * Render Template for Blog Claimed vs. Verified Table
 * Supports dynamic adding/removing of both columns and rows while staying
 * backward-compatible with legacy col1Header/col2Header and row1..row4 attributes.
 *
 * @package SecureCentric
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$col1_header = ! empty( $attributes['col1Header'] ) ? $attributes['col1Header'] : 'CLAIMED (ON PAPER)';
$col2_header = ! empty( $attributes['col2Header'] ) ? $attributes['col2Header'] : 'VERIFIED (IN PRACTICE)';

$cols = array();
if ( ! empty( $attributes['colsData'] ) ) {
    $dec_cols = function_exists( 'sc_decode_block_json' )
        ? sc_decode_block_json( $attributes['colsData'] )
        : json_decode( str_replace( array( '\u0022', 'u0022' ), '"', $attributes['colsData'] ), true );
    if ( is_array( $dec_cols ) && ! empty( $dec_cols ) ) {
        $cols = array_values( $dec_cols );
    }
}
if ( empty( $cols ) ) {
    $cols = array( $col1_header, $col2_header );
}

$rows = array();
if ( ! empty( $attributes['rowsData'] ) ) {
    $dec_rows = function_exists( 'sc_decode_block_json' )
        ? sc_decode_block_json( $attributes['rowsData'] )
        : json_decode( str_replace( array( '\u0022', 'u0022' ), '"', $attributes['rowsData'] ), true );
    if ( is_array( $dec_rows ) && ! empty( $dec_rows ) ) {
        foreach ( $dec_rows as $r ) {
            if ( is_array( $r ) ) {
                if ( isset( $r['claim'] ) || isset( $r['verify'] ) ) {
                    $rows[] = array(
                        isset( $r['claim'] ) ? (string) $r['claim'] : '',
                        isset( $r['verify'] ) ? (string) $r['verify'] : '',
                    );
                } else {
                    $rows[] = array_values( $r );
                }
            }
        }
    }
}

if ( empty( $rows ) ) {
    for ( $i = 1; $i <= 4; $i++ ) {
        if ( ! empty( $attributes[ 'row' . $i . 'Claim' ] ) || ! empty( $attributes[ 'row' . $i . 'Verify' ] ) ) {
            $rows[] = array(
                ! empty( $attributes[ 'row' . $i . 'Claim' ] ) ? $attributes[ 'row' . $i . 'Claim' ] : '',
                ! empty( $attributes[ 'row' . $i . 'Verify' ] ) ? $attributes[ 'row' . $i . 'Verify' ] : '',
            );
        }
    }
}

if ( empty( $rows ) ) {
    $rows = array(
        array(
            '“All CUI stays in our enclave.”',
            'Check where drawings land when a buyer emails them.',
        ),
        array(
            '“MFA is on for everyone.”',
            'Check the VPN, the remote-support tool and admin logins too.',
        ),
        array(
            '“Only engineering handles CUI.”',
            'Check purchasing, quality and shipping inboxes.',
        ),
    );
}

$col_count = count( $cols );
?>
<div class="sc-blog-comparison-wrapper" data-wp-block="secure-centric/blog-claimed-verified">
    <table class="sc-blog-comparison-table">
        <thead>
            <tr>
                <?php foreach ( $cols as $c_idx => $col_label ) : ?>
                    <th scope="col" class="<?php echo 0 === $c_idx ? 'sc-blog-th-claimed' : 'sc-blog-th-verified'; ?>">
                        <?php echo esc_html( (string) $col_label ); ?>
                    </th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ( $rows as $row ) : ?>
                <tr>
                    <?php for ( $c_idx = 0; $c_idx < $col_count; $c_idx++ ) : ?>
                        <?php $cell = isset( $row[ $c_idx ] ) ? (string) $row[ $c_idx ] : ''; ?>
                        <td class="<?php echo 0 === $c_idx ? 'sc-blog-td-claimed' : 'sc-blog-td-verified'; ?>">
                            <?php echo esc_html( $cell ); ?>
                        </td>
                    <?php endfor; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
