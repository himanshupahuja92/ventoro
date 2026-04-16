<?php
/*
Template Name: Home Page Template
*/

get_header(); ?>


<section class="insight-hero">
    <div class="container text-center">

        <h1 class="hero-title">Expert Insights for Business Success</h1>

        <p class="hero-subtitle">
           Discover how to maximize business ROI with innovative solutions from <a href="https://www.suntecindia.com/">SunTec India.</a> Our blog offers actionable tips, comprehensive 
guides, and the latest trends in technology and digital services, helping you to drive efficiency and growth.
        </p>

        <div class="search-wrapper mx-auto">
            <div class="search-box">
                <div class="search-icon">
                   <img src="wp-content/themes/suntecindia/img/search-icon.svg" class="img-fluid">
                </div>

               <!-- <input type="text" placeholder="Search Insight on AI, Amazon, eCommerce..." />

                <button class="search-btn">
                    Explore All Insights
                </button>--->
				<?php echo do_shortcode('[live_ajax_search]');?>
                </div>
        </div>

    </div>
</section>
<!--<section class="expertise-section py-5">
  <div class="container">

    <h2 class="mb-4 fw-bold">Explore by Expertise</h2>

    <!-- Unified Tabs Container -->
<!--<div class="expertise-tabs-container">

      <ul class="nav expertise-tabs" role="tablist">

        <li class="nav-item">
          <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab1">
            Data, AI &<br>Automation
          </button>
        </li>

        <li class="nav-item">
          <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab2">
            Business Process<br>Services (BPO/BPM)
          </button>
        </li>

        <li class="nav-item">
          <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab3">
            Digital Engineering<br>& Software
          </button>
        </li>

        <li class="nav-item">
          <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab4">
            eCommerce &<br>Digital Commerce
          </button>
        </li>

        <li class="nav-item">
          <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab5">
            Industry<br>Solutions
          </button>
        </li>

        <li class="nav-item">
          <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab6">
            Insights, Trends<br>& Guides
          </button>
        </li>

      </ul>

    </div>

    <!-- Content Box -->
  <!----  <div class="tab-content expertise-content">

      <div class="tab-pane fade show active" id="tab2">
        <div class="expertise-pills">
          <a href="#">eCommerce Development</a>
          <a href="#">Marketplace Management</a>
          <a href="#" class="pill-active">Product Catalog Management</a>
          <a href="#">Order & Inventory Operations</a>
          <a href="#">Digital Merchandising</a>
          <a href="#">eCommerce Automation</a>
          <a href="#">Platform Comparisons (Shopify, Magento, etc)</a>
        </div>
      </div>

    </div>

  </div>
</section>---->

<?php echo do_shortcode('[dynamic_expertise_tabs]'); ?>
<?php
// Get ACF group field
$featured_group = get_field('manage_featured_posts_section');

if (!empty($featured_group)) :

    $left_post  = $featured_group['left'];
    $right_post = $featured_group['right'];

    // Get page ID if needed (for safety)
?>

