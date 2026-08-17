<?php
/**
 * Render template for Hero Banner Block
 *
 * @package CrispyChicken
 * 
 * @var array    $attributes Block attributes.
 * @var string   $content    Block default content.
 * @var WP_Block $block      Block instance.
 */

if (!defined('ABSPATH')) {
    exit;
}

$attrs        = !empty($attributes) ? $attributes : (!empty($args) ? $args : []);
$title        = $attrs['title'] ?? __('The Crispiest Chicken in Town', 'crispy-chicken');
$subtitle     = $attrs['subtitle'] ?? __('Irresistible flavor, perfect texture. Experience true fried chicken, prepared with our secret spice recipe.', 'crispy-chicken');
$button_text  = $attrs['buttonText'] ?? __('Order Now', 'crispy-chicken');
$button_url   = $attrs['buttonUrl'] ?? '#menu';
$button_icon  = $attrs['buttonIcon'] ?? 'arrow_forward';
$bg_image     = $attrs['backgroundImage'] ?? 'https://lh3.googleusercontent.com/aida/AP1WRLtbu3Rou3c4bL7enJ_xoGu3DeOXUBehkrxD4MBIz8d4mzM6NtXaSa8agu3I8UcZXkVlihUorpI2A_0A3GYvcX_Le95-3Xe3JSoYO1BEi-aq1wY6XhvVSTxR6gCDidp6kZTXI0G0j5TcR8FbvdVmr1KMNGu--XgE4NzSRaYdWpn28nJ-688LCa7tvdbyMal-p0baaLHs8unX32DTsLoN8SP36CJPlMFAFPp2TncACvRM4nduQG7vZ4u2d9L1';
?>

<!-- Hero Section -->
<section class="relative w-full h-[80vh] min-h-[600px] flex items-center justify-center overflow-hidden">
    <!-- Background Image -->
    <div class="absolute inset-0 bg-cover bg-center w-full h-full z-0 transition-transform duration-700" style="background-image: url('<?php echo esc_url($bg_image); ?>');"></div>
    
    <!-- Dark Overlay for Contrast -->
    <div class="absolute inset-0 bg-gradient-to-t from-background via-black/40 to-transparent z-10"></div>
    
    <!-- Content -->
    <div class="relative z-20 text-center px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto mt-auto pb-stack-lg md:pb-margin-desktop">
        <h1 class="font-headline-xl text-headline-lg-mobile md:text-headline-xl text-on-primary mb-stack-sm drop-shadow-lg tracking-tight">
            <?php echo esc_html($title); ?>
        </h1>
        
        <?php if ($subtitle) : ?>
            <p class="font-body-lg text-body-lg text-surface-container-low mb-stack-lg max-w-2xl mx-auto drop-shadow-md">
                <?php echo esc_html($subtitle); ?>
            </p>
        <?php endif; ?>

        <?php if ($button_text) : ?>
            <a href="<?php echo esc_url($button_url); ?>" class="inline-flex items-center justify-center bg-primary text-on-primary font-label-bold text-label-bold px-8 py-4 rounded-full text-lg hover:bg-surface-tint transition-all active:scale-95 shadow-[0_8px_24px_rgba(175,16,26,0.4)] hover:shadow-[0_12px_32px_rgba(175,16,26,0.6)] group">
                <span><?php echo esc_html($button_text); ?></span>
                <?php if ($button_icon) : ?>
                    <span class="material-symbols-outlined ml-2 text-[20px] group-hover:translate-x-1 transition-transform"><?php echo esc_html($button_icon); ?></span>
                <?php endif; ?>
            </a>
        <?php endif; ?>
    </div>
</section>
