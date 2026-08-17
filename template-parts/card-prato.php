<?php
/**
 * Card Prato Reutilizável (High-Performance Optimized)
 *
 * @package CrispyChicken
 * 
 * Variáveis disponíveis via $args:
 * - dish (WP_Post object or post_id)
 * - layout (string: 'bento-large', 'compact-horizontal', 'grid-item-compact')
 */

if (!defined('ABSPATH')) {
    exit;
}

$dish_obj = isset($args['dish']) && is_object($args['dish']) ? $args['dish'] : null;
$prato_id = $dish_obj ? $dish_obj->ID : (isset($args['post_id']) ? absint($args['post_id']) : get_the_ID());

$title       = $dish_obj ? $dish_obj->post_title : get_the_title($prato_id);
$content     = $dish_obj ? $dish_obj->post_content : get_the_content(null, false, $prato_id);
$description = !empty($dish_obj->post_excerpt) ? $dish_obj->post_excerpt : wp_trim_words($content, 12);

$price       = crispy_get_prato_price($prato_id);
$price_fmt   = number_format($price, 2, '.', '');
$badge       = crispy_get_prato_badge($prato_id);
$bento_span  = crispy_get_prato_span($prato_id);

$custom_img  = get_post_meta($prato_id, '_imagem_url', true);
$thumb_url   = has_post_thumbnail($prato_id) ? get_the_post_thumbnail_url($prato_id, 'medium_large') : '';
$image_url   = $thumb_url ?: ($custom_img ?: 'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?w=600&auto=format&fit=crop&q=80');

$layout_type = $args['layout'] ?? ($bento_span === 'destaque' ? 'bento-large' : 'grid-item-compact');
?>

<?php if ($layout_type === 'compact-horizontal') : ?>
    <!-- Layout Compacto / Horizontal (Combos) -->
    <div class="flex gap-4 p-3 rounded-lg hover:bg-surface-container-low transition-colors border border-transparent hover:border-surface-variant group">
        <div class="w-24 h-24 rounded-md overflow-hidden bg-surface-container shrink-0">
            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($title); ?>" loading="lazy">
        </div>
        <div class="flex-1 flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-start gap-2">
                    <h4 class="font-label-bold text-label-bold text-on-background line-clamp-1"><?php echo esc_html($title); ?></h4>
                    <span class="text-primary font-bold whitespace-nowrap">$<?php echo esc_html($price_fmt); ?></span>
                </div>
                <?php if ($description) : ?>
                    <p class="font-body-md text-on-surface-variant text-sm mt-1 line-clamp-2"><?php echo esc_html($description); ?></p>
                <?php endif; ?>
            </div>
            <button 
                type="button"
                data-add-to-cart 
                data-id="<?php echo esc_attr($prato_id); ?>" 
                data-title="<?php echo esc_attr($title); ?>" 
                data-price="<?php echo esc_attr($price); ?>" 
                data-image="<?php echo esc_url($image_url); ?>"
                class="w-full py-2 mt-2 border-2 border-primary text-primary font-label-bold rounded-full hover:bg-primary hover:text-on-primary transition-colors text-sm flex items-center justify-center gap-1.5 active:scale-95">
                <span class="material-symbols-outlined text-[16px]">add_shopping_cart</span>
                <?php _e('Add to Cart', 'crispy-chicken'); ?>
            </button>
        </div>
    </div>

<?php elseif ($layout_type === 'grid-item-compact') : ?>
    <!-- Layout Vertical Compacto (Acompanhamentos / Bebidas / Sobremesas) -->
    <div class="text-center p-4 rounded-lg bg-surface-container-low hover:bg-surface-container transition-colors border border-transparent hover:border-primary-container/20 flex flex-col justify-between group">
        <div>
            <div class="w-20 h-20 mx-auto rounded-full overflow-hidden bg-surface-container mb-3 shadow-inner">
                <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300" src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($title); ?>" loading="lazy">
            </div>
            <h4 class="font-label-bold text-label-bold text-on-background text-sm mb-1 line-clamp-1"><?php echo esc_html($title); ?></h4>
            <span class="text-primary font-extrabold text-sm block mb-2">$<?php echo esc_html($price_fmt); ?></span>
        </div>
        <button 
            type="button"
            data-add-to-cart 
            data-id="<?php echo esc_attr($prato_id); ?>" 
            data-title="<?php echo esc_attr($title); ?>" 
            data-price="<?php echo esc_attr($price); ?>" 
            data-image="<?php echo esc_url($image_url); ?>"
            class="w-full py-1.5 px-3 bg-primary text-on-primary font-label-bold rounded-full hover:bg-primary-container transition-colors text-xs flex items-center justify-center gap-1 shadow-sm active:scale-95">
            <span class="material-symbols-outlined text-[14px]">add</span>
            <?php _e('Add', 'crispy-chicken'); ?>
        </button>
    </div>

<?php else : ?>
    <!-- Layout Bento Destaque (Baldes / Hero Cards) -->
    <div class="bg-surface-container-low rounded-xl p-stack-md flex flex-col justify-between border border-transparent hover:border-primary/20 hover:shadow-md transition-all group relative overflow-hidden">
        <?php if ($badge) : ?>
            <span class="absolute top-3 left-3 z-10 bg-primary text-on-primary text-[11px] font-bold px-2.5 py-0.5 rounded-full shadow-sm">
                <?php echo esc_html($badge); ?>
            </span>
        <?php endif; ?>

        <div class="w-full h-44 rounded-lg overflow-hidden bg-surface-container mb-4">
            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($title); ?>" loading="lazy">
        </div>

        <div>
            <div class="flex justify-between items-baseline mb-1">
                <h4 class="font-headline-md text-lg text-on-background line-clamp-1 font-bold"><?php echo esc_html($title); ?></h4>
                <span class="text-primary font-black text-lg whitespace-nowrap">$<?php echo esc_html($price_fmt); ?></span>
            </div>
            <?php if ($description) : ?>
                <p class="font-body-md text-on-surface-variant text-xs mb-4 line-clamp-2"><?php echo esc_html($description); ?></p>
            <?php endif; ?>
        </div>

        <button 
            type="button"
            data-add-to-cart 
            data-id="<?php echo esc_attr($prato_id); ?>" 
            data-title="<?php echo esc_attr($title); ?>" 
            data-price="<?php echo esc_attr($price); ?>" 
            data-image="<?php echo esc_url($image_url); ?>"
            class="w-full py-2.5 bg-primary text-on-primary font-label-bold text-sm rounded-lg hover:bg-primary-container transition-all flex items-center justify-center gap-2 shadow-[0_4px_12px_rgba(211,47,47,0.15)] active:scale-95">
            <span class="material-symbols-outlined text-[18px]">add_shopping_cart</span>
            <?php _e('Add to Cart', 'crispy-chicken'); ?>
        </button>
    </div>
<?php endif; ?>
