<?php
/**
 * Render Template for Bullets Grid Block
 * Strictly matches demo/assets/js/app.js renderBullets
 *
 * @package SecureCentric
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$has_explicit_eyebrow = array_key_exists( 'eyebrow', $attributes );
$eyebrow = $has_explicit_eyebrow ? trim( str_replace( array( 'U0026', 'u0026' ), '&', (string) $attributes['eyebrow'] ) ) : '// CORE PRINCIPLES & INDICATORS';
$title    = ! empty( $attributes['title'] ) ? $attributes['title'] : 'Key Indicators & Symptoms';
$has_explicit_sub = array_key_exists( 'subtitle', $attributes );
$subtitle = $has_explicit_sub ? trim( (string) $attributes['subtitle'] ) : 'Observable symptoms and indicators that require immediate remediation.';

$bullets = array();
if ( ! empty( $attributes['bulletsData'] ) ) {
    $decoded = function_exists( 'sc_decode_block_json' ) ? sc_decode_block_json( $attributes['bulletsData'] ) : json_decode( str_replace( array( '\u0022', 'u0022' ), '"', $attributes['bulletsData'] ), true );
    if ( is_array( $decoded ) && ! empty( $decoded ) ) {
        $bullets = $decoded;
    }
}

if ( empty( $bullets ) ) {
    $t_lower = strtolower( $title );
    if ( false !== strpos( $t_lower, 'signs' ) || false !== strpos( $t_lower, 'need a cmmc consultant' ) ) {
        $bullets = array(
            array( 'title' => 'Unknown or Negative SPRS Score', 'desc' => 'Your DoD score is blank, stale, or below 0 in the Supplier Performance Risk System, disqualifying your company from upcoming awards.' ),
            array( 'title' => 'Generic Template SSP in Place', 'desc' => 'System Security Plan was downloaded from the internet without site-specific scoping, network topology maps, or evidence links.' ),
            array( 'title' => 'Unassigned POA&M Open Items', 'desc' => 'Corrective actions lack dedicated internal owners, realistic resource budgets, or committed 180-day milestone close dates.' ),
            array( 'title' => 'Urgent Prime Contractor Inquiries', 'desc' => 'Defense prime contractors (Lockheed, Boeing, Northrop, etc.) are issuing 30-day compliance verification questionnaires.' ),
            array( 'title' => 'DFARS 7021 Solicitation Clauses', 'desc' => 'Department of War bids explicitly mandate CMMC Level 2 certification prior to contract award, and no roadmap exists.' ),
            array( 'title' => 'No Internal Full-Time Security Lead', 'desc' => 'IT staff is overwhelmed managing day-to-day operations and needs expert external RPs to handle DoD documentation.' )
        );
    } elseif ( false !== strpos( $t_lower, 'level 2 requires' ) || false !== strpos( $t_lower, 'requires' ) ) {
        $bullets = array(
            array( 'title' => '110 NIST SP 800-171 Requirements', 'desc' => 'Rigorous operational implementation across all 14 security families, fulfilling all 320 assessment objectives in NIST SP 800-171A.' ),
            array( 'title' => 'Triennial Independent C3PAO Audit', 'desc' => 'Formal on-site and remote evaluation conducted by an Authorized Third-Party Assessment Organization accredited by the Cyber AB.' ),
            array( 'title' => 'Assessor-Ready System Security Plan', 'desc' => 'Detailed, defensible documentation detailing how every technical and physical safeguard operates inside your CUI boundary.' ),
            array( 'title' => 'Strict Time-Bound POA&M Rules', 'desc' => 'Plan of Action allowed only for eligible 1-point controls; high-weight (-5 and -3) controls must be 100% remediated prior to audit.' ),
            array( 'title' => 'Annual Executive SPRS Affirmation', 'desc' => 'Corporate executive must formally sign and submit an annual affirmation of continuing cybersecurity compliance.' )
        );
    } elseif ( false !== strpos( $t_lower, 'what we do for nist' ) || false !== strpos( $t_lower, 'nist sp 800-171' ) ) {
        $bullets = array(
            array( 'title' => 'Defensible SPRS Score Calculation', 'desc' => 'Accurate point calculations adhering strictly to DoD Assessment Methodology, eliminating False Claims Act liability.' ),
            array( 'title' => 'On-Site Facility & Network Scoping', 'desc' => 'Physical walkthroughs of server closets, manufacturing floors, and endpoints to draw enforceable CUI boundaries.' ),
            array( 'title' => 'Complete SSP & Policy Generation', 'desc' => 'Custom, assessor-grade System Security Plan and 14 operational security policies tailored directly to your team.' ),
            array( 'title' => 'Annual SPRS Maintenance & Reaffirmation', 'desc' => 'Ongoing compliance tracking to ensure annual corporate affirmations remain accurate as systems evolve.' )
        );
    } elseif ( false !== strpos( $t_lower, 'receive from' ) || false !== strpos( $t_lower, 'receive during' ) || false !== strpos( $t_lower, 'receive' ) ) {
        $bullets = array(
            array( 'title' => 'Defensible SPRS Scorecard & Findings Matrix', 'desc' => 'Line-by-line evaluation of all 110 requirements with weighted point deductions and risk priorities.' ),
            array( 'title' => 'CUI Flow Diagrams & Scoping Boundary Maps', 'desc' => 'Architectural schematics defining where CUI is received, stored, processed, and transmitted.' ),
            array( 'title' => 'Prioritized Remediation Roadmap & Budget', 'desc' => 'Sequenced action plan highlighting fast-turn fixes, required hardware/software tokens, and budget estimates.' ),
            array( 'title' => 'Assessor Evidence Collection Binder Index', 'desc' => 'Structured repository templates organizing screenshots, log exports, and policies for C3PAO evaluation.' )
        );
    } elseif ( false !== strpos( $t_lower, 'how we work' ) ) {
        $bullets = array(
            array( 'title' => 'Independent Advisory Only', 'desc' => 'We are Registered Provider Organizations (RPOs), not C3PAO assessors. We never audit the defense clients we advise.' ),
            array( 'title' => 'On Site by Default', 'desc' => 'Real cybersecurity scoping requires physical inspection of buildings, employee workstations, and air-gapped enclaves.' ),
            array( 'title' => 'Plain English, Zero FUD', 'desc' => 'We explain DoD requirements without cybersecurity jargon, fearmongering, or aggressive sales tactics.' ),
            array( 'title' => 'Practical Scope Minimization', 'desc' => 'Our primary objective is isolating your CUI so you only need to audit a fraction of your corporate network.' )
        );
    } else {
        $bullets = array(
            array( 'title' => 'Targeted Gap Identification', 'desc' => 'Audit Day verification ensuring every safeguard is operational and backed by dual evidence artifacts.' ),
            array( 'title' => 'Scope Isolation & Segmentation', 'desc' => 'Segregating CUI networks and servers to drastically minimize assessment boundary costs.' ),
            array( 'title' => 'Full Regulatory Defensibility', 'desc' => 'Policies, procedures, and implementation notes mapped directly to NIST SP 800-171A objectives.' ),
            array( 'title' => 'Continuous Compliance Management', 'desc' => 'Ongoing support to maintain audit readiness between triennial C3PAO evaluation cycles.' )
        );
    }
}

if ( function_exists( 'sc_clean_text' ) ) {
    $eyebrow  = sc_clean_text( $eyebrow );
    $title    = sc_clean_text( $title );
    $subtitle = function_exists( 'sc_clean_subtitle' ) ? sc_clean_subtitle( $subtitle ) : sc_clean_text( $subtitle );
    $bullets  = sc_clean_text( $bullets );
}

$variant  = ! empty( $attributes['variant'] ) ? $attributes['variant'] : 'standard';
$theme    = ! empty( $attributes['theme'] ) ? $attributes['theme'] : 'white';
$columns  = ! empty( $attributes['columns'] ) ? intval( $attributes['columns'] ) : 4;
$sec_theme = ( 'ice' === $theme ) ? 'section-ice' : ( ( 'midnight' === $theme ) ? 'section-midnight' : 'section-white' );
$is_dark   = ( 'midnight' === $theme );

$anchor = ! empty( $attributes['anchor'] ) ? $attributes['anchor'] : ( ! empty( $attributes['id'] ) ? $attributes['id'] : '' );
$anchor_attr = $anchor ? ' id="' . esc_attr( $anchor ) . '"' : '';

if ( 'slim-strip' === $variant ) :
?>
<section class="section-who-strip <?php echo esc_attr( $sec_theme ); ?> py-strip wp-block-inspect" data-wp-block="wp:group" data-wp-pattern="secure-centric/bullets-grid-strip"<?php echo $anchor_attr; ?>>
  <div class="site-container">
    <div class="who-strip-inner">
      <div class="who-strip-header">
        <?php if ( ! empty( $eyebrow ) ) : ?>
        <span class="section-eyebrow <?php echo $is_dark ? 'dark' : ''; ?>" style="margin-bottom: 4px;"><?php echo esc_html( $eyebrow ); ?></span>
        <?php endif; ?>
        <h3 class="who-strip-title" style="<?php echo $is_dark ? 'color: var(--color-white);' : 'color: var(--color-navy);'; ?>"><?php echo esc_html( $title ); ?></h3>
        <?php if ( ! empty( $subtitle ) ) : ?>
        <p class="who-strip-subtitle" style="<?php echo $is_dark ? 'color: var(--color-text-on-dark);' : 'color: var(--color-body-text);'; ?>"><?php echo esc_html( $subtitle ); ?></p>
        <?php endif; ?>
      </div>
      <div class="who-strip-grid col-<?php echo esc_attr( $columns ); ?>">
        <?php foreach ( $bullets as $b ) : ?>
          <?php
          $b_title = '';
          $b_desc  = '';
          if ( is_array( $b ) ) {
              $b_title = ! empty( $b['title'] ) ? $b['title'] : ( ! empty( $b['name'] ) ? $b['name'] : '' );
              $b_desc  = ! empty( $b['desc'] ) ? $b['desc'] : '';
          } elseif ( is_string( $b ) ) {
              $b_title = $b;
          }
          ?>
          <div class="who-strip-card <?php echo $is_dark ? 'card-dark' : 'card-white'; ?>">
            <div class="who-strip-icon-wrap">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
            </div>
            <div class="who-strip-content">
              <div class="who-strip-text" style="<?php echo $is_dark ? 'color: var(--color-white);' : 'color: var(--color-navy);'; ?>"><?php echo esc_html( $b_title ); ?></div>
              <?php if ( ! empty( $b_desc ) ) : ?>
                <div class="who-strip-desc" style="<?php echo $is_dark ? 'color: var(--color-text-on-dark);' : 'color: var(--color-body-text);'; ?>"><?php echo esc_html( $b_desc ); ?></div>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
<?php
return;
endif;
?>

<section class="<?php echo esc_attr( $sec_theme ); ?> py-section wp-block-inspect" data-wp-block="wp:group" data-wp-pattern="secure-centric/bullets-grid"<?php echo $anchor_attr; ?>>
  <div class="site-container">
    <div class="section-header-left" style="margin-bottom: 36px;">
      <?php if ( ! empty( $eyebrow ) ) : ?>
      <span class="section-eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
      <?php endif; ?>
      <h2 style="margin-bottom: 12px;"><?php echo esc_html( $title ); ?></h2>
      <p style="color: var(--color-body-text); font-size: 1.05rem;"><?php echo esc_html( $subtitle ); ?></p>
    </div>
    <div class="bullets-grid">
      <?php
      if ( ! function_exists( 'sc_get_bullet_svg_icon' ) ) {
          function sc_get_bullet_svg_icon( $title_str, $idx ) {
              $t = strtolower( (string) $title_str );
              if ( false !== strpos( $t, 'contractor' ) || false !== strpos( $t, 'factory' ) || false !== strpos( $t, 'manufactur' ) ) {
                  return '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"></path><path d="M17 18h1"></path><path d="M12 18h1"></path><path d="M7 18h1"></path></svg>';
              }
              if ( false !== strpos( $t, 'owner' ) || false !== strpos( $t, 'executive' ) || false !== strpos( $t, 'business' ) || false !== strpos( $t, 'budget' ) || false !== strpos( $t, 'cost' ) ) {
                  return '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>';
              }
              if ( false !== strpos( $t, 'it ' ) || false !== strpos( $t, 'manager' ) || false !== strpos( $t, 'server' ) || false !== strpos( $t, 'enclave' ) || false !== strpos( $t, 'network' ) || false !== strpos( $t, 'isolation' ) ) {
                  return '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="8" rx="2"></rect><rect x="2" y="13" width="20" height="8" rx="2"></rect><line x1="6" y1="7" x2="6.01" y2="7"></line><line x1="6" y1="17" x2="6.01" y2="17"></line></svg>';
              }
              if ( false !== strpos( $t, 'msp' ) || false !== strpos( $t, 'partner' ) || false !== strpos( $t, 'flow' ) || false !== strpos( $t, 'scoping' ) || false !== strpos( $t, 'boundary' ) ) {
                  return '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="3" width="6" height="5" rx="1"></rect><rect x="3" y="16" width="6" height="5" rx="1"></rect><rect x="15" y="16" width="6" height="5" rx="1"></rect><path d="M12 8v4"></path><path d="M6 16v-2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v2"></path></svg>';
              }
              if ( false !== strpos( $t, 'compliance' ) || false !== strpos( $t, 'ssp' ) || false !== strpos( $t, 'poa' ) || false !== strpos( $t, 'policy' ) || false !== strpos( $t, 'document' ) || false !== strpos( $t, 'score' ) || false !== strpos( $t, 'evidence' ) || false !== strpos( $t, 'sprs' ) ) {
                  return '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>';
              }
              if ( false !== strpos( $t, 'supplier' ) || false !== strpos( $t, 'supply' ) || false !== strpos( $t, 'vendor' ) || false !== strpos( $t, 'prime' ) ) {
                  return '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>';
              }
              $fallbacks = array(
                  '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="m9 12 2 2 4-4"></path></svg>',
                  '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="m9 12 2 2 4-4"></path></svg>',
                  '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>',
              );
              return $fallbacks[ $idx % count( $fallbacks ) ];
          }
      }
      ?>
      <?php foreach ( $bullets as $idx => $b ) : ?>
        <?php
        $b_title = '';
        $b_desc  = '';
        if ( is_array( $b ) ) {
            $b_title = ! empty( $b['title'] ) ? $b['title'] : ( ! empty( $b['name'] ) ? $b['name'] : '' );
            $b_desc  = ! empty( $b['desc'] ) ? $b['desc'] : '';
        } elseif ( is_string( $b ) ) {
            $b_title = $b;
        }
        ?>
        <div class="bullet-card">
          <div class="bullet-icon-wrap" aria-hidden="true">
            <?php echo sc_get_bullet_svg_icon( $b_title, $idx ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
          </div>
          <div class="bullet-card-body">
            <h4><?php echo esc_html( $b_title ); ?></h4>
            <?php if ( ! empty( $b_desc ) ) : ?>
              <p><?php echo esc_html( $b_desc ); ?></p>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
