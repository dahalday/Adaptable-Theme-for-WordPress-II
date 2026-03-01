<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php
// ── Elementor Pro Theme Builder header ──────────────────────────
if ( function_exists( 'elementor_theme_do_location' ) ) {
    if ( elementor_theme_do_location( 'header' ) ) {
        echo '<div id="page-wrapper"><span id="main-content"></span>';
        return;
    }
}
// ── Elementor Canvas ─────────────────────────────────────────────
$cme_elementor_canvas = false;
if ( is_singular() && did_action( 'elementor/loaded' ) ) {
    if ( get_page_template_slug( get_queried_object_id() ) === 'elementor_canvas' ) {
        $cme_elementor_canvas = true;
    }
}
if ( $cme_elementor_canvas ) {
    echo '<a class="skip-link screen-reader-text" href="#main-content">' . esc_html__( 'Skip to content', 'cme-classic' ) . '</a>';
    echo '<div id="page-wrapper"><span id="main-content"></span>';
    return;
}

// ── Colour settings ───────────────────────────────────────────────
$nav_bg        = cme_get_option( 'nav_bg_color',        '#0f6cbf' );
$nav_text      = cme_get_option( 'nav_text_color',      '#ffffff' );
$nav_link      = cme_get_option( 'nav_link_color',      '#ffffff' );
$nav_highlight = cme_get_option( 'nav_highlight_color', '#ffc107' );
$topbar_bg     = cme_get_option( 'topbar_bg_color',     '#0a4f8f' );
$topbar_text   = cme_get_option( 'topbar_text_color',   '#ffffff' );

// ── Bell link → recent post, Message link → contact URL ──────────
$bell_url    = cme_get_option( 'topbar_bell_url', '' );
$message_url = cme_get_option( 'topbar_message_url', '' );
if ( empty( $bell_url ) ) {
    // Fallback: URL of the most recent published post
    $recent = get_posts( array( 'numberposts' => 1, 'post_status' => 'publish' ) );
    $bell_url = ! empty( $recent ) ? get_permalink( $recent[0]->ID ) : home_url( '/' );
}
if ( empty( $message_url ) ) {
    $message_url = home_url( '/contact' );
}

// ── Header band title: site name on home, page/post title elsewhere ──
if ( is_front_page() || is_home() ) {
    $header_title     = cme_classic_navbar_brand_label();
    $header_title_url = home_url( '/' );
    $header_is_link   = false; // on home the whole band is the home link already
} else {
    $header_title     = get_the_title();
    $header_title_url = get_permalink();
    $header_is_link   = false; // title is display-only on inner pages
}
?>

<a class="skip-link screen-reader-text" href="#main-content">
    <?php esc_html_e( 'Skip to main content', 'cme-classic' ); ?>
</a>

<!-- ═══════════════════════════════════════════════════════════════
     ZONE 1 — THIN TOP STRIP
     Icons only (left) + user chip (right)
     ═══════════════════════════════════════════════════════════════ -->
<div id="top-bar" role="complementary">
    <div class="top-bar-inner">

        <!-- Left: empty / widget area -->
        <div class="top-bar-left">
            <?php if ( is_active_sidebar( 'top-bar' ) ) : ?>
                <?php dynamic_sidebar( 'top-bar' ); ?>
            <?php endif; ?>
        </div>

        <!-- Right: bell icon + message icon + user chip + logout — ALL on the right -->
        <div class="top-bar-right">
            <!-- Bell: links to most recent post -->
            <a href="<?php echo esc_url( $bell_url ); ?>"
               class="top-bar-icon-link"
               title="<?php esc_attr_e( 'Recent Post', 'cme-classic' ); ?>">
                <svg class="top-bar-icon" width="16" height="16" viewBox="0 0 24 24" fill="white"><path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.9 2 2 2zm6-6v-5c0-3.07-1.64-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.63 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2z"/></svg>
            </a>
            <!-- Message: links to contact page -->
            <a href="<?php echo esc_url( $message_url ); ?>"
               class="top-bar-icon-link"
               title="<?php esc_attr_e( 'Contact Us', 'cme-classic' ); ?>">
                <svg class="top-bar-icon" width="16" height="16" viewBox="0 0 24 24" fill="white"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/></svg>
            </a>
            <!-- Divider -->
            <span class="top-bar-divider" aria-hidden="true"></span>
            <?php if ( is_user_logged_in() ) : ?>
                <?php $current_user = wp_get_current_user(); ?>
                <span class="top-bar-user-chip">
                    <span class="top-bar-user-name"><?php echo esc_html( $current_user->display_name ); ?></span>
                    <span class="top-bar-avatar" aria-hidden="true">
                        <?php echo esc_html( strtoupper( substr( $current_user->display_name, 0, 2 ) ) ); ?>
                    </span>
                </span>
                <a href="<?php echo esc_url( wp_logout_url( home_url() ) ); ?>" class="top-bar-link" title="<?php esc_attr_e( 'Log out', 'cme-classic' ); ?>">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                </a>
            <?php else : ?>
                <a href="<?php echo esc_url( wp_login_url() ); ?>" class="top-bar-link">
                    <?php esc_html_e( 'Log in', 'cme-classic' ); ?>
                </a>
            <?php endif; ?>
        </div>

    </div>
