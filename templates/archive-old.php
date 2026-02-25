<?php
/**
 * Template Name: Blog - Modern Dynamic Enhanced
 *
 * @package PinaakPro
 */

get_header(); 
?>

<style>
   
    /* Enhanced Sidebar */
    .sidebar-widget {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .sidebar-widget:hover {
        transform: translateY(-4px);
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
    }

    .sidebar-widget h3 {
        font-size: 1.5rem;
        font-weight: 600;
        color: #111827;
        margin-bottom: 1.5rem;
        position: relative;
        padding-bottom: 1rem;
    }

    .sidebar-widget h3::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 60px;
        height: 3px;
        background: #25765F ;
        border-radius: 2px;
    }

    /* Enhanced Search */
    .search-container {
        position: relative;
    }

    .search-input {
        width: 100%;
        padding: 1rem 1.5rem;
        border: 2px solid #e2e8f0;
        border-radius: 50px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.8);
    }

    .search-input:focus {
        outline: none;
        border-color: var(--yellow-primary);
        box-shadow: 0 0 0 4px rgba(255, 187, 0, 0.1);
        background: white;
    }

    .search-btn {
        position: absolute;
        right: 8px;
        top: 50%;
        transform: translateY(-50%);
        background: var(--yellow-primary);
        border: none;
        border-radius: 50px;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .search-btn:hover {
        background: var(--yellow-dark);
        transform: translateY(-50%) scale(1.1);
    }

/* Pagination Container */
.pagination-container ul {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-wrap: nowrap;        /* keep in one line */
    overflow-x: auto;         /* allow scroll if needed */
    -webkit-overflow-scrolling: touch;
    gap: 8px;
    padding: 6px 4px;
    list-style: none;
}
/* Hide scrollbar */
.pagination-container ul::-webkit-scrollbar {
    display: none;
}

.pagination-container .page-numbers {
    flex: 0 0 auto;           /* prevent shrinking */
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 36px;
    min-width: 36px;
    padding: 0 12px;
    border: 2px solid #e2e8f0;
    border-radius: 999px;
    background: #fff;
    color: #64748b;
    font-weight: 600;
    font-size: 14px;
    text-decoration: none;
    transition: all 0.25s ease;
}

/* Hover */
.pagination-container a.page-numbers:hover {
    background: var(--yellow-primary);
    border-color: var(--yellow-primary);
    color: #000;
}

.pagination-container .page-numbers.current {
    background: var(--yellow-primary);
    border-color: var(--yellow-primary);
    color: #000;
}

/* Mobile adjustments */
@media (max-width: 640px) {
    .pagination-container ul {
        gap: 6px;
    }

    .pagination-container .page-numbers {
        min-width: 34px;
        height: 34px;
        font-size: 13px;
        padding: 0 10px;
    }

    .pagination-container .prev,
    .pagination-container .next {
        padding: 0 12px;
    }
}


    /* Responsive Design */
    @media (max-width: 768px) {
        .filter-container {
            margin: -2rem auto 2rem;
            padding: 1.5rem;
        }
        
        .filter-btn {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }
        
        .post-card {
            margin-bottom: 2rem;
        }
    }
</style>


<div class="min-h-screen bg-white">
  <!-- Hero Section -->
  <section class="relative h-96 bg-[#25765F] overflow-hidden">
    <div class="absolute inset-0 flex items-center justify-center">
      <div class="relative z-10 text-center px-4">
        <h2 class="text-3xl sm:text-4xl lg:text-6xl font-medium font-['Outfit'] text-white">Blogs</h2>
      </div>
    </div>
    <div class="absolute right-0 top-0 w-full h-full opacity-20">
      <img class="w-full h-full object-contain" src="https://theeatwellplate.in/wp-content/uploads/2025/11/fcc410bd-3355-435c-bc0d-19b04d868a09_removalai_preview-2.png" alt="Background pattern" />
    </div>
  </section>

  <!-- Main Content -->
  <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24 space-y-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 xl:gap-12">
            
            <!-- Blog Posts Column -->
            <div class="lg:col-span-2" id="blog-posts">
                <?php
                // Get current page number
                $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
                
                // Query for blog posts
                $blog_query = new WP_Query(array(
                    'post_type' => 'post',
                    'post_status' => 'publish',
                    'posts_per_page' => 6,
                    'paged' => $paged,
                    'ignore_sticky_posts' => 1
                ));
                
                if ($blog_query->have_posts()) : ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <?php while ($blog_query->have_posts()) : $blog_query->the_post(); ?>
                            
                         <!-- Blog Post Card -->
                    <article <?php post_class('bg-white rounded-[30px] border-4 border-teal-700 overflow-hidden shadow-[0px_16px_0px_0px_rgba(0,0,0,1)] hover:shadow-[0px_20px_0px_0px_rgba(0,0,0,1)] hover:-translate-y-1 transition-all duration-300'); ?>>

                        <!-- Featured Image Section -->
                        <a href="<?php the_permalink(); ?>" class="block relative h-64 overflow-hidden">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('large', ['class' => 'w-full h-full object-cover']); ?>
                            <?php else : ?>
                                <img src="https://via.placeholder.com/600x400/e2e8f0/334155?text=<?php echo urlencode(get_bloginfo('name')); ?>" class="w-full h-full object-cover" alt="<?php the_title_attribute(); ?>">
                            <?php endif; ?>

                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                        </a>

                        <div class="p-8 relative">


                            <!-- Title -->
                            <h2 class="text-1xl lg:text-2xl font-medium font-['Outfit'] text-teal-700 mb-4">
                                <a href="<?php the_permalink(); ?>" class="transition-colors duration-200">
                                    <?php the_title(); ?>
                                </a>
                            </h2>

                            <!-- Excerpt -->
                            <p class="text-base text-gray-700 leading-relaxed font-['Outfit'] mb-6">
                                <?php 
                                if (has_excerpt()) {
                                    echo wp_trim_words(get_the_excerpt(), 25, '...');
                                } else {
                                    echo wp_trim_words(get_the_content(), 25, '...');
                                }
                                ?>
                            </p>

                            <!-- Footer -->
                            <div class="pt-4 mt-4 border-t border-gray-200 flex-col gap-5 flex items-center justify-between text-sm text-gray-500">
                                <div class="flex items-center space-x-2">
                                    <span><?php echo get_the_date('F j, Y'); ?></span>
                                    <span>•</span>
                                    <span><?php echo get_the_author(); ?></span>
                                </div>
                                <a href="<?php the_permalink(); ?>" class="flex items-center justify-center">
                                    <button class="w-full bg-teal-700 hover:bg-teal-800 text-white px-6 py-3 rounded-full text-base font-medium font-['Outfit'] transition-colors duration-300 shadow-lg hover:shadow-xl">
                                             
                                                Read More
                                             </button></a>
                                
                            </div>

                        </div>
                    </article>


                        <?php endwhile; ?>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="pagination-container mt-12">
                        <?php
                        echo paginate_links(array(
                            'base' => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                            'format' => '?paged=%#%',
                            'current' => max(1, get_query_var('paged')),
                            'total' => $blog_query->max_num_pages,
                            'prev_text' => '<i class="fas fa-chevron-left"></i> Previous',
                            'next_text' => 'Next <i class="fas fa-chevron-right"></i>',
                            'type' => 'list',
                            'end_size' => 2,
                            'mid_size' => 1,
                        ));
                        ?>
                    </div>
                    
                <?php else : ?>
                    <div class="text-center py-12">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">No Posts Found</h2>
                        <p class="text-gray-600 mb-6">It looks like there are no blog posts yet.</p>
                        <?php if (current_user_can('publish_posts')) : ?>
                            <a href="<?php echo admin_url('post-new.php'); ?>" class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition-colors">
                                <i class="fas fa-plus mr-2"></i>
                                Create Your First Post
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; 
                
                wp_reset_postdata(); ?>
            </div>

            <!-- Sidebar Column -->
            <aside class="space-y-8">
                
                <!-- Search Widget -->
                <!-- <div class="sidebar-widget">
                    <h3><i class="fas fa-search mr-2"></i>Search</h3>
                    <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
                        <div class="flex">
                            <input type="search" 
                                   class="search-input flex-1 px-4 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500" 
                                   placeholder="Search posts..." 
                                   value="<?php echo get_search_query(); ?>" 
                                   name="s">
                            <button type="submit" 
                                    class="search-btn px-4 py-2 bg-yellow-600 text-white rounded-r-lg hover:bg-yellow-700 transition-colors">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div> -->
                
                <!-- Categories Widget -->
                <div class="sidebar-widget">
                    <h3 class="font-['outfit']"><i class="fas fa-folder mr-2"></i>Categories</h3>
                    <ul>
                        <?php 
                        $categories = get_categories(array(
                            'orderby' => 'name', 
                            'order' => 'ASC', 
                            'hide_empty' => true
                        ));
                        
                        if (!empty($categories)) :
                            foreach ($categories as $category) : ?>
                                <li>
                                    <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>">
                                        <?php echo esc_html($category->name); ?> 
                                        <span class="text-gray-400">(<?php echo $category->count; ?>)</span>
                                    </a>
                                </li>
                            <?php endforeach;
                        else : ?>
                            <li>No categories found.</li>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- Recent Posts Widget -->
                <div class="sidebar-widget">
                    <h3 class="font-['outfit']"><i class="fas fa-clock mr-2 "></i>Recent Posts</h3>
                    <ul class="space-y-2">
                        <?php 
                        $recent_posts = new WP_Query(array(
                            'posts_per_page' => 5, 
                            'post_status' => 'publish', 
                            'ignore_sticky_posts' => 1
                        ));
                        
                        if ($recent_posts->have_posts()) :
                            while ($recent_posts->have_posts()) : $recent_posts->the_post(); ?>
                                <li class="recent-post-item">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php if (has_post_thumbnail()) : ?>
                                            <?php the_post_thumbnail('thumbnail', array('class' => 'w-16 h-16 rounded-md object-cover flex-shrink-0')); ?>
                                        <?php else: ?>
                                            <img src="https://via.placeholder.com/150x150/e2e8f0/334155?text=<?php echo urlencode(substr(get_the_title(), 0, 1)); ?>" alt="<?php the_title_attribute(); ?>" class="w-16 h-16 rounded-md object-cover flex-shrink-0">
                                        <?php endif; ?>
                                        <div class="flex-1 min-w-0">
                                            <h4 class="recent-post-title truncate font-['outfit']"><?php the_title(); ?></h4>
                                            <span class="text-sm text-gray-500"><?php echo get_the_date('M j, Y'); ?></span>
                                        </div>
                                    </a>
                                </li>
                            <?php endwhile; 
                            wp_reset_postdata();
                        else : ?>
                            <li class="text-gray-500">No recent posts found.</li>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- Tags Widget -->
                <div class="sidebar-widget">
                    <h3 class="font-['outfit']"><i class="fas fa-tags mr-2"></i>Popular Tags</h3>
                    <div class="flex flex-wrap gap-2">
                        <?php 
                        $tags = get_tags(array(
                            'orderby' => 'count', 
                            'order' => 'DESC', 
                            'number' => 15,
                            'hide_empty' => true
                        ));
                        
                        if (!empty($tags)) :
                            foreach ($tags as $tag) : ?>
                                                               <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>" 
                                   class="inline-block bg-gray-100 hover:bg-yellow-100 text-gray-700 hover:text-yellow-800 px-3 py-1 rounded-full text-sm transition-colors">
                                    <?php echo esc_html($tag->name); ?>
                                </a>
                            <?php endforeach;
                        else : ?>
                            <p class="text-gray-500">No tags found.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Archives Widget -->
                <div class="sidebar-widget">
                    <h3 class="font-['outfit']"><i class="fas fa-archive mr-2"></i>Archives</h3>
                    <ul>
                        <?php 
                        $archives = wp_get_archives(array(
                            'type' => 'monthly',
                            'limit' => 12,
                            'format' => 'custom',
                            'echo' => 0,
                            'before' => '<li>',
                            'after' => '</li>'
                        ));
                        
                        if ($archives) {
                            echo $archives;
                        } else {
                            echo '<li class="text-gray-500">No archives available.</li>';
                        }
                        ?>
                    </ul>
                </div>

                <!-- Newsletter Signup Widget -->
                <!-- <div class="sidebar-widget">
                    <h3><i class="fas fa-envelope mr-2"></i>Newsletter</h3>
                    <p class="text-gray-600 mb-4">Subscribe to get the latest updates and insights delivered to your inbox.</p>
                    <form class="newsletter-form" id="newsletter-form">
                        <div class="mb-4">
                            <input type="email" 
                                   class="search-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500" 
                                   placeholder="Enter your email" 
                                   required>
                        </div>
                        <button type="submit" 
                                class="w-full bg-gradient-to-r from-yellow-primary to-yellow-light text-black font-bold py-3 px-6 rounded-lg hover:from-yellow-dark hover:to-yellow-primary transition-all duration-300 transform hover:scale-105">
                            Subscribe Now
                        </button>
                    </form>
                </div> -->

            </aside>

        </div>
    </div>
</main>
                    </div>
<!-- AJAX Handler for Dynamic Filtering -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filter functionality
    const filterButtons = document.querySelectorAll('.filter-btn');
    const blogPostsContainer = document.getElementById('blog-posts');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            filterButtons.forEach(btn => btn.classList.remove('active'));
            
            // Add active class to clicked button
            this.classList.add('active');
            
            // Get filter value
            const filterValue = this.getAttribute('data-filter');
            
            // Show loading state
            showLoading();
            
            // Make AJAX request
            fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    'action': 'filter_blog_posts',
                    'filter': filterValue,
                    'nonce': '<?php echo wp_create_nonce('blog_filter_nonce'); ?>'
                })
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if (data.success) {
                    // Fade out current posts
                    blogPostsContainer.style.opacity = '0';
                    
                    setTimeout(() => {
                        // Update content
                        blogPostsContainer.innerHTML = data.data.html;
                        
                        // Fade in new posts
                        blogPostsContainer.style.opacity = '1';
                        
                        // Reinitialize animations
                        initPostAnimations();
                    }, 300);
                } else {
                    console.error('Filter failed:', data.data);
                }
            })
            .catch(error => {
                hideLoading();
                console.error('Error:', error);
            });
        });
    });
    
    // Search functionality
    const searchForm = document.querySelector('form[role="search"]');
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const searchTerm = this.querySelector('input[name="s"]').value;
            
            if (searchTerm.trim() === '') {
                return;
            }
            
            showLoading();
            
            fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    'action': 'search_blog_posts',
                    'search': searchTerm,
                    'nonce': '<?php echo wp_create_nonce('blog_search_nonce'); ?>'
                })
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if (data.success) {
                    blogPostsContainer.style.opacity = '0';
                    
                    setTimeout(() => {
                        blogPostsContainer.innerHTML = data.data.html;
                        blogPostsContainer.style.opacity = '1';
                        initPostAnimations();
                    }, 300);
                }
            })
            .catch(error => {
                hideLoading();
                console.error('Error:', error);
            });
        });
    }
    
    // Newsletter form
    const newsletterForm = document.getElementById('newsletter-form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = this.querySelector('input[type="email"]').value;
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            
            submitBtn.textContent = 'Subscribing...';
            submitBtn.disabled = true;
            
            // Simulate newsletter subscription
            setTimeout(() => {
                submitBtn.textContent = 'Subscribed!';
                submitBtn.style.background = 'linear-gradient(to right, #10b981, #059669)';
                
                setTimeout(() => {
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                    submitBtn.style.background = '';
                    this.reset();
                }, 2000);
            }, 1500);
        });
    }
    
    // Loading functions
    function showLoading() {
        const loadingOverlay = document.getElementById('loadingOverlay');
        if (loadingOverlay) {
            loadingOverlay.classList.add('active');
        }
    }
    
    function hideLoading() {
        const loadingOverlay = document.getElementById('loadingOverlay');
        if (loadingOverlay) {
            loadingOverlay.classList.remove('active');
        }
    }
    
    // Initialize post animations
    function initPostAnimations() {
        const postCards = document.querySelectorAll('.post-card');
        postCards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            
            setTimeout(() => {
                card.style.transition = 'all 0.6s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });
    }
    
    // Initialize on page load
    initPostAnimations();
    
    // Infinite scroll functionality
    let isLoading = false;
    let currentPage = 1;
    
    function loadMorePosts() {
        if (isLoading) return;
        
        isLoading = true;
        currentPage++;
        
        fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                'action': 'load_more_posts',
                'page': currentPage,
                'nonce': '<?php echo wp_create_nonce('load_more_nonce'); ?>'
            })
        })
        .then(response => response.json())
        .then(data => {
            isLoading = false;
            if (data.success && data.data.html) {
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = data.data.html;
                
                const newPosts = tempDiv.querySelectorAll('.post-card');
                const postsGrid = document.querySelector('.grid.grid-cols-1.md\\:grid-cols-2');
                
                newPosts.forEach((post, index) => {
                    post.style.opacity = '0';
                    post.style.transform = 'translateY(30px)';
                    postsGrid.appendChild(post);
                    
                    setTimeout(() => {
                        post.style.transition = 'all 0.6s ease';
                        post.style.opacity = '1';
                        post.style.transform = 'translateY(0)';
                    }, index * 100);
                });
            }
        })
        .catch(error => {
            isLoading = false;
            console.error('Error:', error);
        });
    }
    
    // Scroll event for infinite loading
    window.addEventListener('scroll', function() {
        if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight - 1000) {
            loadMorePosts();
        }
    });
});
</script>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="flex flex-col items-center">
        <div class="loading-spinner mb-4"></div>
        <p class="text-white font-semibold">Loading posts...</p>
    </div>
