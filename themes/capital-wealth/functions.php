<?php
/**
 * Capital Wealth Theme Functions
 *
 * @package capital-wealth
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'CAPITAL_WEALTH_VERSION', '1.0.0' );
define( 'CAPITAL_WEALTH_DIR', get_template_directory() );
define( 'CAPITAL_WEALTH_URI', get_template_directory_uri() );

// =====================================================
// THEME SETUP
// =====================================================

function capital_wealth_setup() {
    load_theme_textdomain( 'capital-wealth', CAPITAL_WEALTH_DIR . '/languages' );

    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [
        'search-form', 'comment-form', 'comment-list',
        'gallery', 'caption', 'style', 'script',
    ] );
    add_theme_support( 'custom-logo', [
        'height'      => 60,
        'width'       => 200,
        'flex-width'  => true,
        'flex-height' => true,
    ] );
    add_theme_support( 'customize-selective-refresh-widgets' );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'align-wide' );

    // Additional image sizes
    add_image_size( 'hero-main',      1200, 620, true );
    add_image_size( 'hero-secondary', 600,  400, true );
    add_image_size( 'card-thumb',     640,  360, true );
    add_image_size( 'card-small',     300,  200, true );
    add_image_size( 'sidebar-thumb',  160,  110, true );

    // Navigation menus
    register_nav_menus( [
        'primary'   => __( 'Menu Principal', 'capital-wealth' ),
        'secondary' => __( 'Menu Secundário', 'capital-wealth' ),
        'footer'    => __( 'Menu do Rodapé', 'capital-wealth' ),
    ] );
}
add_action( 'after_setup_theme', 'capital_wealth_setup' );

// =====================================================
// ENQUEUE SCRIPTS & STYLES
// =====================================================

function capital_wealth_scripts() {
    wp_enqueue_style(
        'capital-wealth-style',
        get_stylesheet_uri(),
        [],
        CAPITAL_WEALTH_VERSION
    );

    wp_enqueue_script(
        'capital-wealth-main',
        CAPITAL_WEALTH_URI . '/assets/js/main.js',
        [],
        CAPITAL_WEALTH_VERSION,
        true
    );

    wp_localize_script( 'capital-wealth-main', 'capitalWealth', [
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'capital_wealth_nonce' ),
        'homeUrl' => home_url(),
    ] );

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'capital_wealth_scripts' );

// =====================================================
// WIDGETS / SIDEBARS
// =====================================================

function capital_wealth_widgets_init() {
    $shared = [
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget__title">',
        'after_title'   => '</h3>',
    ];

    register_sidebar( array_merge( $shared, [
        'name'        => __( 'Sidebar Principal', 'capital-wealth' ),
        'id'          => 'sidebar-primary',
        'description' => __( 'Widgets da sidebar principal', 'capital-wealth' ),
    ] ) );

    register_sidebar( array_merge( $shared, [
        'name'        => __( 'Sidebar do Artigo', 'capital-wealth' ),
        'id'          => 'sidebar-single',
        'description' => __( 'Widgets na sidebar de artigos individuais', 'capital-wealth' ),
    ] ) );

    register_sidebar( array_merge( $shared, [
        'name'        => __( 'Rodapé – Coluna 2', 'capital-wealth' ),
        'id'          => 'footer-2',
        'description' => __( 'Coluna 2 do rodapé', 'capital-wealth' ),
    ] ) );

    register_sidebar( array_merge( $shared, [
        'name'        => __( 'Rodapé – Coluna 3', 'capital-wealth' ),
        'id'          => 'footer-3',
        'description' => __( 'Coluna 3 do rodapé', 'capital-wealth' ),
    ] ) );
}
add_action( 'widgets_init', 'capital_wealth_widgets_init' );

// =====================================================
// CATEGORY METADATA
// =====================================================

/**
 * Returns display metadata for the 5 main categories.
 */
