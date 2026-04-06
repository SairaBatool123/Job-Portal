<?php
/**
 * Custom Taxonomy Archive Template for 'job_category'
 */

get_header();
?>

<div class="jobs-banner">
    <i class="fas fa-tags"></i> <?php single_term_title(); ?>
</div>

<div class="jobs-container">
    <div class="jobs-list">

    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

        <div class="job-card">
            <span class="top-time-tag">
                <?php echo human_time_diff(get_the_time('U'), current_time('timestamp')) . ' ago'; ?>
            </span>

            <div class="job-header-flex">
                <div class="company-logo-box"><i class="fas fa-building"></i></div>

                <div>
                    <h3><?php the_title(); ?></h3>

                    <div class="meta-pills">

                        <?php if (get_field('company-name')) : ?>
                            <span><i class="fas fa-building"></i> <?php the_field('company-name'); ?></span>
                        <?php endif; ?>

                        <?php if (get_field('job-position')) : ?>
                            <span><i class="fas fa-briefcase"></i> <?php the_field('job-position'); ?></span>
                        <?php endif; ?>

                        <?php if (get_field('job_type')) : ?>
                            <span><i class="fas fa-clock"></i> <?php the_field('job_type'); ?></span>
                        <?php endif; ?>

                        <?php if (get_field('job-salary')) : ?>
                            <span><i class="fas fa-dollar-sign"></i> <?php the_field('job-salary'); ?></span>
                        <?php endif; ?>

                        <?php if (get_field('job-location')) : ?>
                            <span><i class="fas fa-map-marker-alt"></i> <?php the_field('job-location'); ?></span>
                        <?php endif; ?>

                    </div>
                </div>

                <a href="<?php the_permalink(); ?>" class="job-detailss-btn">Job Details</a>
            </div>
        </div>

    <?php endwhile; else : ?>
        <p>No jobs found in this category</p>
    <?php endif; ?>

    </div>
</div>

<?php get_footer(); ?>