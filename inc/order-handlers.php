<?php
/**
 * Order Handlers (Creation and Management of Fake Orders) - English
 *
 * @package CrispyChicken
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * AJAX Endpoint for Fake Order Creation
 */
function crispy_ajax_create_order_handler() {
    check_ajax_referer('crispy_order_nonce', 'nonce');

    // Customer Information
    $nome        = sanitize_text_field($_POST['nome'] ?? '');
    $telefone    = sanitize_text_field($_POST['telefone'] ?? '');
    $cep         = sanitize_text_field($_POST['cep'] ?? '');
    $endereco    = sanitize_text_field($_POST['endereco'] ?? '');
    $numero      = sanitize_text_field($_POST['numero'] ?? '');
    $complemento = sanitize_text_field($_POST['complemento'] ?? '');

    // Delivery & Payment Method
    $delivery_method = sanitize_text_field($_POST['delivery_method'] ?? 'standard');
    $payment_method  = sanitize_text_field($_POST['payment_method'] ?? 'credit');

    // Cart Items
    $items_raw = $_POST['items'] ?? '[]';
    $items     = json_decode(stripslashes($items_raw), true);

    if (empty($nome) || empty($endereco) || empty($numero)) {
        wp_send_json_error(['message' => __('Please fill in all required delivery fields (Name, Address, and Number).', 'crispy-chicken')]);
    }

    if (empty($items) || !is_array($items)) {
        wp_send_json_error(['message' => __('Your cart is empty. Please add items before placing your order.', 'crispy-chicken')]);
    }

    // Calculate Subtotal
    $subtotal = 0;
    $sanitized_items = [];
    foreach ($items as $item) {
        $price = (float)($item['price'] ?? 0);
        $qty   = (int)($item['quantity'] ?? 1);
        $subtotal += ($price * $qty);

        $sanitized_items[] = [
            'id'       => sanitize_text_field($item['id'] ?? ''),
            'title'    => sanitize_text_field($item['title'] ?? ''),
            'price'    => $price,
            'quantity' => $qty,
            'image'    => esc_url_raw($item['image'] ?? ''),
        ];
    }

    // Calculate Delivery Fee
    $taxa_entrega = ($delivery_method === 'fast') ? 9.90 : 5.90;
    $total = $subtotal + $taxa_entrega;

    // Format Full Address
    $full_address = sprintf(
        "%s, %s%s - ZIP: %s",
        $endereco,
        $numero,
        $complemento ? " ($complemento)" : '',
        $cep ?: 'N/A'
    );

    // Map Payment Method Label
    $payment_labels = [
        'credit' => 'Credit Card',
        'pix'    => 'PIX Instant',
        'cash'   => 'Cash on Delivery',
    ];
    $payment_label = $payment_labels[$payment_method] ?? ucfirst($payment_method);

    // Random Order Code
    $order_num = 'CC-' . strtoupper(wp_generate_password(5, false, false));

    // User Data
    $user_id    = is_user_logged_in() ? get_current_user_id() : 0;
    $user_email = is_user_logged_in() ? wp_get_current_user()->user_email : sanitize_email($_POST['email'] ?? 'customer@crispychicken.local');

    // Create Order Post
    $post_id = wp_insert_post([
        'post_title'   => sprintf(__('Order #%s - %s', 'crispy-chicken'), $order_num, $nome),
        'post_type'    => 'pedido',
        'post_status'  => 'publish',
    ]);

    if (is_wp_error($post_id)) {
        wp_send_json_error(['message' => __('Error registering order in the database. Please try again.', 'crispy-chicken')]);
    }

    // Save Order Metadata
    update_post_meta($post_id, '_numero_pedido', $order_num);
    update_post_meta($post_id, '_status_pedido', 'recebido');
    update_post_meta($post_id, '_cliente_nome', $nome);
    update_post_meta($post_id, '_cliente_email', $user_email);
    update_post_meta($post_id, '_cliente_telefone', $telefone);
    update_post_meta($post_id, '_endereco_entrega', $full_address);
    update_post_meta($post_id, '_forma_pagamento', $payment_label);
    update_post_meta($post_id, '_metodo_entrega', $delivery_method === 'fast' ? 'Express (15-25 min)' : 'Standard (30-45 min)');
    update_post_meta($post_id, '_itens_pedido', wp_json_encode($sanitized_items));
    update_post_meta($post_id, '_subtotal', number_format($subtotal, 2, '.', ''));
    update_post_meta($post_id, '_taxa_entrega', number_format($taxa_entrega, 2, '.', ''));
    update_post_meta($post_id, '_total', number_format($total, 2, '.', ''));
    update_post_meta($post_id, '_usuario_id', $user_id);

    $redirect_url = add_query_arg(['order_id' => $post_id], home_url('/processando-pedido/'));

    wp_send_json_success([
        'order_id'     => $post_id,
        'order_num'    => $order_num,
        'message'      => __('Order placed successfully!', 'crispy-chicken'),
        'redirect_url' => $redirect_url,
    ]);
}
add_action('wp_ajax_nopriv_crispy_create_order', 'crispy_ajax_create_order_handler');
add_action('wp_ajax_crispy_create_order', 'crispy_ajax_create_order_handler');
