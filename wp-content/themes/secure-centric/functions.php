<?php
/**
 * Secure-Centric Theme Functions & Block Registrations
 *
 * @package SecureCentric
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Setup Theme Supports
 */
function secure_centric_setup() {
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'editor-styles' );
    add_editor_style( array(
        'assets/css/variables.css',
        'assets/css/components.css',
        'assets/css/pages.css',
        'assets/css/blog.css',
    ) );
    add_theme_support( 'align-wide' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'post-thumbnails' );
}
add_action( 'after_setup_theme', 'secure_centric_setup' );

/**
 * Clean unescaped Gutenberg unicode entities from strings and arrays
 */
function sc_clean_text( $val ) {
    if ( is_array( $val ) ) {
        return array_map( 'sc_clean_text', $val );
    }
    if ( is_string( $val ) ) {
        return str_replace(
            array(
                '\u0022', 'u0022',
                '\u0027', 'u0027', '&#039;', '&apos;',
                'u0026amp;', '\u0026amp;',
                'u0026#038;', '\u0026#038;',
                '\u0026', 'u0026', 'U0026',
                '&amp;',
                'IT\u005c/MSP', 'IT\/MSP', '\/', 'u005c/',
                '\u005cn', 'u005cn', '\r\n', '\n'
            ),
            array(
                '"', '"',
                "'", "'", "'", "'",
                '&', '&',
                '&', '&',
                '&', '&', '&',
                '&',
                'IT/MSP', 'IT/MSP', '/', '/',
                "\n", "\n", "\n", "\n"
            ),
            $val
        );
    }
    return $val;
}

/**
 * Clean subtitle text by removing accidental <p> or </p> wrappers while preserving clean text/inline markup
 */
function sc_clean_subtitle( $text ) {
    if ( empty( $text ) ) {
        return '';
    }
    $text = sc_clean_text( $text );
    if ( is_string( $text ) ) {
        $text = preg_replace( '/^<p\b[^>]*>(.*?)<\/p>$/is', '$1', trim( $text ) );
        $text = preg_replace( '/<\/?p\b[^>]*>/i', '', $text );
        return trim( $text );
    }
    return $text;
}

/**
 * Safe JSON block attribute decoder with unicode unescaping
 */
function sc_decode_block_json( $val ) {
    if ( empty( $val ) ) {
        return array();
    }
    if ( is_array( $val ) ) {
        return sc_clean_text( $val );
    }
    if ( is_string( $val ) ) {
        // Try clean JSON decode first
        $decoded = json_decode( $val, true );
        if ( is_array( $decoded ) ) {
            return sc_clean_text( $decoded );
        }

        // Resolve double-escaped Gutenberg unicode strings
        $val = preg_replace_callback( '/u005c(u[0-9a-fA-F]{4})/', function( $m ) {
            return json_decode( '"\\' . $m[1] . '"' );
        }, $val );
        $val = preg_replace_callback( '/(?<![a-zA-Z0-9\\\\])u([0-9a-fA-F]{4})/', function( $m ) {
            return json_decode( '"\u' . $m[1] . '"' );
        }, $val );
        $val = str_replace( array( '\u0022', 'u0022', '&quot;' ), '"', $val );
        $val = str_replace( array( '\u0026', 'u0026' ), '&', $val );
        $decoded = json_decode( $val, true );
        if ( is_array( $decoded ) ) {
            return sc_clean_text( $decoded );
        }
    }
    return array();
}

/**
 * Resolves demo hash page links (#page-X) to proper WordPress URLs
 */
function sc_resolve_page_url( $url ) {
    if ( empty( $url ) ) {
        return home_url( '/' );
    }

    $url = stripslashes( $url );
    $trimmed = trim( $url );

    // Normalize any legacy localhost or staging host prefixes
    if ( preg_match( '#https?://[^/]+(?:/secure-centric)?(/.*)$#i', $trimmed, $m ) ) {
        $trimmed = $m[1];
    }

    static $page_map = array(
        '#page-1'       => '/',
        '#page-n1'      => '/about/',
        '#page-2'       => '/services/cmmc-compliance/',
        '#page-3'       => '/services/cmmc-consulting/',
        '#page-4'       => '/services/cmmc-readiness-assessment/',
        '#page-5'       => '/services/cmmc-readiness-assessment/gap-assessment/',
        '#page-6'       => '/services/nist-800-171-compliance/',
        '#page-7'       => '/services/cmmc-implementation-remediation/',
        '#page-8'       => '/services/cmmc-implementation-remediation/ssp-poam-development/',
        '#page-11'      => '/services/virtual-ciso/',
        '#page-12'      => '/cmmc/',
        '#page-13'      => '/cmmc/level-2/',
        '#page-14'      => '/nist-800-171/',
        '#page-15'      => '/cui/',
        '#page-16'      => '/services/cmmc-enclave/',
        '#page-19'      => '/cmmc/cmmc-process/',
        '#page-20'      => '/cmmc/rpo/',
        '#page-21'      => '/resources/checklist/level-2/',
        '#page-22'      => '/resources/checklist/unmarked-cui/',
        '#page-23'      => '/resources/checklist/level-1/',
        '#page-contact' => '/contact/',
        '#contact'      => '/contact/',
    );

    if ( isset( $page_map[ $trimmed ] ) ) {
        return home_url( $page_map[ $trimmed ] );
    }

    if ( strpos( $trimmed, '/' ) === 0 ) {
        return home_url( $trimmed );
    }

    return $url;
}

/**
 * Register Custom Gutenberg Blocks via block.json
 */
