<?php get_header(); ?>

<!-- SAME BANNER -->
<div class="jobs-banner">
    <i class="fas fa-search"></i> Search Results
</div>

<div class="jobs-container">
    <div class="jobs-list">

        <!--  Search Query -->
        <h2 style="margin-bottom:20px;">
            Results for: "<?php echo esc_html(get_search_query()); ?>"
        </h2>

        <?php if (have_posts()): ?>

            <?php while (have_posts()):
                the_post(); ?>

                <div class="job-card">

                    <!-- Bookmark -->
                    <span class="bookmark-icon">
                        <i class="fas fa-bookmark"></i>
                    </span>

                    <!-- Time -->
                    <span class="top-time-tag">
                        <?php echo human_time_diff(get_the_time('U'), current_time('timestamp')) . ' ago'; ?>
                    </span>

                    <div class="job-header-flex">

                        <!-- Logo -->
                        <div class="company-logo-box">
                            <?php if (has_post_thumbnail()) {
                                the_post_thumbnail('thumbnail');
                            } else {
                                echo '<i class="fas fa-briefcase"></i>';
                            } ?>
                        </div>

                        <!-- Content -->
                        <div>

                            <!--  Title + Link -->
                            <h3>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h3>
                            <!--  Excerpt ADD KIYA -->
                            <p class="job-excerpt">
                                <?php echo wp_trim_words(get_the_excerpt(), 15); ?>
                            </p>
                            <!--  Meta Fields -->
                            <div class="meta-pills">

                                <?php if (get_field('job-position')): ?>
                                    <span><i class="fas fa-briefcase"></i> <?php the_field('job-position'); ?></span>
                                <?php endif; ?>

                                <?php if (get_field('job_type')): ?>
                                    <span><i class="fas fa-clock"></i> <?php the_field('job_type'); ?></span>
                                <?php endif; ?>

                                <?php if (get_field('job-salary')): ?>
                                    <span><i class="fas fa-dollar-sign"></i> <?php the_field('job-salary'); ?></span>
                                <?php endif; ?>

                                <?php if (get_field('job-location')): ?>
                                    <span><i class="fas fa-map-marker-alt"></i> <?php the_field('job-location'); ?></span>
                                <?php endif; ?>

                            </div>



                        </div>

                        <!-- Button -->
                        <a href="<?php the_permalink(); ?>" class="job-detailss-btn">
                            View Details
                        </a>

                    </div>
                </div>

            <?php endwhile; ?>

            <!--  PAGINATION ADD KI -->
            <div class="pagination" style="margin-top:30px;">
                <?php the_posts_pagination(); ?>
            </div>

        <?php else: ?>

            <!--  NO RESULT UI IMPROVED -->
            <div class="no-results">
    <h2>No Results Found</h2>
    <p>No matching jobs found.</p>
    <?php get_search_form(); ?>
</div>

                

        <?php endif; ?>

    </div>
</div>

<?php get_footer(); ?>