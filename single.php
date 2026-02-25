<?php
/* Template for displaying single blog posts */
/** @package TheEatWellPlate
 */

get_header(); ?>

<?php while (have_posts()) : the_post(); ?>

<!-- Hero Section with Featured Image -->
<section class="relative h-[60vh] md:h-[70vh] overflow-hidden">
  <?php if (has_post_thumbnail()) : ?>
    <?php the_post_thumbnail('full', array('class' => 'w-full h-full object-cover')); ?>
  <?php else : ?>
    <img src="https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=1600&q=80" 
         alt="<?php the_title_attribute(); ?>" 
         class="w-full h-full object-cover">
  <?php endif; ?>
  
  <!-- Gradient Overlay -->
  <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
  
  <!-- Content Overlay -->
  <div class="absolute inset-0 flex items-end">
    <div class="max-w-[1200px] mx-auto px-6 md:px-16 pb-12 w-full">
      <!-- Category Badge -->
      <div class="mb-6">
        <?php 
        $categories = get_the_category();
        if (!empty($categories)) :
        ?>
          <span class="inline-block px-6 py-2 bg-teal-700 text-white text-sm font-semibold font-['Outfit'] rounded-full border-2 border-white shadow-[4px_4px_0px_0px_rgba(255,255,255,0.3)]">
            <?php echo esc_html($categories[0]->name); ?>
          </span>
        <?php endif; ?>
      </div>
      
      <!-- Title -->
      <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold font-['Outfit'] text-white mb-6 max-w-4xl">
        <?php the_title(); ?>
      </h1>
      
      <!-- Meta Info -->
      <div class="flex flex-wrap items-center gap-6 text-white/90">
        <div class="flex items-center gap-2">
          <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center border-2 border-white/30">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
            </svg>
          </div>
          <div>
            <p class="text-sm opacity-80">Written by</p>
            <p class="font-semibold font-['Outfit']"><?php the_author(); ?></p>
          </div>
        </div>
        
        <div class="flex items-center gap-2">
          <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center border-2 border-white/30">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
            </svg>
          </div>
          <div>
            <p class="text-sm opacity-80">Published on</p>
            <p class="font-semibold font-['Outfit']"><?php echo get_the_date('F j, Y'); ?></p>
          </div>
        </div>
        
        <div class="flex items-center gap-2">
          <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center border-2 border-white/30">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
            </svg>
          </div>
          <div>
            <p class="text-sm opacity-80">Reading time</p>
            <p class="font-semibold font-['Outfit']">
              <?php 
              $content = get_post_field('post_content', get_the_ID());
              $word_count = str_word_count(strip_tags($content));
              $reading_time = ceil($word_count / 200);
              echo $reading_time . ' min read';
              ?>
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Main Content Area -->
<article class="bg-gray-50 py-16">
  <div class="max-w-[900px] mx-auto px-6 md:px-16">
    
    <!-- Content Card -->
    <div class="bg-white rounded-[30px] border-4 border-black p-8 md:p-12 lg:p-16 shadow-[0px_16px_0px_0px_rgba(0,0,0,1.00)] mb-12">
      
      <!-- Post Content -->
      <div class="prose prose-lg max-w-none font-['Nunito_Sans']">
        <?php the_content(); ?>
      </div>
      
      <!-- Tags -->
      <?php if (has_tag()) : ?>
        <div class="mt-12 pt-8 border-t-2 border-gray-200">
          <h3 class="text-xl font-semibold font-['Outfit'] text-teal-700 mb-4">Tags</h3>
          <div class="flex flex-wrap gap-3">
            <?php
            $tags = get_the_tags();
            if ($tags) :
              foreach ($tags as $tag) :
            ?>
              <a href="<?php echo get_tag_link($tag->term_id); ?>" 
                 class="px-4 py-2 bg-rose-100 text-teal-700 text-sm font-medium font-['Outfit'] rounded-full border-2 border-black shadow-[2px_2px_0px_0px_rgba(0,0,0,1.00)] hover:shadow-[4px_4px_0px_0px_rgba(0,0,0,1.00)] hover:-translate-y-0.5 transition-all duration-200">
                #<?php echo esc_html($tag->name); ?>
              </a>
            <?php 
              endforeach;
            endif;
            ?>
          </div>
        </div>
      <?php endif; ?>
      
      <!-- Share Buttons -->
      <div class="mt-8 pt-8 border-t-2 border-gray-200">
        <h3 class="text-xl font-semibold font-['Outfit'] text-teal-700 mb-4">Share this post</h3>
        <div class="flex flex-wrap gap-3">
          <!-- Facebook -->
          <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(get_permalink()); ?>" 
             target="_blank" 
             class="w-12 h-12 bg-[#1877F2] text-white rounded-full border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1.00)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1.00)] hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
              <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
            </svg>
          </a>
          
          <!-- Twitter/X -->
          <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(get_permalink()); ?>&text=<?php echo urlencode(get_the_title()); ?>" 
             target="_blank" 
             class="w-12 h-12 bg-black text-white rounded-full border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1.00)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1.00)] hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
              <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
            </svg>
          </a>
          
          <!-- LinkedIn -->
          <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode(get_permalink()); ?>&title=<?php echo urlencode(get_the_title()); ?>" 
             target="_blank" 
             class="w-12 h-12 bg-[#0A66C2] text-white rounded-full border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1.00)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1.00)] hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
              <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
            </svg>
          </a>
          
          <!-- WhatsApp -->
          <a href="https://wa.me/?text=<?php echo urlencode(get_the_title() . ' ' . get_permalink()); ?>" 
             target="_blank" 
             class="w-12 h-12 bg-[#25D366] text-white rounded-full border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1.00)] hover:shadow-[6px_6px_0px_0px_rgba(0,0,0,1.00)] hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
              <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
            </svg>
          </a>
        </div>
      </div>
    </div>
    
    <!-- Author Bio -->
    <!-- <div class="bg-white rounded-[30px] border-4 border-black p-8 md:p-12 shadow-[0px_16px_0px_0px_rgba(0,0,0,1.00)] mb-12">
      <div class="flex flex-col md:flex-row gap-6 items-start">
        <div class="flex-shrink-0">
          <?php echo get_avatar(get_the_author_meta('ID'), 120, '', '', array('class' => 'rounded-full border-4 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1.00)]')); ?>
        </div>
        <div class="flex-1">
          <h3 class="text-2xl font-semibold font-['Outfit'] text-teal-700 mb-2">
            About <?php the_author(); ?>
          </h3>
          <p class="text-gray-700 leading-relaxed mb-4">
            <?php echo get_the_author_meta('description') ?: 'This author hasn\'t added a bio yet.'; ?>
          </p>
          <a href="<?php echo get_author_posts_url(get_the_author_meta('ID')); ?>" 
             class="inline-flex items-center gap-2 text-teal-700 font-semibold font-['Outfit'] hover:gap-3 transition-all duration-200">
            View all posts
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
            </svg>
          </a>
        </div>
      </div>
    </div> -->
    
    <!-- Navigation: Previous/Next Posts -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
      <?php
      $prev_post = get_previous_post();
      $next_post = get_next_post();
      ?>
      
      <?php if ($prev_post) : ?>
        <a href="<?php echo get_permalink($prev_post); ?>" 
           class="bg-white rounded-[30px] border-4 border-black p-6 shadow-[0px_8px_0px_0px_rgba(0,0,0,1.00)] hover:shadow-[0px_12px_0px_0px_rgba(0,0,0,1.00)] hover:-translate-y-1 transition-all duration-300 group">
          <div class="flex items-center gap-3 mb-3">
            <svg class="w-6 h-6 text-teal-700 group-hover:-translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            <span class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Previous Post</span>
          </div>
          <h4 class="text-xl font-semibold font-['Outfit'] text-teal-700 group-hover:text-teal-600 transition-colors">
            <?php echo get_the_title($prev_post); ?>
          </h4>
        </a>
      <?php endif; ?>
      
      <?php if ($next_post) : ?>
        <a href="<?php echo get_permalink($next_post); ?>" 
           class="bg-white rounded-[30px] border-4 border-black p-6 shadow-[0px_8px_0px_0px_rgba(0,0,0,1.00)] hover:shadow-[0px_12px_0px_0px_rgba(0,0,0,1.00)] hover:-translate-y-1 transition-all duration-300 group text-right">
          <div class="flex items-center justify-end gap-3 mb-3">
            <span class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Next Post</span>
            <svg class="w-6 h-6 text-teal-700 group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
          </div>
          <h4 class="text-xl font-semibold font-['Outfit'] text-teal-700 group-hover:text-teal-600 transition-colors">
            <?php echo get_the_title($next_post); ?>
          </h4>
        </a>
      <?php endif; ?>
    </div>
    
  </div>
