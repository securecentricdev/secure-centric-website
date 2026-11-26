<?php
/**
 * Render Template for Resources: Hero & Filter Bar
 *
 * @package SecureCentric
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$breadcrumb_home    = isset( $attributes['breadcrumbHome'] ) ? trim( (string) $attributes['breadcrumbHome'] ) : '';
$breadcrumb_current = isset( $attributes['breadcrumbCurrent'] ) ? trim( (string) $attributes['breadcrumbCurrent'] ) : '';
$eyebrow            = isset( $attributes['eyebrow'] ) ? trim( (string) $attributes['eyebrow'] ) : '';
$title              = isset( $attributes['title'] ) ? trim( (string) $attributes['title'] ) : '';
$description        = isset( $attributes['description'] ) ? trim( (string) $attributes['description'] ) : '';
$tab_all_label      = isset( $attributes['tabAllLabel'] ) ? trim( (string) $attributes['tabAllLabel'] ) : '';

$dynamic_tabs = function_exists( 'sc_resources_collect_tabs' ) ? sc_resources_collect_tabs() : array();
$unique_id    = 'sc-res-hero-' . wp_unique_id();
?>

<div id="<?php echo esc_attr( $unique_id ); ?>" class="sc-res-hero-block wp-block-inspect" data-wp-block="secure-centric/resources-hero">
  <section class="res-hero">
    <div class="res-hero-inner">
      <?php if ( '' !== $breadcrumb_home || '' !== $breadcrumb_current ) : ?>
        <div class="res-crumb">
          <?php if ( '' !== $breadcrumb_home ) : ?>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( strtoupper( $breadcrumb_home ) ); ?></a>
          <?php endif; ?>
          <?php if ( '' !== $breadcrumb_home && '' !== $breadcrumb_current ) : ?>
            <span class="sep">/</span>
          <?php endif; ?>
          <?php if ( '' !== $breadcrumb_current ) : ?>
            <span class="curr"><?php echo esc_html( strtoupper( $breadcrumb_current ) ); ?></span>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <?php if ( '' !== $eyebrow ) : ?>
        <span class="res-eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
      <?php endif; ?>

      <?php if ( '' !== $title ) : ?>
        <h1 class="res-title"><?php echo esc_html( $title ); ?></h1>
      <?php endif; ?>

      <?php if ( '' !== $description ) : ?>
        <p class="res-lede"><?php echo esc_html( $description ); ?></p>
      <?php endif; ?>

      <?php if ( '' !== $tab_all_label || ! empty( $dynamic_tabs ) ) : ?>
        <div class="res-tabs" role="group" aria-label="Filter resources">
          <?php if ( '' !== $tab_all_label ) : ?>
            <button class="res-tab-btn" type="button" data-filter="all" aria-pressed="true">
              <?php echo esc_html( $tab_all_label ); ?>
            </button>
          <?php endif; ?>
          <?php foreach ( $dynamic_tabs as $tab ) : ?>
            <button class="res-tab-btn" type="button" data-filter="<?php echo esc_attr( $tab['id'] ); ?>" aria-pressed="false">
              <?php echo esc_html( $tab['label'] ); ?> <b><?php echo esc_html( $tab['count'] ); ?></b>
            </button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>
</div>

<?php if ( ! is_admin() ) : ?>
<script>
(function() {
  const heroRoot = document.getElementById('<?php echo esc_js( $unique_id ); ?>');
  if (!heroRoot) return;

  function initResourcesFilter() {
    const tabsContainer = heroRoot.querySelector('.res-tabs');
    const sections = Array.from(document.querySelectorAll('.res-sec[data-res-sec]'));
    if (!tabsContainer || sections.length === 0) return;

    // Auto-sync any section rendered on the page that doesn't yet have a bulb
    sections.forEach(function(sec) {
      const slug = sec.getAttribute('data-res-sec');
      const label = sec.getAttribute('data-res-label');
      const count = sec.getAttribute('data-res-count');
      if (!slug || !label) return;
      if (!tabsContainer.querySelector('.res-tab-btn[data-filter="' + slug + '"]')) {
        const btn = document.createElement('button');
        btn.className = 'res-tab-btn';
        btn.type = 'button';
        btn.setAttribute('data-filter', slug);
        btn.setAttribute('aria-pressed', 'false');
        btn.textContent = label + ' ';
        if (count !== null && count !== '') {
          const b = document.createElement('b');
          b.textContent = count;
          btn.appendChild(b);
        }
        tabsContainer.appendChild(btn);
      }
    });

    const tabs = Array.from(tabsContainer.querySelectorAll('.res-tab-btn'));

    function applyFilter(filter) {
      tabs.forEach(function(btn) {
        const match = (btn.getAttribute('data-filter') === filter);
        btn.setAttribute('aria-pressed', match ? 'true' : 'false');
      });

      sections.forEach(function(sec) {
        const secType = sec.getAttribute('data-res-sec');
        if (filter === 'all' || secType === filter) {
          sec.style.display = '';
          sec.style.opacity = '1';
          sec.style.transform = 'translateY(0)';
        } else {
          sec.style.display = 'none';
        }
      });
    }

    tabs.forEach(function(btn) {
      btn.addEventListener('click', function() {
        const f = this.getAttribute('data-filter');
        applyFilter(f);
        if (history.replaceState) {
          history.replaceState(null, null, f === 'all' ? window.location.pathname : '#' + f);
        }
      });
    });

    if (window.location.hash) {
      const hash = window.location.hash.replace('#', '').replace('-sec', '');
      const hasMatch = sections.some(function(sec) { return sec.getAttribute('data-res-sec') === hash; });
      if (hasMatch) {
        applyFilter(hash);
      }
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initResourcesFilter);
  } else {
    initResourcesFilter();
  }
})();
</script>
<?php endif; ?>