</div>

<style>
/* Loading Overlay */
.loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(15, 23, 42, 0.9);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
}

.loading-overlay.active {
    opacity: 1;
    visibility: visible;
}

.loading-spinner {
    width: 60px;
    height: 60px;
    border: 4px solid rgba(255, 187, 0, 0.3);
    border-top: 4px solid var(--yellow-primary);
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Enhanced animations */
.post-card {
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.filter-btn {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.filter-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255, 187, 0, 0.3);
}

/* Newsletter form enhancements */
.newsletter-form button:hover {
    transform: scale(1.05);
    box-shadow: 0 10px 30px rgba(255, 187, 0, 0.4);
}

/* Responsive improvements */
@media (max-width: 768px) {
    .filter-container {
        padding: 1rem;
        margin: -2rem auto 2rem;
    }
    
    .filter-btn {
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
        margin: 0.25rem;
    }
    
    .sidebar-widget {
        padding: 1.5rem;
    }
}
</style>

<?php
// Add AJAX handlers in functions.php
add_action('wp_ajax_filter_blog_posts', 'handle_filter_blog_posts');
add_action('wp_ajax_nopriv_filter_blog_posts', 'handle_filter_blog_posts');

function handle_filter_blog_posts() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'blog_filter_nonce')) {
        wp_die('Security check failed');
    }
    
    $filter = sanitize_text_field($_POST['filter']);
    
    $args = array(
        'post_type' => 'post',
        'post_status' => 'publish',
        'posts_per_page' => 6,
        'ignore_sticky_posts' => 1
    );
    
    // Add category filter if not 'all'
    if ($filter !== 'all') {
        $args['category_name'] = $filter;
    }
    
    $query = new WP_Query($args);
    
    ob_start();
    
    if ($query->have_posts()) : ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <?php while ($query->have_posts()) : $query->the_post(); ?>
                <article <?php post_class('post-card flex flex-col rounded-xl overflow-hidden shadow-lg'); ?>>
                    <a href="<?php the_permalink(); ?>" class="block">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('large', array('class' => 'post-card-image w-full')); ?>
                        <?php else: ?>
                            <img class="post-card-image w-full" src="https://via.placeholder.com/600x400/e2e8f0/334155?text=<?php echo urlencode(get_bloginfo('name')); ?>" alt="<?php the_title_attribute(); ?>">
                        <?php endif; ?>
                    </a>
                    <div class="p-6 flex-grow flex flex-col">
                        <div class="mb-3">
                            <?php 
                            $categories = get_the_category();
                            if (!empty($categories)) {
                                echo '<span class="inline-block bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full font-medium">' . esc_html($categories[0]->name) . '</span>';
                            }
                            ?>
                        </div>
                        <h2 class="text-xl font-bold text-gray-900 mb-3">
                            <a href="<?php the_permalink(); ?>" class="hover:text-yellow-600 transition-colors duration-200">
                                <?php the_title(); ?>
                            </a>
                        </h2>
                        <div class="text-gray-600 mb-4 flex-grow">
                            <?php 
                            if (has_excerpt()) {
                                echo wp_trim_words(get_the_excerpt(), 25, '...');
                            } else {
                                echo wp_trim_words(get_the_content(), 25, '...');
                            }
                                                       ?>
                        </div>
                        <div class="mt-auto pt-4 border-t border-gray-200">
                            <div class="flex items-center justify-between text-sm text-gray-500">
                                <div class="flex items-center space-x-2">
                                    <span><?php echo get_the_date('F j, Y'); ?></span>
                                    <span>•</span>
                                    <span><?php echo get_the_author(); ?></span>
                                </div>
                                <a href="<?php the_permalink(); ?>" class="font-semibold text-yellow-600 hover:text-yellow-700 transition-colors">
                                    Read More <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
    <?php else : ?>
        <div class="text-center py-12">
            <div class="mb-6">
                <i class="fas fa-search text-6xl text-gray-300 mb-4"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-4">No Posts Found</h3>
            <p class="text-gray-600 mb-6">No posts match the selected filter. Try selecting a different category.</p>
            <button class="filter-btn active" data-filter="all">
                <i class="fas fa-refresh mr-2"></i>
                Show All Posts
            </button>
        </div>
    <?php endif;
    
    wp_reset_postdata();
    
    $html = ob_get_clean();
    
    wp_send_json_success(array('html' => $html));
}

