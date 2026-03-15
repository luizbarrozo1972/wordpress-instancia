<?php
/**
 * Main Index Template
 *
 * @package capital-wealth
 */

get_header();
?>

<main id="main" class="site-main" role="main">

    <?php capital_wealth_breadcrumbs(); ?>

    <div class="content-area">
        <div class="main-column">

            <?php if ( have_posts() ) : ?>

            <div class="section-header">
                <h1 class="section-title">
                    <?php
                    if ( is_home() && ! is_front_page() ) {
                        single_post_title();
                    } else {
                        esc_html_e( 'Últimas Publicações', 'capital-wealth' );
                    }
                    ?>
                </h1>
            </div>

            <div class="articles-grid">
                <?php
                while ( have_posts() ) :
                    the_post();
                    capital_wealth_article_card( get_post() );
                endwhile;
                ?>
            </div>

            <?php capital_wealth_pagination(); ?>

            <?php else : ?>
            <div style="text-align:center;padding:4rem 1rem;">
                <h2><?php esc_html_e( 'Nenhum artigo encontrado', 'capital-wealth' ); ?></h2>
                <p><?php esc_html_e( 'Ainda não há publicações disponíveis.', 'capital-wealth' ); ?></p>
            </div>
            <?php endif; ?>

        </div><!-- .main-column -->

        <?php get_sidebar(); ?>

    </div><!-- .content-area -->

</main>

<?php get_footer(); ?>