function secure_centric_register_custom_blocks() {
    if ( function_exists( 'wp_enqueue_media' ) && is_admin() ) {
        wp_enqueue_media();
    }

    $editor_js_file = get_template_directory() . '/assets/js/editor.js';
    $editor_js_ver  = file_exists( $editor_js_file ) ? (string) filemtime( $editor_js_file ) : '4.0.0';

    wp_register_script(
        'secure-centric-editor-blocks',
        get_template_directory_uri() . '/assets/js/editor.js',
        array( 'wp-blocks', 'wp-element', 'wp-editor', 'wp-components', 'wp-server-side-render', 'wp-block-editor', 'wp-data', 'wp-dom-ready', 'wp-compose', 'wp-hooks' ),
        $editor_js_ver,
        false
    );

    // Prepare Forminator form options for block inspector controls
    $forminator_options = array(
        array( 'value' => '', 'label' => __( '-- Select Forminator Form --', 'secure-centric' ) ),
    );
    if ( class_exists( 'Forminator_API' ) ) {
        $forms = Forminator_API::get_forms( null, 1, 100 );
        if ( ! empty( $forms ) ) {
            foreach ( $forms as $f ) {
                $form_title = get_the_title( $f->id );
                if ( empty( $form_title ) ) {
                    $form_title = ! empty( $f->name ) ? $f->name : 'Form #' . $f->id;
                }
                $forminator_options[] = array(
                    'value' => (string) $f->id,
                    'label' => sprintf( '%s (ID: %d)', $form_title, $f->id ),
                );
            }
        }
    }
    if ( count( $forminator_options ) <= 1 ) {
        $form_posts = get_posts( array(
            'post_type'      => 'forminator_forms',
            'posts_per_page' => 100,
            'post_status'    => array( 'publish', 'draft' ),
        ) );
        if ( ! empty( $form_posts ) ) {
            foreach ( $form_posts as $fp ) {
                $forminator_options[] = array(
                    'value' => (string) $fp->ID,
                    'label' => sprintf( '%s (ID: %d)', $fp->post_title, $fp->ID ),
                );
            }
        }
    }
    wp_localize_script( 'secure-centric-editor-blocks', 'scForminatorForms', $forminator_options );

    // Automatically register all custom blocks inside the blocks directory
    $block_json_files = glob( __DIR__ . '/blocks/*/block.json' );
    if ( ! empty( $block_json_files ) ) {
        foreach ( $block_json_files as $json_file ) {
            register_block_type( dirname( $json_file ) );
        }
    }
}
add_action( 'init', 'secure_centric_register_custom_blocks' );

/**
 * Automatically injects spacing parameters into block metadata for all blocks
 */
function sc_add_spacing_block_attributes( $metadata ) {
    if ( empty( $metadata['attributes'] ) ) {
        $metadata['attributes'] = array();
    }
    $metadata['attributes']['spacingTop'] = array(
        'type'    => 'string',
        'default' => '',
    );
    $metadata['attributes']['spacingBottom'] = array(
        'type'    => 'string',
        'default' => '',
    );
    $metadata['attributes']['spacingTopCustom'] = array(
        'type'    => 'string',
        'default' => '',
    );
    $metadata['attributes']['spacingBottomCustom'] = array(
        'type'    => 'string',
        'default' => '',
    );
    $metadata['attributes']['spacingType'] = array(
        'type'    => 'string',
        'default' => 'padding',
    );
    $metadata['attributes']['blockId'] = array(
        'type'    => 'string',
        'default' => '',
    );
    return $metadata;
}
add_filter( 'block_type_metadata', 'sc_add_spacing_block_attributes', 10, 1 );

function sc_add_spacing_block_type_args( $args, $name ) {
    if ( ! empty( $name ) && strpos( $name, 'secure-centric/' ) === 0 ) {
        if ( ! isset( $args['attributes'] ) || ! is_array( $args['attributes'] ) ) {
            $args['attributes'] = array();
        }
        $args['attributes']['spacingTop']          = array( 'type' => 'string', 'default' => '' );
        $args['attributes']['spacingBottom']       = array( 'type' => 'string', 'default' => '' );
        $args['attributes']['spacingTopCustom']    = array( 'type' => 'string', 'default' => '' );
        $args['attributes']['spacingBottomCustom'] = array( 'type' => 'string', 'default' => '' );
        $args['attributes']['spacingType']         = array( 'type' => 'string', 'default' => 'padding' );
        $args['attributes']['blockId']             = array( 'type' => 'string', 'default' => '' );
    }
    return $args;
}
add_filter( 'register_block_type_args', 'sc_add_spacing_block_type_args', 10, 2 );

/**
 * Injects vertical spacing (padding or margin) into the root HTML element of blocks
 */
function sc_apply_block_spacing( $block_content, $block ) {
    if ( empty( $block_content ) || empty( $block['attrs'] ) ) {
        return $block_content;
    }

    $attrs = $block['attrs'];
    $spacing_top    = isset( $attrs['spacingTop'] ) ? trim( (string) $attrs['spacingTop'] ) : '';
    $spacing_bottom = isset( $attrs['spacingBottom'] ) ? trim( (string) $attrs['spacingBottom'] ) : '';
    $spacing_type   = ! empty( $attrs['spacingType'] ) ? $attrs['spacingType'] : 'padding';

    if ( 'custom' === $spacing_top && ! empty( $attrs['spacingTopCustom'] ) ) {
        $spacing_top = trim( (string) $attrs['spacingTopCustom'] );
    }
    if ( 'custom' === $spacing_bottom && ! empty( $attrs['spacingBottomCustom'] ) ) {
        $spacing_bottom = trim( (string) $attrs['spacingBottomCustom'] );
    }

    // Auto-append px if numeric
    if ( '' !== $spacing_top && is_numeric( $spacing_top ) && '0' !== $spacing_top ) {
        $spacing_top .= 'px';
    } elseif ( '0' === $spacing_top ) {
        $spacing_top = '0px';
    }

    if ( '' !== $spacing_bottom && is_numeric( $spacing_bottom ) && '0' !== $spacing_bottom ) {
        $spacing_bottom .= 'px';
    } elseif ( '0' === $spacing_bottom ) {
        $spacing_bottom = '0px';
    }

    $styles = array();
    if ( '' !== $spacing_top ) {
        if ( 'margin' === $spacing_type || 'both' === $spacing_type ) {
            $styles[] = 'margin-top: ' . esc_attr( $spacing_top ) . ' !important;';
        }
        if ( 'padding' === $spacing_type || 'both' === $spacing_type ) {
            $styles[] = 'padding-top: ' . esc_attr( $spacing_top ) . ' !important;';
        }
    }

    if ( '' !== $spacing_bottom ) {
        if ( 'margin' === $spacing_type || 'both' === $spacing_type ) {
            $styles[] = 'margin-bottom: ' . esc_attr( $spacing_bottom ) . ' !important;';
        }
        if ( 'padding' === $spacing_type || 'both' === $spacing_type ) {
            $styles[] = 'padding-bottom: ' . esc_attr( $spacing_bottom ) . ' !important;';
        }
    }

    if ( ! empty( $styles ) ) {
        $block_content = sc_apply_block_spacing_html( $block_content, $styles );
    }

    // Inject custom Section / Block ID for anchor scrolling (#id)
    $raw_block_id = isset( $attrs['blockId'] ) ? trim( (string) $attrs['blockId'] ) : '';
    $raw_block_id = ltrim( $raw_block_id, '#' );
    $clean_id     = preg_replace( '/[^a-zA-Z0-9_-]+/', '-', $raw_block_id );
    $clean_id     = trim( (string) $clean_id, '-' );

    if ( '' !== $clean_id ) {
        $block_content = sc_apply_block_id_html( $block_content, $clean_id );
    }

    return $block_content;
}
add_filter( 'render_block', 'sc_apply_block_spacing', 10, 2 );

