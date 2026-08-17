<?php
/**
 * Taxonomy Registration: Menu Categories (English)
 *
 * @package CrispyChicken
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Taxonomy Categoria do Cardápio
 */
function crispy_chicken_register_taxonomies() {
    $labels = [
        'name'              => _x('Menu Categories', 'taxonomy general name', 'crispy-chicken'),
        'singular_name'     => _x('Menu Category', 'taxonomy singular name', 'crispy-chicken'),
        'search_items'      => __('Search Categories', 'crispy-chicken'),
        'all_items'         => __('All Categories', 'crispy-chicken'),
        'parent_item'       => __('Parent Category', 'crispy-chicken'),
        'parent_item_colon' => __('Parent Category:', 'crispy-chicken'),
        'edit_item'         => __('Edit Category', 'crispy-chicken'),
        'update_item'       => __('Update Category', 'crispy-chicken'),
        'add_new_item'      => __('Add New Category', 'crispy-chicken'),
        'new_item_name'     => __('New Category Name', 'crispy-chicken'),
        'menu_name'         => __('Categories', 'crispy-chicken'),
    ];

    $args = [
        'hierarchical'      => true,
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'query_var'         => true,
        'rewrite'           => ['slug' => 'categoria-cardapio'],
    ];

    register_taxonomy('categoria_cardapio', ['prato'], $args);
}
add_action('init', 'crispy_chicken_register_taxonomies');

/**
 * Seed Default Menu Categories (English)
 */
function crispy_chicken_seed_default_categories() {
    if (get_option('crispy_categories_seeded_v3')) {
        return;
    }

    $default_categories = [
        ['name' => 'Buckets',  'slug' => 'baldes',          'icon' => 'takeout_dining'],
        ['name' => 'Combos',   'slug' => 'combos',          'icon' => 'lunch_dining'],
        ['name' => 'Sides',    'slug' => 'acompanhamentos', 'icon' => 'fastfood'],
        ['name' => 'Drinks',   'slug' => 'bebidas',         'icon' => 'local_drink'],
        ['name' => 'Desserts', 'slug' => 'sobremesas',       'icon' => 'icecream'],
    ];

    foreach ($default_categories as $cat) {
        $term = term_exists($cat['slug'], 'categoria_cardapio');
        if (!$term) {
            $inserted = wp_insert_term($cat['name'], 'categoria_cardapio', ['slug' => $cat['slug']]);
            if (!is_wp_error($inserted) && isset($inserted['term_id'])) {
                update_term_meta($inserted['term_id'], '_categoria_icone', $cat['icon']);
            }
        } else {
            $term_id = is_array($term) ? $term['term_id'] : $term;
            wp_update_term($term_id, 'categoria_cardapio', ['name' => $cat['name']]);
            update_term_meta($term_id, '_categoria_icone', $cat['icon']);
        }
    }

    update_option('crispy_categories_seeded_v3', 1);
}
add_action('init', 'crispy_chicken_seed_default_categories');
