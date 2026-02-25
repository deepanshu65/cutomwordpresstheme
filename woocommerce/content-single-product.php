<?php
defined('ABSPATH') || exit;

global $product;

do_action('woocommerce_before_single_product');

if (post_password_required()) {
  echo get_the_password_form();
  return;
}
?>

<div id="product-<?php the_ID(); ?>" <?php wc_product_class('', $product); ?>>

  <!-- HERO SECTION -->
  <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

      <!-- LEFT: BIG PRODUCT IMAGE (NO BACKGROUND) -->
      <div class="w-full">
        <?php
          do_action('woocommerce_before_single_product_summary');
        ?>
      </div>

      <!-- RIGHT: PRODUCT CONTENT -->
      <div>

        <!-- Title -->
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-medium font-['Outfit'] text-teal-700 mb-6">
          <?php the_title(); ?>
        </h1>

       <!-- Price -->
            <div class="text-3xl sm:text-4xl font-bold font-['Outfit'] text-gray-900 mb-6">
              ₹<?php echo wc_get_price_to_display($product); ?>
              <span class="block text-sm font-normal text-gray-500 mt-1">
                Inclusive of all taxes
              </span>
            </div>

        <!-- Short Description -->
        <?php if ($product->get_short_description()) : ?>
          <p class="text-lg font-['Nunito Sans'] text-gray-700 mb-8 leading-relaxed max-w-xl">
            <?php echo $product->get_short_description(); ?>
          </p>
        <?php endif; ?>

        <!-- ADD TO CART / CTA -->
        <div class="mt-10">
          <?php do_action('woocommerce_single_product_summary'); ?>
        </div>

      </div>
    </div>
  </section>

  <!-- WHAT'S INCLUDED -->
  <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pb-24">
    <div class="bg-white rounded-[30px] border-4 border-black p-10 shadow-[0px_12px_0px_0px_rgba(0,0,0,1.00)]">

      <h2 class="text-3xl sm:text-4xl font-medium font-['Outfit'] text-teal-700 mb-8">
        What’s included
      </h2>

      <div class="prose max-w-none font-['Nunito Sans'] text-gray-700 leading-relaxed">
        <?php the_content(); ?>
      </div>

    </div>
  </section>

</div>

<?php do_action('woocommerce_after_single_product'); ?>
