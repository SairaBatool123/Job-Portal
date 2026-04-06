<?php
/*
Template Name: Locations Archive
*/

get_header();

$location = isset($_GET['location']) ? sanitize_text_field($_GET['location']) : '';
?>

<div class="jobs-banner">
    <i class="fas fa-map-marker-alt"></i> <?php echo $location ? $location : 'All Locations'; ?>
</div>

<div class="jobs-container">
    <div class="jobs-list">

<?php
$args = array(
    'post_type' => 'post',
    'posts_per_page' => -1,
);

// Apply filter only if location exists
if ($location) {
    $args['meta_query'] = array(
        array(
            'key' => 'job-location',
            'value' => $location,
            'compare' => 'LIKE'
        )
    );
}

$query = new WP_Query($args);

if ($query->have_posts()) :
while ($query->have_posts()) : $query->the_post();
?>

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

<?php endwhile;
else : ?>
    <p>No jobs found in this location</p>
<?php endif;

wp_reset_postdata();
?>

    </div>
</div>

<?php get_footer(); ?>