<?php
/**
 * Authentication Handlers (Login & Register via AJAX and POST) - English
 *
 * @package CrispyChicken
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * AJAX Login Endpoint
 */
function crispy_ajax_login_handler() {
    check_ajax_referer('crispy_auth_nonce', 'nonce');

    $email    = sanitize_email($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = !empty($_POST['remember']);

    if (empty($email) || empty($password)) {
        wp_send_json_error(['message' => __('Please fill in both email and password.', 'crispy-chicken')]);
    }

    $user = get_user_by('email', $email);
    $username = $user ? $user->user_login : $email;

    $credentials = [
        'user_login'    => $username,
        'user_password' => $password,
        'remember'      => $remember,
    ];

    $signon = wp_signon($credentials, is_ssl());

    if (is_wp_error($signon)) {
        wp_send_json_error(['message' => __('Incorrect email or password. Please check and try again.', 'crispy-chicken')]);
    }

    $redirect_url = !empty($_POST['redirect_to']) ? esc_url_raw($_POST['redirect_to']) : home_url('/historico/');

    wp_send_json_success([
        'message'      => __('Login successful! Redirecting...', 'crispy-chicken'),
        'redirect_url' => $redirect_url,
    ]);
}
add_action('wp_ajax_nopriv_crispy_login', 'crispy_ajax_login_handler');
add_action('wp_ajax_crispy_login', 'crispy_ajax_login_handler');

/**
 * AJAX Register Endpoint
 */
function crispy_ajax_register_handler() {
    check_ajax_referer('crispy_auth_nonce', 'nonce');

    $name     = sanitize_text_field($_POST['name'] ?? '');
    $email    = sanitize_email($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($name) || empty($email) || empty($password)) {
        wp_send_json_error(['message' => __('All fields are required.', 'crispy-chicken')]);
    }

    if (!is_email($email)) {
        wp_send_json_error(['message' => __('Please provide a valid email address.', 'crispy-chicken')]);
    }

    if (email_exists($email)) {
        wp_send_json_error(['message' => __('This email is already registered. Please sign in instead.', 'crispy-chicken')]);
    }

    if (strlen($password) < 6) {
        wp_send_json_error(['message' => __('Password must be at least 6 characters.', 'crispy-chicken')]);
    }

    $base_username = sanitize_user(current(explode('@', $email)));
    $username = $base_username;
    $i = 1;
    while (username_exists($username)) {
        $username = $base_username . $i;
        $i++;
    }

    $user_id = wp_create_user($username, $password, $email);

    if (is_wp_error($user_id)) {
        wp_send_json_error(['message' => $user_id->get_error_message()]);
    }

    wp_update_user([
        'ID'           => $user_id,
        'first_name'   => $name,
        'display_name' => $name,
    ]);

    wp_set_current_user($user_id);
    wp_set_auth_cookie($user_id, true);

    $redirect_url = home_url('/historico/');

    wp_send_json_success([
        'message'      => __('Account created successfully! Welcome to Crispy Chicken.', 'crispy-chicken'),
        'redirect_url' => $redirect_url,
    ]);
}
add_action('wp_ajax_nopriv_crispy_register', 'crispy_ajax_register_handler');
add_action('wp_ajax_crispy_register', 'crispy_ajax_register_handler');

/**
 * Enqueue Auth Scripts
 */
function crispy_chicken_auth_scripts() {
    if (is_page('login') || is_page('cadastro')) {
        wp_enqueue_script(
            'crispy-auth',
            get_template_directory_uri() . '/assets/js/auth.js',
            ['crispy-cart'],
            wp_get_theme()->get('Version'),
            true
        );

        wp_localize_script('crispy-auth', 'crispyAuth', [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('crispy_auth_nonce'),
        ]);
    }
}
add_action('wp_enqueue_scripts', 'crispy_chicken_auth_scripts');

/**
 * Bloquear acesso ao Dashboard (wp-admin) para usuários não administradores
 */
function crispy_chicken_block_wp_admin_for_non_admins() {
    if (is_admin() && !wp_doing_ajax() && !current_user_can('manage_options')) {
        wp_safe_redirect(home_url('/historico/'));
        exit;
    }
}
add_action('admin_init', 'crispy_chicken_block_wp_admin_for_non_admins');

/**
 * Ocultar Barra de Administração do WordPress para não administradores
 */
function crispy_chicken_hide_admin_bar_for_non_admins() {
    if (!current_user_can('manage_options')) {
        show_admin_bar(false);
    }
}
add_action('after_setup_theme', 'crispy_chicken_hide_admin_bar_for_non_admins');

/**
 * Redirecionamento após login padrão para não administradores
 */
function crispy_chicken_login_redirect_handler($redirect_to, $request, $user) {
    if (isset($user->roles) && is_array($user->roles)) {
        if (!in_array('administrator', $user->roles, true)) {
            return home_url('/historico/');
        }
    }
    return $redirect_to;
}
add_filter('login_redirect', 'crispy_chicken_login_redirect_handler', 10, 3);

