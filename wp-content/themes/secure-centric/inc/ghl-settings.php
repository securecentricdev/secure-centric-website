<?php
/**
 * GoHighLevel Webhook Settings & Field Mapping Admin UI
 * Provides a centralized admin panel to manage Webhook URLs, edit Forminator forms,
 * and selectively toggle which payload fields are transmitted to GoHighLevel.
 *
 * @package SecureCentric
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Field Definitions for Flow 4 (Contact Us Form - Forminator Form 101)
 *
 * @return array
 */
function sc_get_flow4_field_definitions() {
    return array(
        'name' => array(
            'label'       => __( 'Full Name / Contact Name', 'secure-centric' ),
            'keys'        => array( 'first_name', 'last_name', 'name', 'Name', 'full_name' ),
            'description' => __( 'First name, last name, and full contact name.', 'secure-centric' ),
        ),
        'email' => array(
            'label'       => __( 'Email Address', 'secure-centric' ),
            'keys'        => array( 'email', 'Email' ),
            'description' => __( 'Lead email address (sent as email and Email).', 'secure-centric' ),
        ),
        'phone' => array(
            'label'       => __( 'Phone Number', 'secure-centric' ),
            'keys'        => array( 'phone', 'Phone', 'phoneNumber', 'phone_number', 'contact_phone', 'phone-1' ),
            'description' => __( 'E.164 formatted phone number with standard GHL aliases.', 'secure-centric' ),
        ),
        'company' => array(
            'label'       => __( 'Company Name', 'secure-centric' ),
            'keys'        => array( 'company_name', 'Company', 'Company_Name' ),
            'description' => __( 'Organization or defense contractor company name.', 'secure-centric' ),
        ),
        'how_can_we_help' => array(
            'label'       => __( 'How Can We Help? / Inquiry Type (Radio/Dropdown)', 'secure-centric' ),
            'keys'        => array(
                'how_can_we_help',
                'How_can_we_help',
                'how can we help',
                'How can we help',
                'How can we help?',
                'How Can We Help',
                'how_can_we_help_?',
                'how_can_we_help_value',
                'how_can_we_help_label',
                'how_can_we_help_slug',
                'how_can_we_help_key',
                'service',
                'service_requested',
                'service_interested',
                'inquiry_type',
                'select-1',
            ),
            'description' => __( 'Consolidates all 16 repeating aliases for the selected service dropdown. If unselected, NONE of these values are sent.', 'secure-centric' ),
        ),
        'message' => array(
            'label'       => __( 'Contact Form Message', 'secure-centric' ),
            'keys'        => array( 'message', 'Message', 'contact_form_message', 'contact_message', 'textarea-1' ),
            'description' => __( 'Inquiry text entered by the user in the message textarea.', 'secure-centric' ),
        ),
        'notes' => array(
            'label'       => __( 'Combined Notes / Summary', 'secure-centric' ),
            'keys'        => array( 'notes', 'Notes', 'note', 'contact_note', 'contact_form_notes', 'contact_us_form_notes', 'description' ),
            'description' => __( 'Summary formatted for CRM contact notes combining service selected and message.', 'secure-centric' ),
        ),
        'form_meta' => array(
            'label'       => __( 'Form ID & Form Name', 'secure-centric' ),
            'keys'        => array( 'form_id', 'form_name', 'entry_id' ),
            'description' => __( 'Forminator form ID (101), form title, and entry submission ID.', 'secure-centric' ),
        ),
        'attribution' => array(
            'label'       => __( 'Source, Referrer URL & Timestamp', 'secure-centric' ),
            'keys'        => array( 'source', 'page_url', 'submitted_at' ),
            'description' => __( 'Attribution metadata: source name, referring page URL, and ISO timestamp.', 'secure-centric' ),
        ),
        'tags' => array(
            'label'       => __( 'Contact Tags', 'secure-centric' ),
            'keys'        => array( 'tags' ),
            'description' => __( 'Default GHL tags: source - website, website - lead - contact-form.', 'secure-centric' ),
        ),
        'raw_fields' => array(
            'label'       => __( 'Raw Fields Dump', 'secure-centric' ),
            'keys'        => array( 'raw_fields' ),
            'description' => __( 'Direct raw array of Forminator submitted field data.', 'secure-centric' ),
        ),
    );
}

