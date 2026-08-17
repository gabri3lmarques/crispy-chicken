<?php
/**
 * Header Navigation Template Part (English)
 *
 * @package CrispyChicken
 */

if (!defined('ABSPATH')) {
    exit;
}

$checkout_url  = home_url('/checkout/');
$login_url     = home_url('/login/');
$cadastro_url  = home_url('/cadastro/');
$historico_url = home_url('/historico/');
$cardapio_url  = home_url('/cardapio/');
$about_url     = home_url('/sobre/');
?>

<!-- ================= DESKTOP HEADER ================= -->
<header class="bg-surface dark:bg-surface-container w-full top-0 sticky shadow-sm z-50 hidden md:block">
    <div class="flex justify-between items-center w-full px-margin-mobile md:px-margin-desktop py-4 max-w-container-max mx-auto border-b border-outline-variant dark:border-outline">
        
        <!-- Logo / Brand -->
        <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center gap-3 group">
            <div class="h-10 w-10 bg-primary text-on-primary rounded-xl flex items-center justify-center font-black text-xl shadow-sm group-hover:scale-105 transition-transform">
                🍗
            </div>
            <span class="font-headline-md text-headline-md font-extrabold text-primary dark:text-primary-fixed tracking-tight">
                <?php bloginfo('name'); ?>
            </span>
        </a>

        <!-- Desktop Menu -->
        <nav class="flex items-center gap-6">
            <a class="<?php echo is_front_page() ? 'text-primary dark:text-primary-fixed border-b-2 border-primary pb-1 font-bold' : 'text-on-surface-variant dark:text-secondary-fixed-dim hover:text-primary'; ?> font-label-bold text-label-bold transition-colors hover:bg-primary-container/10 rounded-lg px-3 py-2" href="<?php echo esc_url(home_url('/')); ?>">
                <?php _e('Home', 'crispy-chicken'); ?>
            </a>
            <a class="<?php echo is_page('cardapio') ? 'text-primary dark:text-primary-fixed border-b-2 border-primary pb-1 font-bold' : 'text-on-surface-variant dark:text-secondary-fixed-dim hover:text-primary'; ?> font-label-bold text-label-bold transition-colors hover:bg-primary-container/10 rounded-lg px-3 py-2" href="<?php echo esc_url($cardapio_url); ?>">
                <?php _e('Menu', 'crispy-chicken'); ?>
            </a>
            <a class="<?php echo is_page('sobre') ? 'text-primary dark:text-primary-fixed border-b-2 border-primary pb-1 font-bold' : 'text-on-surface-variant dark:text-secondary-fixed-dim hover:text-primary'; ?> font-label-bold text-label-bold transition-colors hover:bg-primary-container/10 rounded-lg px-3 py-2" href="<?php echo esc_url($about_url); ?>">
                <?php _e('About Us', 'crispy-chicken'); ?>
            </a>
            <a class="<?php echo is_page('historico') ? 'text-primary dark:text-primary-fixed border-b-2 border-primary pb-1 font-bold' : 'text-on-surface-variant dark:text-secondary-fixed-dim hover:text-primary'; ?> font-label-bold text-label-bold transition-colors hover:bg-primary-container/10 rounded-lg px-3 py-2" href="<?php echo esc_url($historico_url); ?>">
                <?php _e('Order History', 'crispy-chicken'); ?>
            </a>
            
            <?php if (is_user_logged_in()) : ?>
                <a class="text-on-surface-variant dark:text-secondary-fixed-dim hover:text-primary transition-colors font-label-bold text-label-bold hover:bg-primary-container/10 rounded-lg px-3 py-2 flex items-center gap-1.5" href="<?php echo esc_url(wp_logout_url(home_url())); ?>">
                    <span class="material-symbols-outlined text-[18px]">logout</span>
                    <?php _e('Log Out', 'crispy-chicken'); ?>
                </a>
            <?php else : ?>
                <a class="<?php echo is_page('login') ? 'text-primary dark:text-primary-fixed border-b-2 border-primary pb-1 font-bold' : 'text-on-surface-variant dark:text-secondary-fixed-dim hover:text-primary'; ?> font-label-bold text-label-bold transition-colors hover:bg-primary-container/10 rounded-lg px-3 py-2" href="<?php echo esc_url($login_url); ?>">
                    <?php _e('Login', 'crispy-chicken'); ?>
                </a>
            <?php endif; ?>
        </nav>

        <!-- Desktop Cart Button -->
        <div class="flex items-center gap-4">
            <a href="<?php echo esc_url($checkout_url); ?>" aria-label="<?php esc_attr_e('View Shopping Cart', 'crispy-chicken'); ?>" class="text-primary p-2 hover:bg-primary-container/10 rounded-full transition-colors relative flex items-center justify-center">
                <span class="material-symbols-outlined text-2xl" style="font-variation-settings: 'FILL' 0;">shopping_cart</span>
                <span class="cart-count-badge absolute top-0 right-0 bg-primary text-on-primary text-[10px] font-bold w-4 h-4 rounded-full shadow-sm items-center justify-center" style="display: none;">
                    0
                </span>
            </a>
        </div>
    </div>