/**
 * Injects an HTML id (and scroll-margin-top) onto the first opening tag if it has no id,
 * or prepends a zero-height anchor span if the root tag already relies on its own id.
 */
function sc_apply_block_id_html( $html, $clean_id ) {
    if ( '' === $clean_id || '' === trim( $html ) ) {
        return $html;
    }

    $matched = false;
    $has_id  = false;

    $updated = preg_replace_callback(
        '/^((\s*(?:<!--.*?-->\s*)*)<[a-zA-Z0-9\-]+)([^>]*)>/s',
        function( $m ) use ( $clean_id, &$matched, &$has_id ) {
            $matched  = true;
            $tag_open = $m[1];
            $attrs    = $m[3];

            if ( preg_match( '/\bid\s*=\s*(["\']).*?\1/s', $attrs ) ) {
                $has_id = true;
                return $m[0];
            }

            $attrs .= ' id="' . esc_attr( $clean_id ) . '"';
            if ( preg_match( '/style\s*=\s*(["\'])(.*?)\1/s', $attrs, $sm ) ) {
                $existing  = rtrim( trim( $sm[2] ), ';' );
                $new_style = 'style=' . $sm[1] . ( $existing ? $existing . '; ' : '' ) . 'scroll-margin-top: 110px;' . $sm[1];
                $attrs     = str_replace( $sm[0], $new_style, $attrs );
            } else {
                $attrs .= ' style="scroll-margin-top: 110px;"';
            }

            return $tag_open . $attrs . '>';
        },
        $html,
        1
    );

    if ( $matched && ! $has_id ) {
        return $updated;
    }

    return '<span id="' . esc_attr( $clean_id ) . '" class="sc-block-anchor" style="display:block;height:0;overflow:hidden;scroll-margin-top:110px;" aria-hidden="true"></span>' . $html;
}

/**
 * Injects CSS styles into the first opening HTML tag of a block string
 */
function sc_apply_block_spacing_html( $html, $styles ) {
    if ( empty( $styles ) ) {
        return $html;
    }
    $style_str = implode( ' ', $styles );

    return preg_replace_callback(
        '/^((\s*(?:<!--.*?-->\s*)*)<[a-zA-Z0-9\-]+)([^>]*)>/s',
        function( $m ) use ( $style_str ) {
            $tag_open = $m[1];
            $attrs    = $m[3];

            if ( preg_match( '/style\s*=\s*(["\'])(.*?)\1/s', $attrs, $sm ) ) {
                $existing  = rtrim( trim( $sm[2] ), ';' );
                $new_style = 'style=' . $sm[1] . ( $existing ? $existing . '; ' : '' ) . $style_str . $sm[1];
                $attrs     = str_replace( $sm[0], $new_style, $attrs );
            } else {
                $attrs .= ' style="' . $style_str . '"';
            }

            return $tag_open . $attrs . '>';
        },
        $html,
        1
    );
}

/**
 * Register Custom Block Categories in Gutenberg Inserter
 */
function secure_centric_register_block_categories( $categories, $block_editor_context ) {
    return array_merge(
        array(
            array(
                'slug'  => 'custom-blocks',
                'title' => __( 'Custom Blocks', 'secure-centric' ),
                'icon'  => 'shield',
            ),
        ),
        $categories
    );
}
add_filter( 'block_categories_all', 'secure_centric_register_block_categories', 10, 2 );

/**
 * Register Custom Block Pattern Categories
 */
function secure_centric_register_pattern_categories() {
    register_block_pattern_category(
        'secure-centric-heroes',
        array( 'label' => __( 'Secure-Centric: Heroes', 'secure-centric' ) )
    );
    register_block_pattern_category(
        'secure-centric-process',
        array( 'label' => __( 'Secure-Centric: Process & Roadmaps', 'secure-centric' ) )
    );
    register_block_pattern_category(
        'secure-centric-proof',
        array( 'label' => __( 'Secure-Centric: Proof & Testimonials', 'secure-centric' ) )
    );
    register_block_pattern_category(
        'secure-centric-cta',
        array( 'label' => __( 'Secure-Centric: Calls to Action', 'secure-centric' ) )
    );
}
add_action( 'init', 'secure_centric_register_pattern_categories' );

/**
 * Preconnect to Google Fonts for optimal font loading
 */
function secure_centric_font_preconnect() {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}
add_action( 'wp_head', 'secure_centric_font_preconnect', 1 );

/**
 * Enqueue Theme Scripts & Styles
 */
function secure_centric_enqueue_assets() {
    // Google Fonts: Plus Jakarta Sans & Manrope (Geometric Sans-Serif), JetBrains Mono & IBM Plex Mono (Monospace)
    wp_enqueue_style(
        'secure-centric-fonts',
        'https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:ital,wght@0,400;0,500;0,600;0,700;1,400&family=JetBrains+Mono:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Manrope:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap',
        array(),
        null
    );

    // CSS Theme Assets with dynamic cache busting
    $var_file  = get_template_directory() . '/assets/css/variables.css';
    $comp_file = get_template_directory() . '/assets/css/components.css';
    $page_file = get_template_directory() . '/assets/css/pages.css';

    $var_ver  = file_exists( $var_file ) ? (string) filemtime( $var_file ) : time();
    $comp_ver = file_exists( $comp_file ) ? (string) filemtime( $comp_file ) : time();
    $page_ver = file_exists( $page_file ) ? (string) filemtime( $page_file ) : time();

    wp_enqueue_style(
        'secure-centric-variables',
        get_template_directory_uri() . '/assets/css/variables.css',
        array(),
        $var_ver
    );
    wp_enqueue_style(
        'secure-centric-components',
        get_template_directory_uri() . '/assets/css/components.css',
        array( 'secure-centric-variables' ),
        $comp_ver
    );
    wp_enqueue_style(
        'secure-centric-pages',
        get_template_directory_uri() . '/assets/css/pages.css',
        array( 'secure-centric-components' ),
        $page_ver
    );

    $blog_file = get_template_directory() . '/assets/css/blog.css';
    $blog_ver  = file_exists( $blog_file ) ? (string) filemtime( $blog_file ) : time();
    wp_enqueue_style(
        'secure-centric-blog',
        get_template_directory_uri() . '/assets/css/blog.css',
        array( 'secure-centric-pages' ),
        $blog_ver
    );

    // Frontend Interactive Scripts with dynamic cache busting
    $data_file = get_template_directory() . '/assets/js/data.js';
    $app_file  = get_template_directory() . '/assets/js/app.js';

    $data_ver = file_exists( $data_file ) ? (string) filemtime( $data_file ) : time();
    $app_ver  = file_exists( $app_file ) ? (string) filemtime( $app_file ) : time();

    wp_enqueue_script(
        'secure-centric-data',
        get_template_directory_uri() . '/assets/js/data.js',
        array(),
        $data_ver,
        true
    );
    wp_enqueue_script(
        'secure-centric-app',
        get_template_directory_uri() . '/assets/js/app.js',
        array( 'secure-centric-data' ),
        $app_ver,
        true
    );
    wp_localize_script(
        'secure-centric-app',
        'scConfig',
        array(
            'bookingUrl' => sc_get_booking_url(),
        )
    );
}
add_action( 'wp_enqueue_scripts', 'secure_centric_enqueue_assets' );

