<?php
/**
 * Template Name: Order Placed Successfully (with GSAP Fluid Animations)
 *
 * @package CrispyChicken
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$order_id = isset($_GET['order_id']) ? absint($_GET['order_id']) : 0;
$order = $order_id ? get_post($order_id) : null;

$order_num  = $order ? get_post_meta($order_id, '_numero_pedido', true) : 'CC-' . rand(1000, 9999);
$subtotal   = $order ? (float)get_post_meta($order_id, '_subtotal', true) : 0;
$taxa       = $order ? (float)get_post_meta($order_id, '_taxa_entrega', true) : 5.90;
$total      = $order ? (float)get_post_meta($order_id, '_total', true) : 0;
$itens_json = $order ? get_post_meta($order_id, '_itens_pedido', true) : '[]';
$itens      = json_decode($itens_json, true) ?: [];
$metodo     = $order ? get_post_meta($order_id, '_metodo_entrega', true) : 'Standard (30-45 min)';
$endereco   = $order ? get_post_meta($order_id, '_endereco_entrega', true) : '';

$historico_url = home_url('/historico/');
$cardapio_url  = home_url('/cardapio/');
?>

<main id="success-container" class="flex-grow flex items-center justify-center py-stack-lg px-margin-mobile md:px-margin-desktop min-h-[calc(100vh-140px)] bg-background relative overflow-hidden">
    
    <!-- Confetti container for GSAP celebration particles -->
    <div id="confetti-holder" class="absolute inset-0 pointer-events-none z-0"></div>

    <div class="w-full max-w-2xl mx-auto flex flex-col items-center text-center gap-stack-lg relative z-10">
        
        <!-- Success Icon Box -->
        <div id="success-icon" class="w-24 h-24 rounded-full bg-primary-fixed flex items-center justify-center shadow-lg border-4 border-white dark:border-surface">
            <span class="material-symbols-outlined text-[52px] text-primary" style="font-variation-settings: 'FILL' 1;">check_circle</span>
        </div>

        <!-- Headings -->
        <div id="success-heading">
            <h1 class="font-headline-xl text-headline-xl text-primary md:text-headline-xl text-headline-lg-mobile mb-stack-sm font-extrabold tracking-tight">
                <?php _e('Order Placed Successfully!', 'crispy-chicken'); ?>
            </h1>
            <p class="font-body-lg text-body-lg text-secondary max-w-lg mx-auto">
                <?php _e('Thank you for choosing Crispy Chicken. Your order is being prepared with care and will be hot and fresh soon.', 'crispy-chicken'); ?>
            </p>
        </div>

        <!-- Order Number & Delivery Estimate Card -->
        <div class="success-card w-full rounded-2xl bg-surface-container-lowest border border-outline-variant p-stack-lg flex flex-col sm:flex-row justify-between items-center gap-stack-md text-left shadow-[0_8px_24px_rgba(0,0,0,0.03)]">
            <div>
                <p class="font-label-sm text-label-sm text-secondary uppercase tracking-wide"><?php _e('Order Number', 'crispy-chicken'); ?></p>
                <p class="font-headline-md text-headline-md text-on-surface font-extrabold">#<?php echo esc_html($order_num); ?></p>
                <?php if ($endereco) : ?>
                    <p class="text-xs text-on-surface-variant mt-1 line-clamp-1">📍 <?php echo esc_html($endereco); ?></p>
                <?php endif; ?>
            </div>
            <div class="hidden sm:block w-px h-12 bg-surface-variant"></div>
            <div class="sm:text-right">
                <p class="font-label-sm text-label-sm text-secondary uppercase tracking-wide"><?php _e('Est. Delivery', 'crispy-chicken'); ?></p>
                <p class="font-headline-md text-headline-md text-primary font-bold">25-30 mins</p>
            </div>
        </div>

        <!-- Order Summary Card -->
        <div class="success-card w-full rounded-2xl bg-surface-container-lowest border border-outline-variant p-stack-lg text-left shadow-[0_8px_24px_rgba(0,0,0,0.03)]">
            <h3 class="font-headline-md text-headline-md text-on-surface mb-stack-md"><?php _e('Order Summary', 'crispy-chicken'); ?></h3>
            
            <ul class="flex flex-col gap-stack-sm mb-stack-md">
                <?php if (!empty($itens)) : ?>
                    <?php foreach ($itens as $it) : ?>
                        <li class="flex justify-between items-center border-b border-dashed border-outline-variant pb-stack-sm">
                            <div class="flex items-center gap-3">
                                <?php if (!empty($it['image'])) : ?>
                                    <img src="<?php echo esc_url($it['image']); ?>" alt="<?php echo esc_attr($it['title']); ?>" class="w-10 h-10 rounded-lg object-cover bg-surface-container">
                                <?php endif; ?>
                                <span class="font-label-bold text-label-bold text-on-surface">
                                    <?php echo (int)($it['quantity'] ?? 1); ?>x <?php echo esc_html($it['title'] ?? 'Item'); ?>
                                </span>
                            </div>
                            <span class="font-body-md text-body-md text-secondary font-medium">
                                $<?php echo number_format((float)($it['price'] ?? 0) * (int)($it['quantity'] ?? 1), 2); ?>
                            </span>
                        </li>
                    <?php endforeach; ?>
                <?php else : ?>
                    <li class="text-sm text-on-surface-variant"><?php _e('Order details recorded in database.', 'crispy-chicken'); ?></li>
                <?php endif; ?>
                
                <li class="flex justify-between items-center text-sm text-on-surface-variant pt-2">
                    <span><?php _e('Subtotal', 'crispy-chicken'); ?></span>
                    <span>$<?php echo number_format($subtotal, 2); ?></span>
                </li>
                <li class="flex justify-between items-center text-sm text-on-surface-variant">
                    <span><?php _e('Delivery Fee', 'crispy-chicken'); ?></span>
                    <span>$<?php echo number_format($taxa, 2); ?></span>
                </li>
            </ul>

            <div class="flex justify-between items-center pt-stack-sm border-t border-outline-variant">
                <span class="font-headline-md text-headline-md text-on-surface"><?php _e('Total Paid', 'crispy-chicken'); ?></span>
                <span class="font-headline-md text-headline-md text-primary font-black">$<?php echo number_format($total, 2); ?></span>
            </div>
        </div>

        <!-- Action Buttons -->
        <div id="success-actions" class="flex flex-col sm:flex-row gap-stack-md w-full max-w-md mx-auto mt-2">
            <a href="<?php echo esc_url($historico_url); ?>" class="flex-1 bg-primary text-on-primary font-label-bold text-label-bold py-3.5 px-6 rounded-lg text-center shadow-[0_4px_12px_rgba(211,47,47,0.2)] hover:bg-primary-container transition-all active:scale-95 flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[20px]">history</span>
                <span><?php _e('Track in History', 'crispy-chicken'); ?></span>
            </a>
            <a href="<?php echo esc_url($cardapio_url); ?>" class="flex-1 border-2 border-primary text-primary bg-surface font-label-bold text-label-bold py-3.5 px-6 rounded-lg text-center hover:bg-primary-fixed transition-all active:scale-95">
                <?php _e('Back to Menu', 'crispy-chicken'); ?>
            </a>
        </div>

    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
    if (typeof gsap !== 'undefined') {
        // 1. GSAP Sequence Timeline for Page Reveal
        const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

        // Success Icon Pop
        tl.from('#success-icon', {
            scale: 0,
            rotation: -75,
            duration: 0.8,
            ease: 'back.out(2)'
        })
        // Heading Fade/Slide
        .from('#success-heading', {
            y: 30,
            opacity: 0,
            duration: 0.6
        }, '-=0.4')
        // Cards Stagger
        .from('.success-card', {
            y: 40,
            opacity: 0,
            duration: 0.6,
            stagger: 0.15
        }, '-=0.3')
        // Actions
        .from('#success-actions', {
            scale: 0.9,
            opacity: 0,
            duration: 0.5,
            ease: 'back.out(1.5)'
        }, '-=0.2');

        // 2. Micro Confetti Celebration Particles using GSAP
        const holder = document.getElementById('confetti-holder');
        if (holder) {
            const colors = ['#D32F2F', '#FFC107', '#FF5722', '#4CAF50', '#2196F3'];
            for (let i = 0; i < 40; i++) {
                const conf = document.createElement('div');
                const size = Math.random() * 8 + 6;
                conf.className = 'absolute rounded-sm';
                conf.style.width = `${size}px`;
                conf.style.height = `${size * 0.6}px`;
                conf.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                conf.style.left = '50%';
                conf.style.top = '25%';
                holder.appendChild(conf);

                const angle = Math.random() * Math.PI * 2;
                const distance = Math.random() * 320 + 80;
                const destX = Math.cos(angle) * distance;
                const destY = Math.sin(angle) * distance + 100;

                gsap.to(conf, {
                    x: destX,
                    y: destY,
                    rotation: Math.random() * 720 - 360,
                    opacity: 0,
                    scale: 0.4,
                    duration: Math.random() * 1.5 + 1.2,
                    ease: 'power2.out',
                    delay: 0.2
                });
            }
        }
    }
});
</script>

<?php
get_footer();
