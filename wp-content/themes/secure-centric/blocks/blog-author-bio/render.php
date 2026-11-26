<?php
/**
 * Render Template for Blog Author Bio Block
 *
 * @package SecureCentric
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$eyebrow       = ! empty( $attributes['eyebrow'] ) ? $attributes['eyebrow'] : '// ABOUT THE AUTHOR';
$name          = ! empty( $attributes['name'] ) ? $attributes['name'] : 'Jake Celler';
$initials      = ! empty( $attributes['initials'] ) ? $attributes['initials'] : 'JC';
$photo_url     = ! empty( $attributes['photoUrl'] ) ? $attributes['photoUrl'] : '';
$role          = ! empty( $attributes['role'] ) ? $attributes['role'] : 'Lead CMMC Practitioner · Cyber AB Registered Practitioner (RP)';
$bio           = ! empty( $attributes['bio'] ) ? $attributes['bio'] : 'Over a decade of defense industrial base compliance experience. Jake guides defense contractors through boundary scoping, enclave design, on-site walkthroughs, and assessor-ready System Security Plans (SSP).';
$linkedin_url  = ! empty( $attributes['linkedinUrl'] ) ? $attributes['linkedinUrl'] : 'https://www.linkedin.com/company/secure-centric/';
$more_posts    = ! empty( $attributes['morePostsUrl'] ) ? $attributes['morePostsUrl'] : home_url( '/blog/' );

if ( strpos( $more_posts, 'http' ) !== 0 ) {
    $more_posts = home_url( $more_posts );
}

$name_parts  = explode( ' ', $name );
$first_name  = isset( $name_parts[0] ) ? $name_parts[0] : 'Author';
?>
<div class="sc-blog-author-bio-card" data-wp-block="secure-centric/blog-author-bio">
    <div class="sc-blog-bio-avatar" aria-hidden="true">
        <?php if ( ! empty( $photo_url ) ) : ?>
            <img src="<?php echo esc_url( $photo_url ); ?>" alt="<?php echo esc_attr( $name ); ?>" />
        <?php else : ?>
            <span><?php echo esc_html( $initials ); ?></span>
        <?php endif; ?>
    </div>
    <div class="sc-blog-bio-content">
        <p class="sc-blog-eyebrow" style="margin: 0;"><?php echo esc_html( $eyebrow ); ?></p>
        <p class="sc-blog-bio-name"><?php echo esc_html( $name ); ?></p>
        <p class="sc-blog-bio-role"><?php echo esc_html( $role ); ?></p>
        <p class="sc-blog-bio-desc"><?php echo esc_html( $bio ); ?></p>
        <div class="sc-blog-bio-links">
            <?php if ( ! empty( $linkedin_url ) ) : ?>
                <a href="<?php echo esc_url( $linkedin_url ); ?>" target="_blank" rel="noopener noreferrer">LinkedIn ↗</a>
            <?php endif; ?>
            <?php if ( ! empty( $more_posts ) ) : ?>
                <a href="<?php echo esc_url( $more_posts ); ?>">More articles by <?php echo esc_html( $first_name ); ?> &rarr;</a>
            <?php endif; ?>
        </div>
    </div>
</div>
