<?php
/**
 * The Header for Crispy Chicken theme
 *
 * @package CrispyChicken
 */

if (!defined('ABSPATH')) {
    exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class('bg-background text-on-background font-body-md antialiased selection:bg-primary-container selection:text-on-primary-container'); ?>>
<?php wp_body_open(); ?>

<?php get_template_part('template-parts/header-nav'); ?>
