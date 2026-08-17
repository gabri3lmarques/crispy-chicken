<?php
/**
 * Template Name: Checkout (English with Read-Only Fake Data)
 *
 * @package CrispyChicken
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$cardapio_url = home_url('/cardapio/');

// Pre-filled Fake Delivery Data (Read-only for demo)
$fake_name        = 'John Doe';
$fake_phone       = '(555) 839-2001';
$fake_cep         = '90210';
$fake_address     = '742 Evergreen Terrace';
$fake_number      = '100';
$fake_complement  = 'Apt 4B';
?>

<main id="checkout-main" class="flex-grow min-h-[calc(100vh-140px)] bg-background">
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-stack-lg">
        
        <!-- Page Header -->
        <div class="mb-stack-lg border-b border-surface-variant pb-stack-md flex items-center justify-between">
            <div>
                <h1 class="font-headline-lg md:font-headline-xl text-headline-lg md:text-headline-xl text-on-surface">
                    <?php _e('Checkout', 'crispy-chicken'); ?>
                </h1>
                <p class="font-body-md text-sm text-secondary mt-1">
                    <?php _e('Review your order and simulated delivery details.', 'crispy-chicken'); ?>
                </p>
            </div>
            <a href="<?php echo esc_url($cardapio_url); ?>" class="text-sm font-label-bold text-primary hover:underline flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                <span><?php _e('Continue Shopping', 'crispy-chicken'); ?></span>
            </a>
        </div>

        <!-- Feedback Alert -->
        <div id="checkout-feedback" class="hidden"></div>

        <form id="checkout-form" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter" method="POST">
            
            <!-- Left Column: Forms and Options -->
            <div class="lg:col-span-7 xl:col-span-8 flex flex-col gap-stack-lg">
                
                <!-- 1. Delivery Information (Pre-filled Fake Data / Read-Only) -->
                <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-stack-md md:p-gutter shadow-[0_4px_12px_rgba(0,0,0,0.02)]">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-stack-md">
                        <div class="flex items-center gap-stack-sm">
                            <div class="w-8 h-8 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center font-label-bold text-label-bold">1</div>
                            <h2 class="font-headline-md text-headline-md text-on-surface"><?php _e('Delivery Information', 'crispy-chicken'); ?></h2>
                        </div>
                        <span class="inline-flex items-center gap-1.5 text-xs px-3 py-1 rounded-full bg-primary/10 text-primary font-label-bold border border-primary/20">
                            <span class="material-symbols-outlined text-[14px]">lock</span>
                            <span><?php _e('Pre-filled Demo Profile', 'crispy-chicken'); ?></span>
                        </span>
                    </div>

                    <div class="flex flex-col gap-stack-md">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-stack-md">
                            <div class="flex flex-col gap-1">
                                <label class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1" for="nome">
                                    <span><?php _e('Full Name', 'crispy-chicken'); ?></span>
                                    <span class="text-xs text-secondary">(Locked)</span>
                                </label>
                                <input class="bg-surface-container-low border-0 border-b-2 border-outline-variant focus:border-outline-variant focus:ring-0 px-4 py-3 rounded-t-DEFAULT font-body-md text-on-surface cursor-not-allowed opacity-90 select-none" id="nome" name="nome" value="<?php echo esc_attr($fake_name); ?>" readonly type="text">
                            </div>
                            <div class="flex flex-col gap-1">
                                <label class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1" for="telefone">
                                    <span><?php _e('Phone', 'crispy-chicken'); ?></span>
                                    <span class="text-xs text-secondary">(Locked)</span>
                                </label>
                                <input class="bg-surface-container-low border-0 border-b-2 border-outline-variant focus:border-outline-variant focus:ring-0 px-4 py-3 rounded-t-DEFAULT font-body-md text-on-surface cursor-not-allowed opacity-90 select-none" id="telefone" name="telefone" value="<?php echo esc_attr($fake_phone); ?>" readonly type="tel">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-stack-md">
                            <div class="flex flex-col gap-1">
                                <label class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1" for="cep">
                                    <span><?php _e('ZIP Code', 'crispy-chicken'); ?></span>
                                    <span class="text-xs text-secondary">(Locked)</span>
                                </label>
                                <input class="bg-surface-container-low border-0 border-b-2 border-outline-variant focus:border-outline-variant focus:ring-0 px-4 py-3 rounded-t-DEFAULT font-body-md text-on-surface cursor-not-allowed opacity-90 select-none" id="cep" name="cep" value="<?php echo esc_attr($fake_cep); ?>" readonly type="text">
                            </div>
                            <div class="flex flex-col gap-1 md:col-span-2">
                                <label class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1" for="endereco">
                                    <span><?php _e('Address', 'crispy-chicken'); ?></span>
                                    <span class="text-xs text-secondary">(Locked)</span>
                                </label>
                                <input class="bg-surface-container-low border-0 border-b-2 border-outline-variant focus:border-outline-variant focus:ring-0 px-4 py-3 rounded-t-DEFAULT font-body-md text-on-surface cursor-not-allowed opacity-90 select-none" id="endereco" name="endereco" value="<?php echo esc_attr($fake_address); ?>" readonly type="text">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-stack-md">
                            <div class="flex flex-col gap-1">
                                <label class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1" for="numero">
                                    <span><?php _e('Number', 'crispy-chicken'); ?></span>
                                    <span class="text-xs text-secondary">(Locked)</span>
                                </label>
                                <input class="bg-surface-container-low border-0 border-b-2 border-outline-variant focus:border-outline-variant focus:ring-0 px-4 py-3 rounded-t-DEFAULT font-body-md text-on-surface cursor-not-allowed opacity-90 select-none" id="numero" name="numero" value="<?php echo esc_attr($fake_number); ?>" readonly type="text">
                            </div>
                            <div class="flex flex-col gap-1">
                                <label class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1" for="complemento">
                                    <span><?php _e('Complement', 'crispy-chicken'); ?></span>
                                    <span class="text-xs text-secondary">(Locked)</span>
                                </label>
                                <input class="bg-surface-container-low border-0 border-b-2 border-outline-variant focus:border-outline-variant focus:ring-0 px-4 py-3 rounded-t-DEFAULT font-body-md text-on-surface cursor-not-allowed opacity-90 select-none" id="complemento" name="complemento" value="<?php echo esc_attr($fake_complement); ?>" readonly type="text">
                            </div>
                        </div>
                    </div>
                </section>

                <!-- 2. Delivery Method -->
                <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-stack-md md:p-gutter shadow-[0_4px_12px_rgba(0,0,0,0.02)]">
                    <div class="flex items-center gap-stack-sm mb-stack-md">
                        <div class="w-8 h-8 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center font-label-bold text-label-bold">2</div>
                        <h2 class="font-headline-md text-headline-md text-on-surface"><?php _e('Delivery Method', 'crispy-chicken'); ?></h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-stack-md">
                        <!-- Standard -->
                        <label class="relative flex flex-col p-4 border-2 border-primary rounded-lg cursor-pointer bg-surface-container-low transition-all">
                            <input checked="" class="peer sr-only" name="delivery_method" type="radio" value="standard">
                            <div class="flex justify-between items-center mb-2">
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-primary">two_wheeler</span>
                                    <span class="font-label-bold text-label-bold text-on-surface"><?php _e('Standard', 'crispy-chicken'); ?></span>
                                </div>
                                <span class="font-label-bold text-label-bold text-on-surface">$5.90</span>
                            </div>
                            <span class="font-body-md text-body-md text-on-surface-variant text-sm"><?php _e('30-45 min', 'crispy-chicken'); ?></span>
                        </label>

                        <!-- Express -->
                        <label class="relative flex flex-col p-4 border-2 border-surface-variant rounded-lg cursor-pointer hover:bg-surface-container-low transition-all">
                            <input class="peer sr-only" name="delivery_method" type="radio" value="fast">
                            <div class="flex justify-between items-center mb-2">
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-on-surface-variant">bolt</span>
                                    <span class="font-label-bold text-label-bold text-on-surface"><?php _e('Express', 'crispy-chicken'); ?></span>
                                </div>
                                <span class="font-label-bold text-label-bold text-on-surface">$9.90</span>
                            </div>
                            <span class="font-body-md text-body-md text-on-surface-variant text-sm"><?php _e('15-25 min', 'crispy-chicken'); ?></span>
                        </label>
                    </div>
                </section>

                <!-- 3. Payment Method -->
                <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-stack-md md:p-gutter shadow-[0_4px_12px_rgba(0,0,0,0.02)]">
                    <div class="flex items-center gap-stack-sm mb-stack-md">
                        <div class="w-8 h-8 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center font-label-bold text-label-bold">3</div>
                        <h2 class="font-headline-md text-headline-md text-on-surface"><?php _e('Payment', 'crispy-chicken'); ?></h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-stack-md">
                        <!-- Credit Card -->
                        <label class="flex flex-col items-center justify-center p-4 border-2 border-primary rounded-lg cursor-pointer bg-surface-container-low gap-2 transition-all">
                            <input checked="" class="peer sr-only" name="payment_method" type="radio" value="credit">
                            <span class="material-symbols-outlined text-primary text-3xl">credit_card</span>
                            <span class="font-label-bold text-label-bold text-on-surface text-center"><?php _e('Credit Card', 'crispy-chicken'); ?></span>
                        </label>

                        <!-- PIX -->
                        <label class="flex flex-col items-center justify-center p-4 border-2 border-surface-variant rounded-lg cursor-pointer hover:bg-surface-container-low gap-2 transition-all">
                            <input class="peer sr-only" name="payment_method" type="radio" value="pix">
                            <span class="material-symbols-outlined text-on-surface-variant text-3xl">qr_code</span>
                            <span class="font-label-bold text-label-bold text-on-surface text-center"><?php _e('PIX', 'crispy-chicken'); ?></span>
                        </label>

                        <!-- Cash -->
                        <label class="flex flex-col items-center justify-center p-4 border-2 border-surface-variant rounded-lg cursor-pointer hover:bg-surface-container-low gap-2 transition-all">
                            <input class="peer sr-only" name="payment_method" type="radio" value="cash">
                            <span class="material-symbols-outlined text-on-surface-variant text-3xl">payments</span>
                            <span class="font-label-bold text-label-bold text-on-surface text-center"><?php _e('Cash on Delivery', 'crispy-chicken'); ?></span>
                        </label>
                    </div>

                    <!-- Dummy Credit Card Fields (Read-only simulation) -->
                    <div id="credit-card-fields" class="mt-stack-md pt-stack-md border-t border-dashed border-outline-variant">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-stack-md">
                            <div class="flex flex-col gap-1 md:col-span-2">
                                <label class="font-label-sm text-label-sm text-on-surface-variant"><?php _e('Card Number', 'crispy-chicken'); ?></label>
                                <input class="bg-surface-container-low border-0 border-b-2 border-outline-variant focus:ring-0 px-4 py-3 rounded-t-DEFAULT font-body-md text-on-surface opacity-90" value="4242 •••• •••• 4242" readonly type="text">
                            </div>
                            <div class="flex flex-col gap-1">
                                <label class="font-label-sm text-label-sm text-on-surface-variant"><?php _e('Expiry Date', 'crispy-chicken'); ?></label>
                                <input class="bg-surface-container-low border-0 border-b-2 border-outline-variant focus:ring-0 px-4 py-3 rounded-t-DEFAULT font-body-md text-on-surface opacity-90" value="12/28" readonly type="text">
                            </div>
                            <div class="flex flex-col gap-1">
                                <label class="font-label-sm text-label-sm text-on-surface-variant"><?php _e('CVV', 'crispy-chicken'); ?></label>
                                <input class="bg-surface-container-low border-0 border-b-2 border-outline-variant focus:ring-0 px-4 py-3 rounded-t-DEFAULT font-body-md text-on-surface opacity-90" value="888" readonly type="text">
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <!-- Right Column: Order Summary (Dynamic Cart) -->
            <div class="lg:col-span-5 xl:col-span-4">
                <div class="bg-surface-container-lowest rounded-xl border border-outline-variant p-stack-md md:p-gutter shadow-[0_4px_12px_rgba(0,0,0,0.02)] sticky top-28">
                    <h2 class="font-headline-md text-headline-md text-on-surface mb-stack-md"><?php _e('Your Order', 'crispy-chicken'); ?></h2>

                    <!-- Dynamic Items List -->
                    <div id="checkout-items-container" class="flex flex-col gap-stack-sm mb-stack-md max-h-[380px] overflow-y-auto pr-1"></div>

                    <!-- Empty Cart Notice -->
                    <div id="checkout-empty-notice" class="hidden text-center py-6">
                        <span class="material-symbols-outlined text-4xl text-on-surface-variant mb-2" style="font-variation-settings: 'FILL' 0;">shopping_basket</span>
                        <p class="font-body-md text-sm text-on-surface-variant"><?php _e('Your cart is empty.', 'crispy-chicken'); ?></p>
                        <a href="<?php echo esc_url($cardapio_url); ?>" class="inline-block mt-3 text-primary font-label-bold text-sm hover:underline">
                            <?php _e('Explore Menu', 'crispy-chicken'); ?> &rarr;
                        </a>
                    </div>

                    <!-- Totals -->
                    <div class="flex flex-col gap-2 mb-stack-lg border-t border-dashed border-outline-variant pt-4">
                        <div class="flex justify-between items-center text-on-surface-variant font-body-md text-sm">
                            <span><?php _e('Subtotal', 'crispy-chicken'); ?></span>
                            <span id="checkout-subtotal">$0.00</span>
                        </div>
                        <div class="flex justify-between items-center text-on-surface-variant font-body-md text-sm">
                            <span><?php _e('Delivery Fee', 'crispy-chicken'); ?></span>
                            <span id="checkout-delivery-fee">$5.90</span>
                        </div>
                        <div class="flex justify-between items-center mt-2 pt-2 border-t border-outline-variant">
                            <span class="font-headline-md text-headline-md text-on-surface"><?php _e('Total', 'crispy-chicken'); ?></span>
                            <span id="checkout-total" class="font-headline-md text-headline-md text-primary font-black">$0.00</span>
                        </div>
                    </div>

                    <!-- Submit Action Button -->
                    <button id="btn-submit-order" class="w-full bg-primary text-on-primary font-label-bold text-label-bold py-4 rounded-lg shadow-[0_4px_12px_rgba(211,47,47,0.25)] hover:bg-primary-container transition-all flex items-center justify-center gap-2 active:scale-95 disabled:opacity-50 disabled:pointer-events-none" type="submit">
                        <span><?php _e('Place Order', 'crispy-chicken'); ?></span>
                        <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">arrow_forward</span>
                    </button>
                </div>
            </div>

        </form>
    </div>
</main>

<?php
get_footer();
