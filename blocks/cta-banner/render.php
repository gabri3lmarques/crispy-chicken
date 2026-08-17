<?php
/**
 * Render template for CTA Banner Block
 *
 * @package CrispyChicken
 */

if (!defined('ABSPATH')) {
    exit;
}

$title       = $attributes['title'] ?? __('Join the Family', 'crispy-chicken');
$description = $attributes['description'] ?? __('Ready to taste the legacy? Explore our menu and find your new favorite meal today.', 'crispy-chicken');
$button_text = $attributes['buttonText'] ?? __('See the Menu', 'crispy-chicken');
$button_url  = $attributes['buttonUrl'] ?? home_url('/cardapio/');
?>

<section class="py-stack-lg px-margin-mobile md:px-margin-desktop text-center bg-surface my-stack-lg">
    <div class="max-w-2xl mx-auto space-y-stack-md">
        <?php if ($title) : ?>
            <h2 class="font-headline-lg text-headline-lg text-primary"><?php echo esc_html($title); ?></h2>
        <?php endif; ?>

        <?php if ($description) : ?>
            <p class="font-body-lg text-body-lg text-on-surface-variant">
                <?php echo esc_html($description); ?>
            </p>
        <?php endif; ?>

        <?php if ($button_text) : ?>
            <div>
                <a href="<?php echo esc_url($button_url); ?>" class="mt-stack-md bg-primary text-on-primary font-label-bold text-label-bold px-8 py-3 rounded-lg shadow-sm hover:bg-primary-container transition-colors active:scale-95 inline-flex items-center gap-2 group">
                    <span><?php echo esc_html($button_text); ?></span>
                    <span class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>