/**
 * Field Definitions for Flow 3 (Lead Magnet & Checklists - Forminator Form 102)
 *
 * @return array
 */
function sc_get_flow3_field_definitions() {
    return array(
        'name' => array(
            'label'       => __( 'Full Name / Contact Name', 'secure-centric' ),
            'keys'        => array( 'first_name', 'last_name', 'name' ),
            'description' => __( 'First name, last name, and full contact name.', 'secure-centric' ),
        ),
        'email' => array(
            'label'       => __( 'Email Address', 'secure-centric' ),
            'keys'        => array( 'email' ),
            'description' => __( 'Lead email address.', 'secure-centric' ),
        ),
        'company' => array(
            'label'       => __( 'Company Name', 'secure-centric' ),
            'keys'        => array( 'company_name' ),
            'description' => __( 'Company name.', 'secure-centric' ),
        ),
        'phone' => array(
            'label'       => __( 'Phone Number', 'secure-centric' ),
            'keys'        => array( 'phone' ),
            'description' => __( 'Phone number.', 'secure-centric' ),
        ),
        'checklist_name' => array(
            'label'       => __( 'Checklist / Document Name', 'secure-centric' ),
            'keys'        => array(
                'lead_magnet_name',
                'checklist_name',
                'checklist_downloaded',
                'downloaded_checklist',
                'which_checklist',
                'resource_name',
            ),
            'description' => __( 'Consolidates all repeating aliases identifying which checklist was requested (Level 2, Unmarked CUI, Level 1, etc.).', 'secure-centric' ),
        ),
        'resource_url' => array(
            'label'       => __( 'Resource / PDF Download URL', 'secure-centric' ),
            'keys'        => array( 'resource_url', 'file_url' ),
            'description' => __( 'Direct link to the requested checklist PDF.', 'secure-centric' ),
        ),
        'activity_action' => array(
            'label'       => __( 'Activity Type & Last Action', 'secure-centric' ),
            'keys'        => array( 'activity_type', 'last_website_action' ),
            'description' => __( 'Sets activity_type to resource_download and last_website_action to Resource Download.', 'secure-centric' ),
        ),
        'notes' => array(
            'label'       => __( 'Notes / Download Summary', 'secure-centric' ),
            'keys'        => array( 'notes' ),
            'description' => __( 'Summary of document downloaded, PDF file URL, and source page link.', 'secure-centric' ),
        ),
        'form_id' => array(
            'label'       => __( 'Form ID (102)', 'secure-centric' ),
            'keys'        => array( 'form_id' ),
            'description' => __( 'Transmits form_id = 102 for GHL branching conditions.', 'secure-centric' ),
        ),
        'utm' => array(
            'label'       => __( 'UTM Tracking Parameters', 'secure-centric' ),
            'keys'        => array( 'utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term' ),
            'description' => __( 'Campaign attribution captured from the URL query string.', 'secure-centric' ),
        ),
        'attribution' => array(
            'label'       => __( 'Source, Page URL & Timestamp', 'secure-centric' ),
            'keys'        => array( 'source', 'source_page_url', 'submitted_at' ),
            'description' => __( 'Source attribution and submission timestamp.', 'secure-centric' ),
        ),
        'tags' => array(
            'label'       => __( 'Tags', 'secure-centric' ),
            'keys'        => array( 'tags' ),
            'description' => __( 'Website source tag and specific lead magnet tag.', 'secure-centric' ),
        ),
    );
}

/**
 * Field Definitions for Flow 1 (Newsletter Signup - Popup & Footer)
 *
 * @return array
 */
