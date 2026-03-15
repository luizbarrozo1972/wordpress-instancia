<?php
/**
 * Front Page Template
 *
 * @package capital-wealth
 */

get_header();

// =====================================================
// HERO SECTION – latest 3 posts
// =====================================================
$hero_query = new WP_Query( [
    'posts_per_page' => 3,
    'post_status'    => 'publish',
    'ignore_sticky_posts' => true,
] );
?>

<main id="main" class="site-main" role="main">

    <!-- Hero -->
    <?php if ( $hero_query->have_posts() ) : ?>
    <section class="hero-section" aria-label="<?php esc_attr_e( 'Destaques', 'capital-wealth' ); ?>">
        <div class="hero-grid">
            <?php
            $hero_index = 0;
            while ( $hero_query->have_posts() ) :
                $hero_query->the_post();
                $categories = get_the_category();
                $cat        = $categories[0] ?? null;
                $cat_class  = $cat ? capital_wealth_cat_class( $cat ) : 'default';

                $card_class = 'hero-card';
                if ( 0 === $hero_index ) {
                    $card_class .= ' hero-card--main hero-main';
                } elseif ( 1 === $hero_index ) {
                    $card_class .= ' hero-card--secondary hero-secondary';
                } else {
                    $card_class .= ' hero-card--tertiary hero-tertiary';
                }
                $img_size = ( 0 === $hero_index ) ? 'hero-main' : 'hero-secondary';
            ?>
            <a href="<?php the_permalink(); ?>" class="<?php echo esc_attr( $card_class ); ?>">
                <?php if ( has_post_thumbnail() ) : ?>
                    <?php the_post_thumbnail( $img_size, [ 'class' => 'hero-card__image', 'alt' => esc_attr( get_the_title() ) ] ); ?>
                <?php else : ?>
                    <div style="background:linear-gradient(135deg,#006FD8,#004A91);width:100%;height:100%;position:absolute;inset:0;"></div>
                <?php endif; ?>
                <div class="hero-card__overlay"></div>
                <div class="hero-card__content">
                    <div class="hero-card__meta">
                        <?php if ( $cat ) : ?>
                            <span class="cat-badge cat-badge--<?php echo esc_attr( $cat_class ); ?>" style="pointer-events:none;">
                                <?php echo esc_html( $cat->name ); ?>
                            </span>
                        <?php endif; ?>
                        <time class="hero-card__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                            <?php echo esc_html( get_the_date( 'd M Y' ) ); ?>
                        </time>
                    </div>
                    <h2 class="hero-card__title"><?php the_title(); ?></h2>
                    <?php if ( 0 === $hero_index ) : ?>
                    <p class="hero-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
                    <?php endif; ?>
                </div>
            </a>
            <?php
                $hero_index++;
            endwhile;
            wp_reset_postdata();
            ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- Category Showcase Cards -->
    <section class="categories-showcase" aria-label="<?php esc_attr_e( 'Nossas categorias', 'capital-wealth' ); ?>">
        <div class="section-header">
            <h2 class="section-title"><?php esc_html_e( 'Áreas de Expertise', 'capital-wealth' ); ?></h2>
        </div>
        <div class="categories-showcase__grid">
            <?php
            $showcase_cats = [
                [
                    'slug'  => 'analise-de-mercado',
                    'class' => 'analise',
                    'name'  => 'Análise de Mercado',
                    'icon'  => 'chart-line',
                    'desc'  => 'Insights profundos e análises sofisticadas para decisões informadas.',
                ],
                [
                    'slug'  => 'construcao-de-legado',
                    'class' => 'legado',
                    'name'  => 'Construção de Legado',
                    'icon'  => 'building',
                    'desc'  => 'Orientações para assegurar a sustentabilidade e impacto do patrimônio.',
                ],
                [
                    'slug'  => 'estrategias-de-investimento',
                    'class' => 'estrategias',
                    'name'  => 'Estratégias de Investimento',
                    'icon'  => 'trending-up',
                    'desc'  => 'Métodos e táticas exclusivas para transcender tendências do mercado.',
                ],
                [
                    'slug'  => 'excelencia-financeira',
                    'class' => 'excelencia',
                    'name'  => 'Excelência Financeira',
                    'icon'  => 'award',
                    'desc'  => 'Práticas recomendadas para alcançar e manter padrões de excelência.',
                ],
                [
                    'slug'  => 'gestao-de-patrimonio',
                    'class' => 'gestao',
                    'name'  => 'Gestão de Patrimônio',
                    'icon'  => 'shield',
                    'desc'  => 'Estratégias personalizadas para administrar e aumentar fortunas.',
                ],
            ];

            foreach ( $showcase_cats as $sc ) :
                $cat   = get_category_by_slug( $sc['slug'] );
                $url   = $cat ? get_category_link( $cat->term_id ) : home_url( '/categoria/' . $sc['slug'] );
                $count = $cat ? $cat->count : 0;
            ?>
            <a href="<?php echo esc_url( $url ); ?>" class="category-card category-card--<?php echo esc_attr( $sc['class'] ); ?>">
                <div class="category-card__icon">
                    <?php echo capital_wealth_icon( $sc['icon'] ); // phpcs:ignore ?>
                </div>
                <div class="category-card__name"><?php echo esc_html( $sc['name'] ); ?></div>
                <div class="category-card__desc"><?php echo esc_html( $sc['desc'] ); ?></div>
                <?php if ( $count > 0 ) : ?>
                <div class="category-card__count"><?php echo esc_html( sprintf( _n( '%d artigo', '%d artigos', $count, 'capital-wealth' ), $count ) ); ?></div>
                <?php endif; ?>
            </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Main content + Sidebar -->
    <div class="content-area">
        <div class="main-column">

            <?php
            // =====================================================
            // CATEGORY SECTIONS
            // =====================================================
            $section_cats = [
                [
                    'slug'     => 'analise-de-mercado',
                    'class'    => 'analise',
                    'name'     => 'Análise de Mercado',
                    'reversed' => false,
                ],
                [
                    'slug'     => 'estrategias-de-investimento',
                    'class'    => 'estrategias',
                    'name'     => 'Estratégias de Investimento',
                    'reversed' => true,
                ],
                [
                    'slug'     => 'gestao-de-patrimonio',
                    'class'    => 'gestao',
                    'name'     => 'Gestão de Patrimônio',
                    'reversed' => false,
                ],
                [
                    'slug'     => 'excelencia-financeira',
                    'class'    => 'excelencia',
                    'name'     => 'Excelência Financeira',
                    'reversed' => true,
                ],
                [
                    'slug'     => 'construcao-de-legado',
                    'class'    => 'legado',
                    'name'     => 'Construção de Legado',
                    'reversed' => false,
                ],
            ];

            foreach ( $section_cats as $sc ) :
                $cat = get_category_by_slug( $sc['slug'] );
                if ( ! $cat ) {
                    continue;
                }

                $cat_query = new WP_Query( [
                    'posts_per_page' => 5,
                    'cat'            => $cat->term_id,
                    'post_status'    => 'publish',
                ] );

                if ( ! $cat_query->have_posts() ) {
                    wp_reset_postdata();
                    continue;
                }

                $posts_arr = [];
                while ( $cat_query->have_posts() ) {
                    $cat_query->the_post();
                    $posts_arr[] = get_post();
                }
                wp_reset_postdata();

                $layout_class = $sc['reversed'] ? 'category-section__layout category-section__layout--reversed' : 'category-section__layout';
                $featured     = $posts_arr[0];
                $secondary    = array_slice( $posts_arr, 1 );
                ?>
                <section class="category-section" aria-label="<?php echo esc_attr( $sc['name'] ); ?>">
                    <div class="section-header section-header--<?php echo esc_attr( $sc['class'] ); ?>">
                        <h2 class="section-title"><?php echo esc_html( $sc['name'] ); ?></h2>
                        <a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="section-link">
                            <?php esc_html_e( 'Ver todos', 'capital-wealth' ); ?>
                            <?php echo capital_wealth_icon( 'chevron-right' ); // phpcs:ignore ?>
                        </a>
                    </div>

                    <div class="<?php echo esc_attr( $layout_class ); ?>">
                        <?php if ( ! $sc['reversed'] ) : ?>
                            <div class="category-section__featured">
                                <?php capital_wealth_article_card( $featured, 'featured' ); ?>
                            </div>
                            <div class="category-section__list">
                                <?php foreach ( $secondary as $sec_post ) : ?>
                                    <?php capital_wealth_article_card( $sec_post, 'horizontal' ); ?>
                                <?php endforeach; ?>
                            </div>
                        <?php else : ?>
                            <div class="category-section__list">
                                <?php foreach ( $secondary as $sec_post ) : ?>
                                    <?php capital_wealth_article_card( $sec_post, 'horizontal' ); ?>
                                <?php endforeach; ?>
                            </div>
                            <div class="category-section__featured">
                                <?php capital_wealth_article_card( $featured, 'featured' ); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>
                <?php
            endforeach;
            ?>

            <!-- Latest Articles Grid -->
            <?php
            $latest_query = new WP_Query( [
                'posts_per_page' => 6,
                'post_status'    => 'publish',
                'orderby'        => 'date',
                'order'          => 'DESC',
                'offset'         => 3,
            ] );

            if ( $latest_query->have_posts() ) :
            ?>
            <section class="category-section" aria-label="<?php esc_attr_e( 'Últimos artigos', 'capital-wealth' ); ?>">
                <div class="section-header">
                    <h2 class="section-title"><?php esc_html_e( 'Últimas Publicações', 'capital-wealth' ); ?></h2>
                    <a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>" class="section-link">
                        <?php esc_html_e( 'Ver todos', 'capital-wealth' ); ?>
                        <?php echo capital_wealth_icon( 'chevron-right' ); // phpcs:ignore ?>
                    </a>
                </div>
                <div class="articles-grid">
                    <?php
                    while ( $latest_query->have_posts() ) :
                        $latest_query->the_post();
                        capital_wealth_article_card( get_post() );
                    endwhile;
                    wp_reset_postdata();
                    ?>
                </div>
            </section>
            <?php endif; ?>

        </div><!-- .main-column -->

        <?php get_sidebar(); ?>

    </div><!-- .content-area -->

</main>

<?php get_footer(); ?>
