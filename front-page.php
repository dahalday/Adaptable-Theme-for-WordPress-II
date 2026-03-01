<?php
/**
 * Front Page Template
 *
 * Intro text priority:
 *   1. Theme Settings → Introduction Text (overrides everything)
 *   2. The page content from the WP page editor
 *   3. Nothing — widgets row still shows
 */
get_header();

// ── Resolve intro content ──────────────────────────────
$show_intro  = (bool) cme_get_option( 'homepage_show_intro', 1 );
$ts_title    = cme_get_option( 'homepage_title', '' );
$ts_intro    = cme_get_option( 'homepage_intro', '' );

// WP page editor content (fallback)
$page_content = '';
if ( have_posts() ) {
    the_post();
    $page_content = get_the_content();
}

// Choose source
$intro_html = '';
if ( $ts_intro ) {
    $intro_html = wpautop( wp_kses_post( $ts_intro ) );
} elseif ( $page_content ) {
    $intro_html = apply_filters( 'the_content', $page_content );
}
?>

<main id="main" class="site-main" role="main">

    <?php if ( $show_intro && ( $intro_html || $ts_title ) ) : ?>
    <div class="home-intro-wrap">
        <div class="home-intro card card-body">
            <?php if ( $ts_title ) : ?>
                <h2 class="home-intro-title"><?php echo esc_html( $ts_title ); ?></h2>
            <?php endif; ?>
            <?php echo $intro_html; ?>
        </div>
    </div>

    <?php elseif ( $show_intro && current_user_can( 'edit_theme_options' ) ) : ?>
    <div class="home-intro-wrap">
        <div class="home-intro card card-body cme-setup-hint">
            <p>
                <strong><?php esc_html_e( 'Homepage Introduction', 'cme-classic' ); ?></strong><br>
                <?php printf(
                    __( 'Add text in <a href="%1$s">Theme Settings → Homepage</a> or in the <a href="%2$s">Front Page editor</a>.', 'cme-classic' ),
                    esc_url( admin_url( 'themes.php?page=cme-classic-settings' ) ),
                    esc_url( get_edit_post_link( get_queried_object_id() ) )
                ); ?>
            </p>
        </div>
    </div>
    <?php endif; ?>

    <?php /* ── 3-column widget row ── */ ?>
    <div class="home-widgets-wrap">
        <div class="home-widgets-row">

            <div id="home-left" class="home-widget-col">
                <?php if ( is_active_sidebar( 'home-left' ) ) :
                    dynamic_sidebar( 'home-left' );
                else :
                    cme_classic_home_placeholder( __( 'Home Page - Left Column', 'cme-classic' ) );
                endif; ?>
            </div>

            <div id="home-middle" class="home-widget-col">
                <?php if ( is_active_sidebar( 'home-middle' ) ) :
                    dynamic_sidebar( 'home-middle' );
                else :
                    cme_classic_home_placeholder( __( 'Home Page - Middle Column', 'cme-classic' ) );
                endif; ?>
            </div>

            <div id="home-right" class="home-widget-col">
                <?php if ( is_active_sidebar( 'home-right' ) ) :
                    dynamic_sidebar( 'home-right' );
                else :
                    cme_classic_home_placeholder( __( 'Home Page - Right Column', 'cme-classic' ) );
                endif; ?>
            </div>

        </div>
    </div>

</main>

<?php get_footer(); ?>
