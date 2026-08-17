<?php
/**
 * Template Name: Cadastro / Sign Up
 *
 * @package CrispyChicken
 */

if (!defined('ABSPATH')) {
    exit;
}

if (is_user_logged_in()) {
    wp_safe_redirect(home_url('/historico/'));
    exit;
}

get_header();

$login_url = home_url('/login/');
?>

<div class="relative min-h-[calc(100vh-80px)] flex items-center justify-center font-body-md bg-surface">
    <main class="w-full max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-stack-lg grid grid-cols-1 md:grid-cols-12 gap-gutter items-center min-h-[calc(100vh-140px)]">
        
        <!-- Left Side: Register Form -->
        <div class="col-span-1 md:col-span-6 lg:col-span-5 flex flex-col justify-center max-w-md mx-auto w-full">
            <div class="mb-stack-md">
                <h1 class="font-headline-lg-mobile text-headline-lg-mobile md:font-headline-lg md:text-headline-lg text-primary mb-stack-sm tracking-tighter">
                    <?php _e('Create Your Account', 'crispy-chicken'); ?>
                </h1>
                <p class="font-body-md text-body-md text-secondary">
                    <?php _e('Join Crispy Chicken for exclusive rewards and hot deals.', 'crispy-chicken'); ?>
                </p>
            </div>

            <!-- Feedback de Alerta -->
            <div id="register-feedback" class="hidden"></div>

            <form id="crispy-register-form" class="space-y-stack-md mt-stack-md" method="POST">
                <!-- Nome Completo -->
                <div class="space-y-stack-sm relative group">
                    <label class="font-label-bold text-label-bold text-on-surface block" for="fullName">
                        <?php _e('Full Name', 'crispy-chicken'); ?>
                    </label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-secondary group-focus-within:text-primary transition-colors">person</span>
                        <input class="w-full bg-[#F5F5F5] border-0 border-b-2 border-transparent focus:border-primary focus:ring-0 rounded-t-DEFAULT pl-10 pr-4 py-3 font-body-md text-on-surface transition-colors placeholder:text-secondary-fixed-dim" id="fullName" name="name" placeholder="John Doe" required="" type="text">
                    </div>
                </div>

                <!-- Email -->
                <div class="space-y-stack-sm relative group">
                    <label class="font-label-bold text-label-bold text-on-surface block" for="email">
                        <?php _e('Email Address', 'crispy-chicken'); ?>
                    </label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-secondary group-focus-within:text-primary transition-colors">mail</span>
                        <input class="w-full bg-[#F5F5F5] border-0 border-b-2 border-transparent focus:border-primary focus:ring-0 rounded-t-DEFAULT pl-10 pr-4 py-3 font-body-md text-on-surface transition-colors placeholder:text-secondary-fixed-dim" id="email" name="email" placeholder="john@example.com" required="" type="email">
                    </div>
                </div>

                <!-- Senha -->
                <div class="space-y-stack-sm relative group">
                    <label class="font-label-bold text-label-bold text-on-surface block" for="password">
                        <?php _e('Password', 'crispy-chicken'); ?>
                    </label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-secondary group-focus-within:text-primary transition-colors">lock</span>
                        <input class="w-full bg-[#F5F5F5] border-0 border-b-2 border-transparent focus:border-primary focus:ring-0 rounded-t-DEFAULT pl-10 pr-12 py-3 font-body-md text-on-surface transition-colors placeholder:text-secondary-fixed-dim" id="password" name="password" placeholder="••••••••" required="" type="password">
                        <button aria-label="Toggle password visibility" data-toggle-password class="absolute right-3 top-1/2 -translate-y-1/2 text-secondary hover:text-primary transition-colors focus:outline-none" type="button">
                            <span class="material-symbols-outlined text-[20px]">visibility</span>
                        </button>
                    </div>
                </div>

                <!-- Termos -->
                <div class="flex items-start gap-3 pt-2">
                    <div class="flex items-center h-5 mt-0.5">
                        <input class="h-5 w-5 rounded border-outline-variant text-primary focus:ring-primary-container bg-surface-container-lowest cursor-pointer transition-colors hover:border-primary" id="terms" name="terms" required="" type="checkbox">
                    </div>
                    <label class="font-body-md text-body-md text-secondary text-sm" for="terms">
                        <?php _e('I agree to the Terms & Conditions and Privacy Policy.', 'crispy-chicken'); ?>
                    </label>
                </div>

                <!-- Botão Submit -->
                <button class="w-full bg-primary text-on-primary font-label-bold text-label-bold py-4 rounded-DEFAULT shadow-[0_4px_12px_rgba(175,16,26,0.2)] hover:shadow-[0_6px_16px_rgba(175,16,26,0.3)] hover:-translate-y-0.5 active:translate-y-0 active:shadow-sm transition-all duration-200 flex justify-center items-center gap-2 mt-stack-lg group" type="submit">
                    <span><?php _e('Join Crispy Chicken', 'crispy-chicken'); ?></span>
                    <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </button>
            </form>

            <div class="mt-stack-lg text-center">
                <p class="font-body-md text-body-md text-secondary">
                    <?php _e('Already have an account?', 'crispy-chicken'); ?>
                    <a class="text-primary font-label-bold text-label-bold hover:underline ml-1 transition-colors" href="<?php echo esc_url($login_url); ?>">
                        <?php _e('Sign in instead', 'crispy-chicken'); ?>
                    </a>
                </p>
            </div>
        </div>

        <!-- Right Side: Image / Testimonial Card (Desktop only) -->
        <div class="hidden md:block col-span-6 lg:col-span-7 h-full min-h-[600px] relative rounded-xl overflow-hidden shadow-lg border border-outline-variant/20 group">
            <div class="absolute inset-0 bg-gradient-to-tr from-black/50 via-transparent to-transparent z-10 group-hover:opacity-80 transition-opacity duration-500"></div>
            <img alt="Appetizing fried chicken bucket" class="absolute inset-0 w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700 ease-in-out" src="https://images.unsplash.com/photo-1569058242253-92a9c755a0ec?w=1200&auto=format&fit=crop&q=80">
            
            <div class="absolute bottom-stack-lg left-stack-lg z-20 max-w-sm">
                <div class="bg-surface/95 backdrop-blur-md p-stack-md rounded-lg shadow-[0_12px_24px_rgba(0,0,0,0.15)] border border-white/20">
                    <div class="flex items-center gap-1 mb-2 text-tertiary-fixed-dim">
                        <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                        <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                        <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                        <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                        <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                    </div>
                    <p class="font-label-bold text-label-bold text-on-surface mb-1">"The best crunch in town!"</p>
                    <p class="font-label-sm text-label-sm text-secondary">- Local Food Guide</p>
                </div>
            </div>
        </div>
    </main>
</div>

<?php
get_footer();
