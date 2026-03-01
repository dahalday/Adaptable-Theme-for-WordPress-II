<?php
/**
 * CME Classic – Theme Settings Admin Page  v1.3
 * Appearance → Theme Settings
 */
if ( ! defined( 'ABSPATH' ) ) exit;

// Needed for is_plugin_active()
if ( ! function_exists( 'is_plugin_active' ) ) {
    require_once ABSPATH . 'wp-admin/includes/plugin.php';
}

/* -----------------------------------------------
   Register the Appearance → Theme Settings page
   ----------------------------------------------- */
function cme_classic_add_theme_settings_page() {
    add_theme_page(
        __( 'CME Adaptable Theme Settings', 'cme-classic' ),
        __( 'Theme Settings',             'cme-classic' ),
        'edit_theme_options',
        'cme-classic-settings',
        'cme_classic_theme_settings_page'
    );
}
add_action( 'admin_menu', 'cme_classic_add_theme_settings_page' );

/* -----------------------------------------------
   Register settings
   ----------------------------------------------- */
function cme_classic_register_settings() {
    register_setting( 'cme_classic_options', 'cme_classic_options', array(
        'sanitize_callback' => 'cme_classic_sanitize_options',
    ) );

    // General
    add_settings_section( 'cme_section_general', '', '__return_false', 'cme-classic-settings' );
    add_settings_field( 'default_layout',  __( 'Default Page Layout', 'cme-classic' ),  'cme_field_default_layout',  'cme-classic-settings', 'cme_section_general' );
    add_settings_field( 'primary_color',   __( 'Primary / Accent Color', 'cme-classic' ),'cme_field_primary_color',  'cme-classic-settings', 'cme_section_general' );
    add_settings_field( 'site_title',      __( 'Site Title', 'cme-classic' ),              'cme_field_site_title',        'cme-classic-settings', 'cme_section_general' );
    add_settings_field( 'navbar_brand',       __( 'Header Brand Text Override', 'cme-classic' ),   'cme_field_navbar_brand',      'cme-classic-settings', 'cme_section_general' );
    add_settings_field( 'show_navbar_brand',   __( 'Show Brand Text in Header', 'cme-classic' ),   'cme_field_show_navbar_brand',  'cme-classic-settings', 'cme_section_general' );
    add_settings_field( 'show_header_image',   __( 'Show Header Image', 'cme-classic' ),            'cme_field_show_header_image',  'cme-classic-settings', 'cme_section_general' );
    add_settings_field( 'show_tagline',        __( 'Show Tagline in Navbar', 'cme-classic' ),       'cme_field_show_tagline',       'cme-classic-settings', 'cme_section_general' );
    add_settings_field( 'content_width',   __( 'Content Area Width', 'cme-classic' ),      'cme_field_content_width',  'cme-classic-settings', 'cme_section_general' );

    // ── Typography section ──
    add_settings_section( 'cme_section_typography', '', '__return_false', 'cme-classic-settings' );
    add_settings_field( 'header_font',      __( 'Header / Brand Font', 'cme-classic' ),  'cme_field_header_font',      'cme-classic-settings', 'cme_section_typography' );
    add_settings_field( 'header_font_size', __( 'Header Font Size', 'cme-classic' ),     'cme_field_header_font_size', 'cme-classic-settings', 'cme_section_typography' );
    add_settings_field( 'body_font',        __( 'Body Text Font', 'cme-classic' ),       'cme_field_body_font',        'cme-classic-settings', 'cme_section_typography' );
    add_settings_field( 'body_font_size',   __( 'Body Font Size', 'cme-classic' ),       'cme_field_body_font_size',   'cme-classic-settings', 'cme_section_typography' );

    // Navbar colours
    add_settings_section( 'cme_section_nav_colors', '', '__return_false', 'cme-classic-settings' );
    add_settings_field( 'topbar_bg_color',     __( 'Top Bar Background', 'cme-classic' ),       'cme_field_topbar_bg',       'cme-classic-settings', 'cme_section_nav_colors' );
    add_settings_field( 'topbar_text_color',   __( 'Top Bar Text Color', 'cme-classic' ),        'cme_field_topbar_text',     'cme-classic-settings', 'cme_section_nav_colors' );
    add_settings_field( 'nav_bg_color',        __( 'Navbar Background', 'cme-classic' ),         'cme_field_nav_bg',          'cme-classic-settings', 'cme_section_nav_colors' );
    add_settings_field( 'nav_text_color',      __( 'Navbar Text Color', 'cme-classic' ),          'cme_field_nav_text',        'cme-classic-settings', 'cme_section_nav_colors' );
    add_settings_field( 'nav_link_color',      __( 'Navbar Link Color', 'cme-classic' ),          'cme_field_nav_link',        'cme-classic-settings', 'cme_section_nav_colors' );
    add_settings_field( 'nav_highlight_color', __( 'Active / Hover Highlight Color', 'cme-classic' ), 'cme_field_nav_highlight', 'cme-classic-settings', 'cme_section_nav_colors' );
    add_settings_field( 'topbar_bell_url',      __( 'Bell Icon Link (recent post)', 'cme-classic' ),    'cme_field_topbar_bell_url',    'cme-classic-settings', 'cme_section_nav_colors' );
    add_settings_field( 'topbar_message_url', __( 'Message Icon Link (contact page)', 'cme-classic' ), 'cme_field_topbar_message_url', 'cme-classic-settings', 'cme_section_nav_colors' );

    // Homepage
    add_settings_section( 'cme_section_homepage', '', '__return_false', 'cme-classic-settings' );
    add_settings_field( 'homepage_show_intro', __( 'Show Introduction Block', 'cme-classic' ), 'cme_field_homepage_show_intro', 'cme-classic-settings', 'cme_section_homepage' );
    add_settings_field( 'homepage_title',      __( 'Introduction Title', 'cme-classic' ),      'cme_field_homepage_title',      'cme-classic-settings', 'cme_section_homepage' );
    add_settings_field( 'homepage_intro',      __( 'Introduction Text', 'cme-classic' ),       'cme_field_homepage_intro',      'cme-classic-settings', 'cme_section_homepage' );

    // Social & Contact
    add_settings_section( 'cme_section_social', '', '__return_false', 'cme-classic-settings' );
    add_settings_field( 'social_facebook',       __( 'Facebook URL', 'cme-classic' ),         'cme_field_social_facebook',   'cme-classic-settings', 'cme_section_social' );
    add_settings_field( 'social_youtube',        __( 'YouTube URL', 'cme-classic' ),           'cme_field_social_youtube',    'cme-classic-settings', 'cme_section_social' );
    add_settings_field( 'social_twitter',        __( 'X / Twitter URL', 'cme-classic' ),       'cme_field_social_twitter',    'cme-classic-settings', 'cme_section_social' );
    add_settings_field( 'social_instagram',      __( 'Instagram URL', 'cme-classic' ),         'cme_field_social_instagram',  'cme-classic-settings', 'cme_section_social' );
    add_settings_field( 'social_linkedin',       __( 'LinkedIn URL', 'cme-classic' ),          'cme_field_social_linkedin',   'cme-classic-settings', 'cme_section_social' );
    add_settings_field( 'footer_contact_url',    __( 'Contact Us Page URL', 'cme-classic' ),   'cme_field_contact_url',       'cme-classic-settings', 'cme_section_social' );
    add_settings_field( 'footer_contact_label',  __( 'Contact Link Label', 'cme-classic' ),    'cme_field_contact_label',     'cme-classic-settings', 'cme_section_social' );

    // Footer
    add_settings_section( 'cme_section_footer', '', '__return_false', 'cme-classic-settings' );
    add_settings_field( 'footer_text', __( 'Footer Copyright Text', 'cme-classic' ), 'cme_field_footer_text', 'cme-classic-settings', 'cme_section_footer' );
}
add_action( 'admin_init', 'cme_classic_register_settings' );

