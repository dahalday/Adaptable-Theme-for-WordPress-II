<?php
/**
 * Single Post Template
 */
get_header();

$meta   = get_post_meta( get_the_ID(), '_cme_layout', true );
$meta   = $meta ? $meta : 'default';
$layout = ( $meta === 'default' ) ? cme_get_option( 'default_layout', 'sidebar-right' ) : $meta;

// Blog Sidebar if it has widgets, otherwise Main Sidebar
$sidebar_id = is_active_sidebar( 'blog-sidebar' ) ? 'blog-sidebar' : 'sidebar-1';

$no_sidebar   = ( $layout === 'full-width' );
$sidebar_left = ( $layout === 'sidebar-left' );

$wrap_class = 'content-sidebar-wrap';
if ( $no_sidebar )   $wrap_class .= ' no-sidebar';
if ( $sidebar_left ) $wrap_class .= ' sidebar-left';
?>

<div class="<?php echo esc_attr( $wrap_class ); ?>">

    <?php if ( $sidebar_left && ! $no_sidebar ) : ?>
        <aside id="secondary" class="sidebar" role="complementary">
            <?php cme_render_sidebar( $sidebar_id ); ?>
        </aside>
    <?php endif; ?>

    <main id="main" class="site-main" role="main">
        <?php while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class( 'card' ); ?>>
                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="card-thumbnail-wrap" style="border-radius:0;aspect-ratio:21/9;">
                        <?php the_post_thumbnail( 'cme-hero', [ 'class' => 'card-thumbnail', 'loading' => 'eager' ] ); ?>
                    </div>
                <?php endif; ?>
                <div class="card-body">
                    <header class="entry-header">
                        <h1 class="entry-title"><?php the_title(); ?></h1>
                        <p class="entry-meta">
                            <?php printf( __( 'Posted on %1$s by %2$s', 'cme-classic' ), esc_html( get_the_date() ), esc_html( get_the_author() ) ); ?>
                            <?php if ( get_the_category() ) : ?> &bull; <?php the_category( ', ' ); endif; ?>
                        </p>
                    </header>
                    <div class="entry-content">
                        <?php the_content(); ?>
                        <?php wp_link_pages( [ 'before' => '<div class="page-links">' . __( 'Pages:', 'cme-classic' ), 'after' => '</div>' ] ); ?>
                    </div>
                </div>
                <div class="card-footer">
                    <?php the_tags( '<span class="tags-label">' . __( 'Tags:', 'cme-classic' ) . ' </span>', ', ', '' ); ?>
                    <div style="margin-top:.75rem;"><?php the_post_navigation( [ 'prev_text' => '&laquo; %title', 'next_text' => '%title &raquo;' ] ); ?></div>
                </div>
            </article>
            <?php if ( comments_open() || get_comments_number() ) : comments_template(); endif; ?>
        <?php endwhile; ?>
    </main>

    <?php if ( ! $sidebar_left && ! $no_sidebar ) : ?>
        <aside id="secondary" class="sidebar" role="complementary">
            <?php cme_render_sidebar( $sidebar_id ); ?>
        </aside>
    <?php endif; ?>

</div>

<?php get_footer(); ?>
