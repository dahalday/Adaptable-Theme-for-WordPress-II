<?php
/**
 * CME Classic Theme Functions
 * Mirrors the Moodle Classic color scheme and navigation layout.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// Load Theme Settings admin page
require_once get_template_directory() . '/lib/admin/theme-settings.php';

/* -----------------------------------------------
   1. SETUP
   ----------------------------------------------- */
function cme_classic_setup() {
    load_theme_textdomain( 'cme-classic', get_template_directory() . '/languages' );

    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );

    // Set default thumbnail size for post cards
    set_post_thumbnail_size( 800, 450, true );
    add_image_size( 'cme-card-thumb', 600, 338, true );   // 16:9 card thumbnail
    add_image_size( 'cme-hero',       1200, 500, true );  // wide hero / banner

    add_theme_support( 'html5', [
        'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'script', 'style',
    ] );
    add_theme_support( 'customize-selective-refresh-widgets' );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'align-wide' );

    // Custom logo (replaces site-name text in navbar when set)
    add_theme_support( 'custom-logo', [
        'height'      => 60,
        'width'       => 240,
        'flex-height' => true,
        'flex-width'  => true,
        'header-text' => [ 'site-title', 'site-description' ],
    ] );

    // Custom header (banner image below nav)
    add_theme_support( 'custom-header', [
        'default-image'      => '',
        'default-text-color' => '1d2125',
        'width'              => 1320,
        'height'             => 200,
        'flex-height'        => true,
        'flex-width'         => true,
    ] );

    // Custom background
    add_theme_support( 'custom-background', [
        'default-color' => 'f8f9fa',
    ] );

    register_nav_menus( [
        'primary' => __( 'Primary Menu', 'cme-classic' ),
        'footer'  => __( 'Footer Menu',  'cme-classic' ),
    ] );

    // ── Elementor compatibility ──
    add_theme_support( 'elementor' );   // tells Elementor this theme is compatible

    // Required for Elementor's "Page" and "Full Width" canvas modes
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'cme_classic_setup' );

/* -----------------------------------------------
   2. ENQUEUE SCRIPTS & STYLES
   ----------------------------------------------- */
function cme_classic_scripts() {
    $css_ver = filemtime( get_template_directory() . '/style.css' );
    $js_ver  = filemtime( get_template_directory() . '/js/navigation.js' );
    wp_enqueue_style( 'cme-classic-style', get_stylesheet_uri(), [], $css_ver );
    wp_enqueue_script( 'cme-classic-nav', get_template_directory_uri() . '/js/navigation.js', [], $js_ver, true );
}
add_action( 'wp_enqueue_scripts', 'cme_classic_scripts' );

/* -----------------------------------------------
   2b. ELEMENTOR INTEGRATION
   PHP 7.4 – 8.x safe. Never chains nullable objects.
   All Elementor class/function calls are individually
   guarded before use.
   ----------------------------------------------- */

/**
 * Safe helper: returns true only if Elementor is loaded,
 * the Plugin singleton exists, and the given post was built
 * with Elementor. Works on PHP 7.4+.
 *
 * @param int $post_id
 * @return bool
 */
function cme_is_elementor_page( $post_id ) {
    if ( ! did_action( 'elementor/loaded' ) ) {
        return false;
    }
    if ( ! class_exists( '\Elementor\Plugin' ) ) {
        return false;
    }
    $plugin = \Elementor\Plugin::$instance;
    if ( empty( $plugin ) || ! isset( $plugin->documents ) ) {
        return false;
    }
    $doc = $plugin->documents->get( (int) $post_id );
    if ( empty( $doc ) || ! method_exists( $doc, 'is_built_with_elementor' ) ) {
        return false;
    }
    return (bool) $doc->is_built_with_elementor();
}

/**
 * Register the "Elementor Full Width" page template.
 * Keeps our navbar + footer but removes the page-header card
 * and sidebar so Elementor content fills the full content area.
 */
function cme_classic_elementor_page_templates( $templates ) {
    $templates['templates/elementor-full-width.php'] = __( 'Elementor Full Width', 'cme-classic' );
    return $templates;
}
add_filter( 'theme_page_templates', 'cme_classic_elementor_page_templates' );

