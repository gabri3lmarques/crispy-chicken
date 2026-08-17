<?php
/**
 * Crispy Chicken Theme Functions
 *
 * @package CrispyChicken
 */

if (!defined('ABSPATH')) {
    exit;
}

// Configurações e Enqueues
require_once get_template_directory() . '/inc/setup.php';

// CPTs e Taxonomias (serão carregados se existirem)
if (file_exists(get_template_directory() . '/inc/cpts.php')) {
    require_once get_template_directory() . '/inc/cpts.php';
}

if (file_exists(get_template_directory() . '/inc/taxonomies.php')) {
    require_once get_template_directory() . '/inc/taxonomies.php';
}

if (file_exists(get_template_directory() . '/inc/demo-data.php')) {
    require_once get_template_directory() . '/inc/demo-data.php';
}

// Handlers de Autenticação e Pedidos
if (file_exists(get_template_directory() . '/inc/auth-handlers.php')) {
    require_once get_template_directory() . '/inc/auth-handlers.php';
}

if (file_exists(get_template_directory() . '/inc/order-handlers.php')) {
    require_once get_template_directory() . '/inc/order-handlers.php';
}

/**
 * Registrar Categoria de Blocos Personalizada
 */
function crispy_chicken_block_categories($categories) {
    return array_merge([
        [
            'slug'  => 'crispy-chicken',
            'title' => __('Crispy Chicken', 'crispy-chicken'),
            'icon'  => 'dashicons-food',
        ]
    ], $categories);
}
add_filter('block_categories_all', 'crispy_chicken_block_categories', 10, 1);

/**
 * Registrar Blocos Gutenberg Nativos
 */
function crispy_chicken_register_blocks() {
    $blocks = [
        'hero-banner',
        'menu-grid',
        'category-filter',
        'values-grid',
        'brand-story',
        'cta-banner',
    ];

    foreach ($blocks as $block) {
        $block_dir = get_template_directory() . '/blocks/' . $block;
        if (file_exists($block_dir . '/block.json')) {
            register_block_type($block_dir);
        }
    }
}
add_action('init', 'crispy_chicken_register_blocks');
