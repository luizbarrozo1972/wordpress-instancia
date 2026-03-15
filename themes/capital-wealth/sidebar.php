<?php
/**
 * Sidebar template
 *
 * @package capital-wealth
 */
?>
<aside id="secondary" class="sidebar" role="complementary">

    <!-- TradingView Market Overview Widget -->
    <div class="widget" style="padding:0;overflow:hidden;">
        <div class="tradingview-widget-container">
            <div class="tradingview-widget-container__widget"></div>
            <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-market-overview.js" async>
            {
                "colorTheme": "light",
                "dateRange": "1D",
                "showChart": true,
                "locale": "br",
                "largeChartUrl": "",
                "isTransparent": false,
                "showSymbolLogo": true,
                "showFloatingTooltip": false,
                "width": "100%",
                "height": "510",
                "tabs": [
                    {
                        "title": "Índices",
                        "symbols": [
                            { "s": "BMFBOVESPA:IBOV", "d": "Ibovespa" },
                            { "s": "SP:SPX",          "d": "S&P 500" },
                            { "s": "FOREXCOM:NSXUSD", "d": "Nasdaq 100" },
                            { "s": "TVC:DJI",         "d": "Dow Jones" }
                        ],
                        "originalTitle": "Indices"
                    },
                    {
                        "title": "Câmbio",
                        "symbols": [
                            { "s": "FX_IDC:USDBRL", "d": "Dólar / Real" },
                            { "s": "FX_IDC:EURBRL", "d": "Euro / Real" },
                            { "s": "FX:EURUSD",     "d": "Euro / Dólar" },
                            { "s": "FX:GBPUSD",     "d": "Libra / Dólar" }
                        ],
                        "originalTitle": "Forex"
                    },
                    {
                        "title": "Cripto",
                        "symbols": [
                            { "s": "BITSTAMP:BTCUSD", "d": "Bitcoin" },
                            { "s": "BITSTAMP:ETHUSD", "d": "Ethereum" },
                            { "s": "BINANCE:BNBUSDT", "d": "BNB" },
                            { "s": "BINANCE:SOLUSDT", "d": "Solana" }
                        ],
                        "originalTitle": "Crypto"
                    },
                    {
                        "title": "Commodities",
                        "symbols": [
                            { "s": "TVC:GOLD",   "d": "Ouro" },
                            { "s": "TVC:SILVER", "d": "Prata" },
                            { "s": "NYMEX:CL1!", "d": "Petróleo WTI" },
                            { "s": "NYMEX:NG1!", "d": "Gás Natural" }
                        ],
                        "originalTitle": "Commodities"
                    }
                ]
            }
            </script>
        </div>
    </div>

    <!-- TradingView Mini Chart – Ibovespa -->
    <div class="widget" style="padding:0;overflow:hidden;">
        <div class="tradingview-widget-container">
            <div class="tradingview-widget-container__widget"></div>
            <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-mini-symbol-overview.js" async>
            {
                "symbol": "BMFBOVESPA:IBOV",
                "width": "100%",
                "height": "220",
                "locale": "br",
                "dateRange": "1M",
                "colorTheme": "light",
                "isTransparent": false,
                "autosize": true,
                "largeChartUrl": ""
            }
            </script>
        </div>
    </div>

    <!-- Newsletter Widget -->
    <div class="widget newsletter-widget">
        <h3 class="widget__title"><?php esc_html_e( 'Newsletter Premium', 'capital-wealth' ); ?></h3>
        <p class="newsletter-widget__text">
            <?php esc_html_e( 'Análises exclusivas para investidores sofisticados. Sem spam.', 'capital-wealth' ); ?>
        </p>
        <form class="newsletter-form" id="sidebar-newsletter-form">
            <input type="email" name="email" placeholder="<?php esc_attr_e( 'seu@email.com', 'capital-wealth' ); ?>" required autocomplete="email">
            <button type="submit"><?php esc_html_e( 'Inscrever-se Gratuitamente', 'capital-wealth' ); ?></button>
        </form>
    </div>

    <!-- Popular Posts Widget -->
    <?php
    $popular_posts = new WP_Query( [
        'posts_per_page' => 5,
        'orderby'        => 'comment_count',
        'order'          => 'DESC',
        'post_status'    => 'publish',
    ] );

    if ( $popular_posts->have_posts() ) :
    ?>
    <div class="widget">
        <h3 class="widget__title"><?php esc_html_e( 'Mais Lidos', 'capital-wealth' ); ?></h3>
        <?php
        $i = 1;
        while ( $popular_posts->have_posts() ) :
            $popular_posts->the_post();
        ?>
        <a href="<?php the_permalink(); ?>" class="popular-post">
            <span class="popular-post__num"><?php echo esc_html( $i ); ?></span>
            <div class="popular-post__content">
                <div class="popular-post__title"><?php the_title(); ?></div>
                <div class="popular-post__date"><?php echo esc_html( get_the_date( 'd M Y' ) ); ?></div>
            </div>
        </a>
        <?php
            $i++;
        endwhile;
        wp_reset_postdata();
        ?>
    </div>
    <?php endif; ?>

    <!-- Categories Widget -->
    <?php
    $sidebar_cats = [
        'analise-de-mercado'          => [ 'name' => 'Análise de Mercado',          'class' => 'analise' ],
        'construcao-de-legado'        => [ 'name' => 'Construção de Legado',        'class' => 'legado' ],
        'estrategias-de-investimento' => [ 'name' => 'Estratégias de Investimento', 'class' => 'estrategias' ],
        'excelencia-financeira'       => [ 'name' => 'Excelência Financeira',       'class' => 'excelencia' ],
        'gestao-de-patrimonio'        => [ 'name' => 'Gestão de Patrimônio',        'class' => 'gestao' ],
    ];
    ?>
    <div class="widget">
        <h3 class="widget__title"><?php esc_html_e( 'Categorias', 'capital-wealth' ); ?></h3>
        <div style="display:flex;flex-direction:column;gap:0.5rem;">
            <?php foreach ( $sidebar_cats as $slug => $data ) :
                $cat = get_category_by_slug( $slug );
                $count = $cat ? $cat->count : 0;
                $url   = $cat ? get_category_link( $cat->term_id ) : home_url( '/categoria/' . $slug );
            ?>
            <a href="<?php echo esc_url( $url ); ?>"
               class="cat-badge cat-badge--<?php echo esc_attr( $data['class'] ); ?>"
               style="justify-content:space-between;padding:0.5rem 0.75rem;">
                <span><?php echo esc_html( $data['name'] ); ?></span>
                <?php if ( $count > 0 ) : ?>
                <span style="opacity:0.7;font-size:0.75rem;"><?php echo esc_html( $count ); ?></span>
                <?php endif; ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Dynamic Widgets -->
    <?php
    $sidebar_id = is_single() ? 'sidebar-single' : 'sidebar-primary';
    if ( is_active_sidebar( $sidebar_id ) ) :
        dynamic_sidebar( $sidebar_id );
    endif;
    ?>

</aside>
