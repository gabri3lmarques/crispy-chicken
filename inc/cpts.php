<?php
/**
 * Custom Post Types Registration (Pratos & Pedidos)
 *
 * @package CrispyChicken
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Registrar Custom Post Type: 'prato'
 */
function crispy_chicken_register_cpt_prato() {
    $labels = [
        'name'               => _x('Pratos / Cardápio', 'post type general name', 'crispy-chicken'),
        'singular_name'      => _x('Prato', 'post type singular name', 'crispy-chicken'),
        'menu_name'          => _x('Cardápio', 'admin menu', 'crispy-chicken'),
        'name_admin_bar'     => _x('Prato', 'add new on admin bar', 'crispy-chicken'),
        'add_new'            => _x('Adicionar Novo Prato', 'prato', 'crispy-chicken'),
        'add_new_item'       => __('Adicionar Novo Prato ao Cardápio', 'crispy-chicken'),
        'new_item'           => __('Novo Prato', 'crispy-chicken'),
        'edit_item'          => __('Editar Prato', 'crispy-chicken'),
        'view_item'          => __('Visualizar Prato', 'crispy-chicken'),
        'all_items'          => __('Todos os Pratos', 'crispy-chicken'),
        'search_items'       => __('Buscar Pratos', 'crispy-chicken'),
        'not_found'          => __('Nenhum prato encontrado.', 'crispy-chicken'),
        'not_found_in_trash' => __('Nenhum prato na lixeira.', 'crispy-chicken'),
    ];

    $args = [
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => ['slug' => 'cardapio-item'],
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-food',
        'supports'           => ['title', 'editor', 'thumbnail', 'excerpt'],
        'show_in_rest'       => true,
    ];

    register_post_type('prato', $args);
}
add_action('init', 'crispy_chicken_register_cpt_prato');

/**
 * Registrar Custom Post Type: 'pedido'
 */
function crispy_chicken_register_cpt_pedido() {
    $labels = [
        'name'               => _x('Pedidos', 'post type general name', 'crispy-chicken'),
        'singular_name'      => _x('Pedido', 'post type singular name', 'crispy-chicken'),
        'menu_name'          => _x('Pedidos', 'admin menu', 'crispy-chicken'),
        'name_admin_bar'     => _x('Pedido', 'add new on admin bar', 'crispy-chicken'),
        'add_new'            => _x('Criar Pedido Manual', 'pedido', 'crispy-chicken'),
        'add_new_item'       => __('Criar Novo Pedido', 'crispy-chicken'),
        'new_item'           => __('Novo Pedido', 'crispy-chicken'),
        'edit_item'          => __('Detalhes do Pedido', 'crispy-chicken'),
        'view_item'          => __('Visualizar Pedido', 'crispy-chicken'),
        'all_items'          => __('Todos os Pedidos', 'crispy-chicken'),
        'search_items'       => __('Buscar Pedidos', 'crispy-chicken'),
        'not_found'          => __('Nenhum pedido encontrado.', 'crispy-chicken'),
        'not_found_in_trash' => __('Nenhum pedido na lixeira.', 'crispy-chicken'),
    ];

    $args = [
        'labels'             => $labels,
        'public'             => false,
        'publicly_queryable' => false,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => false,
        'capability_type'    => 'post',
        'has_archive'        => false,
        'hierarchical'       => false,
        'menu_position'      => 6,
        'menu_icon'          => 'dashicons-clipboard',
        'supports'           => ['title'],
        'show_in_rest'       => false,
    ];

    register_post_type('pedido', $args);
}
add_action('init', 'crispy_chicken_register_cpt_pedido');

/**
 * =========================================================================
 * META BOXES PARA O CPT 'PRATO'
 * =========================================================================
 */