</article>

<!-- Related Posts Section -->
<?php
$categories = get_the_category();
if ($categories) :
  $category_ids = array();
  foreach ($categories as $category) {
    $category_ids[] = $category->term_id;
  }
  
  $related_args = array(
    'category__in' => $category_ids,
    'post__not_in' => array(get_the_ID()),
    'posts_per_page' => 3,
    'orderby' => 'rand'
  );
  
  $related_query = new WP_Query($related_args);
  
  if ($related_query->have_posts()) :
?>
<section class="bg-gradient-to-br from-teal-50 to-rose-50 py-16">
  <div class="max-w-[1384px] mx-auto px-6 md:px-16">
    <div class="text-center mb-12">
      <h2 class="text-4xl lg:text-5xl font-semibold font-['Outfit'] text-teal-700 mb-4">Related Posts</h2>
      <div class="w-24 h-1 bg-teal-700 mx-auto"></div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      <?php while ($related_query->have_posts()) : $related_query->the_post(); ?>
        <article class="bg-white rounded-[30px] border-4 border-black overflow-hidden shadow-[0px_16px_0px_0px_rgba(0,0,0,1.00)] hover:shadow-[0px_20px_0px_0px_rgba(0,0,0,1.00)] hover:-translate-y-1 transition-all duration-300">
          <div class="relative h-48 overflow-hidden">
            <?php if (has_post_thumbnail()) : ?>
              <a href="<?php the_permalink(); ?>">
                <?php the_post_thumbnail('medium', array('class' => 'w-full h-full object-cover')); ?>
              </a>
            <?php else : ?>
              <a href="<?php the_permalink(); ?>">
                <img src="https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=800&q=80" 
                     alt="<?php the_title_attribute(); ?>" 
                     class="w-full h-full object-cover">
              </a>
            <?php endif; ?>
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
          </div>
          
          <div class="p-6">
            <h3 class="text-xl font-semibold font-['Outfit'] text-teal-700 mb-3 hover:text-teal-600 transition-colors">
              <a href="<?php the_permalink(); ?>">
                <?php the_title(); ?>
              </a>
            </h3>
            <p class="text-sm text-gray-600 mb-4">
              <?php echo wp_trim_words(get_the_excerpt(), 15, '...'); ?>
            </p>
            <a href="<?php the_permalink(); ?>" 
               class="inline-flex items-center gap-2 text-teal-700 font-semibold font-['Outfit'] text-sm hover:gap-3 transition-all duration-200">
              Read More
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
              </svg>
            </a>
          </div>
        </article>
      <?php endwhile; ?>
    </div>
  </div>
