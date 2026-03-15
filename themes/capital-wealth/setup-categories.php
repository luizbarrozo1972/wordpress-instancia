<?php
/**
 * Capital Wealth – One-time Category Setup
 *
 * Access this file once via WP-CLI or drop it in the theme root and visit:
 * /wp-content/themes/capital-wealth/setup-categories.php
 *
 * Or run: wp eval-file wp-content/themes/capital-wealth/setup-categories.php
 *
 * DELETE THIS FILE after running it.
 */

// Load WordPress
$wp_load = dirname( __DIR__, 3 ) . '/wp-load.php';
if ( ! file_exists( $wp_load ) ) {
    die( 'wp-load.php not found' );
}
require_once $wp_load;

if ( ! current_user_can( 'manage_options' ) ) {
    wp_die( 'Unauthorized' );
}

$categories = [
    [
        'name'        => 'Análise de Mercado',
        'slug'        => 'analise-de-mercado',
        'description' => 'Insights profundos e análises sofisticadas para decisões informadas.',
    ],
    [
        'name'        => 'Construção de Legado',
        'slug'        => 'construcao-de-legado',
        'description' => 'Orientações para assegurar a sustentabilidade e impacto do patrimônio ao longo do tempo.',
    ],
    [
        'name'        => 'Estratégias de Investimento',
        'slug'        => 'estrategias-de-investimento',
        'description' => 'Métodos e táticas exclusivas para transcender tendências do mercado.',
    ],
    [
        'name'        => 'Excelência Financeira',
        'slug'        => 'excelencia-financeira',
        'description' => 'Práticas recomendadas para alcançar e manter o padrão de excelência financeira.',
    ],
    [
        'name'        => 'Gestão de Patrimônio',
        'slug'        => 'gestao-de-patrimonio',
        'description' => 'Estratégias personalizadas para administrar e aumentar fortunas de alto valor.',
    ],
];

echo '<h1>Capital Wealth – Configuração de Categorias</h1><ul>';

foreach ( $categories as $cat_data ) {
    $existing = get_category_by_slug( $cat_data['slug'] );

    if ( $existing ) {
        echo '<li>✓ Categoria já existe: <strong>' . esc_html( $cat_data['name'] ) . '</strong></li>';
        continue;
    }

    $result = wp_insert_term(
        $cat_data['name'],
        'category',
        [
            'slug'        => $cat_data['slug'],
            'description' => $cat_data['description'],
        ]
    );

    if ( is_wp_error( $result ) ) {
        echo '<li>✗ Erro ao criar: <strong>' . esc_html( $cat_data['name'] ) . '</strong> – ' . esc_html( $result->get_error_message() ) . '</li>';
    } else {
        echo '<li>✓ Criada: <strong>' . esc_html( $cat_data['name'] ) . '</strong> (ID: ' . esc_html( $result['term_id'] ) . ')</li>';
    }
}

echo '</ul><p><strong>Pronto! Apague este arquivo após o uso.</strong></p>';
