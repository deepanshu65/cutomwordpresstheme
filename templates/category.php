<?php get_header(); ?>

<section class="container mx-auto px-4 py-12">

    <!-- Category Header -->
    <div class="mb-10 text-center">
        <h1 class="text-3xl font-bold text-gray-900">
            <?php single_cat_title(); ?>
        </h1>

        <?php if (category_description()) : ?>
            <p class="mt-2 text-gray-600 max-w-2xl mx-auto">
                <?php echo category_description(); ?>
            </p>
        <?php endif; ?>
    </div>

    <!-- Blog Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

            <?php get_template_part('template-parts/content', 'blog'); ?>

        <?php endwhile; else : ?>

            <p class="text-center col-span-full">
                No posts found in this category.
            </p>

        <?php endif; ?>

    </div>

    <!-- Pagination -->
    <div class="mt-12">
        <?php the_posts_pagination(); ?>
    </div>

</section>

<?php get_footer(); ?>
