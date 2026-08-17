<?php
/**
 * The template for displaying the front page
 *
 * @package CrispyChicken
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$has_custom_content = false;

// Verifica se há uma página com blocos/conteúdo configurada
if (is_page() && have_posts()) {
    while (have_posts()) {
        the_post();
        $content = get_the_content();
        if (!empty(trim($content))) {
            $has_custom_content = true;
            ?>
            <main id="primary" class="site-main">
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <div class="entry-content">
                        <?php the_content(); ?>
                    </div>
                </article>
            </main>
            <?php
        }
    }
}

// Fallback elegante: se não houver blocos inseridos no editor, renderiza os blocos padrão da Home
if (!$has_custom_content) {
    ?>
    <main id="primary" class="site-main">
        <?php
        // 1. Bloco Hero Banner
        get_template_part('blocks/hero-banner/render', null, [
            'title'           => __('The Crispiest Chicken in Town', 'crispy-chicken'),
            'subtitle'        => __('Irresistible flavor, perfect texture. Experience true fried chicken, prepared with our secret spice recipe.', 'crispy-chicken'),
            'buttonText'      => __('Order Now', 'crispy-chicken'),
            'buttonUrl'       => '#menu',
            'backgroundImage' => 'https://images.unsplash.com/photo-1569058242253-92a9c755a0ec?w=1600&auto=format&fit=crop&q=80',
        ]);

        // 2. Bloco Grid do Cardápio (Bento)
        get_template_part('blocks/menu-grid/render', null, [
            'sectionTitle' => __('Our Menu', 'crispy-chicken'),
            'showTabs'     => true,
            'category'     => 'all',
        ]);
        ?>
    </main>
    <?php
}

get_footer();