</header>

<!-- ================= MOBILE HEADER ================= -->
<header class="fixed top-0 w-full z-50 bg-surface dark:bg-surface-container shadow-sm flex justify-between items-center px-4 h-16 md:hidden">
    <!-- Open Mobile Menu Button -->
    <button id="btn-open-mobile-menu" aria-label="<?php esc_attr_e('Open Menu', 'crispy-chicken'); ?>" class="text-primary dark:text-primary-fixed hover:bg-primary-container/10 transition-colors active:scale-95 duration-200 p-2 rounded-full flex items-center justify-center focus:outline-none" type="button">
        <span class="material-symbols-outlined text-2xl" style="font-variation-settings: 'FILL' 0, 'wght' 400;">menu</span>
    </button>

    <!-- Mobile Brand -->
    <div class="flex-1 flex justify-center items-center">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="font-headline-lg-mobile text-headline-lg-mobile text-primary dark:text-primary-fixed italic font-black m-0 tracking-tight leading-none uppercase">
            <?php bloginfo('name'); ?>
        </a>
    </div>

    <!-- Mobile Cart Button -->
    <a href="<?php echo esc_url($checkout_url); ?>" aria-label="<?php esc_attr_e('View Shopping Cart', 'crispy-chicken'); ?>" class="text-primary dark:text-primary-fixed hover:bg-primary-container/10 transition-colors active:scale-95 duration-200 p-2 rounded-full flex items-center justify-center relative focus:outline-none">
        <span class="material-symbols-outlined text-2xl" style="font-variation-settings: 'FILL' 0, 'wght' 400;">shopping_cart</span>
        <span class="cart-count-badge absolute top-1 right-1 bg-primary text-on-primary font-label-sm text-[10px] leading-none px-1.5 py-0.5 rounded-full border-2 border-surface items-center justify-center min-w-[18px] min-h-[18px]" style="display: none;">
            0
        </span>
    </a>
</header>

<!-- Mobile Spacer to compensate fixed header -->
<div class="h-16 w-full md:hidden"></div>

