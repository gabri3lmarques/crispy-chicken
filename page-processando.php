<?php
/**
 * Template Name: Processing Order (with GSAP Fluid Animations)
 *
 * @package CrispyChicken
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$order_id = isset($_GET['order_id']) ? absint($_GET['order_id']) : 0;
$order_total = $order_id ? get_post_meta($order_id, '_total', true) : '0.00';
$order_num   = $order_id ? get_post_meta($order_id, '_numero_pedido', true) : 'CC-0000';
$success_url = add_query_arg(['order_id' => $order_id], home_url('/pedido-sucesso/'));
?>

<div id="processing-page" class="relative min-h-[calc(100vh-140px)] flex flex-col items-center justify-center overflow-hidden bg-surface py-12 select-none">
    <!-- Abstract background blur circles animated with GSAP -->
    <div id="blur-circle-1" class="absolute top-[-10%] left-[-10%] w-[45%] h-[45%] bg-primary-fixed-dim rounded-full blur-[130px] opacity-25 pointer-events-none"></div>
    <div id="blur-circle-2" class="absolute bottom-[-10%] right-[-10%] w-[55%] h-[55%] bg-secondary-fixed-dim rounded-full blur-[160px] opacity-20 pointer-events-none"></div>

    <main id="processing-card" class="w-full max-w-md px-margin-mobile flex flex-col items-center relative z-10 opacity-0">
        
        <!-- Animated Icon & Radar Ring Area -->
        <div class="mb-stack-lg relative flex justify-center items-center w-36 h-36">
            <!-- GSAP Pulsing Radar Wave 1 -->
            <div id="radar-wave-1" class="absolute inset-0 rounded-full border-2 border-primary opacity-40"></div>
            <!-- GSAP Pulsing Radar Wave 2 -->
            <div id="radar-wave-2" class="absolute -inset-3 rounded-full border border-primary-container opacity-20"></div>
            <!-- Spinning dashed ring -->
            <div id="spin-ring" class="absolute inset-1 rounded-full border-4 border-dashed border-primary/40"></div>
            
            <!-- Central Icon Box -->
            <div id="central-icon" class="bg-surface-container rounded-3xl p-5 shadow-lg z-10 flex items-center justify-center border border-white/40">
                <span class="material-symbols-outlined text-primary text-5xl" style="font-variation-settings: 'FILL' 1;">restaurant</span>
            </div>
        </div>

        <!-- Typography -->
        <h1 id="processing-title" class="font-headline-lg-mobile text-headline-lg-mobile text-center mb-stack-sm md:font-headline-lg md:text-headline-lg font-extrabold text-on-surface">
            <?php _e('Processing Your Order...', 'crispy-chicken'); ?>
        </h1>
        <p id="processing-status" class="font-body-md text-sm text-on-surface-variant text-center mb-stack-md max-w-sm min-h-[40px] flex items-center justify-center font-medium">
            <?php _e("Connecting to the kitchen...", 'crispy-chicken'); ?>
        </p>

        <!-- Fluid Progress Bar -->
        <div class="w-full bg-surface-container-high rounded-full h-2.5 mb-stack-lg overflow-hidden p-0.5 border border-surface-variant">
            <div id="progress-bar-fill" class="bg-gradient-to-r from-primary via-primary-container to-primary-fixed h-full rounded-full w-0 shadow-sm"></div>
        </div>

        <!-- Order Summary Card -->
        <div id="summary-box" class="w-full bg-surface-container-lowest border border-surface-variant rounded-2xl p-margin-mobile shadow-[0_8px_24px_rgba(0,0,0,0.04)] mb-stack-lg relative overflow-hidden">
            <div class="absolute top-0 left-0 w-1.5 h-full bg-primary"></div>
            <div class="flex justify-between items-center mb-stack-sm pl-2">
                <span class="font-label-bold text-label-bold text-on-surface flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px] text-primary">receipt_long</span>
                    <span><?php _e('Order Summary', 'crispy-chicken'); ?></span>
                </span>
                <span class="font-label-sm text-label-sm text-primary font-extrabold bg-primary-fixed/60 px-3 py-1 rounded-full border border-primary/20">
                    #<?php echo esc_html($order_num); ?>
                </span>
            </div>
            <div class="border-t border-dashed border-outline-variant my-3 pl-2"></div>
            <div class="flex justify-between items-baseline pl-2">
                <span class="font-body-md text-sm text-secondary"><?php _e('Total Amount', 'crispy-chicken'); ?></span>
                <span class="font-headline-md text-headline-md text-primary font-black">$<?php echo number_format((float)$order_total, 2); ?></span>
            </div>
        </div>

        <!-- Minimal Navigation Fallback -->
        <a id="back-home-link" href="<?php echo esc_url(home_url('/')); ?>" class="font-label-bold text-xs text-on-surface-variant flex items-center gap-1.5 hover:text-primary transition-colors py-2 px-4 rounded-full hover:bg-surface-variant">
            <span class="material-symbols-outlined text-[16px]">arrow_back</span>
            <span><?php _e('Back to Home', 'crispy-chicken'); ?></span>
        </a>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const successUrl = <?php echo wp_json_encode($success_url); ?>;
    const statusText = document.getElementById('processing-status');
    const progressBar = document.getElementById('progress-bar-fill');
    const processingCard = document.getElementById('processing-card');

    if (typeof gsap !== 'undefined') {
        // 1. Initial Entrance Animation Timeline
        const tl = gsap.timeline();

        tl.to(processingCard, {
            opacity: 1,
            y: 0,
            duration: 0.6,
            ease: 'power3.out'
        });

        // Continuous Radar Pulse & Spin
        gsap.to('#radar-wave-1', {
            scale: 1.4,
            opacity: 0,
            duration: 1.5,
            repeat: -1,
            ease: 'power1.out'
        });

        gsap.to('#radar-wave-2', {
            scale: 1.6,
            opacity: 0,
            duration: 1.5,
            delay: 0.4,
            repeat: -1,
            ease: 'power1.out'
        });

        gsap.to('#spin-ring', {
            rotation: 360,
            duration: 8,
            repeat: -1,
            ease: 'none'
        });

        gsap.to('#central-icon', {
            scale: 1.05,
            duration: 0.9,
            repeat: -1,
            yoyo: true,
            ease: 'sine.inOut'
        });

        // 2. Smooth Progress Bar Fill & Step Messages
        gsap.to(progressBar, {
            width: '100%',
            duration: 3.0,
            ease: 'power1.inOut',
            onUpdate: function() {
                const progress = this.progress();
                if (progress < 0.35) {
                    statusText.textContent = "📡 Connecting to the Crispy Kitchen...";
                } else if (progress < 0.75) {
                    statusText.textContent = "🍗 Frying hot & golden batches...";
                } else {
                    statusText.textContent = "✅ Order verified! Preparing receipt...";
                }
            },
            onComplete: function() {
                // 3. Fluid Exit Animation before redirecting to success
                gsap.to(processingCard, {
                    opacity: 0,
                    scale: 0.95,
                    y: -20,
                    duration: 0.45,
                    ease: 'power2.inOut',
                    onComplete: () => {
                        window.location.href = successUrl;
                    }
                });
            }
        });
    } else {
        // Fallback without GSAP
        setTimeout(() => {
            window.location.href = successUrl;
        }, 2800);
    }
});
</script>

<?php
get_footer();