/* -----------------------------------------------
   Sanitize
   ----------------------------------------------- */
function cme_classic_sanitize_options( $input ) {
    $clean = array();

    // General
    $allowed_layouts = array( 'default', 'full-width', 'sidebar-right', 'sidebar-left' );
    $clean['default_layout'] = ( isset( $input['default_layout'] ) && in_array( $input['default_layout'], $allowed_layouts, true ) )
        ? $input['default_layout'] : 'default';
    $clean['primary_color']  = isset( $input['primary_color'] )  ? sanitize_hex_color( $input['primary_color'] )  : '#0f6cbf';
    $clean['navbar_brand']      = isset( $input['navbar_brand'] )      ? sanitize_text_field( $input['navbar_brand'] ) : '';

    // Site Title — save to WordPress core blogname option so it changes everywhere
    if ( isset( $input['site_title'] ) && ! empty( trim( $input['site_title'] ) ) ) {
        update_option( 'blogname', sanitize_text_field( $input['site_title'] ) );
    }
    $clean['show_navbar_brand'] = ! empty( $input['show_navbar_brand'] ) ? 1 : 0;
    $clean['show_header_image'] = ! empty( $input['show_header_image'] ) ? 1 : 0;
    $clean['show_tagline']      = ! empty( $input['show_tagline'] )      ? 1 : 0;

    // Nav colours
    $color_fields = array(
        'topbar_bg_color'     => '#0a4f8f',
        'topbar_text_color'   => '#ffffff',
        'nav_bg_color'        => '#0f6cbf',
        'nav_text_color'      => '#ffffff',
        'nav_link_color'      => '#ffffff',
        'nav_highlight_color' => '#ffc107',
    );
    foreach ( $color_fields as $field => $default ) {
        $clean[ $field ] = isset( $input[ $field ] ) ? sanitize_hex_color( $input[ $field ] ) : $default;
        if ( empty( $clean[ $field ] ) ) $clean[ $field ] = $default;
    }

    // Homepage
    $clean['homepage_show_intro'] = ! empty( $input['homepage_show_intro'] ) ? 1 : 0;
    $clean['homepage_title']      = isset( $input['homepage_title'] ) ? sanitize_text_field( $input['homepage_title'] ) : '';
    $clean['homepage_intro']      = isset( $input['homepage_intro'] ) ? wp_kses_post( $input['homepage_intro'] ) : '';

    // Social
    $url_fields = array( 'social_facebook', 'social_youtube', 'social_twitter', 'social_instagram', 'social_linkedin', 'footer_contact_url' );
    foreach ( $url_fields as $field ) {
        $clean[ $field ] = isset( $input[ $field ] ) ? esc_url_raw( $input[ $field ] ) : '';
    }
    $clean['footer_contact_label'] = isset( $input['footer_contact_label'] ) ? sanitize_text_field( $input['footer_contact_label'] ) : 'Contact Us';

    // Footer
    $clean['footer_text'] = isset( $input['footer_text'] ) ? wp_kses_post( $input['footer_text'] ) : '';

    // Content width
    $allowed_widths = array( '1200px', '1320px', '1440px', '1600px', '100%' );
    $clean['content_width'] = ( isset( $input['content_width'] ) && in_array( $input['content_width'], $allowed_widths, true ) )
        ? $input['content_width'] : '1320px';

    // Typography — validate against allowed font list
    $allowed_fonts = cme_get_allowed_fonts();
    $clean['header_font'] = ( isset( $input['header_font'] ) && array_key_exists( $input['header_font'], $allowed_fonts ) )
        ? $input['header_font'] : 'roboto';
    $clean['body_font']   = ( isset( $input['body_font']   ) && array_key_exists( $input['body_font'],   $allowed_fonts ) )
        ? $input['body_font']   : 'roboto';

    // Font sizes — allow integer px values between 10 and 120
    $header_size = isset( $input['header_font_size'] ) ? absint( $input['header_font_size'] ) : 32;
    $clean['header_font_size'] = ( $header_size >= 10 && $header_size <= 120 ) ? $header_size : 32;
    $body_size   = isset( $input['body_font_size']   ) ? absint( $input['body_font_size']   ) : 16;
    $clean['body_font_size']   = ( $body_size   >= 10 && $body_size   <= 60  ) ? $body_size   : 16;

    // Top bar icon URLs
    $clean['topbar_bell_url']    = isset( $input['topbar_bell_url'] )    ? esc_url_raw( $input['topbar_bell_url'] )    : '';
    $clean['topbar_message_url'] = isset( $input['topbar_message_url'] ) ? esc_url_raw( $input['topbar_message_url'] ) : '';

    return $clean;
}

/* -----------------------------------------------
   Helper
   ----------------------------------------------- */
function cme_get_option( $key, $default = '' ) {
    $opts = get_option( 'cme_classic_options', array() );
    return isset( $opts[ $key ] ) ? $opts[ $key ] : $default;
}

/* -----------------------------------------------
   Colour picker helper
   ----------------------------------------------- */
function cme_color_field( $key, $default, $label = '' ) {
    $val = cme_get_option( $key, $default );
    $uid = 'cme_color_' . $key;
    echo '<div class="cme-color-row">';
    if ( $label ) echo '<span class="cme-color-label">' . esc_html( $label ) . '</span>';
    echo '<input type="color" id="' . esc_attr( $uid ) . '" name="cme_classic_options[' . esc_attr( $key ) . ']" value="' . esc_attr( $val ) . '">';
    echo '<input type="text" id="' . esc_attr( $uid ) . '_txt" value="' . esc_attr( $val ) . '" maxlength="7" style="width:80px;" readonly>';
    echo '</div>';
    echo '<script>document.getElementById("' . esc_js( $uid ) . '").addEventListener("input",function(e){document.getElementById("' . esc_js( $uid ) . '_txt").value=e.target.value;});</script>';
}

/* -----------------------------------------------
   Field callbacks — General
   ----------------------------------------------- */
function cme_field_default_layout() {
    $current = cme_get_option( 'default_layout', 'sidebar-right' );
    $layouts = array(
        'full-width'    => array( 'label' => __( 'Full Width',        'cme-classic' ), 'svg' => cme_layout_icon_full()  ),
        'sidebar-right' => array( 'label' => __( 'Content / Sidebar', 'cme-classic' ), 'svg' => cme_layout_icon_right() ),
        'sidebar-left'  => array( 'label' => __( 'Sidebar / Content', 'cme-classic' ), 'svg' => cme_layout_icon_left()  ),
    );
    echo '<div class="cme-layout-icons" style="display:flex;gap:1rem;flex-wrap:wrap;">';
    foreach ( $layouts as $key => $data ) {
        $sel = ( $current === $key ) ? 'selected' : '';
        echo '<label class="cme-layout-option ' . $sel . '" title="' . esc_attr( $data['label'] ) . '">';
        echo '<input type="radio" name="cme_classic_options[default_layout]" value="' . esc_attr( $key ) . '"';
        checked( $current, $key );
        echo ' style="display:none;">';
        echo $data['svg'];
        echo '<span>' . esc_html( $data['label'] ) . '</span>';
        echo '</label>';
    }
    echo '</div>';
    echo '<p class="description">' . __( 'Default layout used on posts and pages set to "Default" in their Layout Settings.', 'cme-classic' ) . '</p>';
}

