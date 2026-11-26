<?php
/**
 * Render Template for Blog Related Articles Block
 *
 * @package SecureCentric
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$eyebrow = ! empty( $attributes['eyebrow'] ) ? $attributes['eyebrow'] : '// KEEP READING';
$title   = ! empty( $attributes['title'] ) ? $attributes['title'] : 'Related articles';

$cards = array();
for ( $i = 1; $i <= 3; $i++ ) {
    $card_title = ! empty( $attributes[ 'card' . $i . 'Title' ] ) ? $attributes[ 'card' . $i . 'Title' ] : '';
    if ( ! empty( $card_title ) ) {
        $card_url = ! empty( $attributes[ 'card' . $i . 'Url' ] ) ? $attributes[ 'card' . $i . 'Url' ] : '#';
        if ( strpos( $card_url, 'http' ) !== 0 && strpos( $card_url, '/' ) === 0 ) {
            $card_url = home_url( $card_url );
        }
        $cards[] = array(
            'tag'       => ! empty( $attributes[ 'card' . $i . 'Tag' ] ) ? $attributes[ 'card' . $i . 'Tag' ] : 'GUIDE',
            'title'     => $card_title,
            'read_time' => ! empty( $attributes[ 'card' . $i . 'ReadTime' ] ) ? $attributes[ 'card' . $i . 'ReadTime' ] : '5 min read',
            'url'       => $card_url,
            'image'     => ! empty( $attributes[ 'card' . $i . 'Image' ] ) ? $attributes[ 'card' . $i . 'Image' ] : '',
        );
    }
}

if ( empty( $cards ) ) {
    $cards = array(
        array(
            'tag'       => 'WHAT CHANGED',
            'title'     => 'CMMC Update: What Changed, What Didn’t',
            'read_time' => '5 min read',
            'url'       => home_url( '/cmmc/' ),
            'image'     => '',
        ),
        array(
            'tag'       => 'SELF-ASSESSMENT',
            'title'     => 'How to Score Your SPRS Self-Assessment Honestly',
            'read_time' => '6 min read',
            'url'       => home_url( '/resources/checklist/level-2/' ),
            'image'     => '',
        ),
        array(
            'tag'       => 'FIELD NOTES',
            'title'     => 'MFA on Paper vs. in Practice',
            'read_time' => '4 min read',
            'url'       => home_url( '/nist-800-171/' ),
            'image'     => '',
        ),
    );
}
?>
<section class="sc-blog-related-section" data-wp-block="secure-centric/blog-related-articles">
    <div class="sc-blog-related-inner">
        <p class="sc-blog-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
        <h2 class="sc-blog-related-title"><?php echo esc_html( $title ); ?></h2>

        <div class="sc-blog-related-grid">
            <?php foreach ( $cards as $card ) : ?>
                <a href="<?php echo esc_url( $card['url'] ); ?>" class="sc-blog-related-card">
                    <div class="sc-blog-related-thumb" aria-hidden="true">
                        <?php if ( ! empty( $card['image'] ) ) : ?>
                            <img src="<?php echo esc_url( $card['image'] ); ?>" alt="<?php echo esc_attr( $card['title'] ); ?>" loading="lazy" />
                        <?php endif; ?>
                    </div>
                    <div class="sc-blog-related-body">
                        <p class="sc-blog-related-tag"><?php echo esc_html( $card['tag'] ); ?></p>
                        <p class="sc-blog-related-card-title"><?php echo esc_html( $card['title'] ); ?></p>
                        <p class="sc-blog-related-read-time"><?php echo esc_html( $card['read_time'] ); ?></p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
