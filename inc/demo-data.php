<?php
/**
 * Demo Data Seeder (English)
 *
 * @package CrispyChicken
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Seed Initial Dishes and Standard Pages in English
 */
function crispy_chicken_seed_demo_dishes() {
    if (get_option('crispy_demo_dishes_seeded_v2')) {
        return;
    }

    $dishes = [
        [
            'title'       => 'Family Mega Feast Bucket',
            'desc'        => '12 pieces of ultra-crispy golden fried chicken, 2 large seasoned fries, and 4 homemade dipping sauces.',
            'price'       => '34.99',
            'badge'       => 'Best Seller',
            'bento_span'  => 'col-span-12 md:col-span-8',
            'category'    => 'baldes',
            'image'       => 'https://images.unsplash.com/photo-1569058242253-92a9c755a0ec?w=800&auto=format&fit=crop&q=80',
        ],
        [
            'title'       => 'Crispy Tender Box',
            'desc'        => '6 hand-breaded chicken tenders served with honey mustard and seasoned fries.',
            'price'       => '14.99',
            'badge'       => 'Popular',
            'bento_span'  => 'col-span-12 md:col-span-4',
            'category'    => 'baldes',
            'image'       => 'https://images.unsplash.com/photo-1562967914-608f82629710?w=600&auto=format&fit=crop&q=80',
        ],
        [
            'title'       => 'Spicy Clucker Combo',
            'desc'        => 'Double crispy spicy chicken fillet, melted cheddar, pickled jalapeños, and smoky chipotle mayo with fries and drink.',
            'price'       => '16.50',
            'badge'       => 'Hot & Spicy',
            'bento_span'  => 'col-span-12 md:col-span-4',
            'category'    => 'combos',
            'image'       => 'https://images.unsplash.com/photo-1625813506062-0aeb1d7a094b?w=600&auto=format&fit=crop&q=80',
        ],
        [
            'title'       => 'Classic Crunch Burger Combo',
            'desc'        => 'Buttermilk fried chicken breast, crispy iceberg lettuce, sweet pickles, and house garlic sauce with fries.',
            'price'       => '15.90',
            'badge'       => 'Favorite',
            'bento_span'  => 'col-span-12 md:col-span-4',
            'category'    => 'combos',
            'image'       => 'https://images.unsplash.com/photo-1550547660-d9450f859349?w=600&auto=format&fit=crop&q=80',
        ],
        [
            'title'       => 'Smoky BBQ Wings Bucket',
            'desc'        => '10 crispy chicken wings tossed in rich, sticky smoky barbecue sauce and sesame seeds.',
            'price'       => '18.99',
            'badge'       => 'New',
            'bento_span'  => 'col-span-12 md:col-span-4',
            'category'    => 'baldes',
            'image'       => 'https://images.unsplash.com/photo-1527477378408-1bc09a3cf34e?w=600&auto=format&fit=crop&q=80',
        ],
        [
            'title'       => 'Golden Cajun Fries',
            'desc'        => 'Extra crispy rustic french fries tossed in our secret Louisiana Cajun seasoning.',
            'price'       => '5.50',
            'badge'       => '',
            'bento_span'  => 'col-span-12 md:col-span-4',
            'category'    => 'acompanhamentos',
            'image'       => 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?w=600&auto=format&fit=crop&q=80',
        ],
        [
            'title'       => 'Crispy Onion Rings',
            'desc'        => 'Golden battered sweet onion rings served with zesty dipping sauce.',
            'price'       => '6.00',
            'badge'       => '',
            'bento_span'  => 'col-span-12 md:col-span-4',
            'category'    => 'acompanhamentos',
            'image'       => 'https://images.unsplash.com/photo-1639024471285-0afc385d7747?w=600&auto=format&fit=crop&q=80',
        ],
        [
            'title'       => 'Creamy Coleslaw',
            'desc'        => 'Fresh, crunchy shredded green and red cabbage with our tangy homestyle dressing.',
            'price'       => '4.50',
            'badge'       => '',
            'bento_span'  => 'col-span-12 md:col-span-4',
            'category'    => 'acompanhamentos',
            'image'       => 'https://images.unsplash.com/photo-1551248429-40975aa4de74?w=600&auto=format&fit=crop&q=80',
        ],
        [
            'title'       => 'Fresh Lemonade',
            'desc'        => 'Hand-squeezed refreshing lemonade with fresh mint leaves.',
            'price'       => '3.99',
            'badge'       => 'Refreshing',
            'bento_span'  => 'col-span-12 md:col-span-4',
            'category'    => 'bebidas',
            'image'       => 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?w=600&auto=format&fit=crop&q=80',
        ],
        [
            'title'       => 'Coca-Cola Zero (350ml)',
            'desc'        => 'Ice-cold refreshing Coca-Cola Zero can.',
            'price'       => '2.99',
            'badge'       => '',
            'bento_span'  => 'col-span-12 md:col-span-4',
            'category'    => 'bebidas',
            'image'       => 'https://images.unsplash.com/photo-1622483767028-3f66f32aef97?w=600&auto=format&fit=crop&q=80',
        ],
        [
            'title'       => 'Hot Fudge Brownie with Ice Cream',
            'desc'        => 'Warm, decadent Belgian chocolate brownie topped with creamy vanilla ice cream and caramel drizzle.',
            'price'       => '7.50',
            'badge'       => 'Chef Special',
            'bento_span'  => 'col-span-12 md:col-span-6',
            'category'    => 'sobremesas',
            'image'       => 'https://images.unsplash.com/photo-1564355808539-22fda35bed7e?w=600&auto=format&fit=crop&q=80',
        ],
        [
            'title'       => 'Crispy Apple Pie Turnover',
            'desc'        => 'Flaky golden pastry filled with cinnamon-spiced warm apples.',
            'price'       => '4.99',
            'badge'       => '',
            'bento_span'  => 'col-span-12 md:col-span-6',
            'category'    => 'sobremesas',
            'image'       => 'https://images.unsplash.com/photo-1535920527002-b35e96722eb9?w=600&auto=format&fit=crop&q=80',
        ],
    ];

    // Clear old dishes and insert updated English dishes
    $old_dishes = get_posts(['post_type' => 'prato', 'numberposts' => -1]);
    foreach ($old_dishes as $old) {
        wp_delete_post($old->ID, true);
    }

    foreach ($dishes as $item) {
        $post_id = wp_insert_post([
            'post_title'   => $item['title'],
            'post_content' => $item['desc'],
            'post_status'  => 'publish',
            'post_type'    => 'prato',
        ]);

        if (!is_wp_error($post_id)) {
            update_post_meta($post_id, '_preco', $item['price']);
            update_post_meta($post_id, '_badge', $item['badge']);
            update_post_meta($post_id, '_bento_span', $item['bento_span']);
            update_post_meta($post_id, '_imagem_url', $item['image']);

            if (!empty($item['category'])) {
                wp_set_object_terms($post_id, $item['category'], 'categoria_cardapio');
            }
        }
    }

    // Update standard page titles to English
    $pages_translations = [
        'sobre'              => 'About Us',
        'cardapio'           => 'Menu',
        'login'              => 'Login',
        'cadastro'           => 'Sign Up',
        'historico'          => 'Order History',
        'checkout'           => 'Checkout',
        'processando-pedido' => 'Processing Order',
        'pedido-sucesso'     => 'Order Placed Successfully',
    ];

    foreach ($pages_translations as $slug => $title) {
        $p = get_page_by_path($slug);
        if ($p) {
            wp_update_post([
                'ID'         => $p->ID,
                'post_title' => $title,
            ]);
        }
    }

    update_option('crispy_demo_dishes_seeded_v2', 1);
}
add_action('init', 'crispy_chicken_seed_demo_dishes');
