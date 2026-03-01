<?php
/**
 * Blog / Archive Index — uses Blog Sidebar + Blog Bottom widget areas
 */
get_header();

// Blog Sidebar → Main Sidebar fallback
$sidebar_id  = is_active_sidebar( 'blog-sidebar' ) ? 'blog-sidebar' : 'sidebar-1';
$has_sidebar = is_active_sidebar( $sidebar_id );
$wrap_class  = 'content-sidebar-wrap' . ( $has_sidebar ? '' : ' no-sidebar' );
?>

<div class="<?php echo esc_attr( $wrap_class ); ?>">

    <main id="main" class="site-main" role="main">

        <?php if ( have_posts() ) : ?>

            <?php while ( have_posts() ) : the_post(); ?>

                <article id="post-<?php the_ID(); ?>" <?php post_class( 'card' ); ?>>

                    <?php if ( has_post_thumbnail() ) : ?>
                        <a href="<?php the_permalink(); ?>" class="card-thumbnail-wrap">
                            <?php the_post_thumbnail( 'cme-card-thumb', [ 'class' => 'card-thumbnail', 'loading' => 'lazy' ] ); ?>
                        </a>
                    <?php endif; ?>

                    <div class="card-body">
                        <h2 class="card-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h2>
                        <p class="card-meta">
                            <?php echo esc_html( get_the_date() ); ?> &bull;
                            <?php the_author(); ?>
                            <?php if ( get_the_category() ) : ?>&bull; <?php the_category( ', ' ); endif; ?>
                        </p>
                        <div class="card-excerpt"><?php the_excerpt(); ?></div>
                    </div>

                    <div class="card-footer">
                        <a href="<?php the_permalink(); ?>" class="btn btn-primary">
                            <?php esc_html_e( 'Read More', 'cme-classic' ); ?>
                        </a>
                    </div>

                </article>

            <?php endwhile; ?>

            <nav class="pagination-wrap" aria-label="<?php esc_attr_e( 'Posts navigation', 'cme-classic' ); ?>">
                <?php the_posts_pagination( [
                    'mid_size'  => 2,
                    'prev_text' => '&laquo; ' . __( 'Previous', 'cme-classic' ),
                    'next_text' => __( 'Next', 'cme-classic' ) . ' &raquo;',
                ] ); ?>
            </nav>

        <?php else : ?>

            <div class="card card-body">
                <h2><?php esc_html_e( 'Nothing Found', 'cme-classic' ); ?></h2>
                <p><?php esc_html_e( 'No posts were found. Try a search or check back later.', 'cme-classic' ); ?></p>
                <?php get_search_form(); ?>
            </div>

        <?php endif; ?>

        <?php if ( is_active_sidebar( 'blog-bottom' ) ) : ?>
        <div id="blog-bottom" class="blog-bottom-widgets">
            <?php dynamic_sidebar( 'blog-bottom' ); ?>
        </div>
        <?php endif; ?>

    </main>

    <?php if ( $has_sidebar ) : ?>
    <aside id="secondary" class="sidebar" role="complementary">
        <?php dynamic_sidebar( $sidebar_id ); ?>
    </aside>
    <?php endif; ?>

</div>

<?php get_footer(); ?>