</div><!-- #top-bar -->


<!-- ═══════════════════════════════════════════════════════════════
     ZONE 2 — BIG HEADER BAND
     Site name on home page → page/post title on all other pages
     ═══════════════════════════════════════════════════════════════ -->
<?php
$show_brand        = (bool) cme_get_option( 'show_navbar_brand', 1 );
$show_header_image = (bool) cme_get_option( 'show_header_image', 0 );
$header_image_url  = get_header_image();
?>
<div id="site-header-band" role="banner">
    <div class="site-header-band-inner">

        <?php if ( $show_header_image && $header_image_url ) : ?>
            <!-- Header image (set via Customize → Header Image) -->
            <div class="site-header-image-wrap">
                <img src="<?php echo esc_url( $header_image_url ); ?>"
                     width="<?php echo absint( get_custom_header()->width ); ?>"
                     height="<?php echo absint( get_custom_header()->height ); ?>"
                     alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
                     class="site-header-image">
            </div>
        <?php endif; ?>

        <?php if ( $show_brand ) : ?>
            <?php if ( has_custom_logo() && ( is_front_page() || is_home() ) ) : ?>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-header-brand" rel="home">
                    <?php the_custom_logo(); ?>
                </a>
            <?php else : ?>
                <?php if ( is_front_page() || is_home() ) : ?>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-header-brand" rel="home">
                        <?php echo esc_html( $header_title ); ?>
                    </a>
                <?php else : ?>
                    <span class="site-header-brand site-header-page-title">
                        <?php echo esc_html( $header_title ); ?>
                    </span>
                <?php endif; ?>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ( get_theme_mod( 'cme_show_tagline', false ) && get_bloginfo( 'description' ) && ( is_front_page() || is_home() ) ) : ?>
            <small class="site-header-tagline"><?php bloginfo( 'description' ); ?></small>
        <?php endif; ?>

        <!-- Search icon + Edit button (right) -->
        <div class="site-header-actions">
            <?php
            // Edit Page / Post button — shown to logged-in users who can edit this content
            if ( is_user_logged_in() && is_singular() ) :
                $edit_post_id  = get_the_ID();
                $post_type_obj = get_post_type_object( get_post_type( $edit_post_id ) );
                $cap           = $post_type_obj ? $post_type_obj->cap->edit_post : 'edit_posts';
                if ( current_user_can( $cap, $edit_post_id ) ) :
                    $edit_url   = get_edit_post_link( $edit_post_id );
                    $post_label = ( get_post_type( $edit_post_id ) === 'page' )
                                  ? __( 'Edit Page', 'cme-classic' )
                                  : __( 'Edit Post', 'cme-classic' );
            ?>
            <a href="<?php echo esc_url( $edit_url ); ?>"
               class="site-header-edit-btn"
               title="<?php echo esc_attr( $post_label ); ?>">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                <span><?php echo esc_html( $post_label ); ?></span>
            </a>
            <?php
                endif;
            endif;
            ?>
            <button class="site-header-search-toggle" aria-label="<?php esc_attr_e( 'Search', 'cme-classic' ); ?>" id="cme-search-toggle">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </button>
        </div>

        <div class="site-header-search-box" id="cme-search-box" hidden>
            <?php get_search_form(); ?>
        </div>
    </div>
