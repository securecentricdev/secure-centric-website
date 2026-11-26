<?php
/**
 * Render Template for Blog Layout Block
 *
 * @package SecureCentric
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$promo_title    = ! empty( $attributes['promoTitle'] ) ? $attributes['promoTitle'] : 'Not sure if you handle CUI?';
$promo_desc     = ! empty( $attributes['promoDesc'] ) ? $attributes['promoDesc'] : 'Find out before you spend on CMMC.';
$promo_btn_text = ! empty( $attributes['promoBtnText'] ) ? $attributes['promoBtnText'] : 'Book my free CUI session';
$promo_btn_url  = ! empty( $attributes['promoBtnUrl'] ) ? $attributes['promoBtnUrl'] : home_url( '/cui-session/' );

// Ensure promo button URL has full domain if relative
if ( strpos( $promo_btn_url, 'http' ) !== 0 ) {
    $promo_btn_url = home_url( $promo_btn_url );
}
?>
<section class="sc-blog-body-section" data-wp-block="secure-centric/blog-layout">
    <div class="sc-blog-layout-container">
        <!-- Sidebar Navigation & Promo (Desktop: Left, Mobile: Stacked Above) -->
        <aside class="sc-blog-sidebar" aria-label="Article navigation">
            <div class="sc-blog-sidebar-sticky">
                <p class="sc-blog-eyebrow">// ON THIS PAGE</p>
                <nav class="sc-blog-toc" id="scBlogToc" aria-label="On this page">
                    <a href="#takeaways" class="sc-toc-link">Key takeaways</a>
                    <a href="#where-cui-lives" class="sc-toc-link">Where does CUI live?</a>
                    <a href="#enclave" class="sc-toc-link">Enclave or whole company?</a>
                    <a href="#next" class="sc-toc-link">Do this next</a>
                    <a href="#faq" class="sc-toc-link">FAQ</a>
                </nav>

                <div class="sc-blog-sidebar-promo">
                    <p class="sc-promo-title"><?php echo esc_html( $promo_title ); ?></p>
                    <p class="sc-promo-desc"><?php echo esc_html( $promo_desc ); ?></p>
                    <a href="<?php echo esc_url( $promo_btn_url ); ?>" class="sc-promo-btn"><?php echo esc_html( $promo_btn_text ); ?></a>
                </div>
            </div>
        </aside>

        <!-- Main Article Content (InnerBlocks) -->
        <article class="sc-blog-article-content">
            <?php echo isset( $content ) ? $content : ''; ?>
        </article>
    </div>
</section>

<script>
(function() {
    // Dynamic Active Section Highlighting for Blog TOC
    function initBlogToc() {
        var links = document.querySelectorAll('.sc-toc-link');
        if (!links.length) return;

        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    var id = entry.target.getAttribute('id');
                    if (id) {
                        links.forEach(function(link) {
                            if (link.getAttribute('href') === '#' + id) {
                                link.classList.add('is-active');
                            } else {
                                link.classList.remove('is-active');
                            }
                        });
                    }
                }
            });
        }, {
            rootMargin: '-100px 0px -60% 0px',
            threshold: 0
        });

        links.forEach(function(link) {
            var targetId = link.getAttribute('href');
            if (targetId && targetId.indexOf('#') === 0 && targetId.length > 1) {
                var targetEl = document.querySelector(targetId);
                if (targetEl) observer.observe(targetEl);
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initBlogToc);
    } else {
        initBlogToc();
    }
})();
</script>