function cme_field_primary_color() {
    cme_color_field( 'primary_color', '#0f6cbf' );
    echo '<p class="description">' . __( 'Used for links, buttons, widget underlines and page accents.', 'cme-classic' ) . '</p>';
}
function cme_field_site_title() {
    $current = get_option( 'blogname', '' );
    echo '<input type="text" name="cme_classic_options[site_title]" value="' . esc_attr( $current ) . '" class="regular-text">';
    echo '<p class="description">' . __( 'The WordPress site title shown in the header, browser tab, and SEO. Changes Settings → General → Site Title.', 'cme-classic' ) . '</p>';
}
function cme_field_navbar_brand() {
    $val = cme_get_option( 'navbar_brand', '' );
    echo '<input type="text" name="cme_classic_options[navbar_brand]" value="' . esc_attr( $val ) . '" class="regular-text">';
    echo '<p class="description">' . __( 'Override the header band text with something different from the Site Title above. Leave blank to use the Site Title.', 'cme-classic' ) . '</p>';
}
function cme_field_show_navbar_brand() {
    $val = cme_get_option( 'show_navbar_brand', 1 );  // on by default
    echo '<label><input type="checkbox" name="cme_classic_options[show_navbar_brand]" value="1"' . checked( 1, $val, false ) . '> ';
    echo __( 'Display the site/page title text in the large header band', 'cme-classic' ) . '</label>';
    echo '<p class="description">' . __( 'Uncheck to hide the brand text — useful when using a logo or header image only.', 'cme-classic' ) . '</p>';
}
function cme_field_show_header_image() {
    $val       = cme_get_option( 'show_header_image', 0 );  // off by default
    $has_image = get_header_image();
    echo '<label><input type="checkbox" name="cme_classic_options[show_header_image]" value="1"' . checked( 1, $val, false ) . '> ';
    echo __( 'Display header image in the header band (set via Appearance → Customize → Header Image)', 'cme-classic' ) . '</label>';
    if ( ! $has_image ) {
        echo '<p class="description" style="color:#d63638;">' . __( 'No header image set yet. Go to Appearance → Customize → Header Image to upload one.', 'cme-classic' ) . '</p>';
    } else {
        echo '<p class="description">' . sprintf( __( 'Current header image: <a href="%s" target="_blank">preview</a>', 'cme-classic' ), esc_url( $has_image ) ) . '</p>';
    }
}
function cme_field_show_tagline() {
    $val = cme_get_option( 'show_tagline', 0 );
    echo '<label><input type="checkbox" name="cme_classic_options[show_tagline]" value="1"' . checked( 1, $val, false ) . '> ';
    echo __( 'Display site tagline next to the brand name in the navbar', 'cme-classic' ) . '</label>';
}

/* -----------------------------------------------
   Field callbacks — Navbar Colours
   ----------------------------------------------- */
function cme_field_topbar_bg()      { cme_color_field( 'topbar_bg_color',     '#0a4f8f' ); echo '<p class="description">' . __( 'Background of the thin dark bar at the very top of the page.', 'cme-classic' ) . '</p>'; }
function cme_field_topbar_text()    { cme_color_field( 'topbar_text_color',   '#ffffff' ); echo '<p class="description">' . __( 'Text and icon colour in the top bar.', 'cme-classic' ) . '</p>'; }
function cme_field_nav_bg()         { cme_color_field( 'nav_bg_color',        '#0f6cbf' ); echo '<p class="description">' . __( 'Main navigation bar background colour.', 'cme-classic' ) . '</p>'; }
function cme_field_nav_text()       { cme_color_field( 'nav_text_color',      '#ffffff' ); echo '<p class="description">' . __( 'Brand name text colour in the navbar.', 'cme-classic' ) . '</p>'; }
function cme_field_nav_link()       { cme_color_field( 'nav_link_color',      '#ffffff' ); echo '<p class="description">' . __( 'Default menu item link colour.', 'cme-classic' ) . '</p>'; }
function cme_field_topbar_notices_label() {
    $val = cme_get_option( 'topbar_notices_label', '' );
    echo '<input type="text" name="cme_classic_options[topbar_notices_label]" value="' . esc_attr( $val ) . '" class="regular-text" placeholder="' . esc_attr( get_bloginfo('name') . ' NOTICES' ) . '">';
    echo '<p class="description">' . __( 'Label shown next to the notification icons in the thin top bar.', 'cme-classic' ) . '</p>';
}

function cme_field_topbar_bell_url() {
    $val = cme_get_option( 'topbar_bell_url', '' );
    $recent = get_posts( array( 'numberposts' => 1, 'post_status' => 'publish' ) );
    $placeholder = ! empty( $recent ) ? get_permalink( $recent[0]->ID ) : home_url( '/blog' );
    echo '<input type="url" name="cme_classic_options[topbar_bell_url]" value="' . esc_attr( $val ) . '" class="regular-text" placeholder="' . esc_attr( $placeholder ) . '">';
    echo '<p class="description">' . __( 'URL the bell (notification) icon links to. Leave blank to auto-link to the most recent post.', 'cme-classic' ) . '</p>';
}
function cme_field_topbar_message_url() {
    $val = cme_get_option( 'topbar_message_url', '' );
    echo '<input type="url" name="cme_classic_options[topbar_message_url]" value="' . esc_attr( $val ) . '" class="regular-text" placeholder="' . esc_attr( home_url( '/contact' ) ) . '">';
    echo '<p class="description">' . __( 'URL the message (chat) icon links to. Leave blank to auto-link to /contact.', 'cme-classic' ) . '</p>';
}
function cme_field_content_width() {
    $val = cme_get_option( 'content_width', '1320px' );
    $widths = array(
        '1200px' => __( 'Narrow (1200px)', 'cme-classic' ),
        '1320px' => __( 'Standard (1320px) — Default', 'cme-classic' ),
        '1440px' => __( 'Wide (1440px)', 'cme-classic' ),
        '1600px' => __( 'Extra Wide (1600px)', 'cme-classic' ),
        '100%'   => __( 'Full Browser Width (100%)', 'cme-classic' ),
    );
    echo '<select name="cme_classic_options[content_width]">';
    foreach ( $widths as $w => $label ) {
        echo '<option value="' . esc_attr( $w ) . '"' . selected( $val, $w, false ) . '>' . esc_html( $label ) . '</option>';
    }
    echo '</select>';
    echo '<p class="description">' . __( 'Maximum width of the page content area. Standard (1320px) matches the Moodle Adaptable default.', 'cme-classic' ) . '</p>';
}
function cme_field_nav_highlight()  { cme_color_field( 'nav_highlight_color', '#ffc107' ); echo '<p class="description">' . __( 'Active/current page underline and hover highlight colour.', 'cme-classic' ) . '</p>'; }

/* -----------------------------------------------
   Font helper — allowed font list
   ----------------------------------------------- */