</section>
<?php
    wp_reset_postdata();
  endif;
endif;
?>

<?php endwhile; ?>

<!-- Custom Styles for Content -->
<style>
/* Typography Styles */
.prose {
  color: #374151;
  line-height: 1.75;
}

.prose h2 {
  font-family: 'Outfit', sans-serif;
  font-size: 2rem;
  font-weight: 600;
  color: #0f766e;
  margin-top: 2rem;
  margin-bottom: 1rem;
  line-height: 1.3;
}

.prose h3 {
  font-family: 'Outfit', sans-serif;
  font-size: 1.5rem;
  font-weight: 600;
  color: #0f766e;
  margin-top: 1.5rem;
  margin-bottom: 0.75rem;
}

.prose p {
  margin-bottom: 1.25rem;
  font-size: 1.125rem;
}

.prose ul, .prose ol {
  margin-bottom: 1.25rem;
  padding-left: 1.5rem;
}

.prose li {
  margin-bottom: 0.5rem;
}

.prose a {
  color: #0f766e;
  text-decoration: underline;
  font-weight: 600;
  transition: color 0.2s;
}

.prose a:hover {
  color: #134e4a;
}

.prose blockquote {
  border-left: 4px solid #0f766e;
  padding-left: 1.5rem;
  margin: 2rem 0;
  font-style: italic;
  color: #4b5563;
  background: #fef2f2;
  padding: 1.5rem;
  border-radius: 0.5rem;
}

.prose img {
  border-radius: 1rem;
  margin: 2rem 0;
  border: 4px solid #000;
}

.prose code {
  background: #fef2f2;
  padding: 0.25rem 0.5rem;
  border-radius: 0.25rem;
  font-size: 0.875em;
  border: 2px solid #000;
}

.prose pre {
  background: #1f2937;
  color: #f9fafb;
  padding: 1.5rem;
  border-radius: 1rem;
  overflow-x: auto;
  margin: 2rem 0;
  border: 4px solid #000;
}

.prose pre code {
  background: none;
  border: none;
  color: inherit;
  padding: 0;
}

/* Responsive Typography */
@media (max-width: 768px) {
  .prose h2 {
    font-size: 1.75rem;
  }
  
  .prose h3 {
    font-size: 1.25rem;
  }
  
  .prose p {
    font-size: 1rem;
  }
}
</style>

<?php get_footer(); ?>