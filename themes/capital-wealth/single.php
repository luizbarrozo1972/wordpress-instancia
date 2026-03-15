<?php
/**
 * Single Post Template
 *
 * @package capital-wealth
 */

get_header();

// Reading progress bar
echo '<div class="reading-progress" id="reading-progress" role="progressbar" aria-label="' . esc_attr__( 'Progresso de leitura', 'capital-wealth' ) . '"></div>';
?>

<main id="main" class="site-main" role="main">

    <?php capital_wealth_breadcrumbs(); ?>

    <?php while ( have_posts() ) : the_post(); ?>

    <div class="content-area">

        <!-- Article -->
        <article id="post-<?php the_ID(); ?>" <?php post_class( '' ); ?>>

            <!-- Post Header -->
            <header class="post-header">
                <div class="post-header__meta">
                    <?php
                    $categories = get_the_category();
                    if ( $categories ) :
                        capital_wealth_cat_badge( $categories[0] );
                    endif;
                    ?>
                    <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                        <?php echo esc_html( get_the_date( 'd \d\e F \d\e Y' ) ); ?>
                    </time>
                    <span class="article-card__read-time">
                        <?php echo capital_wealth_icon( 'clock' ); // phpcs:ignore ?>
                        <?php echo esc_html( capital_wealth_reading_time() ); ?>
                    </span>
                </div>

                <h1 class="post-header__title"><?php the_title(); ?></h1>

                <?php if ( has_excerpt() ) : ?>
                <div class="post-header__excerpt">
                    <?php the_excerpt(); ?>
                </div>
                <?php endif; ?>

                <!-- Author -->
                <div class="post-header__author">
                    <?php echo get_avatar( get_the_author_meta( 'ID' ), 44, '', '', [ 'class' => 'post-header__author-avatar' ] ); ?>
                    <div>
                        <div class="post-header__author-name">
                            <a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>">
                                <?php the_author(); ?>
                            </a>
                        </div>
                        <?php $author_bio = get_the_author_meta( 'description' ); ?>
                        <div class="post-header__author-role">
                            <?php echo $author_bio ? esc_html( wp_trim_words( $author_bio, 8 ) ) : esc_html__( 'Analista Financeiro', 'capital-wealth' ); ?>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Featured Image -->
            <?php if ( has_post_thumbnail() ) : ?>
            <div class="post-featured-image">
                <?php the_post_thumbnail( 'hero-main', [ 'alt' => esc_attr( get_the_title() ) ] ); ?>
            </div>
            <?php endif; ?>

            <!-- Post Content -->
            <div class="post-content">
                <?php the_content(); ?>
            </div>

            <!-- Tags -->
            <?php
            $tags = get_the_tags();
            if ( $tags ) :
            ?>
            <div class="post-tags">
                <?php foreach ( $tags as $tag ) : ?>
                <a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" class="post-tag">
                    #<?php echo esc_html( $tag->name ); ?>
                </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Share Buttons -->
            <?php capital_wealth_share_buttons(); ?>

        </article>

        <!-- Sidebar -->
        <?php get_sidebar(); ?>

    </div><!-- .content-area -->

    <!-- Related Posts -->
    <?php
    $current_cats = wp_get_post_categories( get_the_ID() );
    if ( $current_cats ) :
        $related = new WP_Query( [
            'posts_per_page'      => 3,
            'category__in'        => $current_cats,
            'post__not_in'        => [ get_the_ID() ],
            'post_status'         => 'publish',
            'ignore_sticky_posts' => true,
            'orderby'             => 'rand',
        ] );

        if ( $related->have_posts() ) :
    ?>
    <section class="related-posts">
        <div class="section-header">
            <h2 class="section-title"><?php esc_html_e( 'Artigos Relacionados', 'capital-wealth' ); ?></h2>
        </div>
        <div class="related-posts__grid">
            <?php
            while ( $related->have_posts() ) :
                $related->the_post();
                capital_wealth_article_card( get_post() );
            endwhile;
            wp_reset_postdata();
            ?>
        </div>
    </section>
    <?php
        endif;
    endif;
    ?>

    <!-- Comments -->
    <?php if ( comments_open() || get_comments_number() ) : ?>
    <div class="comments-section">
        <?php comments_template(); ?>
    </div>
    <?php endif; ?>

    <?php endwhile; ?>

</main>

<?php get_footer(); ?>
