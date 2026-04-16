<?php
/**
 * The template for displaying Category pages
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package WordPress
 * @subpackage Twenty_Thirteen
 * @since Twenty Thirteen 1.0
 */

 get_header(); ?>
<?php echo do_shortcode('[dynamic_expertise_tabs]'); ?>
<?php
// Get current category object
$current_category = get_queried_object();

$cat_id   = $current_category->term_id;
$cat_name = $current_category->name;
$cat_link = get_category_link($cat_id);
?>

<section class="amazon-insights">
    <div class="container">

        <!-- Cards Row -->
        <div class="row g-4">

            <?php
            $args = array(
                'post_type'      => 'post',
                'posts_per_page' => 9, // change if needed
                'cat'            => $cat_id,
                'post_status'    => 'publish',
                'paged'          => get_query_var('paged') ? get_query_var('paged') : 1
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

                // Pagination
                echo paginate_links(array(
                    'total' => $insight_query->max_num_pages
                ));

                wp_reset_postdata();

            else :
                echo '<p>No posts found.</p>';
            endif;
            ?>

        </div>
    </div>
</section>

<?php get_footer(); ?>