function sc_get_flow1_field_definitions() {
    return array(
        'name' => array(
            'label'       => __( 'Full Name / Subscriber Name', 'secure-centric' ),
            'keys'        => array( 'first_name', 'last_name', 'name', 'full_name' ),
            'description' => __( 'Subscriber first name, last name, and full name.', 'secure-centric' ),
        ),
        'email' => array(
            'label'       => __( 'Email Address', 'secure-centric' ),
            'keys'        => array( 'email' ),
            'description' => __( 'Subscriber email address.', 'secure-centric' ),
        ),
        'activity_action' => array(
            'label'       => __( 'Activity Type & Action', 'secure-centric' ),
            'keys'        => array( 'activity_type', 'last_website_action' ),
            'description' => __( 'Sets activity_type to newsletter_subscription and last_website_action to Newsletter Subscription.', 'secure-centric' ),
        ),
        'form_meta' => array(
            'label'       => __( 'Form Name & Lead Magnet', 'secure-centric' ),
            'keys'        => array( 'form_name', 'lead_magnet_name' ),
            'description' => __( 'Distinguishes between Newsletter Popup and Footer Newsletter.', 'secure-centric' ),
        ),
        'attribution' => array(
            'label'       => __( 'Source Page URL & Timestamp', 'secure-centric' ),
            'keys'        => array( 'source_page_url', 'submitted_at' ),
            'description' => __( 'Page where subscription occurred and timestamp.', 'secure-centric' ),
        ),
        'tags' => array(
            'label'       => __( 'Tags', 'secure-centric' ),
            'keys'        => array( 'tags' ),
            'description' => __( 'Tags: source - website, website - lead - newsletter.', 'secure-centric' ),
        ),
    );
}

/**
 * Filter an outgoing payload against user-enabled field groups.
 * If a field group was unchecked by the user, all its associated keys are stripped.
 *
 * @param array  $payload
 * @param string $flow_key ('flow4', 'flow3', 'flow1')
 * @return array
 */
function sc_filter_payload_by_enabled_fields( $payload, $flow_key ) {
    if ( ! is_array( $payload ) ) {
        return $payload;
    }

    $func = 'sc_get_' . $flow_key . '_field_definitions';
    if ( ! function_exists( $func ) ) {
        return $payload;
    }

    $definitions = call_user_func( $func );
    $option_name = 'sc_ghl_' . $flow_key . '_enabled_fields';
    $enabled     = get_option( $option_name, null );

    // If never saved, keep all fields enabled by default
    if ( null === $enabled || false === $enabled ) {
        return $payload;
    }

    if ( ! is_array( $enabled ) ) {
        $enabled = array();
    }

    foreach ( $definitions as $group_id => $group_data ) {
        if ( ! in_array( $group_id, $enabled, true ) ) {
            // Field group is disabled: unset all associated payload keys
            foreach ( $group_data['keys'] as $key ) {
                unset( $payload[ $key ] );
            }
        }
    }

    return $payload;
}

/**
 * Register GHL Settings Menu in WP Admin
 */
function sc_register_ghl_settings_page() {
    add_options_page(
        __( 'GoHighLevel Webhooks & Automation', 'secure-centric' ),
        __( 'GHL Webhooks', 'secure-centric' ),
        'manage_options',
        'sc-ghl-webhooks',
        'sc_render_ghl_settings_page'
    );
}
add_action( 'admin_menu', 'sc_register_ghl_settings_page' );

/**
 * Register Settings in WordPress Options API
 */