<?php if ($left_post || $right_post) : ?>
<section class="featured-blog">
    <div class="container">

        <div class="featured-row">

            <?php if ($left_post) : 
                $post = $left_post;
                setup_postdata($post);

                $author_id    = get_the_author_meta('ID');
                $author_name  = get_the_author();
                $author_link  = get_author_posts_url($author_id);
                $author_image = get_avatar_url($author_id);

                $categories = get_the_category();
                $category   = !empty($categories) ? $categories[0]->name : '';
            ?>
            <!-- LEFT BIG CARD -->
            <div class="blog-card large-card">
                <div class="blog-image">
                    <a href="<?php the_permalink(); ?>">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('large'); ?>
                        <?php else : ?>
                            <img src="<?php echo get_template_directory_uri(); ?>/img/Blog-banner01.jpg" alt="<?php the_title(); ?>">
                        <?php endif; ?>
                    </a>

                    <?php if ($category) : ?>
                        <a href="<?php echo esc_url(get_category_link($categories[0]->term_id)); ?>" class="blog-badge">
                            <?php echo esc_html($category); ?>
                        </a>
                    <?php endif; ?>
                </div>

                <div class="blog-content">
                    <h3>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_title(); ?>
                        </a>
                    </h3>

                    <p>
                        <?php echo wp_trim_words(get_the_excerpt(), 25, '...'); ?>
                    </p>

                    <div class="blog-author">
                        <a href="<?php echo esc_url($author_link); ?>">
                            <img src="<?php echo esc_url($author_image); ?>" alt="<?php echo esc_attr($author_name); ?>">
                        </a>
                        <a href="<?php echo esc_url($author_link); ?>">
                            <span>By <?php echo esc_html($author_name); ?></span>
                        </a>
                    </div>

                    <a href="<?php the_permalink(); ?>" class="read-more">Read More</a>
                </div>
            </div>
            <?php 
            wp_reset_postdata();
            endif; 
            ?>



            <?php if ($right_post) : 
                $post = $right_post;
                setup_postdata($post);

                // Get custom ACF image field for small card
                $small_image = get_field('small_featured_image', $post->ID);

                $author_id    = get_the_author_meta('ID');
                $author_name  = get_the_author();
                $author_link  = get_author_posts_url($author_id);
                $author_image = get_avatar_url($author_id);

                $categories = get_the_category();
                $category   = !empty($categories) ? $categories[0]->name : '';
            ?>
            <!-- RIGHT SMALL CARD -->
            <div class="blog-card small-card">
                <div class="blog-image">
                    <a href="<?php the_permalink(); ?>">
                        <?php if ($small_image) : ?>
                            <img src="<?php echo esc_url($small_image['url']); ?>" alt="<?php the_title(); ?>">
                        <?php elseif (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('medium'); ?>
                        <?php else : ?>
                            <img src="<?php echo get_template_directory_uri(); ?>/img/blog-banner-02.jpg" alt="<?php the_title(); ?>">
                        <?php endif; ?>
                    </a>

                    <?php if ($category) : ?>
                        <a href="<?php echo esc_url(get_category_link($categories[0]->term_id)); ?>" class="blog-badge">
                            <?php echo esc_html($category); ?>
                        </a>
                    <?php endif; ?>
                </div>

                <div class="blog-content">
                    <h3>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_title(); ?>
                        </a>
                    </h3>

                    <div class="blog-author">
                        <a href="<?php echo esc_url($author_link); ?>">
                            <img src="<?php echo esc_url($author_image); ?>" alt="<?php echo esc_attr($author_name); ?>">
                        </a>
                        <a href="<?php echo esc_url($author_link); ?>">
                            <span>By <?php echo esc_html($author_name); ?></span>
                        </a>
                    </div>

                    <a href="<?php the_permalink(); ?>" class="read-more">Read More</a>
                </div>
            </div>
            <?php 
            wp_reset_postdata();
            endif; 
            ?>

        </div>

    </div>
</section>
<?php endif; ?>

<?php endif; ?>

<?php
// Get current page ID (use specific ID if this is homepage template)
$page_id = get_the_ID();

// Get custom field value (meta key: home_selected_category)
$selected_category = get_post_meta($page_id, '_home_selected_category', true);
// Stop rendering section if no category is selected
if (!empty($selected_category)) :

    $cat_id   = '';
    $cat_name = '';
    $cat_link = '';

    // If stored value is Category ID
    if (is_numeric($selected_category)) {
        $cat_id = (int) $selected_category;
        $term   = get_term($cat_id, 'category');

        if ($term && !is_wp_error($term)) {
            $cat_name = $term->name;
            $cat_link = get_term_link($term);
        }
    } 
    // If stored value is Category Slug
    else {
        $term = get_term_by('slug', $selected_category, 'category');

        if ($term && !is_wp_error($term)) {
            $cat_id   = $term->term_id;
            $cat_name = $term->name;
            $cat_link = get_term_link($term);
        }
    }

    // Only show section if valid category exists
    if ($cat_id) :
?>

<section class="amazon-insights">
    <div class="container">

        <!-- Header Row -->
        <div class="insight-header">
            <h2><?php echo esc_html($cat_name . ' Insights'); ?></h2>

            <?php if ($cat_link) : ?>
                <a href="<?php echo esc_url($cat_link); ?>" class="insight-btn">
                    View All <?php echo esc_html($cat_name); ?> →
                </a>
            <?php endif; ?>
        </div>

        <!-- Cards Row -->
        <div class="row g-4">

            <?php
            $args = array(
                'post_type'      => 'post',
                'posts_per_page' => 3,
                'cat'            => $cat_id,
                'post_status'    => 'publish'
            );

            $insight_query = new WP_Query($args);

            if ($insight_query->have_posts()) :
                while ($insight_query->have_posts()) : $insight_query->the_post();

                    $author_id    = get_the_author_meta('ID');
                    $author_name  = get_the_author();
                    $author_link  = get_author_posts_url($author_id);
                    $author_image = get_avatar_url($author_id);

                    $categories = get_the_category();
                    $post_cat   = !empty($categories) ? $categories[0]->name : '';
            ?>

                <div class="col-lg-4 col-md-6">
                    <div class="insight-card">

                        <div class="insight-image">
                            <a href="<?php the_permalink(); ?>">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('medium_large', array('class' => 'img-fluid')); ?>
                                <?php endif; ?>
                            </a>
                        </div>

                        <div class="insight-body">

                            <div class="meta-row">
                                <?php if ($post_cat) : ?>
                                    <a href="<?php echo esc_url(get_category_link($categories[0]->term_id)); ?>" class="category-pill">
                                        <?php echo esc_html($post_cat); ?>
                                </a>
                                <?php endif; ?>

                                <div class="author">
                                    <a href="<?php echo esc_url($author_link); ?>">
                                        <img src="<?php echo esc_url($author_image); ?>" alt="<?php echo esc_attr($author_name); ?>">
                                        <div>By <?php echo esc_html($author_name); ?></div>
                                    </a>
                                </div>
                            </div>

                            <h3>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h3>

                            <a href="<?php the_permalink(); ?>" class="read-more">
                                Read More
                            </a>

                        </div>
                    </div>
                </div>

            <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>

        </div>
    </div>
</section>

<?php
    endif; // valid category check
endif; // meta not empty check
?>

<section class="latest-articles">
    <div class="container">
        <div class="row">

            <!-- LEFT ARTICLES GRID -->
            <div class="col-lg-8">
    <h2 class="section-title">Latest Articles</h2>

    <div class="articles-grid">

        <?php
        $args = array(
            'post_type'      => 'post',
            'posts_per_page' => 4,
            'post_status'    => 'publish'
        );

        $latest_articles = new WP_Query($args);

        if ($latest_articles->have_posts()) :
            while ($latest_articles->have_posts()) : $latest_articles->the_post();

                $author_id = get_the_author_meta('ID');
                $author_name = get_the_author();
                $author_link = get_author_posts_url($author_id);
                $author_image = get_avatar_url($author_id);
                $categories = get_the_category();
                $category_name = !empty($categories) ? $categories[0]->name : '';
        ?>

            <div class="article-item">
                <div class="meta-row">
                    
                    <?php if($category_name) : ?>
                         <a href="<?php echo esc_url(get_category_link($categories[0]->term_id)); ?>" class="category-pill"><?php echo esc_html($category_name); ?></a>
                    <?php endif; ?>

                    <div class="author">
                        <a href="<?php echo esc_url($author_link); ?>">
                            <img src="<?php echo esc_url($author_image); ?>" alt="<?php echo esc_attr($author_name); ?>">
                            <div><?php echo esc_html($author_name); ?></div>
                        </a>
                    </div>
                </div>

                <h3>
                    <a href="<?php the_permalink(); ?>">
                        <?php the_title(); ?>
                    </a>
                </h3>

                <p>
                    <?php echo wp_trim_words(get_the_excerpt(), 25, '...'); ?>
                </p>

                <a href="<?php the_permalink(); ?>" class="read-more">Read More</a>
            </div>

        <?php
            endwhile;
            wp_reset_postdata();
        else :
            echo '<p>No articles found.</p>';
        endif;
        ?>

    </div>
</div>

            <!-- RIGHT PANEL -->
       <div class="col-lg-4">
    <div class="most-read-panel">
        <h3>Most Read This Month</h3>

        <ol>
            <?php
            // Get SCF Post Object field
            $most_read_posts = get_field('most_read_this_month'); // change field name if needed

            if ($most_read_posts) :
                $count = 1;
                foreach ($most_read_posts as $post) :
                    setup_postdata($post);

                    // Add active class to 3rd item (like your static HTML)
                    $active_class = ($count == 3) ? 'active' : '';
            ?>
                    <li class="<?php echo esc_attr($active_class); ?>">
                        <a href="<?php the_permalink(); ?>">
                            <?php the_title(); ?>
                        </a>
                    </li>
            <?php
                    $count++;
                endforeach;
                wp_reset_postdata();
            else :
                echo '<li>No posts selected.</li>';
            endif;
            ?>
        </ol>

    </div>
</div>

        </div>
    </div>
</section>


<?php
// Get all insight group fields
$insight_1 = get_field('insight_1');
$insight_2 = get_field('insight_2');
$insight_3 = get_field('insight_3');
$insight_4 = get_field('insight_4');

// Combine into array for looping
$insights = array(
    array('data' => $insight_1, 'class' => 'service-card-1'),
    array('data' => $insight_2, 'class' => 'service-card-2'),
    array('data' => $insight_3, 'class' => 'service-card-3'),
    array('data' => $insight_4, 'class' => 'service-card-4'),
);

// Check if any insight has content
$has_content = false;
foreach ($insights as $item) {
    if (!empty($item['data']['mtitle']) || !empty($item['data']['content']) || !empty($item['data']['icon'])) {
        $has_content = true;
        break;
    }
}

// Show section only if data exists
if ($has_content) :
?>
<section class="service-section"> 
    <div class="container">

        <h2 class="section-title">Ready to Operationalize These Insights?</h2>

        <div class="row g-4">

            <?php foreach ($insights as $item) : 
                $insight = $item['data'];

                // Skip this card if completely empty
                if (empty($insight['mtitle']) && empty($insight['content']) && empty($insight['icon'])) {
                    continue;
                }

                $icon    = $insight['icon'];
                $title   = $insight['title'];
                $content = $insight['content'];
                $link    = $insight['link'];
            ?>
                <div class="col-lg-3 col-md-6">
                    <div class="service-card <?php echo esc_attr($item['class']); ?>">

                        <div class="service-header">
                            <?php if (!empty($icon)) : ?>
                                <div class="image-box"> 
                                    <img src="<?php echo esc_url($icon['url']); ?>" 
                                         alt="<?php echo esc_attr($title); ?>" 
                                         class="img-fluid">
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($title)) : ?>
                                <h4 class="service-title">
                                    <?php echo esc_html($title); ?>
                                </h4>
                            <?php endif; ?>
                        </div>

                        <?php if (!empty($content)) : ?>
                            <p class="service-text">
                                <?php echo esc_html($content); ?>
                            </p>
                        <?php endif; ?>

                        <?php if (!empty($link)) : ?>
                            <a href="<?php echo esc_url($link); ?>" class="custom-btn">
                                Learn More 
                            </a>
                        <?php endif; ?>

                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    </div>
</section>
<?php endif; ?>



	
<?php //get_sidebar(); ?>
<?php get_footer(); ?>