function crispy_chicken_add_prato_metaboxes() {
    add_meta_box(
        'crispy_prato_detalhes',
        __('Informações do Prato', 'crispy-chicken'),
        'crispy_chicken_render_prato_metabox',
        'prato',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'crispy_chicken_add_prato_metaboxes');

function crispy_chicken_render_prato_metabox($post) {
    wp_nonce_field('crispy_prato_metabox_nonce', 'crispy_prato_nonce');

    $preco         = get_post_meta($post->ID, '_preco', true);
    $badge         = get_post_meta($post->ID, '_badge', true);
    $bento_span    = get_post_meta($post->ID, '_bento_span', true);
    $itens_incluso = get_post_meta($post->ID, '_itens_incluso', true);
    ?>
    <table class="form-table">
        <tr>
            <th><label for="prato_preco"><?php _e('Preço (R$ ou $):', 'crispy-chicken'); ?></label></th>
            <td>
                <input type="number" step="0.01" min="0" id="prato_preco" name="prato_preco" value="<?php echo esc_attr($preco); ?>" class="regular-text" placeholder="Ex: 24.99" required>
                <p class="description"><?php _e('Valor numérico do item (ex: 24.99).', 'crispy-chicken'); ?></p>
            </td>
        </tr>
        <tr>
            <th><label for="prato_badge"><?php _e('Badge / Selo em Destaque:', 'crispy-chicken'); ?></label></th>
            <td>
                <input type="text" id="prato_badge" name="prato_badge" value="<?php echo esc_attr($badge); ?>" class="regular-text" placeholder="Ex: Popular, Mais Vendido, Novo, Hot & Fresh">
                <p class="description"><?php _e('Texto que aparece em destaque sobre a imagem do card.', 'crispy-chicken'); ?></p>
            </td>
        </tr>
        <tr>
            <th><label for="prato_bento_span"><?php _e('Tamanho no Grid (Bento Layout):', 'crispy-chicken'); ?></label></th>
            <td>
                <select id="prato_bento_span" name="prato_bento_span">
                    <option value="normal" <?php selected($bento_span, 'normal'); ?>><?php _e('Normal (1 Coluna)', 'crispy-chicken'); ?></option>
                    <option value="destaque" <?php selected($bento_span, 'destaque'); ?>><?php _e('Destaque Grande (2 Colunas / Baldes)', 'crispy-chicken'); ?></option>
                </select>
                <p class="description"><?php _e('Escolha "Destaque Grande" para itens como Balde Família que ocupam mais espaço no layout.', 'crispy-chicken'); ?></p>
            </td>
        </tr>
        <tr>
            <th><label for="prato_itens_incluso"><?php _e('Resumo dos Itens Inclusos:', 'crispy-chicken'); ?></label></th>
            <td>
                <input type="text" id="prato_itens_incluso" name="prato_itens_incluso" value="<?php echo esc_attr($itens_incluso); ?>" class="large-text" placeholder="Ex: 12 pedaços suculentos + 2 acompanhamentos à escolha">
                <p class="description"><?php _e('Pequena frase descritiva exibida logo abaixo do título.', 'crispy-chicken'); ?></p>
            </td>
        </tr>
    </table>
    <?php
}

function crispy_chicken_save_prato_meta($post_id) {
    if (!isset($_POST['crispy_prato_nonce']) || !wp_verify_nonce($_POST['crispy_prato_nonce'], 'crispy_prato_metabox_nonce')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['prato_preco'])) {
        update_post_meta($post_id, '_preco', sanitize_text_field($_POST['prato_preco']));
    }

    if (isset($_POST['prato_badge'])) {
        update_post_meta($post_id, '_badge', sanitize_text_field($_POST['prato_badge']));
    }

    if (isset($_POST['prato_bento_span'])) {
        update_post_meta($post_id, '_bento_span', sanitize_text_field($_POST['prato_bento_span']));
    }

    if (isset($_POST['prato_itens_incluso'])) {
        update_post_meta($post_id, '_itens_incluso', sanitize_text_field($_POST['prato_itens_incluso']));
    }
}
add_action('save_post_prato', 'crispy_chicken_save_prato_meta');

/**
 * Colunas customizadas na listagem de Pratos no Admin
 */
function crispy_chicken_prato_columns($columns) {
    $new_columns = [];
    $new_columns['cb']        = $columns['cb'];
    $new_columns['thumbnail'] = __('Imagem', 'crispy-chicken');
    $new_columns['title']     = __('Nome do Prato', 'crispy-chicken');
    $new_columns['preco']     = __('Preço', 'crispy-chicken');
    $new_columns['taxonomy-categoria_cardapio'] = __('Categoria', 'crispy-chicken');
    $new_columns['badge']     = __('Badge', 'crispy-chicken');
    $new_columns['date']      = $columns['date'];
    return $new_columns;
}
add_filter('manage_prato_posts_columns', 'crispy_chicken_prato_columns');

