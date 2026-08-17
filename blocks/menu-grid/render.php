<?php
/**
 * Render template for Menu Grid Block (High-Performance Single Query)
 *
 * @package CrispyChicken
 */

if (!defined('ABSPATH')) {
    exit;
}

$attrs         = !empty($attributes) ? $attributes : (!empty($args) ? $args : []);
$section_title = $attrs['sectionTitle'] ?? __('Our Menu', 'crispy-chicken');
$show_tabs     = isset($attrs['showTabs']) ? (bool)$attrs['showTabs'] : true;
$selected_cat  = $attrs['category'] ?? 'all';

// 1. Fetch category terms with cache
$term_args = [
    'taxonomy'   => 'categoria_cardapio',
    'hide_empty' => false,
    'orderby'    => 'term_id',
    'order'      => 'ASC',
];

if ($selected_cat !== 'all') {
    $term_args['slug'] = $selected_cat;
}

$categories = get_terms($term_args);

// 2. Fetch all menu items in ONE single fast query (no SQL_CALC_FOUND_ROWS)
$all_dishes = get_posts([
    'post_type'      => 'prato',
    'posts_per_page' => 100,
    'post_status'    => 'publish',
    'no_found_rows'  => true,
    'orderby'        => 'menu_order title',
    'order'          => 'ASC',
]);

// 3. Group dishes by category term_id in memory
$dishes_by_category = [];
foreach ($all_dishes as $dish) {
    $terms = wp_get_post_terms($dish->ID, 'categoria_cardapio', ['fields' => 'ids']);
    if (!empty($terms) && !is_wp_error($terms)) {
        foreach ($terms as $tid) {
            $dishes_by_category[$tid][] = $dish;
        }
    } else {
        $dishes_by_category[0][] = $dish;
    }
}
?>

<section class="py-margin-desktop px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto" id="menu">
    <!-- Section Title -->
    <?php if ($section_title) : ?>
        <div class="text-center mb-stack-lg">
            <h2 class="font-headline-lg text-headline-lg text-on-background mb-stack-sm"><?php echo esc_html($section_title); ?></h2>
            <div class="h-1 w-24 bg-primary mx-auto rounded-full"></div>
            
            <?php if ($show_tabs && $selected_cat === 'all') : ?>
                <div class="flex items-center justify-center w-full mt-stack-lg overflow-x-auto pb-2 scrollbar-hide">
                    <div class="flex gap-3 px-margin-mobile category-filter-container">
                        <button type="button" data-category-filter="all" class="category-tab-btn whitespace-nowrap px-6 py-2 rounded-full font-label-bold text-label-bold shadow-sm transition-all active:scale-95 bg-primary text-on-primary">
                            <?php _e('All', 'crispy-chicken'); ?>
                        </button>
                        <?php if (!empty($categories) && !is_wp_error($categories)) : ?>
                            <?php foreach ($categories as $cat) : ?>
                                <button type="button" data-category-filter="<?php echo esc_attr($cat->slug); ?>" class="category-tab-btn whitespace-nowrap px-6 py-2 rounded-full font-label-bold text-label-bold shadow-sm transition-all active:scale-95 bg-surface-bright border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary">
                                    <?php echo esc_html($cat->name); ?>
                                </button>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Bento Grid Container -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter">
        <?php if (!empty($categories) && !is_wp_error($categories)) : ?>
            <?php foreach ($categories as $cat) : ?>
                <?php
                $cat_dishes = $dishes_by_category[$cat->term_id] ?? [];
                if (empty($cat_dishes)) {
                    continue;
                }

                $icon = get_term_meta($cat->term_id, '_categoria_icone', true) ?: 'restaurant';
                $slug = $cat->slug;

                // Column and layout configurations
                if ($slug === 'baldes') {
                    $col_class = 'md:col-span-12 lg:col-span-8';
                    $inner_grid = 'grid grid-cols-1 sm:grid-cols-2 gap-stack-md';
                    $card_layout = 'bento-large';
                } elseif ($slug === 'combos') {
                    $col_class = 'md:col-span-6 lg:col-span-4';
                    $inner_grid = 'flex flex-col gap-stack-md';
                    $card_layout = 'compact-horizontal';
                } else {
                    $col_class = 'md:col-span-6 lg:col-span-12';
                    $inner_grid = 'grid grid-cols-2 md:grid-cols-3 gap-stack-md';
                    $card_layout = 'grid-item-compact';
                }
                ?>

                <div class="<?php echo esc_attr($col_class); ?> bg-surface-container-lowest rounded-xl p-6 ambient-shadow border border-surface-variant" data-category-section="<?php echo esc_attr($slug); ?>">
                    <!-- Category Header -->
                    <div class="flex items-center gap-3 mb-stack-md border-b border-surface-variant border-dashed pb-3">
                        <span class="material-symbols-outlined text-primary text-3xl" style="font-variation-settings: 'FILL' 1;"><?php echo esc_html($icon); ?></span>
                        <h3 class="font-headline-md text-headline-md text-on-background"><?php echo esc_html($cat->name); ?></h3>
                    </div>

                    <!-- Dish Cards Grid -->
                    <div class="<?php echo esc_attr($inner_grid); ?>">
                        <?php foreach ($cat_dishes as $dish) : ?>
                            <?php get_template_part('template-parts/card-prato', null, ['dish' => $dish, 'layout' => $card_layout]); ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else : ?>
            <div class="col-span-12 text-center py-12">
                <p class="text-on-surface-variant"><?php _e('No menu items available at the moment.', 'crispy-chicken'); ?></p>
            </div>
        <?php endif; ?>
    </div>
</section>
