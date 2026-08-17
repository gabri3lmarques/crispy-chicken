<?php
/**
 * Template Name: Login
 *
 * @package CrispyChicken
 */

if (!defined('ABSPATH')) {
    exit;
}

// Se o usuário já estiver logado, redireciona para o Histórico de Pedidos
if (is_user_logged_in()) {
    wp_safe_redirect(home_url('/historico/'));
    exit;
}

get_header();

$cadastro_url = home_url('/cadastro/');
?>

<div class="relative min-h-[calc(100vh-80px)] flex items-center justify-center font-body-md overflow-x-hidden bg-background">
    <!-- Fundo com padrão de pontos suave -->
    <div class="absolute inset-0 bg-[radial-gradient(#d32f2f_1px,transparent_1px)] [background-size:16px_16px] opacity-5 pointer-events-none"></div>

    <main class="w-full max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-stack-lg z-10 flex flex-col md:flex-row items-center justify-center gap-gutter">
        
        <!-- Left Side: Image / Brand Area (Desktop only) -->
        <div class="hidden md:flex flex-1 w-full max-w-md flex-col justify-center items-center p-stack-lg relative rounded-xl overflow-hidden shadow-sm">
            <div class="absolute inset-0 bg-primary/5 pointer-events-none"></div>
            <div class="absolute inset-0 bg-cover bg-center opacity-80 z-[-1]" style="background-image: url('https://images.unsplash.com/photo-1569058242253-92a9c755a0ec?w=800&auto=format&fit=crop&q=80');"></div>
            
            <div class="relative z-10 bg-surface/90 backdrop-blur-sm p-stack-lg rounded-xl text-center border border-surface-container-high shadow-[0_4px_12px_rgba(0,0,0,0.08)]">
                <div class="w-24 h-24 bg-primary text-on-primary rounded-2xl flex items-center justify-center font-black text-4xl mx-auto mb-stack-md shadow-[0_4px_12px_rgba(211,47,47,0.25)]">
                    🍗
                </div>
                <h1 class="font-headline-xl text-headline-xl text-primary mb-stack-sm tracking-tighter"><?php bloginfo('name'); ?></h1>
                <p class="font-body-lg text-body-lg text-on-surface-variant"><?php _e('Hot. Fresh. Crunchy.', 'crispy-chicken'); ?></p>
            </div>
        </div>

        <!-- Right Side: Login Form -->
        <div class="w-full max-w-md bg-surface-container-lowest rounded-xl shadow-[0_4px_12px_rgba(0,0,0,0.05)] border border-surface-container-high p-stack-lg md:p-margin-desktop relative z-10">
            <!-- Mobile Brand Header -->
            <div class="md:hidden text-center mb-stack-lg">
                <div class="w-16 h-16 bg-primary text-on-primary rounded-xl flex items-center justify-center font-black text-3xl mx-auto mb-stack-sm shadow-sm">
                    🍗
                </div>
                <h1 class="font-headline-lg-mobile text-headline-lg-mobile text-primary tracking-tighter"><?php bloginfo('name'); ?></h1>
            </div>

            <div class="mb-stack-lg text-center md:text-left">
                <h2 class="font-headline-md text-headline-md text-on-surface mb-stack-sm"><?php _e('Welcome Back', 'crispy-chicken'); ?></h2>
                <p class="font-body-md text-body-md text-secondary"><?php _e('Sign in to order your favorites faster.', 'crispy-chicken'); ?></p>
            </div>

            <!-- Feedback de Alerta -->
            <div id="login-feedback" class="hidden"></div>

            <form id="crispy-login-form" class="space-y-stack-md flex flex-col" method="POST">
                <div class="relative">
                    <label class="sr-only" for="email"><?php _e('Email address', 'crispy-chicken'); ?></label>
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span class="material-symbols-outlined text-secondary">mail</span>
                    </div>
                    <input autocomplete="email" class="appearance-none rounded-none relative block w-full px-3 py-3 pl-10 border-b-2 border-surface-dim bg-surface-container-low text-on-surface focus:outline-none focus:ring-0 focus:border-primary focus:bg-surface-bright sm:text-sm transition-colors duration-200" id="email" name="email" placeholder="<?php esc_attr_e('Email address', 'crispy-chicken'); ?>" required="" type="email">
                </div>

                <div class="relative">
                    <label class="sr-only" for="password"><?php _e('Password', 'crispy-chicken'); ?></label>
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span class="material-symbols-outlined text-secondary">lock</span>
                    </div>
                    <input autocomplete="current-password" class="appearance-none rounded-none relative block w-full px-3 py-3 pl-10 pr-10 border-b-2 border-surface-dim bg-surface-container-low text-on-surface focus:outline-none focus:ring-0 focus:border-primary focus:bg-surface-bright sm:text-sm transition-colors duration-200" id="password" name="password" placeholder="<?php esc_attr_e('Password', 'crispy-chicken'); ?>" required="" type="password">
                    <button type="button" data-toggle-password class="absolute inset-y-0 right-0 pr-3 flex items-center text-secondary hover:text-primary">
                        <span class="material-symbols-outlined text-[20px]">visibility</span>
                    </button>
                </div>

                <div class="flex items-center justify-between mt-stack-sm">
                    <div class="flex items-center">
                        <input class="h-4 w-4 text-primary focus:ring-primary border-surface-dim rounded cursor-pointer accent-primary" id="remember-me" name="remember" type="checkbox">
                        <label class="ml-2 block font-label-sm text-label-sm text-on-surface cursor-pointer" for="remember-me">
                            <?php _e('Remember me', 'crispy-chicken'); ?>
                        </label>
                    </div>
                    <div class="text-sm">
                        <a class="font-label-sm text-label-sm text-primary hover:text-primary-container font-medium transition-colors" href="<?php echo esc_url(wp_lostpassword_url()); ?>">
                            <?php _e('Forgot Password?', 'crispy-chicken'); ?>
                        </a>
                    </div>
                </div>

                <div class="pt-stack-sm">
                    <button class="group relative w-full flex justify-center py-3 px-4 border border-transparent font-label-bold text-label-bold rounded-lg text-on-primary bg-primary hover:bg-primary-container focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary shadow-[0_4px_12px_rgba(211,47,47,0.2)] hover:shadow-[0_6px_16px_rgba(211,47,47,0.3)] transition-all duration-200 active:scale-[0.98]" type="submit">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <span class="material-symbols-outlined text-primary-fixed group-hover:text-white transition-colors">login</span>
                        </span>
                        <?php _e('Sign In', 'crispy-chicken'); ?>
                    </button>
                </div>
            </form>

            <div class="mt-stack-lg text-center">
                <p class="font-body-md text-body-md text-secondary">
                    <?php _e('New to Crispy Chicken?', 'crispy-chicken'); ?>
                    <a class="font-label-bold text-label-bold text-primary hover:text-primary-container transition-colors ml-1" href="<?php echo esc_url($cadastro_url); ?>">
                        <?php _e('Sign up here', 'crispy-chicken'); ?>
                    </a>
                </p>
            </div>
        </div>
    </main>
</div>

<?php
get_footer();
