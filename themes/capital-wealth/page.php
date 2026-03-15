<?php
/**
 * Page Template
 *
 * @package capital-wealth
 */

get_header();
?>

<main id="main" class="site-main" role="main">

    <?php capital_wealth_breadcrumbs(); ?>

    <div class="content-area">
        <div class="main-column">

            <?php while ( have_posts() ) : the_post(); ?>

            <article id="page-<?php the_ID(); ?>" <?php post_class(); ?>>

                <header class="post-header">
                    <h1 class="post-header__title"><?php the_title(); ?></h1>
                </header>

                <?php if ( has_post_thumbnail() ) : ?>
                <div class="post-featured-image">
                    <?php the_post_thumbnail( 'hero-main' ); ?>
                </div>
                <?php endif; ?>

                <div class="post-content">
                    <?php the_content(); ?>
                    <?php
                    wp_link_pages( [
                        'before' => '<div class="page-links">' . esc_html__( 'Páginas:', 'capital-wealth' ),
                        'after'  => '</div>',
                    ] );
                    ?>
                </div>

            </article>

            <?php if ( comments_open() || get_comments_number() ) : ?>
            <div class="comments-section">
                <?php comments_template(); ?>
            </div>
            <?php endif; ?>

            <?php endwhile; ?>

        </div><!-- .main-column -->

        <?php get_sidebar(); ?>

    </div><!-- .content-area -->

</main>

<?php get_footer(); ?>