/**
 * Enqueue Editor Assets for Gutenberg
 */
function secure_centric_editor_assets() {
    wp_enqueue_style(
        'secure-centric-editor-fonts',
        'https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:ital,wght@0,400;0,500;0,600;0,700;1,400&family=JetBrains+Mono:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Manrope:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap',
        array(),
        null
    );
    $var_file  = get_template_directory() . '/assets/css/variables.css';
    $comp_file = get_template_directory() . '/assets/css/components.css';
    $page_file = get_template_directory() . '/assets/css/pages.css';

    $var_ver  = file_exists( $var_file ) ? (string) filemtime( $var_file ) : time();
    $comp_ver = file_exists( $comp_file ) ? (string) filemtime( $comp_file ) : time();
    $page_ver = file_exists( $page_file ) ? (string) filemtime( $page_file ) : time();

    wp_enqueue_style(
        'secure-centric-editor-styles',
        get_template_directory_uri() . '/assets/css/variables.css',
        array(),
        $var_ver
    );
    wp_enqueue_style(
        'secure-centric-editor-components',
        get_template_directory_uri() . '/assets/css/components.css',
        array( 'secure-centric-editor-styles' ),
        $comp_ver
    );
    wp_enqueue_style(
        'secure-centric-editor-pages',
        get_template_directory_uri() . '/assets/css/pages.css',
        array( 'secure-centric-editor-components' ),
        $page_ver
    );

    $blog_file = get_template_directory() . '/assets/css/blog.css';
    $blog_ver  = file_exists( $blog_file ) ? (string) filemtime( $blog_file ) : time();
    wp_enqueue_style(
        'secure-centric-editor-blog',
        get_template_directory_uri() . '/assets/css/blog.css',
        array( 'secure-centric-editor-pages' ),
        $blog_ver
    );

    wp_enqueue_media();

    $editor_js_file = get_template_directory() . '/assets/js/editor.js';
    $editor_js_ver  = file_exists( $editor_js_file ) ? (string) filemtime( $editor_js_file ) : '4.0.0';

    wp_enqueue_script(
        'secure-centric-editor-blocks',
        get_template_directory_uri() . '/assets/js/editor.js',
        array( 'wp-blocks', 'wp-element', 'wp-editor', 'wp-components', 'wp-server-side-render', 'wp-block-editor', 'wp-data', 'wp-dom-ready', 'wp-compose', 'wp-hooks' ),
        $editor_js_ver,
        false
    );
}
add_action( 'enqueue_block_editor_assets', 'secure_centric_editor_assets' );

/**
 * Ensure editor canvas iframe loads the full stylesheets
 */
function secure_centric_block_canvas_assets() {
    if ( is_admin() ) {
        $var_file  = get_template_directory() . '/assets/css/variables.css';
        $comp_file = get_template_directory() . '/assets/css/components.css';
        $page_file = get_template_directory() . '/assets/css/pages.css';
        $blog_file = get_template_directory() . '/assets/css/blog.css';

        $var_ver  = file_exists( $var_file ) ? (string) filemtime( $var_file ) : time();
        $comp_ver = file_exists( $comp_file ) ? (string) filemtime( $comp_file ) : time();
        $page_ver = file_exists( $page_file ) ? (string) filemtime( $page_file ) : time();
        $blog_ver = file_exists( $blog_file ) ? (string) filemtime( $blog_file ) : time();

        wp_enqueue_style( 'sc-canvas-variables', get_template_directory_uri() . '/assets/css/variables.css', array(), $var_ver );
        wp_enqueue_style( 'sc-canvas-components', get_template_directory_uri() . '/assets/css/components.css', array( 'sc-canvas-variables' ), $comp_ver );
        wp_enqueue_style( 'sc-canvas-pages', get_template_directory_uri() . '/assets/css/pages.css', array( 'sc-canvas-components' ), $page_ver );
        wp_enqueue_style( 'sc-canvas-blog', get_template_directory_uri() . '/assets/css/blog.css', array( 'sc-canvas-pages' ), $blog_ver );
    }
}
add_action( 'enqueue_block_assets', 'secure_centric_block_canvas_assets' );

/**
 * Global Booking / Discovery Call URL Helper
 *
 * Configurable via WordPress Admin (Settings -> General) or via 'sc_booking_url' filter.
 * Defaults to the LeadConnector widget URL.
 */
function sc_get_booking_url() {
    $default = 'https://api.leadconnectorhq.com/widget/booking/nZAjs4Kt86aEyfpwhcll';
    $url     = get_option( 'sc_booking_url', $default );
    if ( empty( $url ) ) {
        $url = $default;
    }
    return apply_filters( 'sc_booking_url', $url );
}

/**
 * Register Booking URL field in Settings -> General for client flexibility
 */
function sc_register_booking_url_setting() {
    register_setting( 'general', 'sc_booking_url', array(
        'type'              => 'string',
        'sanitize_callback' => 'esc_url_raw',
        'default'           => 'https://api.leadconnectorhq.com/widget/booking/nZAjs4Kt86aEyfpwhcll',
    ) );

    add_settings_field(
        'sc_booking_url_field',
        __( 'Discovery Call / Booking Widget URL', 'secure-centric' ),
        'sc_render_booking_url_field',
        'general',
        'default',
        array( 'label_for' => 'sc_booking_url' )
    );
}
add_action( 'admin_init', 'sc_register_booking_url_setting' );