function capital_wealth_get_category_meta( $slug ) {
    $cats = [
        'analise-de-mercado' => [
            'class'  => 'analise',
            'label'  => 'Análise de Mercado',
            'color'  => '#006FD8',
            'icon'   => 'chart-line',
            'desc'   => 'Insights profundos e análises sofisticadas para decisões informadas.',
        ],
        'construcao-de-legado' => [
            'class'  => 'legado',
            'label'  => 'Construção de Legado',
            'color'  => '#7C3AED',
            'icon'   => 'building',
            'desc'   => 'Orientações para assegurar a sustentabilidade e impacto do patrimônio ao longo do tempo.',
        ],
        'estrategias-de-investimento' => [
            'class'  => 'estrategias',
            'label'  => 'Estratégias de Investimento',
            'color'  => '#059669',
            'icon'   => 'trending-up',
            'desc'   => 'Métodos e táticas exclusivas para transcender tendências do mercado.',
        ],
        'excelencia-financeira' => [
            'class'  => 'excelencia',
            'label'  => 'Excelência Financeira',
            'color'  => '#D97706',
            'icon'   => 'award',
            'desc'   => 'Práticas recomendadas para alcançar e manter o padrão de excelência financeira.',
        ],
        'gestao-de-patrimonio' => [
            'class'  => 'gestao',
            'label'  => 'Gestão de Patrimônio',
            'color'  => '#DC2626',
            'icon'   => 'shield',
            'desc'   => 'Estratégias personalizadas para administrar e aumentar fortunas de alto valor.',
        ],
    ];

    return $cats[ $slug ] ?? [
        'class' => 'default',
        'label' => '',
        'color' => '#525252',
        'icon'  => 'tag',
        'desc'  => '',
    ];
}

/**
 * Returns the CSS class for a given category.
 */
function capital_wealth_cat_class( $category = null ) {
    if ( ! $category ) {
        $categories = get_the_category();
        $category   = $categories[0] ?? null;
    }
    if ( ! $category ) {
        return 'default';
    }
    $meta = capital_wealth_get_category_meta( $category->slug );
    return $meta['class'];
}

// =====================================================
// SVG ICONS
// =====================================================

function capital_wealth_icon( $name, $class = '' ) {
    $icons = [
        'search' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>',
        'arrow-right' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>',
        'clock' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
        'chart-line' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>',
        'trending-up' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>',
        'trending-down' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 18 13.5 8.5 8.5 13.5 1 6"/><polyline points="17 18 23 18 23 12"/></svg>',
        'building' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 9h6"/><path d="M9 13h6"/><path d="M9 17h6"/></svg>',
        'award' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>',
        'shield' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
        'tag' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>',
        'logo' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 26 26" fill="currentColor"><path d="M13 2L3 7v6c0 5.5 4.3 10.7 10 12 5.7-1.3 10-6.5 10-12V7L13 2zm0 10.5L8 9.5l1.5-1.5L13 11.5l7.5-7.5L22 5.5 13 12.5z"/></svg>',
        'facebook' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>',
        'twitter' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>',
        'linkedin' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>',
        'instagram' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>',
        'youtube' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>',
        'whatsapp' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>',
        'mail' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>',
        'bell' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>',
        'share' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>',
        'chevron-right' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>',
        'home' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
        'eye' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>',
    ];

    $svg = $icons[ $name ] ?? $icons['tag'];

    if ( $class ) {
        $svg = str_replace( '<svg ', '<svg class="' . esc_attr( $class ) . '" ', $svg );
    }

    return $svg;
}

// =====================================================
// CATEGORY BADGE HELPER
// =====================================================

function capital_wealth_cat_badge( $category = null, $echo = true ) {
    if ( ! $category ) {
        $categories = get_the_category();
        $category   = $categories[0] ?? null;
    }
    if ( ! $category ) {
        return '';
    }

    $meta   = capital_wealth_get_category_meta( $category->slug );
    $class  = 'cat-badge cat-badge--' . $meta['class'];
    $output = sprintf(
        '<a href="%s" class="%s">%s</a>',
        esc_url( get_category_link( $category->term_id ) ),
        esc_attr( $class ),
        esc_html( $category->name )
    );

    if ( $echo ) {
        echo $output; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }

    return $output;
}

// =====================================================
// READING TIME
// =====================================================

function capital_wealth_reading_time( $post_id = null ) {
    $content = get_post_field( 'post_content', $post_id ?? get_the_ID() );
    $words   = str_word_count( wp_strip_all_tags( $content ) );
    $minutes = (int) max( 1, round( $words / 200 ) );

    return sprintf(
        _n( '%d min de leitura', '%d min de leitura', $minutes, 'capital-wealth' ),
        $minutes
    );
}

// =====================================================
// BREADCRUMBS
// =====================================================