// Search AJAX handler
add_action('wp_ajax_search_blog_posts', 'handle_search_blog_posts');
add_action('wp_ajax_nopriv_search_blog_posts', 'handle_search_blog_posts');

function handle_search_blog_posts() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'blog_search_nonce')) {
        wp_die('Security check failed');
    }
    
    $search_term = sanitize_text_field($_POST['search']);
    
    $args = array(
        'post_type' => 'post',
        'post_status' => 'publish',
        'posts_per_page' => 6,
        's' => $search_term,
        'ignore_sticky_posts' => 1
    );
    
    $query = new WP_Query($args);
    
    ob_start();
    
    if ($query->have_posts()) : ?>
        <div class="mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
            <p class="text-yellow-800">
                <i class="fas fa-search mr-2"></i>
                Found <?php echo $query->found_posts; ?> result(s) for "<strong><?php echo esc_html($search_term); ?></strong>"
            </p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <?php while ($query->have_posts()) : $query->the_post(); ?>
                <article <?php post_class('post-card flex flex-col rounded-xl overflow-hidden shadow-lg'); ?>>
                    <a href="<?php the_permalink(); ?>" class="block">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('large', array('class' => 'post-card-image w-full')); ?>
                        <?php else: ?>
                            <img class="post-card-image w-full" src="https://via.placeholder.com/600x400/e2e8f0/334155?text=<?php echo urlencode(get_bloginfo('name')); ?>" alt="<?php the_title_attribute(); ?>">
                        <?php endif; ?>
                    </a>
                    <div class="p-6 flex-grow flex flex-col">
                        <div class="mb-3">
                            <?php 
                            $categories = get_the_category();
                            if (!empty($categories)) {
                                echo '<span class="inline-block bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full font-medium">' . esc_html($categories[0]->name) . '</span>';
                            }
                            ?>
                        </div>
                        <h2 class="text-xl font-bold text-gray-900 mb-3">
                            <a href="<?php the_permalink(); ?>" class="hover:text-yellow-600 transition-colors duration-200">
                                <?php 
                                // Highlight search term in title
                                $title = get_the_title();
                                $highlighted_title = str_ireplace($search_term, '<mark class="bg-yellow-200">' . $search_term . '</mark>', $title);
                                echo $highlighted_title;
                                ?>
                            </a>
                        </h2>
                        <div class="text-gray-600 mb-4 flex-grow">
                            <?php 
                            $excerpt = has_excerpt() ? get_the_excerpt() : wp_trim_words(get_the_content(), 25, '...');
                            // Highlight search term in excerpt
                            $highlighted_excerpt = str_ireplace($search_term, '<mark class="bg-yellow-200">' . $search_term . '</mark>', $excerpt);
                            echo $highlighted_excerpt;
                            ?>
                        </div>
                        <div class="mt-auto pt-4 border-t border-gray-200">
                            <div class="flex items-center justify-between text-sm text-gray-500">
                                <div class="flex items-center space-x-2">
                                    <span><?php echo get_the_date('F j, Y'); ?></span>
                                    <span>•</span>
                                    <span><?php echo get_the_author(); ?></span>
                                </div>
                                <a href="<?php the_permalink(); ?>" class="font-semibold text-yellow-600 hover:text-yellow-700 transition-colors">
                                    Read More <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
    <?php else : ?>
        <div class="text-center py-12">
            <div class="mb-6">
                <i class="fas fa-search text-6xl text-gray-300 mb-4"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-4">No Results Found</h3>
            <p class="text-gray-600 mb-6">
                Sorry, no posts were found for "<strong><?php echo esc_html($search_term); ?></strong>". 
                Try searching with different keywords.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <button onclick="clearSearch()" class="px-6 py-3 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                    <i class="fas fa-times mr-2"></i>
                    Clear Search
                </button>
                <button class="filter-btn active" data-filter="all">
                    <i class="fas fa-list mr-2"></i>
                    Show All Posts
                </button>
            </div>
        </div>
    <?php endif;
    
    wp_reset_postdata();
    
    $html = ob_get_clean();
    
    wp_send_json_success(array('html' => $html));
}

