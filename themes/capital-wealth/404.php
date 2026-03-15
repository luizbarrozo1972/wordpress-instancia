<?php
/**
 * 404 Template
 *
 * @package capital-wealth
 */

get_header();
?>

<main id="main" class="site-main" role="main">
    <div class="error-404">
        <div class="error-404__code">404</div>
        <h1 class="error-404__title"><?php esc_html_e( 'Página não encontrada', 'capital-wealth' ); ?></h1>
        <p class="error-404__text">
            <?php esc_html_e( 'A página que você está procurando pode ter sido removida, renomeada ou temporariamente indisponível.', 'capital-wealth' ); ?>
        </p>
        <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primary">
                <?php echo capital_wealth_icon( 'home' ); // phpcs:ignore ?>
                <?php esc_html_e( 'Voltar ao Início', 'capital-wealth' ); ?>
            </a>
            <a href="<?php echo esc_url( home_url( '/?s=' ) ); ?>" class="btn btn--outline">
                <?php echo capital_wealth_icon( 'search' ); // phpcs:ignore ?>
                <?php esc_html_e( 'Buscar Conteúdo', 'capital-wealth' ); ?>
            </a>
        </div>

        <!-- Suggested categories -->
        <div style="margin-top:3rem;">
            <h2 style="font-family:var(--font-serif);font-size:1.25rem;margin-bottom:1.5rem;color:var(--color-text-secondary);">
                <?php esc_html_e( 'Explore nossas categorias', 'capital-wealth' ); ?>
            </h2>
            <div style="display:flex;gap:0.75rem;justify-content:center;flex-wrap:wrap;">
                <?php
                $cats_404 = [
                    'analise-de-mercado'          => 'analise',
                    'construcao-de-legado'        => 'legado',
                    'estrategias-de-investimento' => 'estrategias',
                    'excelencia-financeira'       => 'excelencia',
                    'gestao-de-patrimonio'        => 'gestao',
                ];
                foreach ( $cats_404 as $slug => $class ) :
                    $cat = get_category_by_slug( $slug );
                    if ( $cat ) :
                ?>
                <a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>"
                   class="cat-badge cat-badge--<?php echo esc_attr( $class ); ?>"
                   style="padding:0.5rem 1rem;font-size:0.875rem;">
                    <?php echo esc_html( $cat->name ); ?>
                </a>
                <?php endif; endforeach; ?>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>
