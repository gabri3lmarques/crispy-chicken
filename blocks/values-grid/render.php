<?php
/**
 * Render template for Values Grid Block
 *
 * @package CrispyChicken
 */

if (!defined('ABSPATH')) {
    exit;
}

$title = $attributes['title'] ?? __('What Makes Us Different', 'crispy-chicken');

$default_cards = [
    [
        'icon'        => 'grade',
        'title'       => __('Quality Ingredients', 'crispy-chicken'),
        'description' => __('We source only the freshest, premium poultry from trusted local farms. No shortcuts, just honest, hearty food.', 'crispy-chicken'),
    ],
    [
        'icon'        => 'restaurant_menu',
        'title'       => __('Secret Spice Recipe', 'crispy-chicken'),
        'description' => __('Our signature blend of 12 distinct spices delivers a bold, unforgettable kick that keeps you coming back for more.', 'crispy-chicken'),
    ],
    [
        'icon'        => 'local_fire_department',
        'title'       => __('Freshly Prepared', 'crispy-chicken'),
        'description' => __('Hot, fresh, and ready when you are. We fry in small batches to ensure maximum crunch and juiciness in every order.', 'crispy-chicken'),
    ],
];
?>

<section class="py-stack-lg px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto bg-surface-container-low rounded-xl my-stack-lg">
    <?php if ($title) : ?>
        <div class="text-center mb-stack-lg">
            <h2 class="font-headline-lg text-headline-lg text-primary"><?php echo esc_html($title); ?></h2>
        </div>
    <?php endif; ?>

    <div class="grid md:grid-cols-3 gap-gutter">
        <?php foreach ($default_cards as $card) : ?>
            <div class="bg-surface p-stack-md rounded-lg border border-outline-variant ambient-shadow flex flex-col items-center text-center hover:border-primary/40 transition-colors">
                <div class="w-16 h-16 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center mb-stack-md shadow-sm">
                    <span class="material-symbols-outlined text-3xl" style="font-variation-settings: 'FILL' 1;"><?php echo esc_html($card['icon']); ?></span>
                </div>
                <h3 class="font-headline-md text-headline-md text-on-surface mb-stack-sm"><?php echo esc_html($card['title']); ?></h3>
                <p class="font-body-md text-body-md text-on-surface-variant">
                    <?php echo esc_html($card['description']); ?>
                </p>
            </div>
        <?php endforeach; ?>
    </div>
</section>
