<?php
/**
 * Archive / Category Template
 *
 * @package capital-wealth
 */

get_header();

// Get category meta for styling
$cat_meta   = [];
$archive_icon = 'tag';

if ( is_category() ) {
    $current_cat = get_queried_object();
    $cat_meta    = capital_wealth_get_category_meta( $current_cat->slug );
    $archive_icon = $cat_meta['icon'] ?? 'tag';
}
?>

<main id="main" class="site-main" role="main">

    <?php capital_wealth_breadcrumbs(); ?>

    <!-- Archive Header -->
    <?php if ( is_category() ) :
        $current_cat = get_queried_object();
        $cat_data    = capital_wealth_get_category_meta( $current_cat->slug );
    ?>
    <header class="archive-header category-card--<?php echo esc_attr( $cat_data['class'] ); ?>"
            style="--cat-color:<?php echo esc_attr( $cat_data['color'] ); ?>;--cat-color-light:<?php echo esc_attr( $cat_data['color'] ); ?>1A;">
        <div class="archive-header__icon">
            <?php echo capital_wealth_icon( $cat_data['icon'] ?? 'tag' ); // phpcs:ignore ?>
        </div>
        <h1 class="archive-header__title"><?php single_cat_title(); ?></h1>
        <?php if ( $cat_data['desc'] ) : ?>
        <p class="archive-header__desc"><?php echo esc_html( $cat_data['desc'] ); ?></p>
        <?php elseif ( category_description() ) : ?>
        <p class="archive-header__desc"><?php echo wp_kses_post( category_description() ); ?></p>
        <?php endif; ?>
    </header>

    <?php elseif ( is_tag() ) : ?>
    <header class="archive-header">
        <h1 class="archive-header__title">
            <?php
            /* translators: %s: tag name */
            printf( esc_html__( 'Tag: %s', 'capital-wealth' ), '<span>' . single_tag_title( '', false ) . '</span>' );
            ?>
        </h1>
    </header>

    <?php elseif ( is_author() ) : ?>
    <header class="archive-header">
        <div class="archive-header__icon">
            <?php echo get_avatar( get_the_author_meta( 'ID' ), 64 ); ?>
        </div>
        <h1 class="archive-header__title"><?php the_author(); ?></h1>
        <?php $author_bio = get_the_author_meta( 'description' ); if ( $author_bio ) : ?>
        <p class="archive-header__desc"><?php echo esc_html( $author_bio ); ?></p>
        <?php endif; ?>
    </header>

    <?php elseif ( is_date() ) : ?>
    <header class="archive-header">
        <h1 class="archive-header__title"><?php echo esc_html( get_the_date( 'F Y' ) ); ?></h1>
    </header>
    <?php endif; ?>

    <div class="content-area">
        <div class="main-column">

            <?php if ( have_posts() ) : ?>

            <div class="articles-grid">
                <?php while ( have_posts() ) : the_post(); ?>
                    <?php capital_wealth_article_card( get_post() ); ?>
                <?php endwhile; ?>
            </div>

            <?php capital_wealth_pagination(); ?>

            <?php else : ?>
            <div style="text-align:center;padding:4rem 1rem;">
                <h2><?php esc_html_e( 'Nenhum artigo encontrado', 'capital-wealth' ); ?></h2>
                <p><?php esc_html_e( 'Não há publicações nesta categoria ainda.', 'capital-wealth' ); ?></p>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primary" style="margin-top:1.5rem;display:inline-flex;">
                    <?php esc_html_e( '← Voltar ao início', 'capital-wealth' ); ?>
                </a>
            </div>
            <?php endif; ?>

        </div><!-- .main-column -->

        <?php get_sidebar(); ?>

    </div><!-- .content-area -->

</main>

<?php get_footer(); ?>