function capital_wealth_breadcrumbs() {
    if ( is_front_page() ) {
        return;
    }

    echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Navegação estrutural', 'capital-wealth' ) . '">';
    echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . capital_wealth_icon( 'home' ) . ' ' . esc_html__( 'Início', 'capital-wealth' ) . '</a>';
    echo '<span class="breadcrumbs__sep">/</span>';

    if ( is_category() ) {
        echo '<span class="breadcrumbs__current">' . single_cat_title( '', false ) . '</span>';
    } elseif ( is_single() ) {
        $categories = get_the_category();
        if ( $categories ) {
            $cat = $categories[0];
            echo '<a href="' . esc_url( get_category_link( $cat->term_id ) ) . '">' . esc_html( $cat->name ) . '</a>';
            echo '<span class="breadcrumbs__sep">/</span>';
        }
        echo '<span class="breadcrumbs__current">' . get_the_title() . '</span>';
    } elseif ( is_page() ) {
        echo '<span class="breadcrumbs__current">' . get_the_title() . '</span>';
    } elseif ( is_search() ) {
        echo '<span class="breadcrumbs__current">' . esc_html__( 'Resultados da busca', 'capital-wealth' ) . '</span>';
    } elseif ( is_404() ) {
        echo '<span class="breadcrumbs__current">404</span>';
    }

    echo '</nav>';
}

// =====================================================
// CUSTOM EXCERPT LENGTH
// =====================================================

function capital_wealth_excerpt_length( $length ) {
    return 25;
}
add_filter( 'excerpt_length', 'capital_wealth_excerpt_length' );

function capital_wealth_excerpt_more( $more ) {
    return '&hellip;';
}
add_filter( 'excerpt_more', 'capital_wealth_excerpt_more' );

// =====================================================
// PAGINATION
// =====================================================

function capital_wealth_pagination() {
    global $wp_query;

    $pages = $wp_query->max_num_pages;
    if ( $pages <= 1 ) {
        return;
    }

    $paged = max( 1, get_query_var( 'paged' ) );
    $range = 2;
    $start = max( 1, $paged - $range );
    $end   = min( $pages, $paged + $range );

    echo '<nav class="pagination" aria-label="' . esc_attr__( 'Paginação', 'capital-wealth' ) . '">';

    if ( $paged > 1 ) {
        echo '<a href="' . esc_url( get_pagenum_link( $paged - 1 ) ) . '" aria-label="' . esc_attr__( 'Anterior', 'capital-wealth' ) . '">←</a>';
    }

    if ( $start > 1 ) {
        echo '<a href="' . esc_url( get_pagenum_link( 1 ) ) . '">1</a>';
        if ( $start > 2 ) {
            echo '<span class="dots">…</span>';
        }
    }

    for ( $i = $start; $i <= $end; $i++ ) {
        if ( $i === $paged ) {
            echo '<span class="current">' . $i . '</span>';
        } else {
            echo '<a href="' . esc_url( get_pagenum_link( $i ) ) . '">' . $i . '</a>';
        }
    }

    if ( $end < $pages ) {
        if ( $end < $pages - 1 ) {
            echo '<span class="dots">…</span>';
        }
        echo '<a href="' . esc_url( get_pagenum_link( $pages ) ) . '">' . $pages . '</a>';
    }

    if ( $paged < $pages ) {
        echo '<a href="' . esc_url( get_pagenum_link( $paged + 1 ) ) . '" aria-label="' . esc_attr__( 'Próxima', 'capital-wealth' ) . '">→</a>';
    }

    echo '</nav>';
}

// =====================================================
// SHARE BUTTONS
// =====================================================

function capital_wealth_share_buttons( $post_id = null ) {
    $post_id  = $post_id ?? get_the_ID();
    $url      = rawurlencode( get_permalink( $post_id ) );
    $title    = rawurlencode( get_the_title( $post_id ) );

    echo '<div class="post-share">';
    echo '<span class="post-share__label">' . esc_html__( 'Compartilhar:', 'capital-wealth' ) . '</span>';
    echo '<a href="https://twitter.com/intent/tweet?url=' . $url . '&text=' . $title . '" target="_blank" rel="noopener noreferrer" class="post-share__btn post-share__btn--twitter">';
    echo capital_wealth_icon( 'twitter' ) . ' X / Twitter'; // phpcs:ignore
    echo '</a>';
    echo '<a href="https://www.linkedin.com/shareArticle?mini=true&url=' . $url . '&title=' . $title . '" target="_blank" rel="noopener noreferrer" class="post-share__btn post-share__btn--linkedin">';
    echo capital_wealth_icon( 'linkedin' ) . ' LinkedIn'; // phpcs:ignore
    echo '</a>';
    echo '<a href="https://wa.me/?text=' . $title . '%20' . $url . '" target="_blank" rel="noopener noreferrer" class="post-share__btn post-share__btn--whatsapp">';
    echo capital_wealth_icon( 'whatsapp' ) . ' WhatsApp'; // phpcs:ignore
    echo '</a>';
    echo '<a href="https://www.facebook.com/sharer/sharer.php?u=' . $url . '" target="_blank" rel="noopener noreferrer" class="post-share__btn post-share__btn--facebook">';
    echo capital_wealth_icon( 'facebook' ) . ' Facebook'; // phpcs:ignore
    echo '</a>';
    echo '</div>';
}

