<?php
/**
 * Render Template for Form Embed Block (Contact Split, Checklist Download, or Card Layout)
 * Strictly matches demo/assets/js/app.js renderContactSection & renderForm
 *
 * @package SecureCentric
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$layout     = ! empty( $attributes['layout'] ) ? $attributes['layout'] : '';
$title      = ! empty( $attributes['title'] ) ? $attributes['title'] : '';
$form_title = ! empty( $attributes['formTitle'] ) ? $attributes['formTitle'] : '';
$form_id    = ! empty( $attributes['formId'] ) ? (string) $attributes['formId'] : '';
$info_title = ! empty( $attributes['infoTitle'] ) ? $attributes['infoTitle'] : '';

// Current request URL for contextual detection
$current_url = isset( $_SERVER['REQUEST_URI'] ) ? strtolower( (string) $_SERVER['REQUEST_URI'] ) : '';

// Robust auto-detection of checklist download layout
$is_download_layout = (
    'download' === $layout ||
    'gated' === $layout ||
    '102' === $form_id ||
    false !== strpos( $current_url, '/checklist/' ) ||
    false !== strpos( $current_url, 'checklist' ) ||
    false !== stripos( $layout, 'download' ) ||
    ( ! empty( $title ) && false !== stripos( $title, 'download' ) ) ||
    ( ! empty( $title ) && false !== stripos( $title, 'checklist' ) ) ||
    ( ! empty( $form_title ) && false !== stripos( $form_title, 'download' ) ) ||
    ( ! empty( $form_title ) && false !== stripos( $form_title, 'checklist' ) ) ||
    ( ! empty( $info_title ) && false !== stripos( $info_title, 'checklist' ) ) ||
    ( ! empty( $info_title ) && false !== stripos( $info_title, 'download' ) )
);

if ( $is_download_layout ) :
    $eyebrow = isset( $attributes['eyebrow'] ) ? trim( str_replace( array( 'U0026', 'u0026' ), '&', $attributes['eyebrow'] ) ) : ( ! empty( $attributes['infoEyebrow'] ) ? $attributes['infoEyebrow'] : '// INSTANT RESOURCE ACCESS' );
    
    // Contextual Form Heading
    $heading = ! empty( $form_title ) ? $form_title : ( ! empty( $info_title ) ? $info_title : ( ! empty( $title ) && 'Book a 30-Minute Scoping Call' !== $title ? $title : 'Download the Compliance Checklist' ) );
    
    // Contextual Description
    $description = ! empty( $attributes['formSubtitle'] ) ? $attributes['formSubtitle'] : ( ! empty( $attributes['infoDesc'] ) ? $attributes['infoDesc'] : ( ! empty( $attributes['subtitle'] ) && false === stripos( $attributes['subtitle'], 'Bilateral NDA' ) ? $attributes['subtitle'] : 'Excel and PDF workbook delivered to your corporate email immediately.' ) );
    
    $doc_badge   = ! empty( $attributes['docBadge'] ) ? $attributes['docBadge'] : 'OFFICIAL DEFENSE CONTRACTOR WORKBOOK';
    $btn_text    = ( ! empty( $attributes['submitBtnText'] ) && 'Submit Discovery Call Request →' !== $attributes['submitBtnText'] && 'Contact our team' !== $attributes['submitBtnText'] ) ? $attributes['submitBtnText'] : 'Download Free Checklist →';
    $privacy_note= ! empty( $attributes['privacyNote'] ) ? $attributes['privacyNote'] : '🔒 Strictly confidential. No spam guarantee.';

    // Contextual Workbook Title for Document Mock Card
    $doc_title = ! empty( $attributes['docTitle'] ) ? $attributes['docTitle'] : '';
    if ( empty( $doc_title ) ) {
        if ( false !== strpos( $current_url, 'level-2' ) || false !== stripos( $heading, 'level 2' ) ) {
            $doc_title = 'The CMMC 2.0 Level 2 Compliance Checklist';
        } elseif ( false !== strpos( $current_url, 'unmarked' ) || false !== strpos( $current_url, 'cui' ) || false !== stripos( $heading, 'unmarked' ) ) {
            $doc_title = 'How to Detect Unmarked CUI Checklist';
        } elseif ( false !== strpos( $current_url, 'level-1' ) || false !== stripos( $heading, 'level 1' ) ) {
            $doc_title = 'The CMMC Level 1 Readiness Checklist';
        } else {
            $doc_title = 'CMMC Assessment Workbook';
        }
    }

    $doc_subnote = ! empty( $attributes['docSubnote'] ) ? $attributes['docSubnote'] : '';
    if ( empty( $doc_subnote ) ) {
        if ( false !== strpos( $current_url, 'level-2' ) || false !== stripos( $heading, 'level 2' ) ) {
            $doc_subnote = 'Includes: 110 Controls Matrix + SPRS Scoring Formulas';
        } elseif ( false !== strpos( $current_url, 'unmarked' ) ) {
            $doc_subnote = 'Includes: Unmarked CUI Flowchart + Document Marking Guide';
        } elseif ( false !== strpos( $current_url, 'level-1' ) ) {
            $doc_subnote = 'Includes: 15 Basic Safeguards + Evidence File Templates';
        } else {
            $doc_subnote = 'Includes: Excel Scoring Engine + PDF Field Manual';
        }
    }

    if ( function_exists( 'sc_clean_text' ) ) {
        $eyebrow      = sc_clean_text( $eyebrow );
        $heading      = sc_clean_text( $heading );
        $description  = sc_clean_text( $description );
        $doc_badge    = sc_clean_text( $doc_badge );
        $doc_title    = sc_clean_text( $doc_title );
        $doc_subnote  = sc_clean_text( $doc_subnote );
        $btn_text     = sc_clean_text( $btn_text );
        $privacy_note = sc_clean_text( $privacy_note );
    }

    $anchor = ! empty( $attributes['anchor'] ) ? $attributes['anchor'] : ( ! empty( $attributes['id'] ) ? $attributes['id'] : 'download-checklist' );
    $anchor_attr = $anchor ? ' id="' . esc_attr( $anchor ) . '"' : ' id="download-checklist"';
    ?>
    <section class="section-white py-section wp-block-inspect wp-pattern-inspect" 
             data-wp-block="wp:columns" 
             data-wp-pattern="secure-centric/gated-download-form"<?php echo $anchor_attr; ?>>
      <div class="site-container">
        <div style="display: grid; grid-template-columns: 1fr 1.2fr; gap: 40px; align-items: center;">
          <!-- Document Mock Card Column -->
          <div>
            <div class="doc-preview-mock" style="padding: 32px; background: #ffffff; border: 1.5px solid var(--color-border, #e2e8f0); border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
              <div class="doc-badge" style="display: inline-block; padding: 4px 10px; background: #EEF2F6; color: var(--color-navy, #0B192C); font-size: 0.6875rem; font-weight: 700; border-radius: 4px; letter-spacing: 0.05em; margin-bottom: 14px;"><?php echo esc_html( $doc_badge ); ?></div>
              <h3 style="font-size: 1.35rem; color: var(--color-navy, #0B192C); margin-bottom: 14px; font-weight: 700; line-height: 1.3;"><?php echo esc_html( $doc_title ); ?></h3>
              <div class="doc-skeleton-line" style="height: 8px; background: #E2E8F0; border-radius: 4px; margin-bottom: 8px; width: 100%;"></div>
              <div class="doc-skeleton-line short" style="height: 8px; background: #E2E8F0; border-radius: 4px; margin-bottom: 8px; width: 60%;"></div>
              <div class="doc-skeleton-line medium" style="height: 8px; background: #E2E8F0; border-radius: 4px; margin-bottom: 8px; width: 85%;"></div>
              <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid var(--color-border, #e2e8f0); font-size: 0.8125rem; color: var(--color-slate, #64748b);">
                <?php echo esc_html( $doc_subnote ); ?>
              </div>
            </div>
          </div>

          <!-- Form Column -->
          <div class="card-white" style="padding: 36px; border: 2px solid var(--color-soft-blue-line, #D6E4FF); border-radius: 12px; background: #ffffff; box-shadow: 0 4px 24px rgba(79, 107, 255, 0.07);">
            <?php if ( ! empty( $eyebrow ) ) : ?>
            <span class="section-eyebrow" style="font-size: 0.6875rem; font-weight: 700; letter-spacing: 0.08em; color: var(--color-electric-blue, #4F6BFF); text-transform: uppercase; margin-bottom: 8px; display: block;"><?php echo esc_html( $eyebrow ); ?></span>
            <?php endif; ?>
            <h3 style="margin-bottom: 10px; color: var(--color-navy, #0B192C); font-size: 1.5rem; font-weight: 700; line-height: 1.25;"><?php echo esc_html( $heading ); ?></h3>
            <p style="font-size: 0.875rem; color: var(--color-body-text, #334155); margin-bottom: 22px; line-height: 1.5;">
              <?php echo esc_html( $description ); ?>
            </p>
            <?php
            // Download form uses Forminator Form 102 by default
            $download_form_id = ! empty( $form_id ) ? $form_id : '102';
            if ( ! empty( $download_form_id ) && shortcode_exists( 'forminator_form' ) ) :
                echo do_shortcode( '[forminator_form id="' . esc_attr( $download_form_id ) . '"]' );
            else :
            ?>
            <form onsubmit="event.preventDefault(); alert('Checklist has been sent to your work email!');">
              <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px;">
                <input type="text" class="form-input" placeholder="Your Name" required />
                <input type="text" class="form-input" placeholder="Company Name" />
              </div>
              <div style="margin-bottom: 16px;">
                <input type="email" class="form-input" placeholder="Corporate Work Email" required />
              </div>
              <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                <?php echo esc_html( $btn_text ); ?>
              </button>
              <span style="font-size: 0.6875rem; color: var(--color-slate, #64748b); display: block; margin-top: 8px; text-align: center;">
                <?php echo esc_html( $privacy_note ); ?>
              </span>
            </form>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </section>

<?php elseif ( 'card' === $layout ) : ?>
  <!-- Card embed for inline / simple forms -->
  <div style="max-width: 680px; margin: 0 auto;">
    <div class="contact-form-card">
      <h3 style="margin-bottom: 8px; font-size: 1.4rem; color: var(--color-navy);"><?php echo esc_html( ! empty( $attributes['title'] ) ? $attributes['title'] : 'Get in Touch' ); ?></h3>
      <p style="font-size: 0.875rem; color: var(--color-slate); margin-bottom: 20px;">
        <?php echo esc_html( ! empty( $attributes['subtitle'] ) ? $attributes['subtitle'] : 'Submit your details below and a Registered Practitioner will follow up.' ); ?>
      </p>
      <?php 
      $card_form_id = ! empty( $form_id ) ? $form_id : '101';
      if ( ! empty( $card_form_id ) && shortcode_exists( 'forminator_form' ) ) : ?>
        <?php echo do_shortcode( '[forminator_form id="' . esc_attr( $card_form_id ) . '"]' ); ?>
      <?php else : ?>
        <form onsubmit="event.preventDefault(); alert('Thank you! Submitted.');">
          <div class="form-row-2">
            <div class="form-group" style="margin-bottom: 14px;">
              <label class="form-label">NAME*</label>
              <input type="text" name="name" class="form-input" placeholder="e.g. John Miller" required />
            </div>
            <div class="form-group" style="margin-bottom: 14px;">
              <label class="form-label">Company Name*</label>
              <input type="text" name="company" class="form-input" placeholder="e.g. Precision Aerospace LLC" required />
            </div>
          </div>
          <div class="form-row-2">
            <div class="form-group" style="margin-bottom: 14px;">
              <label class="form-label">Company Email*</label>
              <input type="email" name="email" class="form-input" placeholder="john@company.com" required />
            </div>
            <div class="form-group" style="margin-bottom: 14px;">
              <label class="form-label">Phone Number*</label>
              <input type="tel" name="phone" class="form-input" placeholder="(555) 000-0000" required />
            </div>
          </div>
          <div class="form-group" style="margin-bottom: 16px;">
            <label class="form-label">how can we help you*</label>
            <textarea name="message" class="form-textarea" rows="4" placeholder="Tell us about your upcoming contract renewals, DoD deadlines, or primary challenges with NIST SP 800-171." required></textarea>
          </div>
          <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
            <?php echo esc_html( ! empty( $attributes['submitBtnText'] ) ? $attributes['submitBtnText'] : 'Submit' ); ?>
          </button>
        </form>
      <?php endif; ?>
    </div>
  </div>

<?php else : ?>
  <!-- Split Discovery Form Layout (Contact Page) -->
  <?php
  $info_eyebrow = isset( $attributes['infoEyebrow'] ) ? trim( $attributes['infoEyebrow'] ) : '// DIRECT ENGAGEMENT';
  $info_title     = ! empty( $attributes['infoTitle'] ) ? $attributes['infoTitle'] : 'Direct Access to Registered Practitioners';
  $info_desc      = ! empty( $attributes['infoDesc'] ) ? $attributes['infoDesc'] : "Every discovery call is led directly by an accredited Cyber AB Registered Practitioner (RP), not a generalist salesperson. We review your contract's DFARS 252.204-7012 clauses and help determine your exact scoping boundaries.";
  $phone          = ! empty( $attributes['phone'] ) ? $attributes['phone'] : '(323) 410-5941';
  $phone_hours    = ! empty( $attributes['phoneHours'] ) ? $attributes['phoneHours'] : 'Mon – Fri: 8:00 AM – 6:00 PM PT';
  $email          = ! empty( $attributes['email'] ) ? $attributes['email'] : 'info@secure-centric.com';
  $email_note     = ! empty( $attributes['emailNote'] ) ? $attributes['emailNote'] : 'PGP encryption available upon request';
  $location       = ! empty( $attributes['location'] ) ? $attributes['location'] : 'Los Angeles, California';
  $location_note  = ! empty( $attributes['locationNote'] ) ? $attributes['locationNote'] : 'On-site facility assessments delivered nationwide';
  $steps_title    = ! empty( $attributes['stepsTitle'] ) ? $attributes['stepsTitle'] : 'What Happens After You Request a Call:';
  
  $steps = array();
  if ( ! empty( $attributes['stepsData'] ) ) {
      $decoded = function_exists( 'sc_decode_block_json' ) ? sc_decode_block_json( $attributes['stepsData'] ) : json_decode( str_replace( array( '\u0022', 'u0022' ), '"', $attributes['stepsData'] ), true );
      if ( is_array( $decoded ) && ! empty( $decoded ) ) {
          $steps = $decoded;
      }
  }
  if ( empty( $steps ) ) {
      $steps = array(
          array(
              'title' => 'Mutual NDA Execution:',
              'desc'  => 'We sign a standard bilateral NDA within 2 business hours before discussing any contract details.'
          ),
          array(
              'title' => '30-Min Scoping Assessment:',
              'desc'  => 'We review CUI boundary requirements, your target level (Level 1 vs 2), and existing SPRS scores.'
          ),
          array(
              'title' => 'Clear Fixed-Scope Roadmap:',
              'desc'  => 'You receive a written action plan detailing exact deliverables, milestones, and timeline.'
          )
      );
  }

  $contact_form_title    = ! empty( $attributes['formTitle'] ) ? $attributes['formTitle'] : ( ! empty( $attributes['title'] ) ? $attributes['title'] : 'Get in touch' );
  $contact_form_subtitle = ! empty( $attributes['formSubtitle'] ) ? $attributes['formSubtitle'] : ( ! empty( $attributes['subtitle'] ) ? $attributes['subtitle'] : 'Tell us a little about your company and our team will reach out.' );
  $submit_btn            = ! empty( $attributes['submitBtnText'] ) ? $attributes['submitBtnText'] : 'Contact our team';
  $privacy_note          = ! empty( $attributes['privacyNote'] ) ? $attributes['privacyNote'] : 'We never share your details.';
  $contact_form_id       = ! empty( $attributes['formId'] ) ? $attributes['formId'] : '101';

  if ( function_exists( 'sc_clean_text' ) ) {
      $info_eyebrow          = sc_clean_text( $info_eyebrow );
      $info_title            = sc_clean_text( $info_title );
      $info_desc             = sc_clean_text( $info_desc );
      $steps_title           = sc_clean_text( $steps_title );
      $steps                 = sc_clean_text( $steps );
      $contact_form_title    = sc_clean_text( $contact_form_title );
      $contact_form_subtitle = sc_clean_text( $contact_form_subtitle );
      $submit_btn            = sc_clean_text( $submit_btn );
      $privacy_note          = sc_clean_text( $privacy_note );
  }

  $anchor = ! empty( $attributes['anchor'] ) ? $attributes['anchor'] : ( ! empty( $attributes['id'] ) ? $attributes['id'] : '' );
  $anchor_attr = $anchor ? ' id="' . esc_attr( $anchor ) . '"' : '';
  ?>
  <section class="section-ice py-section wp-block-inspect wp-pattern-inspect" 
           data-wp-block="wp:columns" 
           data-wp-pattern="secure-centric/contact-form-split"<?php echo $anchor_attr; ?>>
    <div class="site-container">
      <div class="contact-grid-split">
        <!-- Left Info Column (Text Beside Form) -->
        <div class="contact-info-panel">
          <?php if ( ! empty( $info_eyebrow ) ) : ?>
            <span class="section-eyebrow"><?php echo esc_html( $info_eyebrow ); ?></span>
          <?php endif; ?>
          <h1 style="margin-bottom: 16px; font-size: clamp(1.85rem, 3vw, 2.35rem); color: var(--color-navy); line-height: 1.25;"><?php echo esc_html( $info_title ); ?></h1>
          <p style="color: var(--color-body-text); margin-bottom: 24px; line-height: 1.6;">
            <?php echo esc_html( $info_desc ); ?>
          </p>

          <div class="contact-card-box">
            <h4 style="margin-bottom: 14px; font-size: 1.05rem;">Direct Contractor Inquiries</h4>
            <div style="display: flex; flex-direction: column; gap: 14px; font-size: 0.9375rem;">
              <div style="display: flex; gap: 12px; align-items: center;">
                <span style="font-size: 1.25rem;">📞</span>
                <div>
                  <b style="color: var(--color-navy);">Phone:</b>
                  <div><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9]/', '', $phone ) ); ?>" style="color: var(--color-electric-blue); font-weight: 600;"><?php echo esc_html( $phone ); ?></a></div>
                  <small style="color: var(--color-slate);"><?php echo esc_html( $phone_hours ); ?></small>
                </div>
              </div>
              <div style="display: flex; gap: 12px; align-items: center;">
                <span style="font-size: 1.25rem;">✉️</span>
                <div>
                  <b style="color: var(--color-navy);">Confidential Email:</b>
                  <div><a href="mailto:<?php echo esc_attr( $email ); ?>" style="color: var(--color-electric-blue); font-weight: 600;"><?php echo esc_html( $email ); ?></a></div>
                  <small style="color: var(--color-slate);"><?php echo esc_html( $email_note ); ?></small>
                </div>
              </div>
              <div style="display: flex; gap: 12px; align-items: center;">
                <span style="font-size: 1.25rem;">📍</span>
                <div>
                  <b style="color: var(--color-navy);">Location & Coverage:</b>
                  <div><?php echo esc_html( $location ); ?></div>
                  <small style="color: var(--color-slate);"><?php echo esc_html( $location_note ); ?></small>
                </div>
              </div>
            </div>
          </div>

          <?php if ( ! empty( $attributes['showSteps'] ) ) : ?>
            <div style="margin-top: 32px; border-top: 1px solid var(--color-border); padding-top: 24px;">
              <h4 style="font-size: 1.15rem; color: var(--color-navy); margin-bottom: 16px;"><?php echo esc_html( $steps_title ); ?></h4>
              <div style="display: flex; flex-direction: column; gap: 16px;">
                <?php foreach ( $steps as $i => $s ) : ?>
                  <div style="display: flex; gap: 12px; align-items: flex-start;">
                    <span style="background: var(--color-electric-blue); color: #fff; width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: bold; flex-shrink: 0; margin-top: 2px;"><?php echo $i + 1; ?></span>
                    <div>
                      <b style="color: var(--color-navy); font-size: 0.95rem; display: block; margin-bottom: 2px;"><?php echo esc_html( $s['title'] ); ?></b>
                      <span style="color: var(--color-slate); font-size: 0.85rem; line-height: 1.4; display: block;"><?php echo esc_html( $s['desc'] ); ?></span>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endif; ?>
        </div>

        <!-- Right Form Column -->
        <div>
          <div class="contact-form-card">
            <h3 style="margin-bottom: 8px; font-size: 1.75rem; font-weight: 700; color: var(--color-navy);"><?php echo esc_html( $contact_form_title ); ?></h3>
            <p style="font-size: 0.9375rem; color: var(--color-slate); margin-bottom: 24px; line-height: 1.5;">
              <?php echo esc_html( $contact_form_subtitle ); ?>
            </p>
            <?php
            $discovery_form_id = ! empty( $contact_form_id ) ? $contact_form_id : '101';
            if ( ! empty( $discovery_form_id ) && shortcode_exists( 'forminator_form' ) ) :
                echo do_shortcode( '[forminator_form id="' . esc_attr( $discovery_form_id ) . '"]' );
            else :
            ?>
            <form onsubmit="event.preventDefault(); alert('Request submitted successfully!');">
              <div class="form-row-2">
                <div class="form-group" style="margin-bottom: 16px;">
                  <label class="form-label">Full name *</label>
                  <input type="text" name="name" class="form-input" required />
                </div>
                <div class="form-group" style="margin-bottom: 16px;">
                  <label class="form-label">Company name *</label>
                  <input type="text" name="company" class="form-input" required />
                </div>
              </div>
              <div class="form-row-2">
                <div class="form-group" style="margin-bottom: 16px;">
                  <label class="form-label">Company email *</label>
                  <input type="email" name="email" class="form-input" required />
                </div>
                <div class="form-group" style="margin-bottom: 16px;">
                  <label class="form-label">Phone</label>
                  <input type="tel" name="phone" class="form-input" />
                </div>
              </div>
              <div class="form-group" style="margin-bottom: 16px;">
                <label class="form-label">How can we help? *</label>
                <select name="help" class="form-input" required>
                  <option value="">Select</option>
                  <option value="CMMC Level 1">1. CMMC Level 1</option>
                  <option value="CMMC Level 2">2. CMMC Level 2</option>
                  <option value="NIST SP 800-171 compliance">3. NIST SP 800-171 compliance</option>
                  <option value="Gap or mock assessment">4. Gap or mock assessment</option>
                  <option value="Enclave support or GCC High migration">5. Enclave support or GCC High migration</option>
                  <option value="Support after my CMMC assessment">6. Support after my CMMC assessment</option>
                  <option value="Not sure if we handle CUI">7. Not sure if we handle CUI</option>
                  <option value="Something else">8. Something else</option>
                </select>
              </div>
              <div class="form-group" style="margin-bottom: 20px;">
                <label class="form-label">Message</label>
                <textarea name="message" class="form-textarea" rows="3" placeholder="Anything we should know (optional)"></textarea>
              </div>
              <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                <?php echo esc_html( $submit_btn ); ?>
              </button>
              <span style="font-size: 0.75rem; color: var(--color-slate); display: block; margin-top: 10px; text-align: center;">
                <?php echo esc_html( $privacy_note ); ?>
              </span>
            </form>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </section>
<?php endif; ?>
