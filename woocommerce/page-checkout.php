<?php
/* Template Name: Checkout Page */

get_header();
?>

<main class="min-h-screen bg-white">
  <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <?php
      while (have_posts()) :
        the_post();
        the_content(); // Woo checkout shortcode lives here
      endwhile;
    ?>
  </section>
</main>

<?php get_footer(); ?>