// =====================================================
// MARKET DATA (STATIC PLACEHOLDER)
// =====================================================

function capital_wealth_market_data() {
    return [
        [ 'name' => 'IBOV', 'full' => 'Ibovespa', 'value' => '130.254', 'change' => '+1,23%', 'up' => true ],
        [ 'name' => 'USD', 'full' => 'Dólar', 'value' => 'R$ 5,08', 'change' => '-0,45%', 'up' => false ],
        [ 'name' => 'EUR', 'full' => 'Euro', 'value' => 'R$ 5,52', 'change' => '-0,18%', 'up' => false ],
        [ 'name' => 'BTC', 'full' => 'Bitcoin', 'value' => 'R$ 412.800', 'change' => '+2,87%', 'up' => true ],
        [ 'name' => 'GOLD', 'full' => 'Ouro (g)', 'value' => 'R$ 386,40', 'change' => '+0,62%', 'up' => true ],
        [ 'name' => 'SELIC', 'full' => 'Taxa Selic', 'value' => '10,50%', 'change' => '0,00%', 'up' => false ],
        [ 'name' => 'CDI', 'full' => 'CDI', 'value' => '10,40%', 'change' => '0,00%', 'up' => false ],
        [ 'name' => 'IPCA', 'full' => 'IPCA (12m)', 'value' => '4,62%', 'change' => '+0,10pp', 'up' => false ],
    ];
}

// =====================================================
// CUSTOM BODY CLASSES
// =====================================================

function capital_wealth_body_classes( $classes ) {
    if ( is_singular() ) {
        $classes[] = 'is-singular';
    }
    if ( is_front_page() ) {
        $classes[] = 'is-front-page';
    }
    return $classes;
}
add_filter( 'body_class', 'capital_wealth_body_classes' );

// =====================================================
// CUSTOMIZER
// =====================================================

