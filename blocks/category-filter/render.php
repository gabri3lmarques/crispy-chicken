<?php
/**
 * Render template for Category Filter Block
 *
 * @package CrispyChicken
 */

if (!defined('ABSPATH')) {
    exit;
}

$categories = get_terms([
    'taxonomy'   => 'categoria_cardapio',
    'hide_empty' => false,
]);

$active_cat = $attributes['activeCategory'] ?? 'all';
?>

<div class="flex items-center justify-center w-full my-stack-md overflow-x-auto pb-2 scrollbar-hide">
    <div class="flex gap-3 px-margin-mobile category-filter-container">
        <!-- Button All -->
        <button 
            type="button" 
            data-category-filter="all" 
            class="category-tab-btn whitespace-nowrap px-6 py-2 rounded-full font-label-bold text-label-bold shadow-sm transition-all active:scale-95 bg-primary text-on-primary">
            <?php _e('All', 'crispy-chicken'); ?>
        </button>

        <?php if (!empty($categories) && !is_wp_error($categories)) : ?>
            <?php foreach ($categories as $term) : ?>
                <button 
                    type="button" 
                    data-category-filter="<?php echo esc_attr($term->slug); ?>" 
                    class="category-tab-btn whitespace-nowrap px-6 py-2 rounded-full font-label-bold text-label-bold shadow-sm transition-all active:scale-95 bg-surface-bright border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary">
                    <?php echo esc_html($term->name); ?>
                </button>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const filterBtns = document.querySelectorAll('.category-tab-btn');
    const sections = document.querySelectorAll('[data-category-section]');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const target = btn.dataset.categoryFilter;

            // Atualiza botões
            filterBtns.forEach(b => {
                b.classList.remove('bg-primary', 'text-on-primary');
                b.classList.add('bg-surface-bright', 'border', 'border-outline-variant', 'text-on-surface-variant');
            });
            btn.classList.remove('bg-surface-bright', 'border', 'border-outline-variant', 'text-on-surface-variant');
            btn.classList.add('bg-primary', 'text-on-primary');

            // Filtra seções/cards
            sections.forEach(sec => {
                if (target === 'all' || sec.dataset.categorySection === target) {
                    sec.style.display = '';
                } else {
                    sec.style.display = 'none';
                }
            });
        });
    });
});
</script>
