<?php
/**
 * Template Name: Elementor Full Width
 * Template Post Type: page
 *
 * Keeps the CME Classic navbar and footer.
 * Removes the page-header card, sidebar, and card wrapper
 * so Elementor content fills the full content area edge-to-edge.
 */

get_header(); ?>

<div class="content-sidebar-wrap no-sidebar elementor-full-width-content">
    <main id="main" class="site-main" role="main">
        <?php while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class( 'elementor-page-article' ); ?>>
                <div class="entry-content elementor-content-area">
                    <?php the_content(); ?>
                </div>
            </article>
        <?php endwhile; ?>
    </main>
</div>

<?php get_footer(); ?>