function sc_register_ghl_settings() {
    register_setting( 'sc_ghl_settings_group', 'sc_ghl_flow1_webhook', array(
        'type'              => 'string',
        'sanitize_callback' => 'esc_url_raw',
        'default'           => 'https://services.leadconnectorhq.com/hooks/WMj6saOcBwOMZmggMv4l/webhook-trigger/d25QEncpiHDximq4fREr',
    ) );

    register_setting( 'sc_ghl_settings_group', 'sc_ghl_flow3_webhook', array(
        'type'              => 'string',
        'sanitize_callback' => 'esc_url_raw',
        'default'           => 'https://services.leadconnectorhq.com/hooks/WMj6saOcBwOMZmggMv4l/webhook-trigger/JaplJZpdWAub1oAZHgh6',
    ) );

    register_setting( 'sc_ghl_settings_group', 'sc_ghl_flow4_webhook', array(
        'type'              => 'string',
        'sanitize_callback' => 'esc_url_raw',
        'default'           => 'https://services.leadconnectorhq.com/hooks/WMj6saOcBwOMZmggMv4l/webhook-trigger/xF7p64ol6wtyvdgezRpJ',
    ) );

    register_setting( 'sc_ghl_settings_group', 'sc_ghl_flow2_booking_url', array(
        'type'              => 'string',
        'sanitize_callback' => 'esc_url_raw',
        'default'           => 'https://api.leadconnectorhq.com/widget/booking/nZAjs4Kt86aEyfpwhcll',
    ) );

    register_setting( 'sc_ghl_settings_group', 'sc_ghl_flow4_enabled_fields', array(
        'type'              => 'array',
        'sanitize_callback' => 'sc_sanitize_flow4_fields',
        'default'           => null,
    ) );

    register_setting( 'sc_ghl_settings_group', 'sc_ghl_flow3_enabled_fields', array(
        'type'              => 'array',
        'sanitize_callback' => 'sc_sanitize_flow3_fields',
        'default'           => null,
    ) );

    register_setting( 'sc_ghl_settings_group', 'sc_ghl_flow1_enabled_fields', array(
        'type'              => 'array',
        'sanitize_callback' => 'sc_sanitize_flow1_fields',
        'default'           => null,
    ) );
}
add_action( 'admin_init', 'sc_register_ghl_settings' );

/**
 * Sanitize Flow 4 fields array
 */
function sc_sanitize_flow4_fields( $input ) {
    if ( ! isset( $_POST['sc_ghl_flow4_fields_present'] ) ) {
        return $input;
    }
    if ( empty( $input ) || ! is_array( $input ) ) {
        return array();
    }
    $allowed = array_keys( sc_get_flow4_field_definitions() );
    return array_values( array_intersect( $input, $allowed ) );
}

/**
 * Sanitize Flow 3 fields array
 */
function sc_sanitize_flow3_fields( $input ) {
    if ( ! isset( $_POST['sc_ghl_flow3_fields_present'] ) ) {
        return $input;
    }
    if ( empty( $input ) || ! is_array( $input ) ) {
        return array();
    }
    $allowed = array_keys( sc_get_flow3_field_definitions() );
    return array_values( array_intersect( $input, $allowed ) );
}

/**
 * Sanitize Flow 1 fields array
 */
function sc_sanitize_flow1_fields( $input ) {
    if ( ! isset( $_POST['sc_ghl_flow1_fields_present'] ) ) {
        return $input;
    }
    if ( empty( $input ) || ! is_array( $input ) ) {
        return array();
    }
    $allowed = array_keys( sc_get_flow1_field_definitions() );
    return array_values( array_intersect( $input, $allowed ) );
}

/**
 * Helper to render field selection table for a given flow
 *
 * @param string $flow_key
 * @param array  $definitions
 */