<!-- ================= MOBILE MENU DRAWER ================= -->
<div id="mobile-menu-drawer" class="hidden fixed inset-0 z-[100] flex flex-col bg-surface animate-slide-in">
    <!-- Top Bar Drawer -->
    <div class="flex justify-between items-center px-4 h-16 w-full bg-surface dark:bg-surface-container shadow-sm shrink-0 border-b border-outline-variant/30">
        <button id="btn-close-mobile-menu" aria-label="<?php esc_attr_e('Close Menu', 'crispy-chicken'); ?>" class="p-2 -ml-2 text-primary hover:bg-primary-container/10 rounded-full transition-colors active:scale-95 duration-200">
            <span class="material-symbols-outlined text-[28px]">close</span>
        </button>
        <div class="font-headline-lg-mobile text-headline-lg-mobile text-primary italic font-black text-center flex-1 pr-10">
            <?php bloginfo('name'); ?>
        </div>
    </div>

    <!-- Mobile Navigation Links -->
    <nav class="flex-1 overflow-y-auto px-margin-mobile pt-stack-lg pb-stack-lg flex flex-col gap-stack-md w-full max-w-md mx-auto">
        <a class="group flex items-center justify-between p-4 rounded-xl bg-surface-container-low hover:bg-primary-container/10 transition-colors active:scale-95 border-b border-outline-variant/30" href="<?php echo esc_url(home_url('/')); ?>">
            <div class="flex items-center gap-4">
                <span class="material-symbols-outlined text-[28px] text-primary" style="font-variation-settings: 'FILL' 1;">home</span>
                <span class="font-headline-md text-headline-md text-primary font-bold"><?php _e('Home', 'crispy-chicken'); ?></span>
            </div>
            <span class="material-symbols-outlined text-outline-variant group-hover:text-primary transition-colors">chevron_right</span>
        </a>

        <a class="group flex items-center justify-between p-4 rounded-xl bg-surface-container-low hover:bg-primary-container/10 transition-colors active:scale-95 border-b border-outline-variant/30" href="<?php echo esc_url($cardapio_url); ?>">
            <div class="flex items-center gap-4">
                <span class="material-symbols-outlined text-[28px] text-primary" style="font-variation-settings: 'FILL' 1;">restaurant_menu</span>
                <span class="font-headline-md text-headline-md text-primary font-bold"><?php _e('Menu', 'crispy-chicken'); ?></span>
            </div>
            <span class="material-symbols-outlined text-outline-variant group-hover:text-primary transition-colors">chevron_right</span>
        </a>

        <a class="group flex items-center justify-between p-4 rounded-xl bg-surface-container-low hover:bg-primary-container/10 transition-colors active:scale-95 border-b border-outline-variant/30" href="<?php echo esc_url($about_url); ?>">
            <div class="flex items-center gap-4">
                <span class="material-symbols-outlined text-[28px] text-primary" style="font-variation-settings: 'FILL' 1;">info</span>
                <span class="font-headline-md text-headline-md text-primary font-bold"><?php _e('About Us', 'crispy-chicken'); ?></span>
            </div>
            <span class="material-symbols-outlined text-outline-variant group-hover:text-primary transition-colors">chevron_right</span>
        </a>

        <a class="group flex items-center justify-between p-4 rounded-xl bg-surface-container-low hover:bg-primary-container/10 transition-colors active:scale-95 border-b border-outline-variant/30" href="<?php echo esc_url($historico_url); ?>">
            <div class="flex items-center gap-4">
                <span class="material-symbols-outlined text-[28px] text-primary" style="font-variation-settings: 'FILL' 1;">history</span>
                <span class="font-headline-md text-headline-md text-primary font-bold"><?php _e('Order History', 'crispy-chicken'); ?></span>
            </div>
            <span class="material-symbols-outlined text-outline-variant group-hover:text-primary transition-colors">chevron_right</span>
        </a>
    </nav>

    <!-- Mobile Drawer Footer -->
    <div class="p-margin-mobile pb-margin-desktop border-t border-surface-variant bg-surface w-full max-w-md mx-auto shrink-0">
        <?php if (is_user_logged_in()) : ?>
            <a href="<?php echo esc_url(wp_logout_url(home_url())); ?>" class="w-full flex items-center justify-center gap-2 bg-surface-container text-on-surface font-label-bold text-label-bold py-4 rounded-full border border-outline-variant shadow-sm active:scale-[0.98] transition-transform">
                <span class="material-symbols-outlined">logout</span>
                <span><?php _e('Log Out', 'crispy-chicken'); ?></span>
            </a>
        <?php else : ?>
            <a href="<?php echo esc_url($login_url); ?>" class="w-full flex items-center justify-center gap-2 bg-primary text-on-primary font-label-bold text-label-bold py-4 rounded-full shadow-[0_4px_12px_rgba(175,16,26,0.2)] active:scale-[0.98] transition-transform">
                <span class="material-symbols-outlined">person</span>
                <span><?php _e('Login / Sign Up', 'crispy-chicken'); ?></span>
            </a>
        <?php endif; ?>
    </div>
</div>
