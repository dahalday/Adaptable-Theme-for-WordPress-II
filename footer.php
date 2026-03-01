</div><!-- #page-wrapper -->

<?php
// Elementor Pro Theme Builder footer
if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'footer' ) ) {
    wp_footer();
    echo '</body></html>';
    return;
}

// Pull social / contact settings
$social_facebook  = cme_get_option( 'social_facebook',  '' );
$social_youtube   = cme_get_option( 'social_youtube',   '' );
$social_twitter   = cme_get_option( 'social_twitter',   '' );
$social_instagram = cme_get_option( 'social_instagram', '' );
$social_linkedin  = cme_get_option( 'social_linkedin',  '' );
$contact_url      = cme_get_option( 'footer_contact_url', '' );
$contact_label    = cme_get_option( 'footer_contact_label', 'Contact Us' );
$has_social = ( $social_facebook || $social_youtube || $social_twitter || $social_instagram || $social_linkedin || $contact_url );
?>

<footer id="colophon" role="contentinfo">

    <?php if ( is_active_sidebar( 'footer-1' ) || is_active_sidebar( 'footer-2' ) || is_active_sidebar( 'footer-3' ) ) : ?>
    <div class="footer-inner">
        <?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
            <div class="footer-col"><?php dynamic_sidebar( 'footer-1' ); ?></div>
        <?php endif; ?>
        <?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
            <div class="footer-col"><?php dynamic_sidebar( 'footer-2' ); ?></div>
        <?php endif; ?>
        <?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
            <div class="footer-col"><?php dynamic_sidebar( 'footer-3' ); ?></div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- Social / Contact bar -->
    <?php if ( $has_social ) : ?>
    <div class="footer-social-bar">
        <div class="footer-social-inner">
            <?php if ( $contact_url ) : ?>
                <a href="<?php echo esc_url( $contact_url ); ?>" class="footer-social-link footer-contact-link">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    <?php echo esc_html( $contact_label ); ?>
                </a>
            <?php endif; ?>
            <?php if ( $social_facebook ) : ?>
                <a href="<?php echo esc_url( $social_facebook ); ?>" class="footer-social-link" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                    <span>Facebook</span>
                </a>
            <?php endif; ?>
            <?php if ( $social_youtube ) : ?>
                <a href="<?php echo esc_url( $social_youtube ); ?>" class="footer-social-link" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.95-1.97C18.88 4 12 4 12 4s-6.88 0-8.59.45A2.78 2.78 0 0 0 1.46 6.42 29 29 0 0 0 1 12a29 29 0 0 0 .46 5.58 2.78 2.78 0 0 0 1.95 1.97C5.12 20 12 20 12 20s6.88 0 8.59-.45a2.78 2.78 0 0 0 1.95-1.97A29 29 0 0 0 23 12a29 29 0 0 0-.46-5.58z"/><polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02" fill="white"/></svg>
                    <span>YouTube</span>
                </a>
            <?php endif; ?>
            <?php if ( $social_twitter ) : ?>
                <a href="<?php echo esc_url( $social_twitter ); ?>" class="footer-social-link" target="_blank" rel="noopener noreferrer" aria-label="X / Twitter">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    <span>X / Twitter</span>
                </a>
            <?php endif; ?>
            <?php if ( $social_instagram ) : ?>
                <a href="<?php echo esc_url( $social_instagram ); ?>" class="footer-social-link" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                    <span>Instagram</span>
                </a>
            <?php endif; ?>
            <?php if ( $social_linkedin ) : ?>
                <a href="<?php echo esc_url( $social_linkedin ); ?>" class="footer-social-link" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
                    <span>LinkedIn</span>
                </a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="footer-bottom">
        <?php
        $footer_text = cme_classic_footer_text_output();
        if ( $footer_text ) :
            echo wp_kses_post( $footer_text );
        else : ?>
        <p>&copy; <?php echo esc_html( date( 'Y' ) ); ?>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
        &mdash; <?php esc_html_e( 'Powered by', 'cme-classic' ); ?>
        <a href="https://wordpress.org" rel="nofollow">WordPress</a></p>
        <?php endif; ?>

        <?php if ( has_nav_menu( 'footer' ) ) : ?>
        <nav aria-label="<?php esc_attr_e( 'Footer Navigation', 'cme-classic' ); ?>">
            <?php wp_nav_menu( array(
                'theme_location' => 'footer',
                'menu_class'     => 'footer-nav',
                'container'      => false,
                'depth'          => 1,
                'fallback_cb'    => false,
            ) ); ?>
        </nav>
        <?php endif; ?>
    </div>

</footer><!-- #colophon -->

<?php wp_footer(); ?>
</body>
</html>
