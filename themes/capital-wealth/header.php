<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site-wrapper">

    <?php
    // Breaking News Banner
    $breaking_text = get_theme_mod( 'breaking_news_text', '' );
    $breaking_url  = get_theme_mod( 'breaking_news_url', '' );
    if ( $breaking_text ) : ?>
    <div class="breaking-news">
        <div class="container">
            <div class="breaking-news__inner">
                <span class="breaking-news__label"><?php esc_html_e( 'Urgente', 'capital-wealth' ); ?></span>
                <div class="breaking-news__text">
                    <?php if ( $breaking_url ) : ?>
                        <a href="<?php echo esc_url( $breaking_url ); ?>"><?php echo esc_html( $breaking_text ); ?></a>
                    <?php else : ?>
                        <?php echo esc_html( $breaking_text ); ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- TradingView Ticker Tape -->
    <div class="market-ticker-tv">
        <div class="tradingview-widget-container">
            <div class="tradingview-widget-container__widget"></div>
            <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-ticker-tape.js" async>
            {
                "symbols": [
                    { "proName": "BMFBOVESPA:IBOV",    "title": "Ibovespa" },
                    { "proName": "FX_IDC:USDBRL",       "title": "Dólar" },
                    { "proName": "FX_IDC:EURBRL",       "title": "Euro" },
                    { "proName": "BITSTAMP:BTCUSD",     "title": "Bitcoin" },
                    { "proName": "BMFBOVESPA:PETR4",    "title": "Petrobras" },
                    { "proName": "BMFBOVESPA:VALE3",    "title": "Vale" },
                    { "proName": "BMFBOVESPA:ITUB4",    "title": "Itaú" },
                    { "proName": "BMFBOVESPA:BBDC4",    "title": "Bradesco" },
                    { "proName": "BMFBOVESPA:BBAS3",    "title": "Banco do Brasil" },
                    { "proName": "TVC:GOLD",            "title": "Ouro" },
                    { "proName": "NASDAQ:AAPL",         "title": "Apple" },
                    { "proName": "SP:SPX",              "title": "S&P 500" }
                ],
                "showSymbolLogo": true,
                "isTransparent": false,
                "displayMode": "adaptive",
                "colorTheme": "dark",
                "locale": "br"
            }
            </script>
        </div>
    </div>

    <!-- Site Header -->
    <header id="masthead" class="site-header" role="banner">
        <div class="container">
            <div class="site-header__top">

                <!-- Logo -->
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" rel="home">
                    <?php if ( has_custom_logo() ) : ?>
                        <?php the_custom_logo(); ?>
                    <?php else : ?>
                    <div class="site-logo__icon" aria-hidden="true">
                        <?php echo capital_wealth_icon( 'logo' ); // phpcs:ignore ?>
                    </div>
                    <div class="site-logo__text">
                        <span class="site-logo__name"><?php bloginfo( 'name' ); ?></span>
                        <span class="site-logo__tagline"><?php echo esc_html( get_theme_mod( 'site_tagline_custom', __( 'Inteligência Financeira', 'capital-wealth' ) ) ); ?></span>
                    </div>
                    <?php endif; ?>
                </a>

                <!-- Search -->
                <form class="header-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <label for="header-search-input" class="sr-only"><?php esc_html_e( 'Buscar', 'capital-wealth' ); ?></label>
                    <?php echo capital_wealth_icon( 'search' ); // phpcs:ignore ?>
                    <input
                        type="search"
                        id="header-search-input"
                        name="s"
                        placeholder="<?php esc_attr_e( 'Buscar artigos, análises…', 'capital-wealth' ); ?>"
                        value="<?php echo get_search_query(); ?>"
                        autocomplete="off"
                    >
                </form>

                <!-- Actions -->
                <div class="header-actions">
                    <a href="#newsletter" class="btn btn--outline">
                        <?php echo capital_wealth_icon( 'bell' ); // phpcs:ignore ?>
                        <?php esc_html_e( 'Newsletter', 'capital-wealth' ); ?>
                    </a>
                    <?php if ( is_user_logged_in() ) : ?>
                        <a href="<?php echo esc_url( admin_url() ); ?>" class="btn btn--primary">
                            <?php esc_html_e( 'Painel', 'capital-wealth' ); ?>
                        </a>
                    <?php else : ?>
                        <a href="<?php echo esc_url( wp_login_url() ); ?>" class="btn btn--primary">
                            <?php esc_html_e( 'Entrar', 'capital-wealth' ); ?>
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Mobile menu toggle -->
                <button class="menu-toggle" id="menu-toggle" aria-expanded="false" aria-controls="primary-menu" aria-label="<?php esc_attr_e( 'Abrir menu', 'capital-wealth' ); ?>">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>

            </div>
        </div>

        <!-- Primary Navigation -->
        <nav id="site-navigation" class="site-nav" aria-label="<?php esc_attr_e( 'Menu principal', 'capital-wealth' ); ?>">
            <div class="container">
                <?php
                wp_nav_menu( [
                    'theme_location'  => 'primary',
                    'menu_id'         => 'primary-menu',
                    'container'       => false,
                    'menu_class'      => 'site-nav__list',
                    'fallback_cb'     => 'capital_wealth_fallback_menu',
                    'walker'          => new Capital_Wealth_Nav_Walker(),
                ] );
                ?>
            </div>
        </nav>

    </header><!-- #masthead -->

    <div id="content" class="site-content">
        <div class="container">
