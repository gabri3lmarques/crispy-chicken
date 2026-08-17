<?php
/**
 * Theme Setup and Asset Enqueues
 *
 * @package CrispyChicken
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Configuração inicial do tema
 */
function crispy_chicken_setup() {
    // Suporte a título dinâmico da página
    add_theme_support('title-tag');

    // Suporte a imagens destacadas
    add_theme_support('post-thumbnails');

    // Suporte a logo customizado
    add_theme_support('custom-logo', [
        'height'      => 80,
        'width'       => 80,
        'flex-height' => true,
        'flex-width'  => true,
    ]);

    // Suporte a HTML5 para formulários e galerias
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ]);

    // Suporte a blocos largos e alinhamento completo do Gutenberg
    add_theme_support('align-wide');
    add_theme_support('responsive-embeds');

    // Registrar Menus de Navegação
    register_nav_menus([
        'primary' => __('Menu Principal', 'crispy-chicken'),
        'mobile'  => __('Menu Mobile', 'crispy-chicken'),
        'footer'  => __('Menu do Rodapé', 'crispy-chicken'),
    ]);
}
add_action('after_setup_theme', 'crispy_chicken_setup');

/**
 * Enfileirar estilos e scripts
 */
function crispy_chicken_scripts() {
    $theme_version = wp_get_theme()->get('Version');

    // Google Fonts: Plus Jakarta Sans & Work Sans
    wp_enqueue_style(
        'crispy-google-fonts',
        'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400..800;1,400..800&family=Work+Sans:wght@400;500;600;700&display=swap',
        [],
        null
    );

    // Google Material Symbols Outlined
    wp_enqueue_style(
        'crispy-material-symbols',
        'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap',
        [],
        null
    );

    // Tailwind CSS via CDN (com plugins forms e container-queries)
    wp_enqueue_script(
        'crispy-tailwindcss',
        'https://cdn.tailwindcss.com?plugins=forms,container-queries',
        [],
        null,
        false
    );

    // Tailwind Inline Config (Paleta e Tipografia exatas do design)
    $tailwind_config = '
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#af101a",
                        "primary-container": "#d32f2f",
                        "on-primary": "#ffffff",
                        "on-primary-container": "#fff2f0",
                        "primary-fixed": "#ffdad6",
                        "primary-fixed-dim": "#ffb3ac",
                        "on-primary-fixed": "#410003",
                        "on-primary-fixed-variant": "#930010",
                        "secondary": "#5d5f5f",
                        "secondary-container": "#dfe0e0",
                        "on-secondary": "#ffffff",
                        "on-secondary-container": "#616363",
                        "secondary-fixed": "#e2e2e2",
                        "secondary-fixed-dim": "#c6c6c7",
                        "on-secondary-fixed": "#1a1c1c",
                        "on-secondary-fixed-variant": "#454747",
                        "tertiary": "#705300",
                        "tertiary-container": "#8e6a00",
                        "on-tertiary": "#ffffff",
                        "on-tertiary-container": "#fff3e1",
                        "tertiary-fixed": "#ffdf9e",
                        "tertiary-fixed-dim": "#fabd00",
                        "on-tertiary-fixed": "#261a00",
                        "on-tertiary-fixed-variant": "#5b4300",
                        "error": "#ba1a1a",
                        "error-container": "#ffdad6",
                        "on-error": "#ffffff",
                        "on-error-container": "#93000a",
                        "background": "#fcf9f8",
                        "on-background": "#1b1c1c",
                        "surface": "#fcf9f8",
                        "on-surface": "#1b1c1c",
                        "surface-variant": "#e5e2e1",
                        "on-surface-variant": "#5b403d",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-low": "#f6f3f2",
                        "surface-container": "#f0eded",
                        "surface-container-high": "#eae7e7",
                        "surface-container-highest": "#e5e2e1",
                        "surface-bright": "#fcf9f8",
                        "surface-dim": "#dcd9d9",
                        "surface-tint": "#ba1a20",
                        "outline": "#8f6f6c",
                        "outline-variant": "#e4beba",
                        "inverse-surface": "#303030",
                        "inverse-on-surface": "#f3f0ef",
                        "inverse-primary": "#ffb3ac"
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    spacing: {
                        "base-unit": "8px",
                        "stack-sm": "8px",
                        "stack-md": "16px",
                        "stack-lg": "32px",
                        "gutter": "24px",
                        "margin-mobile": "16px",
                        "margin-desktop": "48px",
                        "container-max": "1280px"
                    },
                    fontFamily: {
                        "headline-xl": ["Plus Jakarta Sans", "sans-serif"],
                        "headline-lg": ["Plus Jakarta Sans", "sans-serif"],
                        "headline-lg-mobile": ["Plus Jakarta Sans", "sans-serif"],
                        "headline-md": ["Plus Jakarta Sans", "sans-serif"],
                        "body-lg": ["Work Sans", "sans-serif"],
                        "body-md": ["Work Sans", "sans-serif"],
                        "label-bold": ["Work Sans", "sans-serif"],
                        "label-sm": ["Work Sans", "sans-serif"]
                    },
                    fontSize: {
                        "headline-xl": ["48px", { lineHeight: "56px", letterSpacing: "-0.02em", fontWeight: "800" }],
                        "headline-lg": ["32px", { lineHeight: "40px", letterSpacing: "-0.01em", fontWeight: "700" }],
                        "headline-lg-mobile": ["28px", { lineHeight: "36px", fontWeight: "700" }],
                        "headline-md": ["24px", { lineHeight: "32px", fontWeight: "700" }],
                        "body-lg": ["18px", { lineHeight: "28px", fontWeight: "400" }],
                        "body-md": ["16px", { lineHeight: "24px", fontWeight: "400" }],
                        "label-bold": ["14px", { lineHeight: "20px", fontWeight: "600" }],
                        "label-sm": ["12px", { lineHeight: "16px", fontWeight: "500" }]
                    }
                }
            }
        };
    ';
    wp_add_inline_script('crispy-tailwindcss', $tailwind_config, 'after');

    // Estilo Principal do Tema (style.css)
    wp_enqueue_style(
        'crispy-theme-style',
        get_stylesheet_uri(),
        [],
        $theme_version
    );

    // GSAP (GreenSock Animation Platform) para animações fluidas
    wp_enqueue_script(
        'gsap',
        'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js',
        [],
        '3.12.5',
        true
    );

    // Script de Animações Globais GSAP
    wp_enqueue_script(
        'crispy-animations',
        get_template_directory_uri() . '/assets/js/animations.js',
        ['gsap'],
        $theme_version,
        true
    );

    // Script do Menu Mobile
    wp_enqueue_script(
        'crispy-mobile-menu',
        get_template_directory_uri() . '/assets/js/mobile-menu.js',
        ['gsap'],
        $theme_version,
        true
    );

    // Script do Carrinho (Cart & State Management)
    wp_enqueue_script(
        'crispy-cart',
        get_template_directory_uri() . '/assets/js/cart.js',
        ['gsap'],
        $theme_version,
        true
    );

    // Script do Checkout (apenas na página de checkout)
    if (is_page('checkout')) {
        wp_enqueue_script(
            'crispy-checkout',
            get_template_directory_uri() . '/assets/js/checkout.js',
            ['crispy-cart', 'gsap'],
            $theme_version,
            true
        );
    }

    // Passar variáveis globais para o JavaScript
    wp_localize_script('crispy-cart', 'crispyData', [
        'ajaxUrl'      => admin_url('admin-ajax.php'),
        'nonce'        => wp_create_nonce('crispy_order_nonce'),
        'homeUrl'      => home_url('/'),
        'checkoutUrl'  => home_url('/checkout/'),
        'cardapioUrl'  => home_url('/cardapio/'),
        'historicoUrl' => home_url('/historico/'),
        'loginUrl'     => home_url('/login/'),
        'isLoggedIn'   => is_user_logged_in(),
        'userId'       => get_current_user_id(),
        'currentUser'  => is_user_logged_in() ? wp_get_current_user()->display_name : '',
    ]);
}
add_action('wp_enqueue_scripts', 'crispy_chicken_scripts');
