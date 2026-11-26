<?php
/**
 * Custom Post Type: Blog (sc_blog)
 * URL structure: /blog/post-slug/
 * Includes default block template matching the wireframe for instant authoring.
 *
 * @package SecureCentric
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register Custom Post Type & Taxonomy
 */
function sc_register_blog_cpt() {
    $labels = array(
        'name'                  => _x( 'Blog Posts', 'Post Type General Name', 'secure-centric' ),
        'singular_name'         => _x( 'Blog Post', 'Post Type Singular Name', 'secure-centric' ),
        'menu_name'             => __( 'Blog', 'secure-centric' ),
        'name_admin_bar'        => __( 'Blog Post', 'secure-centric' ),
        'archives'              => __( 'Blog Archives', 'secure-centric' ),
        'attributes'            => __( 'Post Attributes', 'secure-centric' ),
        'parent_item_colon'     => __( 'Parent Blog Post:', 'secure-centric' ),
        'all_items'             => __( 'All Blog Posts', 'secure-centric' ),
        'add_new_item'          => __( 'Add New Blog Post', 'secure-centric' ),
        'add_new'               => __( 'Add New', 'secure-centric' ),
        'new_item'              => __( 'New Blog Post', 'secure-centric' ),
        'edit_item'             => __( 'Edit Blog Post', 'secure-centric' ),
        'update_item'           => __( 'Update Blog Post', 'secure-centric' ),
        'view_item'             => __( 'View Blog Post', 'secure-centric' ),
        'view_items'            => __( 'View Blog Posts', 'secure-centric' ),
        'search_items'          => __( 'Search Blog Posts', 'secure-centric' ),
        'not_found'             => __( 'No blog posts found', 'secure-centric' ),
        'not_found_in_trash'    => __( 'No blog posts found in Trash', 'secure-centric' ),
        'featured_image'        => __( 'Cover Image (16:9)', 'secure-centric' ),
        'set_featured_image'    => __( 'Set cover image', 'secure-centric' ),
        'remove_featured_image' => __( 'Remove cover image', 'secure-centric' ),
        'use_featured_image'    => __( 'Use as cover image', 'secure-centric' ),
        'insert_into_item'      => __( 'Insert into blog post', 'secure-centric' ),
        'uploaded_to_this_item' => __( 'Uploaded to this blog post', 'secure-centric' ),
        'items_list'            => __( 'Blog posts list', 'secure-centric' ),
        'items_list_navigation' => __( 'Blog posts list navigation', 'secure-centric' ),
        'filter_items_list'     => __( 'Filter blog posts list', 'secure-centric' ),
    );

    // Default modular template pre-loaded when author clicks "Add New"
    $default_template = array(
        array(
            'secure-centric/blog-hero',
            array(
                'category'     => 'Learn from our CMMC experts',
                'title'        => 'Do You Need GCC High for CMMC? Maybe Not for the Whole Company',
                'excerpt'      => 'Short answer: it depends on where CUI actually lives. Here’s how to tell before you buy licenses.',
                'btnText'      => 'Read the article',
                'btnUrl'       => '#takeaways',
                'authorName'   => 'Jake Celler',
                'authorTitle'  => 'Lead CMMC Registered Practitioner',
                'authorHandle' => '@Secure-Centric',
                'authorUrl'    => '/about/',
                'postDate'     => gmdate( 'M j, Y' ),
                'readTime'     => '7 min read',
            ),
        ),
        array(
            'secure-centric/blog-layout',
            array(
                'promoTitle'   => 'Not sure if you handle CUI?',
                'promoDesc'    => 'Find out before you spend on CMMC.',
                'promoBtnText' => 'Book my free CUI session',
                'promoBtnUrl'  => '/cui-session/',
            ),
            array(
                // 1. Key Takeaways
                array(
                    'secure-centric/blog-takeaways',
                    array(
                        'anchorId' => 'takeaways',
                        'eyebrow'  => '// KEY TAKEAWAYS',
                        'item1'    => 'Scope first: find where CUI is stored, processed and sent before choosing a cloud.',
                        'item2'    => 'An enclave can keep CUI in a smaller, separate environment instead of moving every user.',
                        'item3'    => 'Any cloud that stores CUI must meet DFARS 252.204-7012’s cloud requirements.',
                        'item4'    => 'Verify the boundary in practice: email, file shares and remote access are where scope leaks.',
                    ),
                ),
                // 2. Lead Paragraph
                array(
                    'core/paragraph',
                    array(
                        'content'   => 'You need a cloud environment that meets DFARS 252.204-7012 wherever CUI lives. That may be a small enclave, not your whole company. Here’s how to decide.',
                        'className' => 'sc-blog-lead-p',
                    ),
                ),
                // 3. Section: Where does CUI actually live?
                array(
                    'core/heading',
                    array(
                        'level'   => 2,
                        'content' => 'Where does CUI actually live in your environment?',
                        'anchor'  => 'where-cui-lives',
                    ),
                ),
                array(
                    'core/paragraph',
                    array(
                        'content' => 'Before you price any cloud, map how CUI moves through your company. The answer decides how big your CMMC boundary is, and that decides most of the cost.',
                    ),
                ),
                array(
                    'core/heading',
                    array(
                        'level'   => 3,
                        'content' => 'Start with how CUI arrives',
                    ),
                ),
                array(
                    'core/paragraph',
                    array(
                        'content' => 'CUI usually enters through a few paths: email from a prime, a supplier portal, or a file transfer. List each one, then follow where the files go next.',
                    ),
                ),
                array(
                    'core/list',
                    array(
                        'values' => '<li>Which inboxes receive drawings or specs?</li><li>Which file shares or folders store them?</li><li>Which machines open, edit or print them?</li>',
                    ),
                ),
                array(
                    'core/heading',
                    array(
                        'level'   => 4,
                        'content' => 'Check email first',
                    ),
                ),
                array(
                    'core/paragraph',
                    array(
                        'content' => 'Email is where scope leaks most easily. One forwarded drawing can pull an entire mailbox system into scope.',
                    ),
                ),
                // 4. Requirement -> Reality Block
                array(
                    'secure-centric/blog-requirement-reality',
                    array(
                        'eyebrow'           => '// REQUIREMENT → REALITY',
                        'citation'          => 'NIST SP 800-171 Rev. 2 · 3.13.11',
                        'plainEnglishTitle' => 'In plain English',
                        'plainEnglishText'  => 'When encryption protects CUI, it must use FIPS-validated cryptography.',
                        'onSiteTitle'       => 'What we check on site',
                        'onSiteText'        => 'That the module in use is validated, not just that encryption is turned on.',
                    ),
                ),
                // 5. Section: Enclave or whole company?
                array(
                    'core/heading',
                    array(
                        'level'   => 2,
                        'content' => 'Enclave or whole company?',
                        'anchor'  => 'enclave',
                    ),
                ),
                array(
                    'core/paragraph',
                    array(
                        'content' => 'Both can work. The right choice depends on how many people touch CUI and how it moves between teams.',
                    ),
                ),
                // 6. Claimed vs. Verified Table
                array(
                    'secure-centric/blog-claimed-verified',
                    array(
                        'col1Header' => 'CLAIMED (ON PAPER)',
                        'col2Header' => 'VERIFIED (IN PRACTICE)',
                        'row1Claim'  => '“All CUI stays in our enclave.”',
                        'row1Verify' => 'Check where drawings land when a buyer emails them.',
                        'row2Claim'  => '“MFA is on for everyone.”',
                        'row2Verify' => 'Check the VPN, the remote-support tool and admin logins too.',
                        'row3Claim'  => '“Only engineering handles CUI.”',
                        'row3Verify' => 'Check purchasing, quality and shipping inboxes.',
                    ),
                ),
                array(
                    'core/heading',
                    array(
                        'level'   => 3,
                        'content' => 'When an enclave makes sense',
                    ),
                ),
                array(
                    'core/list',
                    array(
                        'values' => '<li>A small group of people works with CUI.</li><li>CUI arrives through a few predictable paths.</li><li>The rest of the company doesn’t need to see it.</li>',
                    ),
                ),
                array(
                    'core/heading',
                    array(
                        'level'   => 3,
                        'content' => 'When the whole company should move',
                    ),
                ),
                array(
                    'core/list',
                    array(
                        'values' => '<li>Most teams touch CUI in daily work.</li><li>Separating people and data would slow the business down.</li>',
                    ),
                ),
                // 7. Inline CTA
                array(
                    'secure-centric/blog-inline-cta',
                    array(
                        'title'       => 'Not sure if you handle CUI?',
                        'description' => 'Find out where it’s likely showing up before you spend time and money on CMMC.',
                        'btnText'     => 'Book my free CUI session',
                        'btnUrl'      => '/cui-session/',
                        'subtext'     => 'No cost and no obligation.',
                    ),
                ),
                // 8. Section: Do this next
                array(
                    'core/heading',
                    array(
                        'level'   => 2,
                        'content' => 'Do this next',
                        'anchor'  => 'next',
                    ),
                ),
                array(
                    'secure-centric/blog-steps',
                    array(
                        'step1' => 'List every path CUI takes into your company.',
                        'step2' => 'Count the people who need to work with it.',
                        'step3' => 'Price an enclave and a full move side by side before you buy.',
                    ),
                ),
                // 9. For Your Boss
                array(
                    'secure-centric/blog-for-boss',
                    array(
                        'eyebrow'    => '// FOR YOUR BOSS',
                        'line1Label' => 'What’s required:',
                        'line1Text'  => 'CUI must live in an environment that meets DFARS 252.204-7012.',
                        'line2Label' => 'The decision:',
                        'line2Text'  => 'a smaller enclave or a full company move.',
                        'line3Label' => 'Next step:',
                        'line3Text'  => 'map CUI flows, then compare both options’ cost.',
                    ),
                ),
                // 10. FAQ Section
                array(
                    'core/heading',
                    array(
                        'level'   => 2,
                        'content' => 'Frequently asked questions',
                        'anchor'  => 'faq',
                    ),
                ),
                array(
                    'secure-centric/accordion-faq',
                    array(
                        'eyebrow'     => '// FREQUENTLY ASKED QUESTIONS',
                        'title'       => 'Common questions',
                        'description' => 'Specific questions regarding your CMMC Level 2 boundary and cloud architecture.',
                        'faq1Q'       => 'Is GCC High required for CMMC Level 2?',
                        'faq1A'       => 'Not necessarily for your entire company. If CUI is isolated inside a compliant enclave, only the enclave environment needs to meet DFARS 252.204-7012 requirements.',
                        'faq2Q'       => 'Can an enclave pass a CMMC assessment?',
                        'faq2A'       => 'Yes. C3PAO assessors evaluate the defined CMMC assessment boundary. A defensibly bounded enclave with documented boundaries and access controls can achieve full certification.',
                        'faq3Q'       => 'What does an enclave cost compared with a full move?',
                        'faq3A'       => 'For companies where only a subset of staff touch defense specs, an enclave typically saves 60% to 80% on annual licensing, migration, and compliance overhead.',
                    ),
                ),
                // 11. Sources
                array(
                    'core/group',
                    array(
                        'className' => 'sc-blog-sources-box',
                    ),
                    array(
                        array(
                            'core/paragraph',
                            array(
                                'content'   => '// SOURCES',
                                'className' => 'sc-blog-eyebrow',
                            ),
                        ),
                        array(
                            'core/list',
                            array(
                                'className' => 'sc-blog-sources-list',
                                'values'    => '<li><a href="https://dodcio.defense.gov" target="_blank" rel="noopener">DoD CIO: CMMC Level 2 Scoping Guide</a></li><li><a href="https://www.acquisition.gov/dfars/252.204-7012-safeguarding-covered-defense-information-and-cyber-incident-reporting" target="_blank" rel="noopener">DFARS 252.204-7012</a></li><li><a href="https://csrc.nist.gov/publications/detail/sp/800-171/rev-2/final" target="_blank" rel="noopener">NIST SP 800-171 Rev. 2</a></li>',
                            ),
                        ),
                    ),
                ),
                // 12. Author Bio Card
                array(
                    'secure-centric/blog-author-bio',
                    array(
                        'eyebrow'      => '// ABOUT THE AUTHOR',
                        'name'         => 'Jake Celler',
                        'initials'     => 'JC',
                        'role'         => 'Lead CMMC Practitioner · Cyber AB Registered Practitioner (RP)',
                        'bio'          => 'Over a decade of defense industrial base compliance experience. Jake guides defense contractors through boundary scoping, enclave design, on-site walkthroughs, and assessor-ready System Security Plans (SSP).',
                        'linkedinUrl'  => 'https://www.linkedin.com/company/secure-centric/',
                        'morePostsUrl' => '/blog/',
                    ),
                ),
            ),
        ),
        // 13. Related Articles Grid
        array(
            'secure-centric/blog-related-articles',
            array(
                'eyebrow'       => '// KEEP READING',
                'title'         => 'Related articles',
                'card1Tag'      => 'WHAT CHANGED',
                'card1Title'    => 'CMMC Update: What Changed, What Didn’t',
                'card1ReadTime' => '5 min read',
                'card1Url'      => '/cmmc/',
                'card2Tag'      => 'SELF-ASSESSMENT',
                'card2Title'    => 'How to Score Your SPRS Self-Assessment Honestly',
                'card2ReadTime' => '6 min read',
                'card2Url'      => '/resources/checklist/level-2/',
                'card3Tag'      => 'FIELD NOTES',
                'card3Title'    => 'MFA on Paper vs. in Practice',
                'card3ReadTime' => '4 min read',
                'card3Url'      => '/nist-800-171/',
            ),
        ),
        // 14. Final Consultation CTA Band
        array(
            'secure-centric/blog-cta-band',
            array(
                'title'       => 'Your CMMC Requirements Are Defined. Let’s Address Them.',
                'description' => 'Talk with Secure-Centric about your contract requirements, current security posture, and the steps toward CMMC compliance.',
                'btnText'     => 'Schedule a 30-Minute Consultation',
                'btnUrl'      => 'https://api.leadconnectorhq.com/widget/booking/nZAjs4Kt86aEyfpwhcll',
            ),
        ),
    );

    $args = array(
        'label'               => __( 'Blog Post', 'secure-centric' ),
        'description'         => __( 'Secure-Centric CMMC and defense compliance insights and intelligence articles.', 'secure-centric' ),
        'labels'              => $labels,
        'supports'            => array( 'title', 'editor', 'thumbnail', 'excerpt', 'author', 'revisions', 'custom-fields' ),
        'taxonomies'          => array( 'blog_category' ),
        'hierarchical'        => false,
        'public'              => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_position'       => 5,
        'menu_icon'           => 'dashicons-welcome-write-blog',
        'show_in_admin_bar'   => true,
        'show_in_nav_menus'   => true,
        'can_export'          => true,
        'has_archive'         => 'blog',
        'exclude_from_search' => false,
        'publicly_queryable'  => true,
        'show_in_rest'        => true, // Enables modern Gutenberg Block Editor
        'template'            => $default_template,
        'template_lock'       => false, // Allows full user editability, re-ordering, and customization
        'rewrite'             => array(
            'slug'       => 'blog',
            'with_front' => false,
        ),
    );

    register_post_type( 'sc_blog', $args );

    // Register Blog Categories taxonomy
    register_taxonomy(
        'blog_category',
        array( 'sc_blog' ),
        array(
            'hierarchical'      => true,
            'labels'            => array(
                'name'              => _x( 'Blog Categories', 'taxonomy general name', 'secure-centric' ),
                'singular_name'     => _x( 'Blog Category', 'taxonomy singular name', 'secure-centric' ),
                'search_items'      => __( 'Search Blog Categories', 'secure-centric' ),
                'all_items'         => __( 'All Blog Categories', 'secure-centric' ),
                'parent_item'       => __( 'Parent Category', 'secure-centric' ),
                'parent_item_colon' => __( 'Parent Category:', 'secure-centric' ),
                'edit_item'         => __( 'Edit Category', 'secure-centric' ),
                'update_item'       => __( 'Update Category', 'secure-centric' ),
                'add_new_item'      => __( 'Add New Category', 'secure-centric' ),
                'new_item_name'     => __( 'New Category Name', 'secure-centric' ),
                'menu_name'         => __( 'Categories', 'secure-centric' ),
            ),
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'show_in_rest'      => true,
            'rewrite'           => array(
                'slug'       => 'blog/category',
                'with_front' => false,
            ),
        )
    );
}
add_action( 'init', 'sc_register_blog_cpt', 0 );

/**
 * Register Gutenberg Block Pattern for Single Blog Template
 * Allows editors to re-insert or reset the full wireframe layout at any time.
 */
function sc_register_blog_pattern() {
    register_block_pattern_category(
        'secure-centric-blog',
        array( 'label' => __( 'Secure-Centric: Blog Articles', 'secure-centric' ) )
    );
}
add_action( 'init', 'sc_register_blog_pattern' );