/**
 * Enqueue Elementor-specific CSS fixes.
 * Only runs when Elementor plugin is active.
 */
function cme_classic_elementor_scripts() {
    if ( ! did_action( 'elementor/loaded' ) ) {
        return;
    }
    $inline = '
        .elementor-page .site-main > article.card,
        .elementor-page .site-main > article {
            background: none; border: none; box-shadow: none; padding: 0; margin: 0;
        }
        .elementor-page .card-body { padding: 0; }
        .elementor-full-width-tpl #page-header { display: none; }
        .elementor-full-width-tpl #page-wrapper,
        .elementor-full-width-tpl .content-sidebar-wrap { padding: 0; }
        .elementor-full-width-tpl .site-main { max-width: 100%; width: 100%; }
        body.elementor-template-canvas #site-navigation-wrapper,
        body.elementor-template-canvas #site-header-band,
        body.elementor-template-canvas #breadcrumb-bar,
        body.elementor-template-canvas #colophon,
        body.elementor-template-canvas #top-bar { display: none !important; }
        body.elementor-template-canvas #page-wrapper { padding: 0; margin: 0; }
        .elementor-section.elementor-section-stretched { left: 0 !important; width: 100% !important; }
        .elementor-popup-modal { z-index: 9999 !important; }
    ';
    wp_add_inline_style( 'cme-classic-style', $inline );
}
add_action( 'wp_enqueue_scripts', 'cme_classic_elementor_scripts', 20 );

/**
 * Register header/footer locations for Elementor Pro Theme Builder.
 * Only fires when Elementor Pro is active.
 */
function cme_classic_elementor_locations( $elementor_theme_manager ) {
    if ( ! is_object( $elementor_theme_manager ) ) {
        return;
    }
    if ( method_exists( $elementor_theme_manager, 'register_location' ) ) {
        $elementor_theme_manager->register_location( 'header' );
        $elementor_theme_manager->register_location( 'footer' );
    }
}
add_action( 'elementor/theme/register_locations', 'cme_classic_elementor_locations' );

/**
 * Add body class when page uses our Elementor Full Width template.
 */