// Load more posts AJAX handler
add_action('wp_ajax_load_more_posts', 'handle_load_more_posts');
add_action('wp_ajax_nopriv_load_more_posts', 'handle_load_more_posts');

function handle_load_more_posts() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'load_more_nonce')) {
        wp_die('Security check failed');
    }
    
    $page = intval($_POST['page']);
    
    $args = array(
        'post_type' => 'post',
        'post_status' => 'publish',
        'posts_per_page' => 6,
        'paged' => $page,
        'ignore_sticky_posts' => 1
    );
    
    $query = new WP_Query($args);
    
    ob_start();
    
    if ($query->have_posts()) :
        while ($query->have_posts()) : $query->the_post(); ?>
            <article <?php post_class('post-card flex flex-col rounded-xl overflow-hidden shadow-lg'); ?>>
                <a href="<?php the_permalink(); ?>" class="block">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('large', array('class' => 'post-card-image w-full')); ?>
                    <?php else: ?>
                        <img class="post-card-image w-full" src="https://via.placeholder.com/600x400/e2e8f0/334155?text=<?php echo urlencode(get_bloginfo('name')); ?>" alt="<?php the_title_attribute(); ?>">
                    <?php endif; ?>
                </a>
                <div class="p-6 flex-grow flex flex-col">
                    <div class="mb-3">
                        <?php 
                        $categories = get_the_category();
                        if (!empty($categories)) {
                            echo '<span class="inline-block bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full font-medium">' . esc_html($categories[0]->name) . '</span>';
                        }
                        ?>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3">
                        <a href="<?php the_permalink(); ?>" class="hover:text-yellow-600 transition-colors duration-200">
                            <?php the_title(); ?>
                        </a>
                    </h2>
                    <div class="text-gray-600 mb-4 flex-grow">
                        <?php 
                        if (has_excerpt()) {
                            echo wp_trim_words(get_the_excerpt(), 25, '...');
                        } else {
                            echo wp_trim_words(get_the_content(), 25, '...');
                        }
                        ?>
                    </div>
                    <div class="mt-auto pt-4 border-t border-gray-200">
                        <div class="flex items-center justify-between text-sm text-gray-500">
                            <div class="flex items-center space-x-2">
                                <span><?php echo get_the_date('F j, Y'); ?></span>
                                <span>•</span>
                                <span><?php echo get_the_author(); ?></span>
                            </div>
                            <a href="<?php the_permalink(); ?>" class="font-semibold text-yellow-600 hover:text-yellow-700 transition-colors">
                                Read More <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </article>
        <?php endwhile;
    endif;
    
    wp_reset_postdata();
    
    $html = ob_get_clean();
    
    wp_send_json_success(array('html' => $html));
}
?>