function cme_get_allowed_fonts() {
    return array(
        // System / default
        'system'       => array( 'label' => 'System Default (sans-serif)', 'stack' => "-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif", 'google' => '' ),
        // Sans-serif
        'open-sans'    => array( 'label' => 'Open Sans',        'stack' => "'Open Sans', sans-serif",        'google' => 'Open+Sans:wght@400;600;700' ),
        'roboto'       => array( 'label' => 'Roboto',           'stack' => "'Roboto', sans-serif",           'google' => 'Roboto:wght@400;500;700' ),
        'lato'         => array( 'label' => 'Lato',             'stack' => "'Lato', sans-serif",             'google' => 'Lato:wght@400;700' ),
        'nunito'       => array( 'label' => 'Nunito',           'stack' => "'Nunito', sans-serif",           'google' => 'Nunito:wght@400;600;700' ),
        'raleway'      => array( 'label' => 'Raleway',          'stack' => "'Raleway', sans-serif",          'google' => 'Raleway:wght@400;600;700' ),
        'source-sans'  => array( 'label' => 'Source Sans 3',    'stack' => "'Source Sans 3', sans-serif",    'google' => 'Source+Sans+3:wght@400;600;700' ),
        'inter'        => array( 'label' => 'Inter',            'stack' => "'Inter', sans-serif",            'google' => 'Inter:wght@400;500;700' ),
        'montserrat'   => array( 'label' => 'Montserrat',       'stack' => "'Montserrat', sans-serif",       'google' => 'Montserrat:wght@400;600;700' ),
        'poppins'      => array( 'label' => 'Poppins',          'stack' => "'Poppins', sans-serif",          'google' => 'Poppins:wght@400;600;700' ),
        'pt-sans'      => array( 'label' => 'PT Sans',          'stack' => "'PT Sans', sans-serif",          'google' => 'PT+Sans:wght@400;700' ),
        'noto-sans'    => array( 'label' => 'Noto Sans',        'stack' => "'Noto Sans', sans-serif",        'google' => 'Noto+Sans:wght@400;700' ),
        'ubuntu'       => array( 'label' => 'Ubuntu',           'stack' => "'Ubuntu', sans-serif",           'google' => 'Ubuntu:wght@400;500;700' ),
        'mulish'       => array( 'label' => 'Mulish',           'stack' => "'Mulish', sans-serif",           'google' => 'Mulish:wght@400;600;700' ),
        'barlow'       => array( 'label' => 'Barlow',           'stack' => "'Barlow', sans-serif",           'google' => 'Barlow:wght@400;600;700' ),
        // Serif
        'georgia'      => array( 'label' => 'Georgia (serif)',  'stack' => "Georgia, 'Times New Roman', serif", 'google' => '' ),
        'merriweather' => array( 'label' => 'Merriweather',     'stack' => "'Merriweather', serif",          'google' => 'Merriweather:wght@400;700' ),
        'playfair'     => array( 'label' => 'Playfair Display', 'stack' => "'Playfair Display', serif",      'google' => 'Playfair+Display:wght@400;700' ),
        'pt-serif'     => array( 'label' => 'PT Serif',         'stack' => "'PT Serif', serif",              'google' => 'PT+Serif:wght@400;700' ),
        'lora'         => array( 'label' => 'Lora',             'stack' => "'Lora', serif",                  'google' => 'Lora:wght@400;700' ),
        'noto-serif'   => array( 'label' => 'Noto Serif',       'stack' => "'Noto Serif', serif",            'google' => 'Noto+Serif:wght@400;700' ),
    );
}

function cme_font_select_field( $option_key, $default = 'roboto' ) {
    $val   = cme_get_option( $option_key, $default );
    $fonts = cme_get_allowed_fonts();
    echo '<select name="cme_classic_options[' . esc_attr( $option_key ) . ']" style="min-width:240px;">';
    $groups = array(
        'System'      => array( 'system', 'georgia' ),
        'Sans-Serif'  => array( 'open-sans','roboto','lato','nunito','raleway','source-sans','inter','montserrat','poppins','pt-sans','noto-sans','ubuntu','mulish','barlow' ),
        'Serif'       => array( 'merriweather','playfair','pt-serif','lora','noto-serif' ),
    );
    foreach ( $groups as $group_label => $keys ) {
        echo '<optgroup label="' . esc_attr( $group_label ) . '">';
        foreach ( $keys as $key ) {
            if ( ! isset( $fonts[ $key ] ) ) continue;
            echo '<option value="' . esc_attr( $key ) . '"' . selected( $val, $key, false ) . '>' . esc_html( $fonts[ $key ]['label'] ) . '</option>';
        }
        echo '</optgroup>';
    }
    echo '</select>';
}

function cme_field_header_font() {
    cme_font_select_field( 'header_font', 'roboto' );
    echo '<p class="description">' . __( 'Font used for the site title in the header band and page headings.', 'cme-classic' ) . '</p>';
}
function cme_font_size_field( $option_key, $default, $min, $max, $preview_text, $preview_style = '' ) {
    $val     = (int) cme_get_option( $option_key, $default );
    $val     = max( $min, min( $max, $val ) );
    $range_id   = esc_attr( $option_key ) . '_range';
    $preview_id = esc_attr( $option_key ) . '_preview';
    ?>
    <div style="display:flex;align-items:center;gap:.75rem;flex-wrap:wrap;">
        <input type="range"
               id="<?php echo $range_id; ?>"
               min="<?php echo $min; ?>" max="<?php echo $max; ?>" step="1"
               value="<?php echo $val; ?>"
               style="width:220px;cursor:pointer;"
               oninput="cmeSync('<?php echo esc_js( $option_key ); ?>',this.value)">
        <input type="number"
               name="cme_classic_options[<?php echo esc_attr( $option_key ); ?>]"
               id="<?php echo esc_attr( $option_key ); ?>"
               min="<?php echo $min; ?>" max="<?php echo $max; ?>"
               value="<?php echo $val; ?>"
               style="width:72px;"
               oninput="cmeSync('<?php echo esc_js( $option_key ); ?>',this.value)">
        <span style="color:#666;font-size:.9rem;">px</span>
    </div>
    <div id="<?php echo $preview_id; ?>"
         style="margin-top:.6rem;font-size:<?php echo $val; ?>px;line-height:1.4;transition:font-size .1s;<?php echo esc_attr( $preview_style ); ?>">
        <?php echo esc_html( $preview_text ); ?>
    </div>
    <?php
}

function cme_field_header_font_size() {
    cme_font_size_field(
        'header_font_size', 32, 16, 80,
        get_bloginfo( 'name' ) ?: 'Sunshine Learner',
        'font-weight:700;color:#0f6cbf;'
    );
    echo '<p class="description">' . __( 'Size of the site title / brand text in the header band. Default: 32px.', 'cme-classic' ) . '</p>';
}
function cme_field_body_font() {
    cme_font_select_field( 'body_font', 'roboto' );
    echo '<p class="description">' . __( 'Font used for all body text, navigation, and general content.', 'cme-classic' ) . '</p>';
}
function cme_field_body_font_size() {
    cme_font_size_field(
        'body_font_size', 16, 12, 24,
        'The quick brown fox jumps over the lazy dog.',
        'color:#333;'
    );
    echo '<p class="description">' . __( 'Base size for all body text. Default: 16px.', 'cme-classic' ) . '</p>';
}

/* -----------------------------------------------
   Field callbacks — Homepage
   ----------------------------------------------- */