function sc_render_flow_field_table( $flow_key, $definitions ) {
    $option_name = 'sc_ghl_' . $flow_key . '_enabled_fields';
    $saved       = get_option( $option_name, null );
    $all_keys    = array_keys( $definitions );

    // If never saved, everything is enabled by default
    $enabled = ( null === $saved || false === $saved ) ? $all_keys : (array) $saved;
    ?>
    <input type="hidden" name="sc_ghl_<?php echo esc_attr( $flow_key ); ?>_fields_present" value="1" />
    
    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px 20px; margin-top: 14px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; flex-wrap: wrap; gap: 10px;">
            <div style="font-size: 13px; font-weight: 600; color: #0f172a;">
                <span>Payload Fields Transmitted</span>
                <span style="font-size: 12px; font-weight: normal; color: #64748b; margin-left: 6px;">
                    (Uncheck any field to exclude it from the webhook payload)
                </span>
            </div>
            <div style="font-size: 12px;">
                <button type="button" class="button button-small" onclick="scToggleAll('<?php echo esc_js( $flow_key ); ?>', true);">Select All</button>
                <button type="button" class="button button-small" onclick="scToggleAll('<?php echo esc_js( $flow_key ); ?>', false);" style="margin-left: 4px;">Deselect All</button>
            </div>
        </div>

        <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
            <thead>
                <tr style="border-bottom: 1px solid #cbd5e1; text-align: left; color: #475569;">
                    <th style="padding: 6px 8px; width: 36px;">Send</th>
                    <th style="padding: 6px 12px; width: 260px;">Field Name</th>
                    <th style="padding: 6px 12px;">Description & Transmitted Keys</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ( $definitions as $group_id => $group ) : 
                    $is_checked = in_array( $group_id, $enabled, true );
                ?>
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 10px 8px; vertical-align: top;">
                            <input 
                                type="checkbox" 
                                class="sc-field-cb-<?php echo esc_attr( $flow_key ); ?>" 
                                name="sc_ghl_<?php echo esc_attr( $flow_key ); ?>_enabled_fields[]" 
                                value="<?php echo esc_attr( $group_id ); ?>" 
                                id="cb_<?php echo esc_attr( $flow_key . '_' . $group_id ); ?>"
                                <?php checked( $is_checked ); ?> 
                            />
                        </td>
                        <td style="padding: 10px 12px; vertical-align: top;">
                            <label for="cb_<?php echo esc_attr( $flow_key . '_' . $group_id ); ?>" style="font-weight: 600; color: #1e293b; cursor: pointer;">
                                <?php echo esc_html( $group['label'] ); ?>
                            </label>
                        </td>
                        <td style="padding: 10px 12px; vertical-align: top; color: #475569;">
                            <div><?php echo esc_html( $group['description'] ); ?></div>
                            <div style="margin-top: 5px; display: flex; flex-wrap: wrap; gap: 4px;">
                                <?php foreach ( $group['keys'] as $k ) : ?>
                                    <code style="background: #e2e8f0; color: #334155; padding: 1px 6px; border-radius: 4px; font-size: 11px;">
                                        <?php echo esc_html( $k ); ?>
                                    </code>
                                <?php endforeach; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
}

/**
 * Render GHL Settings Admin UI
 */
