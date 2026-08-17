<?php
/**
 * Footer Content Template Part (English)
 *
 * @package CrispyChicken
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<footer class="bg-inverse-surface dark:bg-surface-container-lowest w-full py-stack-lg border-t border-outline-variant mt-margin-desktop">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
        <!-- Logo and Slogan -->
        <div class="col-span-1 md:col-span-4 text-center md:text-left mb-6 md:mb-0 flex flex-col items-center md:items-start">
            <span class="font-headline-lg text-headline-lg font-black text-primary-fixed dark:text-primary mb-2">
                <?php bloginfo('name'); ?>
            </span>
            <p class="text-surface-variant/80 font-body-md text-sm max-w-md">
                <?php bloginfo('description') ?: _e('Freshly Fried to Perfection. The true taste of fried chicken, prepared with selected ingredients and lots of love.', 'crispy-chicken'); ?>
            </p>
        </div>

        <!-- Institutional Links -->
        <div class="col-span-1 md:col-span-4 flex flex-wrap justify-center md:justify-start gap-4 md:gap-8 mt-4 border-t border-surface-variant/30 pt-6">
            <a class="font-label-sm text-label-sm text-surface-variant/80 hover:text-primary-fixed transition-colors hover:underline decoration-primary-fixed underline-offset-4" href="#">
                <?php _e('Privacy Policy', 'crispy-chicken'); ?>
            </a>
            <a class="font-label-sm text-label-sm text-surface-variant/80 hover:text-primary-fixed transition-colors hover:underline decoration-primary-fixed underline-offset-4" href="#">
                <?php _e('Terms of Service', 'crispy-chicken'); ?>
            </a>
            <a class="font-label-sm text-label-sm text-surface-variant/80 hover:text-primary-fixed transition-colors hover:underline decoration-primary-fixed underline-offset-4" href="#">
                <?php _e('Contact Us', 'crispy-chicken'); ?>
            </a>
            <a class="font-label-sm text-label-sm text-surface-variant/80 hover:text-primary-fixed transition-colors hover:underline decoration-primary-fixed underline-offset-4" href="#">
                <?php _e('Nutrition Info', 'crispy-chicken'); ?>
            </a>
            <a class="font-label-sm text-label-sm text-surface-variant/80 hover:text-primary-fixed transition-colors hover:underline decoration-primary-fixed underline-offset-4" href="#">
                <?php _e('Franchising', 'crispy-chicken'); ?>
            </a>
        </div>

        <!-- Copyright -->
        <div class="col-span-1 md:col-span-4 text-center md:text-left mt-6">
            <p class="font-body-md text-label-sm text-surface-variant/60">
                &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. <?php _e('All Rights Reserved. Freshly Fried to Perfection.', 'crispy-chicken'); ?>
            </p>
        </div>
    </div>
</footer>
