<?php
/**
 * Render template for Brand Story Block
 *
 * @package CrispyChicken
 */

if (!defined('ABSPATH')) {
    exit;
}

$title          = $attributes['title'] ?? __('The Perfect Crunch', 'crispy-chicken');
$paragraph1     = $attributes['paragraph1'] ?? __('It all started with a simple belief: fried chicken should be an experience, not just a meal. Decades ago, in a modest family kitchen, our founder experimented tirelessly to perfect a batter that would shatter on the first bite while keeping the meat impossibly juicy inside.', 'crispy-chicken');
$paragraph2     = $attributes['paragraph2'] ?? __('Today, we hold true to that original vision. Every piece of Crispy Chicken is hand-breaded, carefully fried to a golden perfection, and served hot. We aren\'t just serving fast food; we\'re serving a legacy of flavor, warmth, and high-energy hospitality.', 'crispy-chicken');
$image          = $attributes['image'] ?? 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?w=800&auto=format&fit=crop&q=80';
$reverse_layout = $attributes['reverseLayout'] ?? false;
?>

<section class="py-stack-lg px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
    <div class="grid md:grid-cols-2 gap-gutter items-center <?php echo $reverse_layout ? 'md:flex-row-reverse' : ''; ?>">
        <div class="space-y-stack-md <?php echo $reverse_layout ? 'md:order-2' : 'md:order-1'; ?>">
            <?php if ($title) : ?>
                <h2 class="font-headline-lg text-headline-lg text-primary"><?php echo esc_html($title); ?></h2>
            <?php endif; ?>
            
            <?php if ($paragraph1) : ?>
                <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                    <?php echo esc_html($paragraph1); ?>
                </p>
            <?php endif; ?>

            <?php if ($paragraph2) : ?>
                <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                    <?php echo esc_html($paragraph2); ?>
                </p>
            <?php endif; ?>
        </div>

        <div class="relative h-64 md:h-96 rounded-xl overflow-hidden shadow-sm border border-outline-variant group <?php echo $reverse_layout ? 'md:order-1' : 'md:order-2'; ?>">
            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($title); ?>" loading="lazy">
        </div>
    </div>
</section>
<div class="divider-crunchy w-full max-w-container-max mx-auto my-stack-md"></div>