function cme_field_homepage_show_intro() {
    $val = cme_get_option( 'homepage_show_intro', 1 );
    echo '<label>';
    echo '<input type="checkbox" name="cme_classic_options[homepage_show_intro]" value="1"' . checked( 1, $val, false ) . '> ';
    echo __( 'Show the introduction text block above the widget columns', 'cme-classic' );
    echo '</label>';
    echo '<p class="description">' . __( 'Uncheck to hide the intro block without deleting the content.', 'cme-classic' ) . '</p>';
}
function cme_field_homepage_title() {
    $val = cme_get_option( 'homepage_title', '' );
    echo '<input type="text" name="cme_classic_options[homepage_title]" value="' . esc_attr( $val ) . '" class="large-text" placeholder="' . esc_attr__( 'e.g. Welcome to CME Home', 'cme-classic' ) . '">';
    echo '<p class="description">' . __( 'Optional heading shown at the top of the introduction block.', 'cme-classic' ) . '</p>';
}
function cme_field_homepage_intro() {
    $val = cme_get_option( 'homepage_intro', '' );
    echo '<div style="max-width:800px;">';
    echo '<div style="background:#fff8e1;border-left:4px solid #ffc107;padding:.6rem 1rem;margin-bottom:.75rem;font-size:.875rem;">';
    echo '<strong>' . __( 'Priority:', 'cme-classic' ) . '</strong> ';
    echo __( 'Text entered here appears <em>instead of</em> the page editor content. Leave blank to use the page editor.', 'cme-classic' );
    if ( $front_id = get_option( 'page_on_front' ) ) {
        echo ' <a href="' . esc_url( get_edit_post_link( $front_id ) ) . '" target="_blank">' . __( 'Edit Front Page →', 'cme-classic' ) . '</a>';
    }
    echo '</div>';
    wp_editor( $val, 'cme_homepage_intro_editor', array(
        'textarea_name' => 'cme_classic_options[homepage_intro]',
        'textarea_rows' => 10,
        'media_buttons' => true,
        'teeny'         => false,
        'quicktags'     => true,
    ) );
    echo '</div>';
}

/* -----------------------------------------------
   Field callbacks — Social & Contact
   ----------------------------------------------- */
function cme_social_url_field( $key, $placeholder ) {
    $val = cme_get_option( $key, '' );
    echo '<input type="url" name="cme_classic_options[' . esc_attr( $key ) . ']" value="' . esc_attr( $val ) . '" class="regular-text" placeholder="' . esc_attr( $placeholder ) . '">';
}
function cme_field_social_facebook()  { cme_social_url_field( 'social_facebook',  'https://facebook.com/yourpage' ); }
function cme_field_social_youtube()   { cme_social_url_field( 'social_youtube',   'https://youtube.com/yourchannel' ); }
function cme_field_social_twitter()   { cme_social_url_field( 'social_twitter',   'https://x.com/yourhandle' ); }
function cme_field_social_instagram() { cme_social_url_field( 'social_instagram', 'https://instagram.com/yourhandle' ); }
function cme_field_social_linkedin()  { cme_social_url_field( 'social_linkedin',  'https://linkedin.com/in/yourprofile' ); }
function cme_field_contact_url() {
    $val = cme_get_option( 'footer_contact_url', '' );
    echo '<input type="url" name="cme_classic_options[footer_contact_url]" value="' . esc_attr( $val ) . '" class="regular-text" placeholder="' . esc_attr( home_url( '/contact' ) ) . '">';
    echo '<p class="description">' . __( 'URL for the Contact Us link in the footer social bar. Leave blank to hide it.', 'cme-classic' ) . '</p>';
}
function cme_field_contact_label() {
    $val = cme_get_option( 'footer_contact_label', 'Contact Us' );
    echo '<input type="text" name="cme_classic_options[footer_contact_label]" value="' . esc_attr( $val ) . '" class="regular-text" placeholder="Contact Us">';
    echo '<p class="description">' . __( 'Label shown next to the envelope icon in the footer.', 'cme-classic' ) . '</p>';
}

/* -----------------------------------------------
   Field callback — Footer
   ----------------------------------------------- */
function cme_field_footer_text() {
    $val = cme_get_option( 'footer_text', '' );
    echo '<textarea name="cme_classic_options[footer_text]" rows="3" class="large-text">' . esc_textarea( $val ) . '</textarea>';
    echo '<p class="description">' . __( 'HTML allowed. Leave blank for the default "© Year Site Name" text.', 'cme-classic' ) . '</p>';
}


/* -----------------------------------------------
   Admin page HTML
   ----------------------------------------------- */
