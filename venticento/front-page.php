<?php
/**
 * The front page (Home).
 *
 * @package Venticento
 */

get_header();
?>

<?php get_template_part( 'template-parts/home/hero' ); ?>
<?php get_template_part( 'template-parts/home/curated-themes' ); ?>
<?php get_template_part( 'template-parts/home/top-categories' ); ?>
<?php get_template_part( 'template-parts/home/about' ); ?>
<?php get_template_part( 'template-parts/home/latest-articles' ); ?>

<?php
get_footer();