<?php

// =====================================================
// NAV WALKER
// =====================================================

class Capital_Wealth_Nav_Walker extends Walker_Nav_Menu {

    public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
        $item = $data_object;

        // Map menu items to category data attributes
        $cat_map = [
            'Análise de Mercado'          => 'analise',
            'Análise'                     => 'analise',
            'Construção de Legado'        => 'legado',
            'Legado'                      => 'legado',
            'Estratégias de Investimento' => 'estrategias',
            'Estratégias'                 => 'estrategias',
            'Excelência Financeira'       => 'excelencia',
            'Excelência'                  => 'excelencia',
            'Gestão de Patrimônio'        => 'gestao',
            'Gestão'                      => 'gestao',
        ];

        $cat_attr = '';
        foreach ( $cat_map as $name => $slug ) {
            if ( false !== strpos( $item->title, $name ) ) {
                $cat_attr = ' data-cat="' . esc_attr( $slug ) . '"';
                break;
            }
        }

        $classes   = empty( $item->classes ) ? [] : (array) $item->classes;
        $classes[] = 'site-nav__item';
        $class_str = implode( ' ', array_filter( $classes ) );

        $output .= '<li class="' . esc_attr( $class_str ) . '"' . $cat_attr . '>';

        $atts           = [];
        $atts['class']  = 'site-nav__link';
        $atts['href']   = ! empty( $item->url ) ? $item->url : '';
        $atts['target'] = ! empty( $item->target ) ? $item->target : '';
        $atts['rel']    = ! empty( $item->xfn ) ? $item->xfn : '';
        if ( $item->current ) {
            $atts['aria-current'] = 'page';
        }

        $attrs_str = '';
        foreach ( $atts as $attr => $value ) {
            if ( ! empty( $value ) ) {
                $attrs_str .= ' ' . $attr . '="' . esc_attr( $value ) . '"';
            }
        }

        $output .= '<a' . $attrs_str . '>' . esc_html( $item->title ) . '</a>';
    }

    public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
        $output .= '</li>';
    }
}

/**
 * Fallback nav menu when no menu is assigned.
 */
function capital_wealth_fallback_menu() {
    $categories = [
        'analise-de-mercado'          => 'Análise de Mercado',
        'construcao-de-legado'        => 'Construção de Legado',
        'estrategias-de-investimento' => 'Estratégias de Investimento',
        'excelencia-financeira'       => 'Excelência Financeira',
        'gestao-de-patrimonio'        => 'Gestão de Patrimônio',
    ];

    echo '<ul id="primary-menu" class="site-nav__list">';
    echo '<li class="site-nav__item"><a class="site-nav__link" href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Início', 'capital-wealth' ) . '</a></li>';

    foreach ( $categories as $slug => $name ) {
        $cat = get_category_by_slug( $slug );
        if ( $cat ) {
            $slug_clean = strtok( $slug, '-' );
            echo '<li class="site-nav__item" data-cat="' . esc_attr( $slug_clean ) . '">';
            echo '<a class="site-nav__link" href="' . esc_url( get_category_link( $cat->term_id ) ) . '">' . esc_html( $name ) . '</a>';
            echo '</li>';
        }
    }

    echo '</ul>';
}