function cme_classic_theme_settings_page() {
    if ( ! current_user_can( 'edit_theme_options' ) ) {
        wp_die( __( 'You do not have permission to access this page.', 'cme-classic' ) );
    }
    $saved = isset( $_GET['settings-updated'] ) && $_GET['settings-updated'];
    ?>
    <div class="wrap cme-settings-wrap">

        <h1 class="cme-settings-title">
            <span class="dashicons dashicons-admin-appearance" style="font-size:1.6rem;vertical-align:middle;margin-right:.4rem;color:#0f6cbf;"></span>
            <?php esc_html_e( 'CME Adaptable — Theme Settings', 'cme-classic' ); ?>
        </h1>

        <?php if ( $saved ) : ?>
            <div class="notice notice-success is-dismissible">
                <p><?php esc_html_e( 'Settings saved successfully.', 'cme-classic' ); ?></p>
            </div>
        <?php endif; ?>

        <div class="cme-settings-layout">

            <!-- Main form -->
            <div class="cme-settings-main">
                <form method="post" action="options.php">
                    <?php settings_fields( 'cme_classic_options' ); ?>

                    <!-- General Settings -->
                    <div class="cme-settings-card">
                        <h2 class="cme-card-heading">
                            <span class="dashicons dashicons-admin-settings"></span>
                            <?php esc_html_e( 'General Settings', 'cme-classic' ); ?>
                        </h2>
                        <table class="form-table" role="presentation">
                            <?php do_settings_fields( 'cme-classic-settings', 'cme_section_general' ); ?>
                        </table>
                    </div>

                    <!-- Typography -->
                    <div class="cme-settings-card">
                        <h2 class="cme-card-heading">
                            <span class="dashicons dashicons-editor-textcolor"></span>
                            <?php esc_html_e( 'Typography', 'cme-classic' ); ?>
                        </h2>
                        <p style="margin:0 0 1rem;color:#555;font-size:.9rem;">
                            <?php esc_html_e( 'Choose fonts for the site header/brand and for all body text. Google Fonts are loaded automatically when selected.', 'cme-classic' ); ?>
                        </p>
                        <table class="form-table" role="presentation">
                            <?php do_settings_fields( 'cme-classic-settings', 'cme_section_typography' ); ?>
                        </table>
                    </div>

                    <!-- Navbar & Top Bar Colours -->
                    <div class="cme-settings-card">
                        <h2 class="cme-card-heading">
                            <span class="dashicons dashicons-art"></span>
                            <?php esc_html_e( 'Navbar & Top Bar Colours', 'cme-classic' ); ?>
                        </h2>
                        <p style="margin:0 0 1rem;color:#555;font-size:.9rem;">
                            <?php esc_html_e( 'Control the background, text, link and highlight colours for both navigation bars. Changes are reflected immediately on the front end after saving.', 'cme-classic' ); ?>
                        </p>
                        <div class="cme-nav-preview" id="cme-nav-preview">
                            <div class="cnp-topbar" id="cnp-topbar">
                                <span><?php bloginfo( 'name' ); ?></span>
                                <span style="margin-left:auto;">&#128100; Admin &nbsp; Log out</span>
                            </div>
                            <div class="cnp-navbar" id="cnp-navbar">
                                <strong class="cnp-brand" id="cnp-brand"><?php echo cme_classic_navbar_brand_label(); ?></strong>
                                <span class="cnp-link" id="cnp-link-home" style="border-bottom:2px solid transparent;">Home</span>
                                <span class="cnp-link cnp-active" id="cnp-link-active">Courses</span>
                                <span class="cnp-link" id="cnp-link-events">Events</span>
                            </div>
                        </div>
                        <table class="form-table" role="presentation">
                            <?php do_settings_fields( 'cme-classic-settings', 'cme_section_nav_colors' ); ?>
                        </table>
                    </div>

                    <!-- Homepage -->
                    <div class="cme-settings-card">
                        <h2 class="cme-card-heading">
                            <span class="dashicons dashicons-admin-home"></span>
                            <?php esc_html_e( 'Homepage Settings', 'cme-classic' ); ?>
                        </h2>
                        <table class="form-table" role="presentation">
                            <?php do_settings_fields( 'cme-classic-settings', 'cme_section_homepage' ); ?>
                        </table>
                    </div>

                    <!-- Social & Contact -->
                    <div class="cme-settings-card">
                        <h2 class="cme-card-heading">
                            <span class="dashicons dashicons-share"></span>
                            <?php esc_html_e( 'Footer Social Links & Contact', 'cme-classic' ); ?>
                        </h2>
                        <p style="margin:0 0 1rem;color:#555;font-size:.9rem;">
                            <?php esc_html_e( 'Enter URLs to show social media icons in the footer. Leave blank to hide any icon. The Contact Us link appears with an envelope icon.', 'cme-classic' ); ?>
                        </p>
                        <table class="form-table" role="presentation">
                            <?php do_settings_fields( 'cme-classic-settings', 'cme_section_social' ); ?>
                        </table>
                    </div>

                    <!-- Footer -->
                    <div class="cme-settings-card">
                        <h2 class="cme-card-heading">
                            <span class="dashicons dashicons-editor-table"></span>
                            <?php esc_html_e( 'Footer Settings', 'cme-classic' ); ?>
                        </h2>
                        <table class="form-table" role="presentation">
                            <?php do_settings_fields( 'cme-classic-settings', 'cme_section_footer' ); ?>
                        </table>
                    </div>

                    <?php submit_button( __( 'Save Settings', 'cme-classic' ), 'primary large', 'submit', true ); ?>
                </form>

                <!-- Recommended Plugins -->
                <div class="cme-settings-card" style="margin-top:1.5rem;">
                    <h2 class="cme-card-heading">
                        <span class="dashicons dashicons-admin-plugins"></span>
                        <?php esc_html_e( 'Recommended Plugins', 'cme-classic' ); ?>
                    </h2>
                    <p style="color:#555;font-size:.9rem;margin:0 0 1.25rem;">
                        <?php esc_html_e( 'These plugins are recommended to extend your CME Adaptable theme with event scheduling, abstract management, and contact forms.', 'cme-classic' ); ?>
                    </p>
                    <div class="cme-plugin-grid">
                        <?php
                        // 'file' = the actual folder/mainfile.php — required for is_plugin_active() and activate URL
                        $cme_plugins = array(
                            array(
                                'slug'    => 'sympose',
                                'file'    => 'sympose/sympose.php',
                                'name'    => 'Sympose',
                                'desc'    => __( 'Conference and event scheduling — sessions, speakers, sponsors and schedules.', 'cme-classic' ),
                                'icon'    => 'dashicons-calendar-alt',
                                'url'     => 'https://wordpress.org/plugins/sympose/',
                            ),
                            array(
                                'slug'    => 'wp-abstracts-manuscripts-manager',
                                'file'    => 'wpabstracts/wpabstracts.php',
                                'name'    => 'WP Abstracts',
                                'desc'    => __( 'Manuscript and abstract submission manager for academic conferences.', 'cme-classic' ),
                                'icon'    => 'dashicons-media-document',
                                'url'     => 'https://www.wpabstracts.com/',
                            ),
                            array(
                                'slug'    => 'contact-form-7',
                                'file'    => 'contact-form-7/wp-contact-form-7.php',
                                'name'    => 'Contact Form 7',
                                'desc'    => __( 'Simple, flexible contact forms. The most popular form plugin for WordPress.', 'cme-classic' ),
                                'icon'    => 'dashicons-email-alt',
                                'url'     => 'https://wordpress.org/plugins/contact-form-7/',
                            ),
                        );
                        // Load all installed plugins once — used for dynamic file detection
                        if ( ! function_exists( 'get_plugins' ) ) {
                            require_once ABSPATH . 'wp-admin/includes/plugin.php';
                        }
                        $all_installed_plugins = get_plugins();

                        foreach ( $cme_plugins as $plugin ) :
                            // Dynamically find the real plugin file by matching the slug against installed plugins
                            // This handles cases where folder/filename differ from the WP.org slug
                            $found_file   = '';
                            $plugin_slug  = $plugin['slug'];
                            foreach ( $all_installed_plugins as $plugin_file => $plugin_data ) {
                                // Plugin file format is "folder/file.php"
                                // Match if the folder name equals the slug OR starts with the slug
                                $folder = explode( '/', $plugin_file )[0];
                                if ( $folder === $plugin_slug || strpos( $folder, $plugin_slug ) === 0 ) {
                                    $found_file = $plugin_file;
                                    break;
                                }
                            }
                            // Also try alternate known folder names (e.g. WP Abstracts uses 'wpabstracts')
                            if ( empty( $found_file ) && isset( $plugin['file'] ) ) {
                                $alt_folder = explode( '/', $plugin['file'] )[0];
                                foreach ( $all_installed_plugins as $plugin_file => $plugin_data ) {
                                    if ( explode( '/', $plugin_file )[0] === $alt_folder ) {
                                        $found_file = $plugin_file;
                                        break;
                                    }
                                }
                            }
                            $is_installed = ! empty( $found_file );
                            $is_active    = $is_installed && is_plugin_active( $found_file );
                            $install_url  = wp_nonce_url(
                                admin_url( 'update.php?action=install-plugin&plugin=' . urlencode( $plugin['slug'] ) ),
                                'install-plugin_' . $plugin['slug']
                            );
                            $activate_url = $is_installed ? wp_nonce_url(
                                admin_url( 'plugins.php?action=activate&plugin=' . urlencode( $found_file ) ),
                                'activate-plugin_' . $found_file
                            ) : '';
                        ?>
                        <div class="cme-plugin-card">
                            <span class="dashicons <?php echo esc_attr( $plugin['icon'] ); ?> cme-plugin-icon"></span>
                            <strong class="cme-plugin-name"><?php echo esc_html( $plugin['name'] ); ?></strong>
                            <span class="cme-plugin-desc"><?php echo esc_html( $plugin['desc'] ); ?></span>
                            <div class="cme-plugin-actions">
                                <?php if ( $is_active ) : ?>
                                    <span class="cme-plugin-status cme-plugin-active">
                                        <span class="dashicons dashicons-yes-alt" style="vertical-align:text-bottom;"></span>
                                        <?php esc_html_e( 'Active', 'cme-classic' ); ?>
                                    </span>
                                <?php elseif ( $is_installed ) : ?>
                                    <a href="<?php echo esc_url( $activate_url ); ?>" class="button button-primary cme-plugin-btn">
                                        <span class="dashicons dashicons-controls-play" style="vertical-align:text-bottom;"></span>
                                        <?php esc_html_e( 'Activate', 'cme-classic' ); ?>
                                    </a>
                                <?php else : ?>
                                    <a href="<?php echo esc_url( $install_url ); ?>" class="button button-primary cme-plugin-btn">
                                        <span class="dashicons dashicons-download" style="vertical-align:text-bottom;"></span>
                                        <?php esc_html_e( 'Install Plugin', 'cme-classic' ); ?>
                                    </a>
                                <?php endif; ?>
                                <a href="<?php echo esc_url( $plugin['url'] ); ?>" class="button button-secondary cme-plugin-btn" target="_blank" rel="noopener noreferrer">
                                    <span class="dashicons dashicons-external" style="vertical-align:text-bottom;"></span>
                                    <?php esc_html_e( 'Details', 'cme-classic' ); ?>
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <p style="font-size:.8rem;color:#888;margin-top:1rem;">
                        <?php esc_html_e( 'Plugin install links use the standard WordPress installer. You will be asked to confirm before anything is installed.', 'cme-classic' ); ?>
                    </p>
                </div>

            </div><!-- .cme-settings-main -->

            <!-- Sidebar info panel -->
            <div class="cme-settings-sidebar">
                <div class="cme-info-card">
                    <h3><?php esc_html_e( 'CME Classic Theme', 'cme-classic' ); ?></h3>
                    <p><?php esc_html_e( 'Version 1.5 — Moodle Adaptable style for WordPress.', 'cme-classic' ); ?></p>
                    <p style="font-size:.8rem;color:#888;"><?php esc_html_e( 'By Liamuiga Systems. Compiled using Claude AI.', 'cme-classic' ); ?></p>
                    <hr>
                    <h4><?php esc_html_e( 'Quick Links', 'cme-classic' ); ?></h4>
                    <ul>
                        <li><a href="<?php echo esc_url( admin_url( 'widgets.php' ) ); ?>"><span class="dashicons dashicons-screenoptions"></span> <?php esc_html_e( 'Widgets', 'cme-classic' ); ?></a></li>
                        <li><a href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>"><span class="dashicons dashicons-menu"></span> <?php esc_html_e( 'Menus', 'cme-classic' ); ?></a></li>
                        <li><a href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>"><span class="dashicons dashicons-admin-customizer"></span> <?php esc_html_e( 'Customizer', 'cme-classic' ); ?></a></li>
                    </ul>
                    <hr>
                    <h4><?php esc_html_e( 'Widget Areas', 'cme-classic' ); ?></h4>
                    <ul>
                        <li><strong>PAGES</strong></li>
                        <li>&nbsp;↳ Primary Sidebar (default)</li>
                        <li>&nbsp;↳ Pages Sidebar</li>
                        <li>&nbsp;↳ FAQs Page Sidebar</li>
                        <li><strong>BLOG</strong></li>
                        <li>&nbsp;↳ Blog / Posts Sidebar</li>
                        <li>&nbsp;↳ Blog – Below Posts</li>
                        <li><strong>HOME PAGE</strong></li>
                        <li>&nbsp;↳ Home Page – Left Column</li>
                        <li>&nbsp;↳ Home Page – Middle Column</li>
                        <li>&nbsp;↳ Home Page – Right Column</li>
                        <li><strong>GLOBAL</strong></li>
                        <li>&nbsp;↳ Top Bar (above navigation)</li>
                        <li>&nbsp;↳ Footer – Column 1/2/3</li>
                    </ul>
                    <p style="margin-top:.75rem;">
                        <a href="<?php echo esc_url( admin_url( 'widgets.php' ) ); ?>" class="button button-secondary" style="width:100%;text-align:center;">
                            <?php esc_html_e( 'Open Widgets Screen', 'cme-classic' ); ?>
                        </a>
                    </p>
                </div>
            </div>

        </div><!-- .cme-settings-layout -->
    </div><!-- .wrap -->

    <style>
    .cme-settings-wrap { max-width: 1100px; }
    .cme-settings-title { display:flex; align-items:center; margin-bottom:1.5rem; font-size:1.5rem; }
    .cme-settings-layout { display:grid; grid-template-columns:1fr 260px; gap:1.5rem; align-items:start; }
    .cme-settings-card { background:#fff; border:1px solid #c3c4c7; border-radius:4px; padding:1.25rem 1.5rem; margin-bottom:1.25rem; box-shadow:0 1px 2px rgba(0,0,0,.05); }
    .cme-card-heading { display:flex; align-items:center; gap:.4rem; font-size:1rem; font-weight:600; color:#1d2327; margin:0 0 1rem; padding-bottom:.75rem; border-bottom:2px solid #0f6cbf; }
    .cme-card-heading .dashicons { color:#0f6cbf; }
    .cme-info-card { background:#fff; border:1px solid #c3c4c7; border-radius:4px; padding:1.25rem; position:sticky; top:32px; box-shadow:0 1px 2px rgba(0,0,0,.05); }
    .cme-info-card h3 { margin-top:0; color:#0f6cbf; }
    .cme-info-card h4 { margin:.75rem 0 .4rem; font-size:.875rem; text-transform:uppercase; letter-spacing:.04em; color:#666; }
    .cme-info-card ul { margin:0; padding:0 0 0 .25rem; list-style:none; }
    .cme-info-card ul li { padding:.2rem 0; font-size:.875rem; }
    .cme-info-card ul li a { display:flex; align-items:center; gap:.3rem; color:#0f6cbf; text-decoration:none; }
    .cme-info-card ul li a:hover { text-decoration:underline; }
    .cme-info-card hr { border:none; border-top:1px solid #eee; margin:.75rem 0; }
    .cme-color-row { display:flex; align-items:center; gap:.5rem; }
    .cme-color-label { min-width:160px; font-size:.875rem; }
    /* Nav preview */
    .cme-nav-preview { border:1px solid #ddd; border-radius:4px; overflow:hidden; margin-bottom:1.25rem; font-size:.875rem; }
    .cnp-topbar { display:flex; align-items:center; padding:.3rem 1rem; font-size:.8rem; }
    .cnp-navbar { display:flex; align-items:center; padding:0 1rem; gap:.25rem; min-height:46px; }
    .cnp-brand { margin-right:1.5rem; font-size:1rem; }
    .cnp-link { padding:.5rem .85rem; cursor:default; border-bottom:2px solid transparent; font-size:.85rem; }
    /* Layout icons */
    .cme-layout-icons { display:flex; gap:1rem; flex-wrap:wrap; }
    .cme-layout-option { display:flex; flex-direction:column; align-items:center; gap:.4rem; cursor:pointer; padding:.5rem .75rem; border:2px solid #ddd; border-radius:4px; background:#fafafa; min-width:100px; text-align:center; font-size:11px; color:#555; transition:border-color .15s; }
    .cme-layout-option:hover { border-color:#aaa; }
    .cme-layout-option.selected, .cme-layout-option:has(input:checked) { border-color:#0f6cbf; background:#f0f7ff; color:#0f6cbf; }
    .cme-layout-option svg { width:70px; height:52px; }
    /* Recommended plugins grid */
    .cme-plugin-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:1rem; }
    .cme-plugin-card { border:1px solid #e2e4e7; border-radius:6px; padding:1.1rem 1rem; display:flex; flex-direction:column; align-items:center; gap:.5rem; text-align:center; background:#fff; }
    .cme-plugin-icon { font-size:2.2rem !important; color:#0f6cbf; margin-bottom:.15rem; }
    .cme-plugin-name { font-size:.95rem; font-weight:600; color:#1d2327; }
    .cme-plugin-desc { font-size:.8rem; color:#666; line-height:1.4; flex:1; }
    .cme-plugin-actions { display:flex; flex-direction:column; gap:.45rem; align-items:center; margin-top:.4rem; width:100%; }
    .cme-plugin-btn { display:inline-flex !important; align-items:center; gap:.3rem; justify-content:center; width:100%; }
    .cme-plugin-status { display:inline-flex; align-items:center; gap:.3rem; font-size:.85rem; font-weight:600; padding:.3rem .75rem; border-radius:3px; }
    .cme-plugin-active { color:#00a32a; background:#f0fdf4; border:1px solid #bbf7d0; }
    @media(max-width:900px) { .cme-settings-layout { grid-template-columns:1fr; } .cme-info-card { position:static; } .cme-plugin-grid { grid-template-columns:1fr; } }
    </style>

    <script>
    // Font size slider ↔ number sync
    // range input has no name; number input carries the form value
    function cmeSync(key, val) {
        val = parseInt(val, 10);
        if (isNaN(val)) return;
        var range   = document.getElementById(key + '_range');
        var number  = document.getElementById(key);
        var preview = document.getElementById(key + '_preview');
        if (range)   range.value               = val;
        if (number)  number.value              = val;
        if (preview) preview.style.fontSize    = val + 'px';
    }

    // Layout radio highlight
    document.querySelectorAll('.cme-layout-option input[type=radio]').forEach(function(r){
        r.addEventListener('change',function(){
            document.querySelectorAll('.cme-layout-option').forEach(function(el){ el.classList.remove('selected'); });
            r.closest('.cme-layout-option').classList.add('selected');
        });
    });

    // Live navbar preview
    function cmeUpdatePreview() {
        var topBg    = document.querySelector('input[name="cme_classic_options[topbar_bg_color]"]');
        var topTxt   = document.querySelector('input[name="cme_classic_options[topbar_text_color]"]');
        var navBg    = document.querySelector('input[name="cme_classic_options[nav_bg_color]"]');
        var navTxt   = document.querySelector('input[name="cme_classic_options[nav_text_color]"]');
        var navLink  = document.querySelector('input[name="cme_classic_options[nav_link_color]"]');
        var navHl    = document.querySelector('input[name="cme_classic_options[nav_highlight_color]"]');
        if (!topBg) return;
        var tb = document.getElementById('cnp-topbar');
        var nb = document.getElementById('cnp-navbar');
        if (tb) { tb.style.background = topBg.value; tb.style.color = topTxt.value; }
        if (nb) {
            nb.style.background = navBg.value;
            document.getElementById('cnp-brand').style.color = navTxt.value;
            document.querySelectorAll('.cnp-link').forEach(function(l){ l.style.color = navLink.value; });
            var active = document.querySelector('.cnp-active');
            if (active) { active.style.color = navHl.value; active.style.borderBottomColor = navHl.value; }
        }
    }
    document.querySelectorAll('input[type=color]').forEach(function(c){ c.addEventListener('input', cmeUpdatePreview); });
    cmeUpdatePreview();
    </script>
    <?php
}

/* -----------------------------------------------
   Apply saved colours to front-end
   ----------------------------------------------- */
add_action( 'wp_head', function() {
    $primary  = cme_get_option( 'primary_color', '#0f6cbf' );
    $nav_bg   = cme_get_option( 'nav_bg_color',  '#0f6cbf' );
    $nav_text = cme_get_option( 'nav_text_color', '#ffffff' );
    $nav_link = cme_get_option( 'nav_link_color', '#ffffff' );
    $nav_hl   = cme_get_option( 'nav_highlight_color', '#ffc107' );
    $top_bg   = cme_get_option( 'topbar_bg_color',  '#0a4f8f' );
    $top_txt  = cme_get_option( 'topbar_text_color', '#ffffff' );

    // Font stacks
    $fonts         = cme_get_allowed_fonts();
    $header_key    = cme_get_option( 'header_font', 'roboto' );
    $body_key      = cme_get_option( 'body_font',   'roboto' );
    $header_font   = isset( $fonts[ $header_key ] ) ? $fonts[ $header_key ] : $fonts['roboto'];
    $body_font     = isset( $fonts[ $body_key   ] ) ? $fonts[ $body_key   ] : $fonts['roboto'];

    // Google Fonts — collect unique families to load
    $gf_families = array();
    if ( ! empty( $header_font['google'] ) ) $gf_families[] = $header_font['google'];
    if ( ! empty( $body_font['google'] )   && $body_font['google'] !== $header_font['google'] ) $gf_families[] = $body_font['google'];
    if ( ! empty( $gf_families ) ) {
        $gf_url = 'https://fonts.googleapis.com/css2?family=' . implode( '&family=', $gf_families ) . '&display=swap';
        echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
        echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
        echo '<link rel="stylesheet" href="' . esc_url( $gf_url ) . '">' . "\n";
    }

    // Safe raw output for CSS — stacks come from our internal array, not user input.
    // strip_tags removes any accidental < > ; no HTML escaping that would corrupt font names.
    $h_stack = strip_tags( $header_font['stack'] );
    $b_stack = strip_tags( $body_font['stack'] );
    $h_size  = (int) cme_get_option( 'header_font_size', 32 );
    $b_size  = (int) cme_get_option( 'body_font_size',   16 );
    // Clamp to safe ranges
    $h_size  = max( 16, min( 80, $h_size ) );
    $b_size  = max( 12, min( 24, $b_size ) );

    echo '<style id="cme-theme-settings-css">';
    echo ':root{';
    echo '--primary:'         . esc_attr( $primary )  . ';';
    echo '--link-color:'      . esc_attr( $primary )  . ';';
    echo '--nav-bg:'          . esc_attr( $nav_bg )   . ';';
    echo '--nav-text:'        . esc_attr( $nav_text ) . ';';
    echo '--nav-link:'        . esc_attr( $nav_link ) . ';';
    echo '--nav-hl:'          . esc_attr( $nav_hl )   . ';';
    echo '--topbar-bg:'       . esc_attr( $top_bg )   . ';';
    echo '--topbar-text:'     . esc_attr( $top_txt )  . ';';
    $cw = cme_get_option( 'content_width', '1320px' );
    echo '--content-max-width:' . esc_attr( $cw )     . ';';
    echo '--font-header:'     . $h_stack               . ';';
    echo '--font-body:'       . $b_stack               . ';';
    echo '--font-size-header:' . $h_size . 'px;';
    echo '--font-size-body:'   . $b_size . 'px;';
    echo '}';
    // Direct element rules — belt-and-suspenders so fonts apply even if var() inheritance fails
    echo 'body,p,li,td,input,select,textarea,button{font-family:' . $b_stack . ';font-size:' . $b_size . 'px;}';
    echo '.site-header-brand,.site-header-brand *{font-family:' . $h_stack . ';font-size:' . $h_size . 'px;}';
    echo 'h1{font-family:' . $h_stack . ';font-size:' . round($h_size * 1.5) . 'px;}';
    echo 'h2{font-family:' . $h_stack . ';font-size:' . round($h_size * 1.25) . 'px;}';
    echo 'h3{font-family:' . $h_stack . ';font-size:' . round($h_size * 1.1) . 'px;}';
    echo 'h4,h5,h6{font-family:' . $h_stack . ';font-size:' . $h_size . 'px;}';
    echo '.entry-title,.page-title{font-family:' . $h_stack . ';font-size:' . round($h_size * 1.25) . 'px;}';
    echo '</style>';
}, 999 );  // Priority 999 = runs AFTER stylesheet <link> tag (priority ~8), so our variable wins

// Navbar brand label filter
add_filter( 'cme_navbar_brand_label_filter', function( $label ) {
    $ts = cme_get_option( 'navbar_brand', '' );
    return $ts ? esc_html( $ts ) : $label;
} );

// Footer text
function cme_classic_footer_text_output() {
    return cme_get_option( 'footer_text', '' );
}