function capital_wealth_customize_register( $wp_customize ) {
    // Site Identity
    $wp_customize->add_setting( 'site_tagline_custom', [
        'default'           => 'Inteligência Financeira',
        'sanitize_callback' => 'sanitize_text_field',
    ] );
    $wp_customize->add_control( 'site_tagline_custom', [
        'label'   => __( 'Slogan do Logo', 'capital-wealth' ),
        'section' => 'title_tagline',
        'type'    => 'text',
    ] );

    // Breaking News
    $wp_customize->add_section( 'breaking_news', [
        'title'    => __( 'Notícia em Destaque', 'capital-wealth' ),
        'priority' => 30,
    ] );
    $wp_customize->add_setting( 'breaking_news_text', [
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ] );
    $wp_customize->add_control( 'breaking_news_text', [
        'label'   => __( 'Texto da notícia em destaque (deixe vazio para ocultar)', 'capital-wealth' ),
        'section' => 'breaking_news',
        'type'    => 'text',
    ] );
    $wp_customize->add_setting( 'breaking_news_url', [
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ] );
    $wp_customize->add_control( 'breaking_news_url', [
        'label'   => __( 'URL da notícia em destaque', 'capital-wealth' ),
        'section' => 'breaking_news',
        'type'    => 'url',
    ] );

    // Footer
    $wp_customize->add_section( 'footer_settings', [
        'title'    => __( 'Configurações do Rodapé', 'capital-wealth' ),
        'priority' => 40,
    ] );
    $wp_customize->add_setting( 'footer_description', [
        'default'           => 'Inteligência financeira de alto nível para gestores de patrimônio e investidores sofisticados.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ] );
    $wp_customize->add_control( 'footer_description', [
        'label'   => __( 'Descrição do Rodapé', 'capital-wealth' ),
        'section' => 'footer_settings',
        'type'    => 'textarea',
    ] );
    $wp_customize->add_setting( 'footer_copyright', [
        'default'           => '© ' . gmdate( 'Y' ) . ' Capital Wealth. Todos os direitos reservados.',
        'sanitize_callback' => 'sanitize_text_field',
    ] );
    $wp_customize->add_control( 'footer_copyright', [
        'label'   => __( 'Texto de Copyright', 'capital-wealth' ),
        'section' => 'footer_settings',
        'type'    => 'text',
    ] );

    // Social Media
    $social_networks = [ 'facebook', 'twitter', 'linkedin', 'instagram', 'youtube' ];
    $wp_customize->add_section( 'social_media', [
        'title'    => __( 'Redes Sociais', 'capital-wealth' ),
        'priority' => 35,
    ] );
    foreach ( $social_networks as $network ) {
        $wp_customize->add_setting( 'social_' . $network, [
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ] );
        $wp_customize->add_control( 'social_' . $network, [
            'label'   => ucfirst( $network ),
            'section' => 'social_media',
            'type'    => 'url',
        ] );
    }
}
add_action( 'customize_register', 'capital_wealth_customize_register' );

// =====================================================
// AJAX: NEWSLETTER SIGNUP
// =====================================================

function capital_wealth_newsletter_signup() {
    check_ajax_referer( 'capital_wealth_nonce', 'nonce' );

    $email = sanitize_email( $_POST['email'] ?? '' );
    if ( ! is_email( $email ) ) {
        wp_send_json_error( [ 'message' => __( 'E-mail inválido.', 'capital-wealth' ) ] );
    }

    // Store the email as a custom option (simple implementation)
    $subscribers = get_option( 'capital_wealth_newsletter_subscribers', [] );
    if ( ! in_array( $email, $subscribers, true ) ) {
        $subscribers[] = $email;
        update_option( 'capital_wealth_newsletter_subscribers', $subscribers );
    }

    wp_send_json_success( [ 'message' => __( 'Inscrição realizada com sucesso!', 'capital-wealth' ) ] );
}
add_action( 'wp_ajax_nopriv_capital_wealth_newsletter', 'capital_wealth_newsletter_signup' );
add_action( 'wp_ajax_capital_wealth_newsletter', 'capital_wealth_newsletter_signup' );

// =====================================================
// TEMPLATE HELPERS
// =====================================================

/**
 * Render an article card.
 *
 * @param WP_Post $post     Post object.
 * @param string  $variant  'default' | 'horizontal' | 'featured'.
 */
function capital_wealth_article_card( $post, $variant = 'default' ) {
    $categories = get_the_category( $post->ID );
    $cat        = $categories[0] ?? null;
    $cat_class  = $cat ? capital_wealth_cat_class( $cat ) : 'default';
    $card_class = 'article-card';
    if ( 'horizontal' === $variant ) {
        $card_class .= ' article-card--horizontal';
    } elseif ( 'featured' === $variant ) {
        $card_class .= ' article-card--featured';
    }

    $thumb_size = ( 'horizontal' === $variant ) ? 'sidebar-thumb' : 'card-thumb';
    ?>
    <article class="<?php echo esc_attr( $card_class ); ?>">
        <?php if ( has_post_thumbnail( $post->ID ) ) : ?>
        <div class="article-card__image-wrap">
            <a href="<?php echo esc_url( get_permalink( $post->ID ) ); ?>" tabindex="-1" aria-hidden="true">
                <?php echo get_the_post_thumbnail( $post->ID, $thumb_size ); ?>
            </a>
        </div>
        <?php endif; ?>
        <div class="article-card__body">
            <div class="article-card__meta">
                <?php if ( $cat ) : ?>
                    <?php capital_wealth_cat_badge( $cat ); ?>
                <?php endif; ?>
                <time class="article-card__date" datetime="<?php echo esc_attr( get_the_date( 'c', $post->ID ) ); ?>">
                    <?php echo esc_html( get_the_date( 'd M Y', $post->ID ) ); ?>
                </time>
            </div>
            <h3 class="article-card__title">
                <a href="<?php echo esc_url( get_permalink( $post->ID ) ); ?>">
                    <?php echo esc_html( get_the_title( $post->ID ) ); ?>
                </a>
            </h3>
            <?php if ( 'default' === $variant || 'featured' === $variant ) : ?>
            <p class="article-card__excerpt"><?php echo esc_html( get_the_excerpt( $post ) ); ?></p>
            <?php endif; ?>
            <?php if ( 'horizontal' !== $variant ) : ?>
            <footer class="article-card__footer">
                <span class="article-card__read-time">
                    <?php echo capital_wealth_icon( 'clock' ); // phpcs:ignore ?>
                    <?php echo esc_html( capital_wealth_reading_time( $post->ID ) ); ?>
                </span>
            </footer>
            <?php endif; ?>
        </div>
    </article>
    <?php
}