function sc_render_booking_url_field() {
    $val = sc_get_booking_url();
    echo '<input type="url" id="sc_booking_url" name="sc_booking_url" value="' . esc_attr( $val ) . '" class="regular-text code" style="width: 100%; max-width: 600px;" />';
    echo '<p class="description">' . esc_html__( 'Used for all "Book a Discovery Call" and "Book a Call" buttons across the website. Easily editable anytime.', 'secure-centric' ) . '</p>';
}

/**
 * Dynamic URL & Asset Path Normalizer
 *
 * Ensures navigation links, logo image, and template assets resolve cleanly
 * regardless of whether WordPress is hosted in a subdirectory (e.g. localhost/secure-centric)
 * or at the root domain in staging/production (e.g. 82.180.163.13.nip.io or secure-centric.com).
 */
function secure_centric_normalize_buffer_output( $html ) {
    $home_path = trim( wp_parse_url( home_url(), PHP_URL_PATH ) ?: '', '/' );
    if ( empty( $home_path ) ) {
        // Site is at the root domain: strip '/secure-centric/' prefix from internal paths
        $html = preg_replace( '/(href|src|action)=(["\'])\/secure-centric\/(.*?)\2/i', '$1=$2/$3$2', $html );
        $html = preg_replace( '/(href|src|action)=(["\'])\/secure-centric\/?\2/i', '$1=$2/$2', $html );
    }

    return $html;
}

function secure_centric_start_buffer() {
    if ( ! is_admin() ) {
        ob_start( 'secure_centric_normalize_buffer_output' );
    }
}
add_action( 'template_redirect', 'secure_centric_start_buffer', 1 );

/**
 * =========================================================================
 * WordPress Theme Customizer Integration (Appearance -> Customize)
 * Supports Global Colors, Typography, Header Options, Footer Options & CSS
 * =========================================================================
 */

/**
 * Ensure Appearance -> Customize menu item appears in Admin for Block Theme
 */
function secure_centric_add_customizer_menu() {
    add_theme_page(
        __( 'Customize', 'secure-centric' ),
        __( 'Customize', 'secure-centric' ),
        'edit_theme_options',
        'customize.php'
    );
}
add_action( 'admin_menu', 'secure_centric_add_customizer_menu' );

/**
 * Register Customizer Panels, Sections, and Controls
 */
