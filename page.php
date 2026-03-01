<?php
/**
 * Page Template
 * Safe for PHP 7.4 – 8.x. Elementor-aware when plugin is active.
 */
get_header();

// ── Safe Elementor detection ──────────────────────────────────────
function cme_page_is_elementor( $post_id ) {
    if ( ! did_action( 'elementor/loaded' ) ) return false;
    if ( ! class_exists( '\Elementor\Plugin' ) ) return false;
    $instance = \Elementor\Plugin::$instance;
    if ( empty( $instance ) || ! isset( $instance->documents ) ) return false;
    $doc = $instance->documents->get( $post_id );
    if ( empty( $doc ) ) return false;
    return (bool) $doc->is_built_with_elementor();
}

$is_elementor = cme_page_is_elementor( get_the_ID() );

// ── Resolve layout ────────────────────────────────────────────────
$meta   = get_post_meta( get_the_ID(), '_cme_layout', true );
$meta   = $meta ? $meta : 'default';
$layout = ( $meta === 'default' ) ? cme_get_option( 'default_layout', 'sidebar-right' ) : $meta;

// Elementor pages default to full-width unless user explicitly chose a layout
if ( $is_elementor && $meta === 'default' ) {
    $layout = 'full-width';
}

// ── Pick sidebar ──────────────────────────────────────────────────
if ( is_active_sidebar( 'page-sidebar' ) ) {
    $sidebar_id = 'page-sidebar';
} elseif ( is_active_sidebar( 'faqs-sidebar' )
    && in_array( get_post_field( 'post_name', get_the_ID() ), array( 'faq', 'faqs' ), true ) ) {
    $sidebar_id = 'faqs-sidebar';
} else {
    $sidebar_id = 'sidebar-1';
}

$no_sidebar   = ( $layout === 'full-width' );
$sidebar_left = ( $layout === 'sidebar-left' );

$wrap_classes = array( 'content-sidebar-wrap' );
if ( $no_sidebar )   $wrap_classes[] = 'no-sidebar';
if ( $sidebar_left ) $wrap_classes[] = 'sidebar-left';
if ( $is_elementor ) $wrap_classes[] = 'elementor-page';
$wrap_class = implode( ' ', $wrap_classes );
?>

<div class="<?php echo esc_attr( $wrap_class ); ?>">

    <?php if ( $sidebar_left && ! $no_sidebar ) : ?>
        <aside id="secondary" class="sidebar" role="complementary">
            <?php cme_render_sidebar( $sidebar_id ); ?>
        </aside>
    <?php endif; ?>

    <main id="main" class="site-main" role="main">
        <?php while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class( $is_elementor ? 'elementor-page-article' : 'card' ); ?>>

                <?php if ( ! $is_elementor && has_post_thumbnail() ) : ?>
                    <div class="card-thumbnail-wrap" style="border-radius:0;aspect-ratio:21/9;">
                        <?php the_post_thumbnail( 'cme-hero', array( 'class' => 'card-thumbnail', 'loading' => 'eager' ) ); ?>
                    </div>
                <?php endif; ?>

                <?php if ( $is_elementor ) : ?>
                    <div class="entry-content elementor-content-area">
                        <?php the_content(); ?>
                    </div>
                <?php else : ?>
                    <div class="card-body">
                        <div class="entry-content">
                            <?php the_content(); ?>
                            <?php wp_link_pages( array( 'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'cme-classic' ), 'after' => '</div>' ) ); ?>
                        </div>
                    </div>
                <?php endif; ?>

            </article>
        <?php endwhile; ?>
    </main>

    <?php if ( ! $sidebar_left && ! $no_sidebar ) : ?>
        <aside id="secondary" class="sidebar" role="complementary">
            <?php cme_render_sidebar( $sidebar_id ); ?>
        </aside>
    <?php endif; ?>

</div>

<?php get_footer(); ?>