</div><!-- #site-header-band -->


<!-- ═══════════════════════════════════════════════════════════════
     ZONE 3 — WHITE NAV BAR
     ═══════════════════════════════════════════════════════════════ -->
<div id="site-navigation-wrapper">
    <div class="navbar-inner">

        <!-- Hamburger: LEFT-aligned, opens slide-in drawer on mobile -->
        <button class="nav-toggle" id="nav-toggle" aria-controls="mobile-drawer" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open menu', 'cme-classic' ); ?>">
            <span></span><span></span><span></span>
        </button>

        <?php if ( has_nav_menu( 'primary' ) ) : ?>
        <nav id="site-navigation" aria-label="<?php esc_attr_e( 'Primary Navigation', 'cme-classic' ); ?>">
            <?php wp_nav_menu( array(
                'theme_location' => 'primary',
                'menu_id'        => 'primary-nav',
                'menu_class'     => 'primary-nav',
                'container'      => false,
                'walker'         => new CME_Nav_Walker(),
                'fallback_cb'    => false,
            ) ); ?>
        </nav>
        <?php endif; ?>

        <div class="navbar-right-actions">
            <?php if ( is_user_logged_in() ) : ?>
            <a href="<?php echo esc_url( admin_url() ); ?>" class="navbar-action-btn" title="<?php esc_attr_e( 'Admin', 'cme-classic' ); ?>">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
            </a>
            <?php endif; ?>
        </div>

    </div><!-- .navbar-inner -->
</div><!-- #site-navigation-wrapper -->

<!-- ═══════════════════════════════════════════════════════════════
     MOBILE DRAWER — slide-in from left, Moodle Adaptable style
     ═══════════════════════════════════════════════════════════════ -->
<div id="mobile-drawer-overlay" aria-hidden="true"></div>
<div id="mobile-drawer" role="dialog" aria-label="<?php esc_attr_e( 'Site navigation', 'cme-classic' ); ?>" aria-hidden="true">
    <div class="mobile-drawer-header">
        <button id="mobile-drawer-close" aria-label="<?php esc_attr_e( 'Close menu', 'cme-classic' ); ?>">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
            <span><?php esc_html_e( 'Close menu', 'cme-classic' ); ?></span>
        </button>
    </div>
    <div class="mobile-drawer-body">
        <?php if ( has_nav_menu( 'primary' ) ) :
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'menu_id'        => 'mobile-nav',
                'menu_class'     => 'mobile-nav',
                'container'      => false,
                'fallback_cb'    => false,
            ) );
        endif; ?>
    </div>
</div>


<!-- ═══════════════════════════════════════════════════════════════
     BREADCRUMB BAR
     ═══════════════════════════════════════════════════════════════ -->
<?php if ( ! is_front_page() ) : ?>
<div id="breadcrumb-bar">
    <div class="breadcrumb-bar-inner">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="breadcrumb-home-icon" aria-label="<?php esc_attr_e( 'Home', 'cme-classic' ); ?>">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
        </a>
        <?php if ( is_singular() ) : ?>
            <span class="breadcrumb-sep">›</span>
            <?php if ( get_post_type() === 'post' ) : ?>
                <a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>" class="breadcrumb-link"><?php esc_html_e( 'Blog', 'cme-classic' ); ?></a>
                <span class="breadcrumb-sep">›</span>
            <?php endif; ?>
            <span class="breadcrumb-current"><?php echo esc_html( get_the_title() ); ?></span>
        <?php elseif ( is_archive() ) : ?>
            <span class="breadcrumb-sep">›</span>
            <span class="breadcrumb-current"><?php the_archive_title(); ?></span>
        <?php elseif ( is_search() ) : ?>
            <span class="breadcrumb-sep">›</span>
            <span class="breadcrumb-current"><?php esc_html_e( 'Search Results', 'cme-classic' ); ?></span>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<div id="page-wrapper">
<span id="main-content"></span>