function cme_classic_elementor_body_class( $classes ) {
    if ( is_page_template( 'templates/elementor-full-width.php' ) ) {
        $classes[] = 'elementor-full-width-tpl';
    }
    return $classes;
}
add_filter( 'body_class', 'cme_classic_elementor_body_class' );
function cme_classic_widgets_init() {

    // ── Primary / default sidebar ──
    register_sidebar( [
        'name'          => __( 'Primary Sidebar (default)', 'cme-classic' ),
        'id'            => 'sidebar-1',
        'description'   => __( 'Default sidebar shown on Pages and Posts when no specific sidebar is assigned.', 'cme-classic' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ] );

    // ── Context-specific sidebars ──
    $sidebars = [
        [ 'id' => 'page-sidebar',        'name' => 'Pages Sidebar',              'desc' => 'Shown in the sidebar on static Pages. Overrides Primary Sidebar.' ],
        [ 'id' => 'blog-sidebar',        'name' => 'Blog / Posts Sidebar',       'desc' => 'Shown on single blog posts and the blog archive. Overrides Primary Sidebar.' ],
        [ 'id' => 'faqs-sidebar',        'name' => 'FAQs Page Sidebar',          'desc' => 'Shown on pages with the URL slug "faq" or "faqs".' ],
        [ 'id' => 'shop-sidebar',        'name' => 'Shop Page Sidebar',          'desc' => 'Sidebar for the WooCommerce shop / product archive.' ],
        [ 'id' => 'single-shop-sidebar', 'name' => 'Single Product Sidebar',     'desc' => 'Sidebar for individual WooCommerce product pages.' ],
    ];
    foreach ( $sidebars as $s ) {
        register_sidebar( [
            'name'          => __( $s['name'], 'cme-classic' ),
            'id'            => $s['id'],
            'description'   => __( $s['desc'], 'cme-classic' ),
            'before_widget' => '<section id="%1$s" class="widget %2$s">',
            'after_widget'  => '</section>',
            'before_title'  => '<h2 class="widget-title">',
            'after_title'   => '</h2>',
        ] );
    }

    // ── Top Bar ──
    register_sidebar( [
        'name'          => __( 'Top Bar (above navigation)', 'cme-classic' ),
        'id'            => 'top-bar',
        'description'   => __( 'Thin dark bar displayed ABOVE the main navigation bar.', 'cme-classic' ),
        'before_widget' => '<div id="%1$s" class="widget top-bar-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<span class="widget-title top-bar-title">',
        'after_title'   => '</span>',
    ] );

    // ── Home page 3-column areas ──
    $home = [
        'home-left'   => 'Home Page - Left Column',
        'home-middle' => 'Home Page - Middle Column',
        'home-right'  => 'Home Page - Right Column',
    ];
    foreach ( $home as $id => $name ) {
        register_sidebar( [
            'name'          => __( $name, 'cme-classic' ),
            'id'            => $id,
            'description'   => __( 'One of three side-by-side widget columns on the Home page.', 'cme-classic' ),
            'before_widget' => '<div id="%1$s" class="widget home-col-widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="widget-title home-widget-title">',
            'after_title'   => '</h3>',
        ] );
    }

    // ── Blog bottom ──
    register_sidebar( [
        'name'          => __( 'Blog - Below Posts (full width)', 'cme-classic' ),
        'id'            => 'blog-bottom',
        'description'   => __( 'Full-width widget area displayed below the blog post loop on the blog page.', 'cme-classic' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ] );

    // ── Footer columns ──
    foreach ( [ 'footer-1' => 'Footer - Column 1 (left)', 'footer-2' => 'Footer - Column 2 (centre)', 'footer-3' => 'Footer - Column 3 (right)' ] as $id => $name ) {
        register_sidebar( [
            'name'          => __( $name, 'cme-classic' ),
            'id'            => $id,
            'description'   => __( 'One of three columns in the site footer.', 'cme-classic' ),
            'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="footer-widget-title">',
            'after_title'   => '</h3>',
        ] );
    }
}
add_action( 'widgets_init', 'cme_classic_widgets_init' );

// Use the classic (legacy) widget screen so the dropdown picker works
add_filter( 'gutenberg_use_widgets_block_editor', '__return_false' );
add_filter( 'use_widgets_block_editor',           '__return_false' );


/* -----------------------------------------------
   4. CUSTOM NAV WALKER
   Outputs Bootstrap-style primary nav with sub-menus.
   ----------------------------------------------- */
class CME_Nav_Walker extends Walker_Nav_Menu {

    public function start_lvl( &$output, $depth = 0, $args = null ) {
        $output .= '<ul class="sub-menu">';
    }

    public function end_lvl( &$output, $depth = 0, $args = null ) {
        $output .= '</ul>';
    }

    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $classes   = empty( $item->classes ) ? [] : (array) $item->classes;
        $classes[] = 'menu-item-' . $item->ID;

        $has_children = in_array( 'menu-item-has-children', (array) $item->classes );
        if ( $has_children ) {
            $classes[] = 'has-dropdown';
        }

        $class_names = implode( ' ', array_filter( array_unique( $classes ) ) );
        $output .= '<li class="' . esc_attr( $class_names ) . '">';

        $atts           = [];
        $atts['href']   = ! empty( $item->url ) ? $item->url : '#';
        $atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
        $atts['target'] = ! empty( $item->target ) ? $item->target : '';
        $atts['rel']    = ! empty( $item->xfn ) ? $item->xfn : '';
        $atts['class']  = $depth === 0 ? 'nav-link' : 'dropdown-item';
        if ( $has_children && $depth === 0 ) {
            $atts['aria-haspopup'] = 'true';
            $atts['aria-expanded'] = 'false';
        }

        $attributes = '';
        foreach ( $atts as $attr => $value ) {
            if ( $value !== '' ) {
                $attributes .= ' ' . $attr . '="' . esc_attr( $value ) . '"';
            }
        }

        $title  = apply_filters( 'the_title', $item->title, $item->ID );
        $output .= '<a' . $attributes . '>' . esc_html( $title ) . '</a>';
    }

    public function end_el( &$output, $item, $depth = 0, $args = null ) {
        $output .= '</li>';
    }
}

/* -----------------------------------------------
   5. EXCERPT LENGTH
   ----------------------------------------------- */
function cme_classic_excerpt_length( $length ) {
    return 30;
}
add_filter( 'excerpt_length', 'cme_classic_excerpt_length' );

function cme_classic_excerpt_more( $more ) {
    return '&hellip; <a class="read-more" href="' . get_permalink() . '">' . __( 'Read more', 'cme-classic' ) . '</a>';
}
add_filter( 'excerpt_more', 'cme_classic_excerpt_more' );

/* -----------------------------------------------
   6. BODY CLASSES helper
   ----------------------------------------------- */
function cme_classic_body_classes( $classes ) {
    if ( is_singular() && ! is_front_page() ) {
        $classes[] = 'single-content';
    }
    // Add resolved layout class
    if ( is_singular() ) {
        $meta   = get_post_meta( get_the_ID(), '_cme_layout', true ) ?: 'default';
        $layout = ( $meta === 'default' ) ? cme_get_option( 'default_layout', 'sidebar-right' ) : $meta;
        $classes[] = 'layout-' . sanitize_html_class( $layout );
    }
    return $classes;
}
add_filter( 'body_class', 'cme_classic_body_classes' );

/* -----------------------------------------------
   9. HOME PLACEHOLDER
   Shown in admin when no widgets are assigned yet
   ----------------------------------------------- */
function cme_classic_home_placeholder( $label ) {
    if ( ! current_user_can( 'edit_theme_options' ) ) return;
    echo '<div class="home-placeholder">';
    echo '<p class="home-placeholder-title">' . esc_html( $label ) . '</p>';
    printf(
        '<p>' . __( 'Go to <a href="%s">Widgets</a> to add widgets to this area.', 'cme-classic' ) . '</p>',
        esc_url( admin_url( 'widgets.php' ) )
    );
    echo '</div>';
}

/* -----------------------------------------------
   9b. SIDEBAR RENDERER
   Always outputs the sidebar. When empty, shows a
   dashed "add widgets" notice to admins only.
   This avoids is_active_sidebar() blocking display.
   ----------------------------------------------- */
function cme_render_sidebar( $sidebar_id = 'sidebar-1' ) {
    // Buffer output — dynamic_sidebar() returns false when empty
    ob_start();
    $has_widgets = dynamic_sidebar( $sidebar_id );
    $output = ob_get_clean();

    if ( $has_widgets && $output ) {
        echo $output; // widgets found — output them
    } else {
        // Empty sidebar — show placeholder to admins only
        if ( current_user_can( 'edit_theme_options' ) ) {
            $names = [
                'sidebar-1'          => 'Main Sidebar',
                'page-sidebar'       => 'Page Sidebar',
                'blog-sidebar'       => 'Blog Sidebar',
                'faqs-sidebar'       => 'FAQs Sidebar',
                'shop-sidebar'       => 'Shop Sidebar',
                'single-shop-sidebar'=> 'Single Shop Sidebar',
            ];
            $label = isset( $names[ $sidebar_id ] ) ? $names[ $sidebar_id ]
                   : ucwords( str_replace( [ '-', '_' ], ' ', $sidebar_id ) );
            echo '<div class="sidebar-empty-notice">';
            echo '<strong>' . esc_html( $label ) . '</strong>';
            printf(
                '<p>' . __( 'No widgets yet. <a href="%s">Add widgets</a> to this area.', 'cme-classic' ) . '</p>',
                esc_url( admin_url( 'widgets.php' ) )
            );
            echo '</div>';
        }
        // Non-admins: silent empty column (grid space preserved by CSS)
    }
}

/* -----------------------------------------------
   10. LAYOUT META BOX
   Adds a "Layout Settings" meta box to posts & pages
   with options: default | full-width | sidebar-left | sidebar-right
   ----------------------------------------------- */
function cme_classic_add_layout_meta_box() {
    $screens = [ 'post', 'page' ];
    foreach ( $screens as $screen ) {
        add_meta_box(
            'cme-layout-settings',
            __( 'Layout Settings', 'cme-classic' ),
            'cme_classic_layout_meta_box_html',
            $screen,
            'normal',
            'default'
        );
    }
}
add_action( 'add_meta_boxes', 'cme_classic_add_layout_meta_box' );

function cme_classic_layout_meta_box_html( $post ) {
    $current = get_post_meta( $post->ID, '_cme_layout', true );
    if ( ! $current ) $current = 'default';
    wp_nonce_field( 'cme_layout_nonce', 'cme_layout_nonce' );

    $layouts = [
        'default'       => [
            'label' => __( 'Default Layout set in Theme Settings', 'cme-classic' ),
            'svg'   => cme_layout_icon_default(),
        ],
        'full-width'    => [
            'label' => __( 'Full Width (no sidebar)', 'cme-classic' ),
            'svg'   => cme_layout_icon_full(),
        ],
        'sidebar-right' => [
            'label' => __( 'Content / Sidebar', 'cme-classic' ),
            'svg'   => cme_layout_icon_right(),
        ],
        'sidebar-left'  => [
            'label' => __( 'Sidebar / Content', 'cme-classic' ),
            'svg'   => cme_layout_icon_left(),
        ],
    ];
    ?>
    <div class="cme-layout-box">
        <p class="cme-layout-label">
            <input type="radio" name="_cme_layout" value="default"
                <?php checked( $current, 'default' ); ?>>
            <?php esc_html_e( 'Default Layout set in Theme Settings', 'cme-classic' ); ?>
        </p>
        <div class="cme-layout-icons">
        <?php foreach ( $layouts as $key => $data ) : ?>
            <label class="cme-layout-option <?php echo ( $current === $key ) ? 'selected' : ''; ?>"
                   title="<?php echo esc_attr( $data['label'] ); ?>">
                <input type="radio" name="_cme_layout" value="<?php echo esc_attr( $key ); ?>"
                    <?php checked( $current, $key ); ?> style="display:none;">
                <?php echo $data['svg']; // SVG is safe markup ?>
                <span><?php echo esc_html( $data['label'] ); ?></span>
            </label>
        <?php endforeach; ?>
        </div>

        <p style="margin-top:1rem;">
            <label for="cme_custom_body_class"><strong><?php esc_html_e( 'Custom Body Class', 'cme-classic' ); ?></strong></label><br>
            <input type="text" id="cme_custom_body_class" name="_cme_body_class"
                   value="<?php echo esc_attr( get_post_meta( $post->ID, '_cme_body_class', true ) ); ?>"
                   style="width:100%;margin-top:.25rem;">
        </p>
        <p>
            <label for="cme_custom_post_class"><strong><?php esc_html_e( 'Custom Post Class', 'cme-classic' ); ?></strong></label><br>
            <input type="text" id="cme_custom_post_class" name="_cme_post_class"
                   value="<?php echo esc_attr( get_post_meta( $post->ID, '_cme_post_class', true ) ); ?>"
                   style="width:100%;margin-top:.25rem;">
        </p>
    </div>

    <style>
    .cme-layout-box { padding: .5rem 0; }
    .cme-layout-label { margin-bottom: .75rem; }
    .cme-layout-icons { display: flex; gap: 1rem; flex-wrap: wrap; align-items: flex-start; }
    .cme-layout-option {
        display: flex; flex-direction: column; align-items: center; gap: .4rem;
        cursor: pointer; padding: .5rem; border: 2px solid #ddd;
        border-radius: 4px; background: #fafafa; min-width: 90px; text-align: center;
        font-size: 11px; color: #555; transition: border-color .15s;
    }
    .cme-layout-option:hover  { border-color: #aaa; }
    .cme-layout-option.selected,
    .cme-layout-option:has(input:checked) { border-color: #0f6cbf; background: #f0f7ff; color: #0f6cbf; }
    .cme-layout-option svg { width: 60px; height: 45px; }
    </style>
    <script>
    document.querySelectorAll('.cme-layout-option input[type=radio]').forEach(function(radio){
        radio.addEventListener('change', function(){
            document.querySelectorAll('.cme-layout-option').forEach(function(el){ el.classList.remove('selected'); });
            radio.closest('.cme-layout-option').classList.add('selected');
        });
    });
    </script>
    <?php
}

/* Layout SVG icon helpers */
function cme_layout_icon_default() {
    return '<svg viewBox="0 0 60 45" xmlns="http://www.w3.org/2000/svg">
        <rect x="1" y="1" width="58" height="10" rx="1" fill="#aaa"/>
        <rect x="1" y="14" width="40" height="20" rx="1" fill="#bbb"/>
        <rect x="44" y="14" width="15" height="20" rx="1" fill="#ccc"/>
        <rect x="1" y="37" width="58" height="7" rx="1" fill="#aaa"/>
    </svg>';
}
function cme_layout_icon_full() {
    return '<svg viewBox="0 0 60 45" xmlns="http://www.w3.org/2000/svg">
        <rect x="1" y="1" width="58" height="10" rx="1" fill="#aaa"/>
        <rect x="1" y="14" width="58" height="20" rx="1" fill="#bbb"/>
        <rect x="1" y="37" width="58" height="7" rx="1" fill="#aaa"/>
    </svg>';
}
function cme_layout_icon_right() {
    return '<svg viewBox="0 0 60 45" xmlns="http://www.w3.org/2000/svg">
        <rect x="1" y="1" width="58" height="10" rx="1" fill="#aaa"/>
        <rect x="1" y="14" width="42" height="20" rx="1" fill="#bbb"/>
        <rect x="46" y="14" width="13" height="20" rx="1" fill="#ccc"/>
        <rect x="1" y="37" width="58" height="7" rx="1" fill="#aaa"/>
    </svg>';
}
function cme_layout_icon_left() {
    return '<svg viewBox="0 0 60 45" xmlns="http://www.w3.org/2000/svg">
        <rect x="1" y="1" width="58" height="10" rx="1" fill="#aaa"/>
        <rect x="1" y="14" width="13" height="20" rx="1" fill="#ccc"/>
        <rect x="17" y="14" width="42" height="20" rx="1" fill="#bbb"/>
        <rect x="1" y="37" width="58" height="7" rx="1" fill="#aaa"/>
    </svg>';
}

/* Save layout meta */
function cme_classic_save_layout_meta( $post_id ) {
    if ( ! isset( $_POST['cme_layout_nonce'] ) ) return;
    if ( ! wp_verify_nonce( $_POST['cme_layout_nonce'], 'cme_layout_nonce' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    $allowed_layouts = [ 'default', 'full-width', 'sidebar-right', 'sidebar-left' ];

    if ( isset( $_POST['_cme_layout'] ) && in_array( $_POST['_cme_layout'], $allowed_layouts, true ) ) {
        update_post_meta( $post_id, '_cme_layout', sanitize_key( $_POST['_cme_layout'] ) );
    }
    if ( isset( $_POST['_cme_body_class'] ) ) {
        update_post_meta( $post_id, '_cme_body_class', sanitize_html_class( $_POST['_cme_body_class'] ) );
    }
    if ( isset( $_POST['_cme_post_class'] ) ) {
        update_post_meta( $post_id, '_cme_post_class', sanitize_html_class( $_POST['_cme_post_class'] ) );
    }
}
add_action( 'save_post', 'cme_classic_save_layout_meta' );

/* -----------------------------------------------
   7. CUSTOMIZER — Navbar brand text & site identity
   ----------------------------------------------- */
function cme_classic_customize_register( $wp_customize ) {

    // WordPress already has blogname / blogdescription in Site Identity.
    // We just make them live-preview-aware and add our extra settings.

    // Live-refresh the site title in the navbar
    $wp_customize->get_setting( 'blogname' )->transport = 'postMessage';
    $wp_customize->get_setting( 'blogdescription' )->transport = 'postMessage';

    // ---- CME Classic Options panel ----
    $wp_customize->add_panel( 'cme_classic_panel', [
        'title'    => __( 'CME Classic Theme Options', 'cme-classic' ),
        'priority' => 160,
    ] );

    // Section: Navbar
    $wp_customize->add_section( 'cme_navbar_section', [
        'title'    => __( 'Navbar', 'cme-classic' ),
        'panel'    => 'cme_classic_panel',
        'priority' => 10,
    ] );

    // Navbar brand override (if you want different text from the WP site title)
    $wp_customize->add_setting( 'cme_navbar_brand_text', [
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ] );
    $wp_customize->add_control( 'cme_navbar_brand_text', [
        'label'       => __( 'Navbar Brand Text Override', 'cme-classic' ),
        'description' => __( 'Leave blank to use the WordPress Site Title (Settings → General).', 'cme-classic' ),
        'section'     => 'cme_navbar_section',
        'type'        => 'text',
    ] );

    // Navbar tagline toggle
    $wp_customize->add_setting( 'cme_show_tagline', [
        'default'           => false,
        'sanitize_callback' => 'rest_sanitize_boolean',
    ] );
    $wp_customize->add_control( 'cme_show_tagline', [
        'label'   => __( 'Show tagline below brand text', 'cme-classic' ),
        'section' => 'cme_navbar_section',
        'type'    => 'checkbox',
    ] );

    // Show / hide brand text toggle
    $wp_customize->add_setting( 'cme_show_navbar_brand', [
        'default'           => true,
        'sanitize_callback' => 'rest_sanitize_boolean',
        'transport'         => 'postMessage',
    ] );
    $wp_customize->add_control( 'cme_show_navbar_brand', [
        'label'       => __( 'Show Brand / Page Title in Header Band', 'cme-classic' ),
        'description' => __( 'Uncheck to hide the site name / page title text. Useful when using a logo or header image only.', 'cme-classic' ),
        'section'     => 'cme_navbar_section',
        'type'        => 'checkbox',
    ] );

    // Show / hide header image toggle
    $wp_customize->add_setting( 'cme_show_header_image', [
        'default'           => false,
        'sanitize_callback' => 'rest_sanitize_boolean',
    ] );
    $wp_customize->add_control( 'cme_show_header_image', [
        'label'       => __( 'Show Header Image in Header Band', 'cme-classic' ),
        'description' => __( 'Display the image set under Header Image (above) inside the blue header band.', 'cme-classic' ),
        'section'     => 'header_image',   // WordPress built-in Header Image section
        'type'        => 'checkbox',
        'priority'    => 5,
    ] );

    // Section: Colors
    $wp_customize->add_section( 'cme_colors_section', [
        'title'    => __( 'Accent Colors', 'cme-classic' ),
        'panel'    => 'cme_classic_panel',
        'priority' => 20,
    ] );

    $wp_customize->add_setting( 'cme_primary_color', [
        'default'           => '#0f6cbf',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ] );
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'cme_primary_color', [
        'label'   => __( 'Primary / Link Color', 'cme-classic' ),
        'section' => 'cme_colors_section',
    ] ) );
}
add_action( 'customize_register', 'cme_classic_customize_register' );

/**
 * Output dynamic CSS for Customizer color changes.
 */
function cme_classic_customizer_css() {
    $primary = get_theme_mod( 'cme_primary_color', '#0f6cbf' );
    if ( $primary === '#0f6cbf' ) return; // no output needed for default
    ?>
    <style id="cme-customizer-css">
        :root {
            --primary:    <?php echo esc_attr( $primary ); ?>;
            --link-color: <?php echo esc_attr( $primary ); ?>;
        }
    </style>
    <?php
}
add_action( 'wp_head', 'cme_classic_customizer_css' );

/**
 * Customizer live preview JS.
 */
function cme_classic_customize_preview_js() {
    wp_enqueue_script(
        'cme-classic-customizer-preview',
        get_template_directory_uri() . '/js/customizer-preview.js',
        [ 'customize-preview' ],
        '1.0',
        true
    );
}
add_action( 'customize_preview_init', 'cme_classic_customize_preview_js' );

/* -----------------------------------------------
   8. HELPER — get navbar brand label
   Checks: Customizer override → Theme Settings → WP Site Title
   ----------------------------------------------- */
function cme_classic_navbar_brand_label() {
    // Priority 1: Theme Settings override (Appearance → Theme Settings → Navbar Brand Text)
    $override = cme_get_option( 'navbar_brand', '' );
    if ( ! empty( $override ) ) return esc_html( $override );

    // Priority 2: Customizer text override
    $customizer = get_theme_mod( 'cme_navbar_brand_text', '' );
    if ( ! empty( $customizer ) ) return esc_html( $customizer );

    // Priority 3: WordPress site title (Settings → General → Site Title)
    $label = apply_filters( 'cme_navbar_brand_label_filter', esc_html( get_bloginfo( 'name' ) ) );
    return $label;
}