<!-- Additional JavaScript for enhanced functionality -->
<script>
// Clear search function
function clearSearch() {
    const searchInput = document.querySelector('input[name="s"]');
    if (searchInput) {
        searchInput.value = '';
    }
    
    // Reset to show all posts
    const allPostsBtn = document.querySelector('.filter-btn[data-filter="all"]');
    if (allPostsBtn) {
        allPostsBtn.click();
    }
}

// Enhanced scroll animations
function initScrollAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate');
            }
        });
    }, observerOptions);

    // Observe all post cards
    document.querySelectorAll('.post-card').forEach(card => {
        observer.observe(card);
    });

    // Observe sidebar widgets
    document.querySelectorAll('.sidebar-widget').forEach(widget => {
        observer.observe(widget);
    });
}

// Initialize scroll animations on page load
document.addEventListener('DOMContentLoaded', function() {
    initScrollAnimations();
    
    // Add smooth scrolling to top button
    const scrollToTopBtn = document.createElement('button');
    scrollToTopBtn.innerHTML = '<i class="fas fa-arrow-up"></i>';
    scrollToTopBtn.className = 'fixed bottom-8 right-8 w-12 h-12 bg-yellow-primary text-black rounded-full shadow-lg hover:bg-yellow-dark transition-all duration-300 transform hover:scale-110 z-50 opacity-0 invisible';
    scrollToTopBtn.id = 'scrollToTop';
    document.body.appendChild(scrollToTopBtn);
    
    // Show/hide scroll to top button
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            scrollToTopBtn.classList.remove('opacity-0', 'invisible');
        } else {
            scrollToTopBtn.classList.add('opacity-0', 'invisible');
        }
    });
    
    // Scroll to top functionality
    scrollToTopBtn.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
    
    // Enhanced filter button animations
    const filterButtons = document.querySelectorAll('.filter-btn');
    filterButtons.forEach(button => {
        button.addEventListener('mouseenter', function() {
            if (!this.classList.contains('active')) {
                this.style.transform = 'translateY(-2px) scale(1.05)';
                this.style.boxShadow = '0 8px 25px rgba(255, 187, 0, 0.2)';
            }
        });
        
        button.addEventListener('mouseleave', function() {
            if (!this.classList.contains('active')) {
                this.style.transform = '';
                this.style.boxShadow = '';
            }
        });
    });
    
    // Enhanced post card hover effects
    document.querySelectorAll('.post-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            const image = this.querySelector('.post-card-image');
            if (image) {
                image.style.transform = 'scale(1.1)';
            }
        });
        
        card.addEventListener('mouseleave', function() {
            const image = this.querySelector('.post-card-image');
            if (image) {
                image.style.transform = 'scale(1)';
            }
        });
    });
});

// Keyboard navigation for filters
document.addEventListener('keydown', function(e) {
    if (e.target.classList.contains('filter-btn')) {
        const filterButtons = Array.from(document.querySelectorAll('.filter-btn'));
        const currentIndex = filterButtons.indexOf(e.target);
        
                if (e.key === 'ArrowRight') {
            const nextIndex = (currentIndex + 1) % filterButtons.length;
            filterButtons[nextIndex].focus();
        } else if (e.key === 'ArrowLeft') {
            const prevIndex = (currentIndex - 1 + filterButtons.length) % filterButtons.length;
            filterButtons[prevIndex].focus();
        } else if (e.key === 'Enter') {
            filterButtons[currentIndex].click();
        }
    }
});
</script>

<?php get_footer(); ?>