function secure_centric_customize_register( $wp_customize ) {
    // -------------------------------------------------------------------------
    // 1. Global Brand Colors & Typography
    // -------------------------------------------------------------------------
    $wp_customize->add_section( 'sc_global_section', array(
        'title'       => __( 'Global Colors & Typography', 'secure-centric' ),
        'priority'    => 20,
        'description' => __( 'Configure site-wide brand colors and typography. Changes apply instantly across all pages and blocks.', 'secure-centric' ),
    ) );

    // Primary Brand Color (Navy)
    $wp_customize->add_setting( 'sc_primary_color', array(
        'default'           => '#0B1437',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'sc_primary_color', array(
        'label'       => __( 'Primary Brand Color (Navy)', 'secure-centric' ),
        'description' => __( 'Used for headlines, dark backgrounds, navigation, and badges.', 'secure-centric' ),
        'section'     => 'sc_global_section',
        'settings'    => 'sc_primary_color',
    ) ) );

    // Electric Blue Accent
    $wp_customize->add_setting( 'sc_accent_blue', array(
        'default'           => '#2F5BFF',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'sc_accent_blue', array(
        'label'       => __( 'Accent Electric Blue Color', 'secure-centric' ),
        'description' => __( 'Used for primary CTA buttons, active state indicators, and links.', 'secure-centric' ),
        'section'     => 'sc_global_section',
        'settings'    => 'sc_accent_blue',
    ) ) );

    // Cyber Cyan Highlight
    $wp_customize->add_setting( 'sc_cyan_color', array(
        'default'           => '#00D4FF',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'sc_cyan_color', array(
        'label'       => __( 'Cyber Cyan Highlight Color', 'secure-centric' ),
        'description' => __( 'Used for glowing badges, borders, gradients, and accents.', 'secure-centric' ),
        'section'     => 'sc_global_section',
        'settings'    => 'sc_cyan_color',
    ) ) );

    // Light Background (Ice)
    $wp_customize->add_setting( 'sc_ice_bg', array(
        'default'           => '#F4F7FE',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'sc_ice_bg', array(
        'label'       => __( 'Light Section Background (Ice)', 'secure-centric' ),
        'description' => __( 'Used for alternating section backgrounds and light cards.', 'secure-centric' ),
        'section'     => 'sc_global_section',
        'settings'    => 'sc_ice_bg',
    ) ) );

    // Heading Font Family
    $wp_customize->add_setting( 'sc_heading_font', array(
        'default'           => "'Plus Jakarta Sans', 'Manrope', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif",
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'sc_heading_font', array(
        'label'       => __( 'Global Heading Font Family', 'secure-centric' ),
        'description' => __( 'Select font applied to all headings (H1, H2, H3, H4, H5).', 'secure-centric' ),
        'section'     => 'sc_global_section',
        'type'        => 'select',
        'choices'     => array(
            "'Plus Jakarta Sans', 'Manrope', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" => 'Plus Jakarta Sans / Manrope (Geometric Sans)',
            "'Plus Jakarta Sans', sans-serif" => 'Plus Jakarta Sans',
            "'Inter', sans-serif"              => 'Inter (Clean & Modern)',
            "'Roboto', sans-serif"             => 'Roboto (Technical Standard)',
            "'JetBrains Mono', monospace"      => 'JetBrains Mono (Defense/Cyber)',
            "-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" => 'System UI Sans-Serif',
        ),
    ) );

    // Body Font Family
    $wp_customize->add_setting( 'sc_body_font', array(
        'default'           => "'Plus Jakarta Sans', 'Manrope', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif",
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'sc_body_font', array(
        'label'       => __( 'Global Body Font Family', 'secure-centric' ),
        'description' => __( 'Select font applied to body copy, paragraphs, lists, and inputs.', 'secure-centric' ),
        'section'     => 'sc_global_section',
        'type'        => 'select',
        'choices'     => array(
            "'Plus Jakarta Sans', 'Manrope', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" => 'Plus Jakarta Sans / Manrope (Geometric Sans)',
            "'Plus Jakarta Sans', sans-serif" => 'Plus Jakarta Sans',
            "'Inter', sans-serif"              => 'Inter (Clean & Modern)',
            "'Roboto', sans-serif"             => 'Roboto (Technical Standard)',
            "'Open Sans', sans-serif"          => 'Open Sans (Accessible Body)',
            "-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" => 'System UI Sans-Serif',
        ),
    ) );

    // -------------------------------------------------------------------------
    // 2. Header Options
    // -------------------------------------------------------------------------
    $wp_customize->add_section( 'sc_header_section', array(
        'title'       => __( 'Header Options', 'secure-centric' ),
        'priority'    => 25,
        'description' => __( 'Manage header call-to-action button, direct phone number, and links.', 'secure-centric' ),
    ) );

    $wp_customize->add_setting( 'sc_header_cta_text', array(
        'default'           => 'Talk to an Expert →',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'sc_header_cta_text', array(
        'label'   => __( 'Header CTA Button Text', 'secure-centric' ),
        'section' => 'sc_header_section',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'sc_header_cta_url', array(
        'default'           => 'https://api.leadconnectorhq.com/widget/booking/nZAjs4Kt86aEyfpwhcll',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'sc_header_cta_url', array(
        'label'   => __( 'Header CTA Button URL', 'secure-centric' ),
        'section' => 'sc_header_section',
        'type'    => 'url',
    ) );

    $wp_customize->add_setting( 'sc_header_phone', array(
        'default'           => '(323) 410-5941',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'sc_header_phone', array(
        'label'   => __( 'Header Phone Number', 'secure-centric' ),
        'section' => 'sc_header_section',
        'type'    => 'text',
    ) );

    // -------------------------------------------------------------------------
    // 3. Footer Options
    // -------------------------------------------------------------------------
    $wp_customize->add_section( 'sc_footer_section', array(
        'title'       => __( 'Footer Options', 'secure-centric' ),
        'priority'    => 30,
        'description' => __( 'Configure footer contact details, legal disclaimers, and copyright.', 'secure-centric' ),
    ) );

    $wp_customize->add_setting( 'sc_footer_copyright', array(
        'default'           => '© 2026 Secure-Centric Inc. All rights reserved.',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'sc_footer_copyright', array(
        'label'   => __( 'Copyright Notice Text', 'secure-centric' ),
        'section' => 'sc_footer_section',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'sc_footer_legal_notice', array(
        'default'           => 'Secure-Centric is an accredited Cyber AB Registered Provider Organization (RPO). We provide cybersecurity readiness preparation, documentation, and advisory services. We are not a Certified Third-Party Assessment Organization (C3PAO) and do not issue official CMMC certifications.',
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'sc_footer_legal_notice', array(
        'label'   => __( 'Footer Legal Disclaimer Notice', 'secure-centric' ),
        'section' => 'sc_footer_section',
        'type'    => 'textarea',
    ) );
}
add_action( 'customize_register', 'secure_centric_customize_register' );

/**
 * Sanitize and clean font strings for direct CSS output without HTML entities
 */
function secure_centric_clean_css_font( $font_string ) {
    if ( empty( $font_string ) ) {
        return "'Plus Jakarta Sans', 'Manrope', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif";
    }
    // Decode any HTML entities like &#039; or &quot;
    $font = html_entity_decode( $font_string, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
    $font = wp_strip_all_tags( $font );
    // Retain only safe CSS font-family characters: alphanumeric, spaces, commas, quotes, hyphens, underscores
    $font = preg_replace( '/[^a-zA-Z0-9\s,\'"\-_]/', '', $font );
    return trim( $font );
}

/**
 * Output Dynamic CSS Variables and Universal Font Rules from Customizer Settings
 */
function secure_centric_customizer_css() {
    $primary_color = get_theme_mod( 'sc_primary_color', '#0B1437' );
    $accent_blue   = get_theme_mod( 'sc_accent_blue', '#2F5BFF' );
    $cyan_color    = get_theme_mod( 'sc_cyan_color', '#00D4FF' );
    $ice_bg        = get_theme_mod( 'sc_ice_bg', '#F4F7FE' );

    $default_primary = "'Plus Jakarta Sans', 'Manrope', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif";
    $default_mono    = "'JetBrains Mono', 'IBM Plex Mono', Menlo, Monaco, Consolas, monospace";

    $heading_font = secure_centric_clean_css_font( get_theme_mod( 'sc_heading_font', $default_primary ) );
    $body_font    = secure_centric_clean_css_font( get_theme_mod( 'sc_body_font', $default_primary ) );

    echo '<style id="secure-centric-customizer-css">' . "\n";
    echo ':root {' . "\n";
    if ( ! empty( $primary_color ) ) {
        echo '  --color-navy: ' . sanitize_hex_color( $primary_color ) . ' !important;' . "\n";
    }
    if ( ! empty( $accent_blue ) ) {
        echo '  --color-electric-blue: ' . sanitize_hex_color( $accent_blue ) . ' !important;' . "\n";
    }
    if ( ! empty( $cyan_color ) ) {
        echo '  --color-cyber-cyan: ' . sanitize_hex_color( $cyan_color ) . ' !important;' . "\n";
    }
    if ( ! empty( $ice_bg ) ) {
        echo '  --color-ice: ' . sanitize_hex_color( $ice_bg ) . ' !important;' . "\n";
    }
    echo '  --font-primary: ' . $body_font . ' !important;' . "\n";
    echo '  --font-heading: ' . $heading_font . ' !important;' . "\n";
    echo '  --font-body: ' . $body_font . ' !important;' . "\n";
    echo '  --font-mono: ' . $default_mono . ' !important;' . "\n";
    echo '  --wp--preset--font-family--primary: ' . $body_font . ' !important;' . "\n";
    echo '  --wp--preset--font-family--mono: ' . $default_mono . ' !important;' . "\n";
    echo '}' . "\n";
    echo 'html, body {' . "\n";
    echo '  font-family: ' . $body_font . ' !important;' . "\n";
    echo '}' . "\n";
    echo 'h1, h2, h3, h4, h5, h6, .hero-lead, .btn {' . "\n";
    echo '  font-family: ' . $heading_font . ' !important;' . "\n";
    echo '}' . "\n";
    echo '.hero-top-label, .hero-top-badge, .badge-chip, .meta-chip, .breadcrumb, .hero-breadcrumb, .btn-subtext, .subtext, .hero-subtext, span.hero-subtext, div.hero-subtext, .cta-note, .disclaimer, .form-note, .btn-note, .evidence-link, pre, code, .site-data-table th, table thead th {' . "\n";
    echo '  font-family: ' . $default_mono . ' !important;' . "\n";
    echo '}' . "\n";
    echo '.section-eyebrow, .eyebrow { display: none !important; }' . "\n";
    echo '</style>' . "\n";
}
add_action( 'wp_head', 'secure_centric_customizer_css', 100 );

/**
 * Filter Header & Footer Template Parts to Reflect Customizer Settings
 */
function secure_centric_filter_template_parts( $block_content, $block ) {
    if ( ! empty( $block['blockName'] ) && 'core/template-part' === $block['blockName'] ) {
        // Header template part
        if ( isset( $block['attrs']['slug'] ) && 'header' === $block['attrs']['slug'] ) {
            $cta_text = get_theme_mod( 'sc_header_cta_text', 'Talk to an Expert →' );
            $cta_url  = get_theme_mod( 'sc_header_cta_url', 'https://api.leadconnectorhq.com/widget/booking/nZAjs4Kt86aEyfpwhcll' );
            if ( ! empty( $cta_text ) ) {
                $block_content = preg_replace( '/Talk to an Expert &rarr;/i', esc_html( $cta_text ), $block_content );
            }
            if ( ! empty( $cta_url ) ) {
                $block_content = preg_replace( '/href="https:\/\/api\.leadconnectorhq\.com\/widget\/booking\/[^"]+"/i', 'href="' . esc_url( $cta_url ) . '"', $block_content );
            }
        }
        // Footer template part
        if ( isset( $block['attrs']['slug'] ) && 'footer' === $block['attrs']['slug'] ) {
            $footer_legal = get_theme_mod( 'sc_footer_legal_notice', '' );
            if ( ! empty( $footer_legal ) ) {
                $block_content = preg_replace( '/<p class="legal-notice">.*?<\/p>/s', '<p class="legal-notice">' . esc_html( $footer_legal ) . '</p>', $block_content );
            }
            $footer_copy = get_theme_mod( 'sc_footer_copyright', '' );
            if ( ! empty( $footer_copy ) ) {
                $block_content = preg_replace( '/&copy;\s*2026\s*Secure-Centric\s*(?:LLC|Inc)\.?\s*All\s*rights\s*reserved\./i', esc_html( $footer_copy ), $block_content );
            }
        }
    }
    return $block_content;
}
add_filter( 'render_block', 'secure_centric_filter_template_parts', 10, 2 );

// GoHighLevel Settings & Webhooks Admin UI (Settings -> GHL Webhooks)
require_once get_template_directory() . '/inc/ghl-settings.php';

/**
 * --------------------------------------------------------------------------
 * GoHighLevel Webhook Forwarder for Forminator Forms
 * --------------------------------------------------------------------------
 * Seamlessly forwards all form submissions to the corresponding GoHighLevel
 * workflow inbound webhook URL.
 */
function secure_centric_forward_forminator_to_ghl( $form_id, $response, $entry_id ) {
    $flow1_url = get_option( 'sc_ghl_flow1_webhook', 'https://services.leadconnectorhq.com/hooks/WMj6saOcBwOMZmggMv4l/webhook-trigger/d25QEncpiHDximq4fREr' );
    $flow4_url = get_option( 'sc_ghl_flow4_webhook', 'https://services.leadconnectorhq.com/hooks/WMj6saOcBwOMZmggMv4l/webhook-trigger/xF7p64ol6wtyvdgezRpJ' );

    $webhooks = array(
        // Flow 1 - Newsletter Signup
        106 => $flow1_url,
        103 => $flow1_url,
        // Flow 4 - Contact Us Form
        101 => $flow4_url,
    );

    if ( ! isset( $webhooks[ $form_id ] ) ) {
        return;
    }

    $webhook_url = $webhooks[ $form_id ];
    $raw_data    = array();

    if ( ! empty( $entry_id ) ) {
        $entry = new Forminator_Form_Entry_Model( $entry_id );
        if ( ! empty( $entry->meta_data ) ) {
            foreach ( $entry->meta_data as $field_slug => $field_obj ) {
                $raw_data[ $field_slug ] = isset( $field_obj['value'] ) ? $field_obj['value'] : '';
            }
        }
    }

    // Direct fallback to $_POST for maximum reliability
    if ( empty( $raw_data['name-1'] ) && ! empty( $_POST['name-1'] ) ) {
        $raw_data['name-1'] = sanitize_text_field( wp_unslash( $_POST['name-1'] ) );
    }
    if ( empty( $raw_data['email-1'] ) && ! empty( $_POST['email-1'] ) ) {
        $raw_data['email-1'] = sanitize_email( wp_unslash( $_POST['email-1'] ) );
    }
    if ( empty( $raw_data['phone-1'] ) && ! empty( $_POST['phone-1'] ) ) {
        $raw_data['phone-1'] = sanitize_text_field( wp_unslash( $_POST['phone-1'] ) );
    }
    if ( empty( $raw_data['text-1'] ) && ! empty( $_POST['text-1'] ) ) {
        $raw_data['text-1'] = sanitize_text_field( wp_unslash( $_POST['text-1'] ) );
    }
    if ( empty( $raw_data['select-1'] ) && ! empty( $_POST['select-1'] ) ) {
        $raw_data['select-1'] = sanitize_text_field( wp_unslash( $_POST['select-1'] ) );
    }
    if ( empty( $raw_data['textarea-1'] ) && ! empty( $_POST['textarea-1'] ) ) {
        $raw_data['textarea-1'] = sanitize_textarea_field( wp_unslash( $_POST['textarea-1'] ) );
    }

    // Map to standardized GHL Contact payload
    $name = isset( $raw_data['name-1'] ) ? trim( $raw_data['name-1'] ) : '';
    $name_parts = explode( ' ', $name, 2 );
    $first_name = isset( $name_parts[0] ) ? $name_parts[0] : '';
    $last_name  = isset( $name_parts[1] ) ? $name_parts[1] : '';

    $email   = isset( $raw_data['email-1'] ) ? trim( $raw_data['email-1'] ) : '';
    $phone_raw = isset( $raw_data['phone-1'] ) ? trim( $raw_data['phone-1'] ) : '';
    $phone = $phone_raw;
    if ( ! empty( $phone_raw ) ) {
        $clean_digits = preg_replace( '/[^0-9+]/', '', $phone_raw );
        if ( strlen( $clean_digits ) === 10 ) {
            $phone = '+1' . $clean_digits;
        } elseif ( strlen( $clean_digits ) === 11 && strpos( $clean_digits, '1' ) === 0 ) {
            $phone = '+' . $clean_digits;
        } elseif ( ! empty( $clean_digits ) ) {
            $phone = $clean_digits;
        }
    }
    $company = isset( $raw_data['text-1'] ) ? trim( $raw_data['text-1'] ) : '';
    $help    = isset( $raw_data['select-1'] ) ? trim( $raw_data['select-1'] ) : '';
    $message = isset( $raw_data['textarea-1'] ) ? trim( $raw_data['textarea-1'] ) : '';

    $combined_notes = $message;
    if ( ! empty( $help ) ) {
        $combined_notes = "How can we help: " . $help . ( ! empty( $message ) ? "\nMessage: " . $message : '' );
    }

    $form = Forminator_API::get_form( $form_id );
    $form_name = $form ? $form->name : 'Form ' . $form_id;

    $payload = array(
        'first_name'           => $first_name,
        'last_name'            => $last_name,
        'name'                 => $name,
        'Name'                 => $name,
        'full_name'            => $name,
        'email'                => $email,
        'Email'                => $email,
        'phone'                => $phone,
        'Phone'                => $phone,
        'phoneNumber'          => $phone,
        'phone_number'         => $phone,
        'contact_phone'        => $phone,
        'phone-1'              => $phone,
        'company_name'         => $company,
        'Company'              => $company,
        'Company_Name'         => $company,
        'how_can_we_help'      => $help,
        'How_can_we_help'      => $help,
        'how can we help'      => $help,
        'How can we help'      => $help,
        'How can we help?'     => $help,
        'How Can We Help'      => $help,
        'how_can_we_help_?'    => $help,
        'how_can_we_help_value'=> $help,
        'how_can_we_help_label'=> $help,
        'how_can_we_help_slug' => sanitize_title( $help ),
        'how_can_we_help_key'  => strtolower( str_replace( ' ', '_', $help ) ),
        'service'              => $help,
        'service_requested'    => $help,
        'service_interested'   => $help,
        'inquiry_type'         => $help,
        'select-1'             => $help,
        'message'              => $message,
        'Message'              => $message,
        'contact_form_message' => $message,
        'contact_message'      => $message,
        'textarea-1'           => $message,
        'notes'                => $combined_notes,
        'Notes'                => $combined_notes,
        'note'                 => $combined_notes,
        'contact_note'         => $combined_notes,
        'contact_form_notes'   => $combined_notes,
        'contact_us_form_notes'=> $combined_notes,
        'description'          => $combined_notes,
        'form_id'              => $form_id,
        'form_name'            => $form_name,
        'entry_id'             => $entry_id,
        'source'               => 'Secure-Centric Website',
        'page_url'             => isset( $_SERVER['HTTP_REFERER'] ) ? esc_url_raw( $_SERVER['HTTP_REFERER'] ) : get_site_url(),
        'submitted_at'         => gmdate( 'c' ),
        'tags'                 => array( 'source - website', 'website - lead - contact-form' ),
        'raw_fields'           => $raw_data,
    );

    // Apply user field filtering if configured in Settings -> GHL Webhooks
    if ( function_exists( 'sc_filter_payload_by_enabled_fields' ) ) {
        $flow_key = ( 101 === (int) $form_id ) ? 'flow4' : 'flow1';
        $payload  = sc_filter_payload_by_enabled_fields( $payload, $flow_key );
    }

    wp_remote_post( $webhook_url, array(
        'method'      => 'POST',
        'timeout'     => 10,
        'redirection' => 5,
        'httpversion' => '1.1',
        'blocking'    => true,
        'headers'     => array(
            'Content-Type' => 'application/json; charset=utf-8',
        ),
        'body'        => wp_json_encode( $payload ),
    ) );
}
add_action( 'forminator_form_after_save_entry', 'secure_centric_forward_forminator_to_ghl', 10, 3 );
add_action( 'forminator_custom_form_after_save_entry', 'secure_centric_forward_forminator_to_ghl', 10, 3 );

// GoHighLevel Flow 3: Lead Magnet Download Automation & Resource Mapping
require_once get_template_directory() . '/inc/ghl-flow3-lead-magnet.php';

// CMMC Pathfinder Floating Popup (Triggers after 30% page scroll on all pages)
require_once get_template_directory() . '/inc/pathfinder-popup.php';

// Dynamic WordPress Menus for Header & Footer (Appearance -> Menus)
require_once get_template_directory() . '/inc/dynamic-menus.php';

// Custom Post Type & Template: Blog (sc_blog) -> /blog/
require_once get_template_directory() . '/inc/cpt-blog.php';

// Modular Resources Blocks Helpers
require_once get_template_directory() . '/inc/resources-helpers.php';

// WP Admin: Deploy Staging to Live
require_once get_template_directory() . '/inc/admin-deploy.php';

// WP Admin: Clone Pages, Posts & Blogs
require_once get_template_directory() . '/inc/admin-clone.php';

/**
 * Output Favicon and Apple Touch Icons
 */
function sc_output_favicon() {
    $theme_uri = get_template_directory_uri();
    echo '<link rel="shortcut icon" href="' . esc_url( $theme_uri . '/assets/img/favicon.ico' ) . '" type="image/x-icon" />' . "\n";
    echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url( $theme_uri . '/assets/img/favicon-32x32.png' ) . '" />' . "\n";
    echo '<link rel="icon" type="image/png" sizes="16x16" href="' . esc_url( $theme_uri . '/assets/img/favicon-16x16.png' ) . '" />' . "\n";
    echo '<link rel="apple-touch-icon" sizes="180x180" href="' . esc_url( $theme_uri . '/assets/img/apple-touch-icon.png' ) . '" />' . "\n";
}
add_action( 'wp_head', 'sc_output_favicon', 2 );
add_action( 'login_head', 'sc_output_favicon', 2 );
add_action( 'admin_head', 'sc_output_favicon', 2 );

/**
 * Output Analytics & Tracking Tags (Google Analytics, Microsoft Clarity)
 * Added at priority 1 to appear immediately after <head> opens as recommended by Google & Microsoft.
 */
function sc_output_analytics_tracking() {
    ?>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-W5MGMHWMY0"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-W5MGMHWMY0');
</script>

<!-- Microsoft Clarity -->
<script type="text/javascript">
    (function(c,l,a,r,i,t,y){
        c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
        t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
        y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
    })(window, document, "clarity", "script", "zi8bev15xc");
</script>
    <?php
}
add_action( 'wp_head', 'sc_output_analytics_tracking', 1 );




