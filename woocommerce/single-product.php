<?php
defined('ABSPATH') || exit;

get_header(); // Your theme header
?>

<main class="min-h-screen bg-white">
  <?php
    while (have_posts()) :
      the_post();
      wc_get_template_part('content', 'single-product');
    endwhile;
  ?>
</main>

<?php get_footer(); ?>
