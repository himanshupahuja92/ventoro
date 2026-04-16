<?php
get_header();
?>

<section class="amazon-insights py-5">
    <div class="container">

        <!-- Header Row -->
        <div class="insight-header mb-4">
            <h2>
                Search Results for: "<?php echo esc_html(get_search_query()); ?>"
            </h2>
        </div>

        <?php if (have_posts()) : ?>

            <div class="row g-4">

                <?php while (have_posts()) : the_post();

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

                <?php endwhile; ?>

            </div>

            <!-- Pagination -->
            <div class="mt-4">
                <?php the_posts_pagination(); ?>
            </div>

        <?php else : ?>

            <p>No results found. Try another search.</p>

        <?php endif; ?>

    </div>
</section>

<?php get_footer(); ?>