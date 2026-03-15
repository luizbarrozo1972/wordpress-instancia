        </div><!-- .container -->
    </div><!-- #content -->

    <!-- Site Footer -->
    <footer id="colophon" class="site-footer" role="contentinfo">
        <div class="site-footer__top">
            <div class="container">
                <div class="site-footer__grid">

                    <!-- Brand Column -->
                    <div class="footer-brand">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" rel="home">
                            <div class="site-logo__icon" aria-hidden="true">
                                <?php echo capital_wealth_icon( 'logo' ); // phpcs:ignore ?>
                            </div>
                            <div class="site-logo__text">
                                <span class="site-logo__name"><?php bloginfo( 'name' ); ?></span>
                                <span class="site-logo__tagline"><?php echo esc_html( get_theme_mod( 'site_tagline_custom', __( 'Inteligência Financeira', 'capital-wealth' ) ) ); ?></span>
                            </div>
                        </a>
                        <p class="footer-brand__desc">
                            <?php echo esc_html( get_theme_mod( 'footer_description', __( 'Inteligência financeira de alto nível para gestores de patrimônio e investidores sofisticados.', 'capital-wealth' ) ) ); ?>
                        </p>

                        <!-- Social Icons -->
                        <div class="footer-socials">
                            <?php
                            $socials = [
                                'facebook'  => 'facebook',
                                'twitter'   => 'twitter',
                                'linkedin'  => 'linkedin',
                                'instagram' => 'instagram',
                                'youtube'   => 'youtube',
                            ];
                            foreach ( $socials as $network => $icon ) :
                                $url = get_theme_mod( 'social_' . $network, '' );
                                if ( $url ) :
                            ?>
                            <a href="<?php echo esc_url( $url ); ?>" class="footer-social" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( ucfirst( $network ) ); ?>">
                                <?php echo capital_wealth_icon( $icon ); // phpcs:ignore ?>
                            </a>
                            <?php endif; endforeach; ?>
                        </div>
                    </div>

                    <!-- Categories Column -->
                    <div class="footer-col">
                        <h4 class="footer-col__title"><?php esc_html_e( 'Categorias', 'capital-wealth' ); ?></h4>
                        <div class="footer-col__links">
                            <?php
                            $footer_cats = [
                                'analise-de-mercado'          => __( 'Análise de Mercado', 'capital-wealth' ),
                                'construcao-de-legado'        => __( 'Construção de Legado', 'capital-wealth' ),
                                'estrategias-de-investimento' => __( 'Estratégias de Investimento', 'capital-wealth' ),
                                'excelencia-financeira'       => __( 'Excelência Financeira', 'capital-wealth' ),
                                'gestao-de-patrimonio'        => __( 'Gestão de Patrimônio', 'capital-wealth' ),
                            ];
                            foreach ( $footer_cats as $slug => $label ) :
                                $cat = get_category_by_slug( $slug );
                                if ( $cat ) :
                            ?>
                            <a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>">
                                <?php echo esc_html( $label ); ?>
                            </a>
                            <?php else : ?>
                            <a href="<?php echo esc_url( home_url( '/categoria/' . $slug ) ); ?>">
                                <?php echo esc_html( $label ); ?>
                            </a>
                            <?php endif; endforeach; ?>
                        </div>
                    </div>

                    <!-- Institutional Column -->
                    <div class="footer-col">
                        <h4 class="footer-col__title"><?php esc_html_e( 'Institucional', 'capital-wealth' ); ?></h4>
                        <div class="footer-col__links">
                            <?php
                            wp_nav_menu( [
                                'theme_location' => 'footer',
                                'container'      => false,
                                'menu_class'     => '',
                                'fallback_cb'    => function() {
                                    $pages = [
                                        __( 'Sobre Nós', 'capital-wealth' )       => home_url( '/sobre' ),
                                        __( 'Equipe Editorial', 'capital-wealth' ) => home_url( '/equipe' ),
                                        __( 'Contato', 'capital-wealth' )          => home_url( '/contato' ),
                                        __( 'Anuncie', 'capital-wealth' )          => home_url( '/anuncie' ),
                                        __( 'Política de Privacidade', 'capital-wealth' ) => home_url( '/privacidade' ),
                                        __( 'Termos de Uso', 'capital-wealth' )   => home_url( '/termos' ),
                                    ];
                                    foreach ( $pages as $label => $url ) {
                                        echo '<a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>';
                                    }
                                },
                                'items_wrap'     => '%3$s',
                                'walker'         => new Capital_Wealth_Footer_Walker(),
                            ] );
                            ?>
                        </div>
                    </div>

                    <!-- Newsletter Column -->
                    <div class="footer-col" id="newsletter">
                        <h4 class="footer-col__title"><?php esc_html_e( 'Newsletter Premium', 'capital-wealth' ); ?></h4>
                        <p class="footer-newsletter__text">
                            <?php esc_html_e( 'Receba análises exclusivas e insights financeiros direto no seu e-mail.', 'capital-wealth' ); ?>
                        </p>
                        <form class="footer-newsletter__form" id="footer-newsletter-form">
                            <input
                                type="email"
                                name="email"
                                placeholder="<?php esc_attr_e( 'seu@email.com', 'capital-wealth' ); ?>"
                                required
                                autocomplete="email"
                            >
                            <button type="submit">
                                <?php echo capital_wealth_icon( 'arrow-right' ); // phpcs:ignore ?>
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="site-footer__bottom">
            <div class="container">
                <div class="site-footer__bottom-inner">
                    <p class="footer-copyright">
                        <?php echo esc_html( get_theme_mod( 'footer_copyright', '© ' . gmdate( 'Y' ) . ' Capital Wealth. Todos os direitos reservados.' ) ); ?>
                    </p>
                    <nav class="footer-legal-links" aria-label="<?php esc_attr_e( 'Links legais', 'capital-wealth' ); ?>">
                        <a href="<?php echo esc_url( home_url( '/privacidade' ) ); ?>"><?php esc_html_e( 'Privacidade', 'capital-wealth' ); ?></a>
                        <a href="<?php echo esc_url( home_url( '/termos' ) ); ?>"><?php esc_html_e( 'Termos de Uso', 'capital-wealth' ); ?></a>
                        <a href="<?php echo esc_url( home_url( '/cookies' ) ); ?>"><?php esc_html_e( 'Cookies', 'capital-wealth' ); ?></a>
                    </nav>
                </div>
            </div>
        </div>
    </footer><!-- #colophon -->

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>

<?php
// Footer nav walker – renders plain <a> tags
class Capital_Wealth_Footer_Walker extends Walker_Nav_Menu {
    public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
        $item    = $data_object;
        $output .= '<a href="' . esc_url( $item->url ) . '">' . esc_html( $item->title ) . '</a>';
    }
    public function end_el( &$output, $data_object, $depth = 0, $args = null ) {}
    public function start_lvl( &$output, $depth = 0, $args = null ) {}
    public function end_lvl( &$output, $depth = 0, $args = null ) {}
}
