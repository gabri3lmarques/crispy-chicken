<?php
/**
 * The main template file
 *
 * @package CrispyChicken
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main id="primary" class="site-main min-h-screen py-stack-lg px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
    <?php if (have_posts()) : ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter">
            <?php
            while (have_posts()) :
                the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('bg-surface-container-lowest p-6 rounded-xl border border-surface-variant ambient-shadow flex flex-col justify-between'); ?>>
                    <div>
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="aspect-video w-full rounded-lg overflow-hidden mb-4">
                                <?php the_post_thumbnail('medium_large', ['class' => 'w-full h-full object-cover']); ?>
                            </div>
                        <?php endif; ?>

                        <h2 class="font-headline-md text-headline-md text-on-background mb-2">
                            <a href="<?php the_permalink(); ?>" class="hover:text-primary transition-colors">
                                <?php the_title(); ?>
                            </a>
                        </h2>

                        <div class="font-body-md text-on-surface-variant text-sm mb-4">
                            <?php the_excerpt(); ?>
                        </div>
                    </div>

                    <a href="<?php the_permalink(); ?>" class="inline-flex items-center gap-1 text-primary font-label-bold hover:underline">
                        <?php _e('Ler mais', 'crispy-chicken'); ?>
                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </a>
                </article>
                <?php
            endwhile;
            ?>
        </div>

        <div class="mt-stack-lg flex justify-center">
            <?php the_posts_pagination(); ?>
        </div>
    <?php else : ?>
        <div class="text-center py-stack-lg">
            <h2 class="font-headline-md text-headline-md text-on-background mb-2">
                <?php _e('Nenhum conteúdo encontrado', 'crispy-chicken'); ?>
            </h2>
            <p class="text-on-surface-variant"><?php _e('Desculpe, nenhum resultado corresponde à sua busca.', 'crispy-chicken'); ?></p>
        </div>
    <?php endif; ?>
</main>

<?php
get_footer();