function sc_render_ghl_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $flow1 = get_option( 'sc_ghl_flow1_webhook', 'https://services.leadconnectorhq.com/hooks/WMj6saOcBwOMZmggMv4l/webhook-trigger/d25QEncpiHDximq4fREr' );
    $flow3 = get_option( 'sc_ghl_flow3_webhook', 'https://services.leadconnectorhq.com/hooks/WMj6saOcBwOMZmggMv4l/webhook-trigger/JaplJZpdWAub1oAZHgh6' );
    $flow4 = get_option( 'sc_ghl_flow4_webhook', 'https://services.leadconnectorhq.com/hooks/WMj6saOcBwOMZmggMv4l/webhook-trigger/xF7p64ol6wtyvdgezRpJ' );
    $flow2 = get_option( 'sc_ghl_flow2_booking_url', 'https://api.leadconnectorhq.com/widget/booking/nZAjs4Kt86aEyfpwhcll' );

    $flow4_defs = sc_get_flow4_field_definitions();
    $flow3_defs = sc_get_flow3_field_definitions();
    $flow1_defs = sc_get_flow1_field_definitions();
    ?>
    <div class="wrap" style="max-width: 1060px; margin-top: 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 15px;">
            <div>
                <h1 style="display: flex; align-items: center; gap: 10px; font-size: 24px; font-weight: 700; color: #0f172a; margin: 0 0 6px 0;">
                    <span style="font-size: 28px;">⚡</span> GoHighLevel Automation & Webhooks
                </h1>
                <p class="description" style="font-size: 14px; margin: 0; color: #64748b;">
                    Manage GoHighLevel Inbound Webhook URLs, direct links to edit forms in Forminator, and control exactly which data fields are transmitted.
                </p>
            </div>
            <div>
                <a href="<?php echo esc_url( admin_url( 'admin.php?page=forminator' ) ); ?>" class="button button-secondary" target="_blank" style="padding: 6px 14px; height: auto; font-size: 13px;">
                    📋 All Forminator Forms ↗
                </a>
            </div>
        </div>

        <?php settings_errors(); ?>

        <form method="post" action="options.php">
            <?php settings_fields( 'sc_ghl_settings_group' ); ?>
            <?php do_settings_sections( 'sc_ghl_settings_group' ); ?>

            <!-- FLOW 4: CONTACT US FORM -->
            <div style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 10px; padding: 24px 28px; margin-bottom: 28px; box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; flex-wrap: wrap; gap: 12px;">
                    <div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="background: #2563eb; color: #fff; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 4px; text-transform: uppercase;">Flow 4</span>
                            <h2 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 0;">Contact Us & Scoping Form (Form 101)</h2>
                        </div>
                        <p style="margin: 4px 0 0 0; color: #64748b; font-size: 13px;">
                            Triggered when defense contractors submit an inquiry on <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" target="_blank">/contact/</a>.
                        </p>
                    </div>
                    <div>
                        <a href="<?php echo esc_url( admin_url( 'admin.php?page=forminator-cform-wizard&id=101' ) ); ?>" class="button button-primary" target="_blank" style="background: #2563eb; border-color: #1d4ed8; font-weight: 600;">
                            ✏️ Edit Form 101 in Forminator ↗
                        </a>
                    </div>
                </div>

                <div style="margin-bottom: 16px;">
                    <label for="sc_ghl_flow4_webhook" style="display: block; font-weight: 600; font-size: 13px; color: #1e293b; margin-bottom: 6px;">
                        Inbound Webhook URL:
                    </label>
                    <input 
                        name="sc_ghl_flow4_webhook" 
                        type="url" 
                        id="sc_ghl_flow4_webhook" 
                        value="<?php echo esc_attr( $flow4 ); ?>" 
                        class="large-text code" 
                        style="padding: 10px 14px; font-size: 13px; width: 100%; border-radius: 6px;" 
                        required 
                    />
                </div>

                <?php sc_render_flow_field_table( 'flow4', $flow4_defs ); ?>
            </div>

            <!-- FLOW 3: LEAD MAGNET & CHECKLISTS -->
            <div style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 10px; padding: 24px 28px; margin-bottom: 28px; box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; flex-wrap: wrap; gap: 12px;">
                    <div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="background: #059669; color: #fff; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 4px; text-transform: uppercase;">Flow 3</span>
                            <h2 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 0;">Lead Magnet & Checklist Delivery (Form 102)</h2>
                        </div>
                        <p style="margin: 4px 0 0 0; color: #64748b; font-size: 13px;">
                            Triggered on Level 2, Unmarked CUI, Level 1, and CMMC Process roadmap download pages.
                        </p>
                    </div>
                    <div>
                        <a href="<?php echo esc_url( admin_url( 'admin.php?page=forminator-cform-wizard&id=102' ) ); ?>" class="button button-primary" target="_blank" style="background: #059669; border-color: #047857; font-weight: 600;">
                            ✏️ Edit Form 102 in Forminator ↗
                        </a>
                    </div>
                </div>

                <div style="margin-bottom: 16px;">
                    <label for="sc_ghl_flow3_webhook" style="display: block; font-weight: 600; font-size: 13px; color: #1e293b; margin-bottom: 6px;">
                        Inbound Webhook URL:
                    </label>
                    <input 
                        name="sc_ghl_flow3_webhook" 
                        type="url" 
                        id="sc_ghl_flow3_webhook" 
                        value="<?php echo esc_attr( $flow3 ); ?>" 
                        class="large-text code" 
                        style="padding: 10px 14px; font-size: 13px; width: 100%; border-radius: 6px;" 
                        required 
                    />
                </div>

                <?php sc_render_flow_field_table( 'flow3', $flow3_defs ); ?>
            </div>

            <!-- FLOW 1: NEWSLETTER SIGNUP -->
            <div style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 10px; padding: 24px 28px; margin-bottom: 28px; box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; flex-wrap: wrap; gap: 12px;">
                    <div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="background: #7c3aed; color: #fff; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 4px; text-transform: uppercase;">Flow 1</span>
                            <h2 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 0;">Newsletter Signup (Popup & Footer Forms)</h2>
                        </div>
                        <p style="margin: 4px 0 0 0; color: #64748b; font-size: 13px;">
                            Triggered by the floating bottom popup, footer newsletter form, and Forminator forms 106 & 103.
                        </p>
                    </div>
                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                        <a href="<?php echo esc_url( admin_url( 'admin.php?page=forminator-cform-wizard&id=106' ) ); ?>" class="button button-secondary" target="_blank">
                            ✏️ Edit Form 106 ↗
                        </a>
                        <a href="<?php echo esc_url( admin_url( 'admin.php?page=forminator-cform-wizard&id=103' ) ); ?>" class="button button-secondary" target="_blank">
                            ✏️ Edit Form 103 ↗
                        </a>
                    </div>
                </div>

                <div style="margin-bottom: 16px;">
                    <label for="sc_ghl_flow1_webhook" style="display: block; font-weight: 600; font-size: 13px; color: #1e293b; margin-bottom: 6px;">
                        Inbound Webhook URL:
                    </label>
                    <input 
                        name="sc_ghl_flow1_webhook" 
                        type="url" 
                        id="sc_ghl_flow1_webhook" 
                        value="<?php echo esc_attr( $flow1 ); ?>" 
                        class="large-text code" 
                        style="padding: 10px 14px; font-size: 13px; width: 100%; border-radius: 6px;" 
                        required 
                    />
                </div>

                <?php sc_render_flow_field_table( 'flow1', $flow1_defs ); ?>
            </div>

            <!-- FLOW 2: CALENDAR BOOKING -->
            <div style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 10px; padding: 24px 28px; margin-bottom: 28px; box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                    <span style="background: #d97706; color: #fff; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 4px; text-transform: uppercase;">Flow 2</span>
                    <h2 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 0;">Meeting Booking Widget URL</h2>
                </div>
                <p style="margin: 0 0 16px 0; color: #64748b; font-size: 13px;">
                    Used by the "Schedule a 30-Minute Consultation" and "Talk to an Expert" buttons across the website.
                </p>

                <div>
                    <label for="sc_ghl_flow2_booking_url" style="display: block; font-weight: 600; font-size: 13px; color: #1e293b; margin-bottom: 6px;">
                        Booking URL:
                    </label>
                    <input 
                        name="sc_ghl_flow2_booking_url" 
                        type="url" 
                        id="sc_ghl_flow2_booking_url" 
                        value="<?php echo esc_attr( $flow2 ); ?>" 
                        class="large-text code" 
                        style="padding: 10px 14px; font-size: 13px; width: 100%; border-radius: 6px;" 
                        required 
                    />
                </div>
            </div>

            <div style="position: sticky; bottom: 20px; z-index: 100; background: #ffffff; padding: 14px 20px; border: 1px solid #cbd5e1; border-radius: 8px; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.1); display: flex; justify-content: space-between; align-items: center;">
                <div style="font-size: 13px; color: #475569;">
                    💾 Changes apply immediately to all upcoming form submissions.
                </div>
                <div>
                    <?php submit_button( __( 'Save All Webhook Settings', 'secure-centric' ), 'primary large', 'submit', false, array( 'style' => 'font-size: 14px; padding: 6px 20px; font-weight: 600;' ) ); ?>
                </div>
            </div>
        </form>
    </div>

    <script type="text/javascript">
    function scToggleAll(flowKey, check) {
        var checkboxes = document.querySelectorAll('.sc-field-cb-' + flowKey);
        for (var i = 0; i < checkboxes.length; i++) {
            checkboxes[i].checked = check;
        }
    }
    </script>
    <?php
}
