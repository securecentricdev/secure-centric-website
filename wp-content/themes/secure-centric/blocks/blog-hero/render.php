<?php
/**
 * Render Template for Blog Hero Block
 *
 * @package SecureCentric
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$category      = ! empty( $attributes['category'] ) ? $attributes['category'] : 'Learn from our CMMC experts';
$title         = ! empty( $attributes['title'] ) ? $attributes['title'] : get_the_title();
$excerpt       = ! empty( $attributes['excerpt'] ) ? $attributes['excerpt'] : '';
$btn_text      = ! empty( $attributes['btnText'] ) ? $attributes['btnText'] : 'Read the article';
$btn_url       = ! empty( $attributes['btnUrl'] ) ? $attributes['btnUrl'] : '#takeaways';
$cover_url     = ! empty( $attributes['coverUrl'] ) ? $attributes['coverUrl'] : get_the_post_thumbnail_url( get_the_ID(), 'full' );
$cover_alt     = ! empty( $attributes['coverAlt'] ) ? $attributes['coverAlt'] : esc_attr( $title );
$author_name   = ! empty( $attributes['authorName'] ) ? $attributes['authorName'] : 'Jake Celler';
$author_title  = ! empty( $attributes['authorTitle'] ) ? $attributes['authorTitle'] : 'Lead CMMC Registered Practitioner';
$author_handle = ! empty( $attributes['authorHandle'] ) ? $attributes['authorHandle'] : '@Secure-Centric';
$author_url    = ! empty( $attributes['authorUrl'] ) ? $attributes['authorUrl'] : home_url( '/about/' );
$author_photo  = ! empty( $attributes['authorPhoto'] ) ? $attributes['authorPhoto'] : '';
$post_date     = ! empty( $attributes['postDate'] ) ? $attributes['postDate'] : get_the_date( 'M j, Y' );
$read_time     = ! empty( $attributes['readTime'] ) ? $attributes['readTime'] : '7 min read';
?>
<section class="sc-blog-hero sc-dark" data-wp-block="secure-centric/blog-hero">
    <div class="sc-blog-hero-inner">
        <?php if ( ! empty( $category ) ) : ?>
            <p class="sc-blog-hero-category"><?php echo esc_html( $category ); ?></p>
        <?php endif; ?>

        <div class="sc-blog-hero-grid">
            <!-- Cover Image Column (Desktop: Right) -->
            <div class="sc-blog-hero-cover-col">
                <figure class="sc-blog-cover-wrapper" style="margin: 0;">
                    <?php if ( ! empty( $cover_url ) ) : ?>
                        <img src="<?php echo esc_url( $cover_url ); ?>" alt="<?php echo esc_attr( $cover_alt ); ?>" class="sc-blog-cover-img" loading="eager" />
                    <?php else : ?>
                        <div class="sc-blog-cover-placeholder">
                            <svg aria-hidden="true" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#1EC8F0" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin: 0 auto; display: block;">
                                <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                                <circle cx="9" cy="10" r="2"></circle>
                                <path d="M21 16l-5-5-9 9"></path>
                            </svg>
                            <p style="margin: 10px 0 0; font-size: 15px; color: #C9D1E6; font-weight: 600;">Blog cover image</p>
                            <p style="margin: 4px 0 0; font-size: 12px; color: #8F99B8;">Real site photo, diagram or branded graphic (16:9 ratio).</p>
                        </div>
                    <?php endif; ?>
                </figure>
            </div>

            <!-- Content Column (Desktop: Left) -->
            <div class="sc-blog-hero-content-col">
                <h1 class="sc-blog-hero-title"><?php echo esc_html( $title ); ?></h1>

                <?php if ( ! empty( $excerpt ) ) : ?>
                    <p class="sc-blog-hero-excerpt"><?php echo esc_html( $excerpt ); ?></p>
                <?php endif; ?>

                <?php if ( ! empty( $btn_text ) ) : ?>
                    <div>
                        <a href="<?php echo esc_attr( $btn_url ); ?>" class="sc-blog-read-btn"><?php echo esc_html( $btn_text ); ?></a>
                    </div>
                <?php endif; ?>

                <!-- Author Meta Block -->
                <div class="sc-blog-hero-author">
                    <div class="sc-blog-author-avatar-wrap">
                        <?php if ( ! empty( $author_photo ) ) : ?>
                            <img src="<?php echo esc_url( $author_photo ); ?>" alt="<?php echo esc_attr( $author_name ); ?>" class="sc-blog-author-avatar-img" />
                        <?php else : ?>
                            <svg aria-hidden="true" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#8F99B8" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="8" r="4"></circle>
                                <path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"></path>
                            </svg>
                        <?php endif; ?>
                    </div>
                    <div>
                        <p class="sc-blog-author-name"><?php echo esc_html( $author_name ); ?></p>
                        <p class="sc-blog-author-title"><?php echo esc_html( $author_title ); ?></p>
                        <a href="<?php echo esc_url( $author_url ); ?>" class="sc-blog-author-handle"><?php echo esc_html( $author_handle ); ?></a>
                        <p class="sc-blog-meta-line"><?php echo esc_html( $post_date ); ?> · <?php echo esc_html( $read_time ); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