function crispy_chicken_prato_custom_column($column, $post_id) {
    switch ($column) {
        case 'thumbnail':
            if (has_post_thumbnail($post_id)) {
                echo get_the_post_thumbnail($post_id, [50, 50], ['style' => 'border-radius: 6px; object-fit: cover;']);
            } else {
                echo '—';
            }
            break;
        case 'preco':
            $preco = get_post_meta($post_id, '_preco', true);
            echo $preco ? '$' . number_format((float)$preco, 2, '.', '') : '—';
            break;
        case 'badge':
            $badge = get_post_meta($post_id, '_badge', true);
            echo $badge ? '<span style="background:#ffdad6;color:#930010;padding:2px 8px;border-radius:12px;font-weight:bold;font-size:11px;">' . esc_html($badge) . '</span>' : '—';
            break;
    }
}
add_action('manage_prato_posts_custom_column', 'crispy_chicken_prato_custom_column', 10, 2);

/**
 * =========================================================================
 * META BOXES PARA O CPT 'PEDIDO'
 * =========================================================================
 */
function crispy_chicken_add_pedido_metaboxes() {
    add_meta_box(
        'crispy_pedido_detalhes',
        __('Detalhes do Pedido', 'crispy-chicken'),
        'crispy_chicken_render_pedido_metabox',
        'pedido',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'crispy_chicken_add_pedido_metaboxes');

function crispy_chicken_render_pedido_metabox($post) {
    wp_nonce_field('crispy_pedido_metabox_nonce', 'crispy_pedido_nonce');

    $status      = get_post_meta($post->ID, '_status_pedido', true) ?: 'recebido';
    $cliente     = get_post_meta($post->ID, '_cliente_nome', true);
    $email       = get_post_meta($post->ID, '_cliente_email', true);
    $telefone    = get_post_meta($post->ID, '_cliente_telefone', true);
    $endereco    = get_post_meta($post->ID, '_endereco_entrega', true);
    $pagamento   = get_post_meta($post->ID, '_forma_pagamento', true);
    $subtotal    = get_post_meta($post->ID, '_subtotal', true);
    $taxa        = get_post_meta($post->ID, '_taxa_entrega', true);
    $total       = get_post_meta($post->ID, '_total', true);
    $itens_json  = get_post_meta($post->ID, '_itens_pedido', true);
    $itens       = json_decode($itens_json, true) ?: [];
    ?>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        <div>
            <h3>📦 Status do Pedido</h3>
            <p>
                <select name="status_pedido" style="width: 100%; padding: 8px; font-weight: bold;">
                    <option value="recebido" <?php selected($status, 'recebido'); ?>>🟡 Pedido Recebido</option>
                    <option value="preparando" <?php selected($status, 'preparando'); ?>>🔥 Em Preparo na Cozinha</option>
                    <option value="em_rota" <?php selected($status, 'em_rota'); ?>>🛵 Saiu para Entrega</option>
                    <option value="entregue" <?php selected($status, 'entregue'); ?>>✅ Pedido Entregue</option>
                    <option value="cancelado" <?php selected($status, 'cancelado'); ?>>❌ Cancelado</option>
                </select>
            </p>

            <h3>👤 Dados do Cliente</h3>
            <p><strong>Nome:</strong> <?php echo esc_html($cliente ?: '—'); ?></p>
            <p><strong>Email:</strong> <?php echo esc_html($email ?: '—'); ?></p>
            <p><strong>Telefone:</strong> <?php echo esc_html($telefone ?: '—'); ?></p>
            <p><strong>Endereço de Entrega:</strong><br><?php echo nl2br(esc_html($endereco ?: '—')); ?></p>
            <p><strong>Forma de Pagamento:</strong> <?php echo esc_html($pagamento ?: '—'); ?></p>
        </div>

        <div>
            <h3>🧾 Itens do Pedido</h3>
            <table style="width: 100%; border-collapse: collapse; text-align: left; background: #fff;">
                <thead>
                    <tr style="border-bottom: 2px solid #ddd; background: #f9f9f9;">
                        <th style="padding: 8px;">Item</th>
                        <th style="padding: 8px; text-align: center;">Qtd</th>
                        <th style="padding: 8px; text-align: right;">Unitário</th>
                        <th style="padding: 8px; text-align: right;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($itens)) : ?>
                        <?php foreach ($itens as $item) : ?>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 8px;"><?php echo esc_html($item['title'] ?? 'Item'); ?></td>
                                <td style="padding: 8px; text-align: center;"><?php echo esc_html($item['quantity'] ?? 1); ?></td>
                                <td style="padding: 8px; text-align: right;">$<?php echo number_format((float)($item['price'] ?? 0), 2); ?></td>
                                <td style="padding: 8px; text-align: right;">$<?php echo number_format((float)($item['price'] ?? 0) * (int)($item['quantity'] ?? 1), 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr><td colspan="4" style="padding: 12px; text-align: center;">Nenhum item listado.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <div style="margin-top: 15px; text-align: right; font-size: 14px;">
                <p>Subtotal: <strong>$<?php echo number_format((float)$subtotal, 2); ?></strong></p>
                <p>Taxa de Entrega: <strong>$<?php echo number_format((float)$taxa, 2); ?></strong></p>
                <p style="font-size: 18px; color: #af101a;">Total do Pedido: <strong>$<?php echo number_format((float)$total, 2); ?></strong></p>
            </div>
        </div>
    </div>
    <?php
}

function crispy_chicken_save_pedido_meta($post_id) {
    if (!isset($_POST['crispy_pedido_nonce']) || !wp_verify_nonce($_POST['crispy_pedido_nonce'], 'crispy_pedido_metabox_nonce')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['status_pedido'])) {
        update_post_meta($post_id, '_status_pedido', sanitize_text_field($_POST['status_pedido']));
    }
}
add_action('save_post_pedido', 'crispy_chicken_save_pedido_meta');

/**
 * Colunas customizadas na listagem de Pedidos no Admin
 */
function crispy_chicken_pedido_columns($columns) {
    $new_columns = [];
    $new_columns['cb']          = $columns['cb'];
    $new_columns['title']       = __('Identificador do Pedido', 'crispy-chicken');
    $new_columns['status']      = __('Status', 'crispy-chicken');
    $new_columns['cliente']     = __('Cliente', 'crispy-chicken');
    $new_columns['pagamento']   = __('Pagamento', 'crispy-chicken');
    $new_columns['total']       = __('Total', 'crispy-chicken');
    $new_columns['date']        = __('Data do Pedido', 'crispy-chicken');
    return $new_columns;
}
add_filter('manage_pedido_posts_columns', 'crispy_chicken_pedido_columns');

function crispy_chicken_pedido_custom_column($column, $post_id) {
    switch ($column) {
        case 'status':
            $status = get_post_meta($post_id, '_status_pedido', true) ?: 'recebido';
            $status_labels = [
                'recebido'   => ['label' => 'Recebido', 'bg' => '#fff3e1', 'color' => '#8e6a00'],
                'preparando' => ['label' => 'Em Preparo', 'bg' => '#ffdad6', 'color' => '#930010'],
                'em_rota'    => ['label' => 'Em Rota', 'bg' => '#e2e2e2', 'color' => '#1a1c1c'],
                'entregue'   => ['label' => 'Entregue', 'bg' => '#d4edda', 'color' => '#155724'],
                'cancelado'  => ['label' => 'Cancelado', 'bg' => '#f8d7da', 'color' => '#721c24'],
            ];
            $info = $status_labels[$status] ?? ['label' => ucfirst($status), 'bg' => '#eee', 'color' => '#333'];
            echo '<span style="background:' . $info['bg'] . ';color:' . $info['color'] . ';padding:4px 10px;border-radius:12px;font-weight:bold;font-size:12px;">' . esc_html($info['label']) . '</span>';
            break;
        case 'cliente':
            $cliente = get_post_meta($post_id, '_cliente_nome', true);
            $email   = get_post_meta($post_id, '_cliente_email', true);
            echo '<strong>' . esc_html($cliente ?: '—') . '</strong><br><span style="color:#777;font-size:11px;">' . esc_html($email) . '</span>';
            break;
        case 'pagamento':
            echo esc_html(get_post_meta($post_id, '_forma_pagamento', true) ?: '—');
            break;
        case 'total':
            $total = get_post_meta($post_id, '_total', true);
            echo '<strong style="color:#af101a;font-size:14px;">$' . number_format((float)$total, 2) . '</strong>';
            break;
    }
}
add_action('manage_pedido_posts_custom_column', 'crispy_chicken_pedido_custom_column', 10, 2);

/**
 * =========================================================================
 * HELPER FUNCTIONS
 * =========================================================================
 */
function crispy_get_prato_price($post_id) {
    $price = get_post_meta($post_id, '_preco', true);
    return $price !== '' ? (float)$price : 0.00;
}

function crispy_get_prato_badge($post_id) {
    return get_post_meta($post_id, '_badge', true);
}

function crispy_get_prato_span($post_id) {
    return get_post_meta($post_id, '_bento_span', true) ?: 'normal';
}
