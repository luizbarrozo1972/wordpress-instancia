<?php
/**
 * Search Results Template
 *
 * @package capital-wealth
 */

get_header();
?>

<main id="main" class="site-main" role="main">

    <?php capital_wealth_breadcrumbs(); ?>

    <div class="content-area">
        <div class="main-column">

            <header class="search-header">
                <h1>
                    <?php
                    /* translators: %s: search query */
                    printf(
                        esc_html__( 'Resultados para: "%s"', 'capital-wealth' ),
                        '<strong>' . esc_html( get_search_query() ) . '</strong>'
                    );
                    ?>
                </h1>
                <?php if ( have_posts() ) : ?>
                <p>
                    <?php
                    global $wp_query;
                    /* translators: %d: number of results */
                    printf( esc_html( _n( '%d resultado encontrado', '%d resultados encontrados', $wp_query->found_posts, 'capital-wealth' ) ), esc_html( number_format_i18n( $wp_query->found_posts ) ) );
                    ?>
                </p>
                <?php endif; ?>
            </header>

            <?php if ( have_posts() ) : ?>

            <div class="articles-grid">
                <?php while ( have_posts() ) : the_post(); ?>
                    <?php capital_wealth_article_card( get_post() ); ?>
                <?php endwhile; ?>
            </div>

            <?php capital_wealth_pagination(); ?>

            <?php else : ?>
            <div style="text-align:center;padding:3rem 1rem;">
                <p style="font-size:1.125rem;color:var(--color-text-secondary);margin-bottom:1.5rem;">
                    <?php esc_html_e( 'Nenhum artigo encontrado. Tente outros termos.', 'capital-wealth' ); ?>
                </p>
                <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" style="max-width:400px;margin:0 auto;">
                    <div class="header-search" style="max-width:100%;">
                        <?php echo capital_wealth_icon( 'search' ); // phpcs:ignore ?>
                        <input type="search" name="s" placeholder="<?php esc_attr_e( 'Tente outra busca…', 'capital-wealth' ); ?>" value="<?php echo get_search_query(); ?>">
                    </div>
                </form>
            </div>
            <?php endif; ?>

        </div><!-- .main-column -->

        <?php get_sidebar(); ?>

    </div><!-- .content-area -->

</main>

<?php get_footer(); ?>
