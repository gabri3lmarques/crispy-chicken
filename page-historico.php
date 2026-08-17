<?php
/**
 * Template Name: Order History (English)
 *
 * @package CrispyChicken
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$is_logged = is_user_logged_in();
$current_user = wp_get_current_user();
$login_url = home_url('/login/');
$cardapio_url = home_url('/cardapio/');

$orders = [];
if ($is_logged) {
    $orders = get_posts([
        'post_type'      => 'pedido',
        'posts_per_page' => 20,
        'post_status'    => 'publish',
        'meta_query'     => [
            'relation' => 'OR',
            [
                'key'     => '_usuario_id',
                'value'   => $current_user->ID,
                'compare' => '=',
            ],
            [
                'key'     => '_cliente_email',
                'value'   => $current_user->user_email,
                'compare' => '=',
            ],
        ],
    ]);
}
?>

<main class="flex-grow w-full max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-stack-lg md:py-[64px] min-h-[calc(100vh-200px)]">
    <!-- Page Header -->
    <div class="mb-stack-lg border-b border-surface-variant pb-stack-md flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="font-headline-xl text-headline-lg-mobile md:text-headline-xl font-extrabold text-on-surface">
                <?php _e('Order History', 'crispy-chicken'); ?>
            </h1>
            <p class="font-body-lg text-body-lg text-on-surface-variant mt-1">
                <?php if ($is_logged) : ?>
                    <?php printf(__('Hello, %s! Track and reorder your past favorites.', 'crispy-chicken'), '<strong>' . esc_html($current_user->display_name) . '</strong>'); ?>
                <?php else : ?>
                    <?php _e('View and reorder your past favorites.', 'crispy-chicken'); ?>
                <?php endif; ?>
            </p>
        </div>

        <?php if ($is_logged) : ?>
            <a href="<?php echo esc_url(wp_logout_url(home_url())); ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg border border-outline-variant text-sm font-label-bold text-on-surface-variant hover:border-primary hover:text-primary transition-colors self-start md:self-auto">
                <span class="material-symbols-outlined text-[18px]">logout</span>
                <span><?php _e('Log Out', 'crispy-chicken'); ?></span>
            </a>
        <?php endif; ?>
    </div>

    <?php if (!$is_logged) : ?>
        <!-- Unauthenticated User -->
        <div class="bg-surface-container-low rounded-2xl p-8 md:p-12 text-center max-w-lg mx-auto border border-outline-variant ambient-shadow">
            <div class="w-20 h-20 bg-primary/10 text-primary rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="material-symbols-outlined text-4xl" style="font-variation-settings: 'FILL' 1;">account_circle</span>
            </div>
            <h2 class="font-headline-md text-headline-md text-on-surface mb-2"><?php _e('Access Your Account', 'crispy-chicken'); ?></h2>
            <p class="text-on-surface-variant mb-6"><?php _e('Sign in to view your past orders, track live deliveries, and reorder with one click.', 'crispy-chicken'); ?></p>
            <div class="flex flex-col sm:flex-row justify-center gap-3">
                <a href="<?php echo esc_url($login_url); ?>" class="bg-primary text-on-primary font-label-bold px-6 py-3 rounded-full hover:bg-primary-container transition-colors shadow-sm">
                    <?php _e('Sign In', 'crispy-chicken'); ?>
                </a>
                <a href="<?php echo esc_url(home_url('/cadastro/')); ?>" class="bg-surface border border-outline-variant font-label-bold px-6 py-3 rounded-full hover:border-primary hover:text-primary transition-colors">
                    <?php _e('Create Account', 'crispy-chicken'); ?>
                </a>
            </div>
        </div>

    <?php elseif (empty($orders)) : ?>
        <!-- No Orders Found -->
        <div class="bg-surface-container-low rounded-2xl p-8 md:p-12 text-center max-w-lg mx-auto border border-outline-variant ambient-shadow">
            <div class="w-20 h-20 bg-primary/10 text-primary rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="material-symbols-outlined text-4xl" style="font-variation-settings: 'FILL' 0;">receipt_long</span>
            </div>
            <h2 class="font-headline-md text-headline-md text-on-surface mb-2"><?php _e('No orders yet', 'crispy-chicken'); ?></h2>
            <p class="text-on-surface-variant mb-6"><?php _e("You haven't placed any orders yet. How about trying our crispy fried chicken buckets today?", 'crispy-chicken'); ?></p>
            <a href="<?php echo esc_url($cardapio_url); ?>" class="inline-flex items-center gap-2 bg-primary text-on-primary font-label-bold px-8 py-3.5 rounded-full hover:bg-primary-container transition-colors shadow-sm">
                <span><?php _e('Explore Menu', 'crispy-chicken'); ?></span>
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
        </div>

    <?php else : ?>
        <!-- Orders List -->
        <div class="grid grid-cols-1 gap-gutter">
            <?php foreach ($orders as $order) : ?>
                <?php
                $status       = get_post_meta($order->ID, '_status_pedido', true) ?: 'recebido';
                $total        = get_post_meta($order->ID, '_total', true) ?: 0;
                $taxa         = get_post_meta($order->ID, '_taxa_entrega', true) ?: 0;
                $subtotal     = get_post_meta($order->ID, '_subtotal', true) ?: 0;
                $pagamento    = get_post_meta($order->ID, '_forma_pagamento', true);
                $endereco     = get_post_meta($order->ID, '_endereco_entrega', true);
                $itens_json   = get_post_meta($order->ID, '_itens_pedido', true);
                $itens        = json_decode($itens_json, true) ?: [];
                $date_fmt     = get_the_date('M d, Y - H:i', $order->ID);

                // Status visual configuration
                $status_config = [
                    'recebido'   => ['label' => __('Received', 'crispy-chicken'), 'icon' => 'schedule', 'bg' => 'bg-amber-100', 'text' => 'text-amber-800'],
                    'preparando' => ['label' => __('In Kitchen', 'crispy-chicken'), 'icon' => 'soup_kitchen', 'bg' => 'bg-orange-100', 'text' => 'text-orange-800'],
                    'em_rota'    => ['label' => __('On the Way', 'crispy-chicken'), 'icon' => 'two_wheeler', 'bg' => 'bg-blue-100', 'text' => 'text-blue-800'],
                    'entregue'   => ['label' => __('Delivered', 'crispy-chicken'), 'icon' => 'check_circle', 'bg' => 'bg-green-100', 'text' => 'text-green-800'],
                    'cancelado'  => ['label' => __('Cancelled', 'crispy-chicken'), 'icon' => 'cancel', 'bg' => 'bg-red-100', 'text' => 'text-red-800'],
                ];
                $st = $status_config[$status] ?? ['label' => ucfirst($status), 'icon' => 'info', 'bg' => 'bg-gray-100', 'text' => 'text-gray-800'];
                ?>

                <article class="bg-surface-bright rounded-xl border border-surface-variant overflow-hidden shadow-[0_4px_12px_rgba(0,0,0,0.03)] hover:border-primary/40 transition-colors">
                    <!-- Card Header -->
                    <div class="p-5 md:p-6 bg-surface-container-lowest border-b border-surface-variant/50 flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-primary/10 text-primary rounded-xl flex items-center justify-center font-black text-xl">
                                🍗
                            </div>
                            <div>
                                <h3 class="font-headline-md text-headline-md text-on-surface">
                                    <?php echo esc_html($order->post_title); ?>
                                </h3>
                                <p class="font-body-md text-xs text-on-surface-variant"><?php echo esc_html($date_fmt); ?></p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-label-bold <?php echo esc_attr($st['bg'] . ' ' . $st['text']); ?>">
                                <span class="material-symbols-outlined text-[16px]"><?php echo esc_html($st['icon']); ?></span>
                                <span><?php echo esc_html($st['label']); ?></span>
                            </span>
                            <span class="font-headline-md text-headline-md text-primary font-extrabold">
                                $<?php echo number_format((float)$total, 2); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Order Details -->
                    <div class="p-5 md:p-6">
                        <h4 class="font-label-bold text-xs uppercase tracking-wider text-secondary mb-3"><?php _e('Order Items', 'crispy-chicken'); ?></h4>
                        <div class="space-y-3 mb-4">
                            <?php foreach ($itens as $item) : ?>
                                <div class="flex items-center justify-between gap-4 py-2 border-b border-surface-variant/30 last:border-0">
                                    <div class="flex items-center gap-3">
                                        <?php if (!empty($item['image'])) : ?>
                                            <img src="<?php echo esc_url($item['image']); ?>" alt="<?php echo esc_attr($item['title']); ?>" class="w-12 h-12 rounded-lg object-cover bg-surface-container">
                                        <?php endif; ?>
                                        <div>
                                            <p class="font-label-bold text-on-surface text-sm"><?php echo esc_html($item['title'] ?? 'Item'); ?></p>
                                            <p class="text-xs text-on-surface-variant"><?php echo (int)($item['quantity'] ?? 1); ?>x ($<?php echo number_format((float)($item['price'] ?? 0), 2); ?>)</p>
                                        </div>
                                    </div>
                                    <span class="font-label-bold text-sm text-on-surface">
                                        $<?php echo number_format((float)($item['price'] ?? 0) * (int)($item['quantity'] ?? 1), 2); ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Card Footer with Actions -->
                        <div class="pt-4 border-t border-surface-variant/50 flex flex-wrap items-center justify-between gap-4 text-xs text-secondary">
                            <div>
                                <span><strong><?php _e('Payment:', 'crispy-chicken'); ?></strong> <?php echo esc_html($pagamento ?: '—'); ?></span>
                                <?php if ($endereco) : ?>
                                    <span class="ml-3"><strong><?php _e('Delivery:', 'crispy-chicken'); ?></strong> <?php echo esc_html($endereco); ?></span>
                                <?php endif; ?>
                            </div>

                            <!-- Reorder Button -->
                            <button 
                                type="button"
                                data-reorder-items='<?php echo esc_attr(wp_json_encode($itens)); ?>'
                                class="btn-reorder inline-flex items-center gap-1.5 px-4 py-2 bg-primary text-on-primary font-label-bold text-xs rounded-full hover:bg-primary-container transition-colors shadow-sm active:scale-95">
                                <span class="material-symbols-outlined text-[16px]">replay</span>
                                <span><?php _e('Reorder', 'crispy-chicken'); ?></span>
                            </button>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.btn-reorder').forEach(btn => {
        btn.addEventListener('click', () => {
            const raw = btn.dataset.reorderItems;
            if (!raw) return;
            try {
                const items = JSON.parse(raw);
                if (Array.isArray(items) && items.length && window.CrispyCart) {
                    items.forEach(item => {
                        window.CrispyCart.addItem(item);
                    });
                    window.location.href = '<?php echo esc_url(home_url('/checkout/')); ?>';
                }
            } catch (e) {
                console.error('Error reordering items:', e);
            }
        });
    });
});
</script>

<?php
get_footer();
