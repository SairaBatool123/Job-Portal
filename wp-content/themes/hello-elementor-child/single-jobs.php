<?php get_header(); ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- <div class="job-details-banner">
    <h1>Job Details</h1>
</div> -->

<div class="single-job-container">
    <div class="single-job-wrapper">

        <div class="job-left-column">

            <div class="job-header-card">
                <div class="job-header-flex">
                    <div class="company-logo-box">
                        <i class="fas fa-building"></i>
                    </div>
                    <div class="title-meta">
                        <span
                            class="top-time-tag"><?php echo human_time_diff(get_the_time('U'), current_time('timestamp')); ?>
                            ago</span>
                        <h2><?php the_title(); ?></h2>
                        <p class="comp-name-row"><strong><?php the_field('company_name'); ?></strong></p>

                        <div class="meta-pills">
                            <span><i class="fas fa-briefcase"></i>
                                <?php
                                $terms = get_the_terms(get_the_ID(), 'job_category');
                                if ($terms && !is_wp_error($terms)) {
                                    echo $terms[0]->name;
                                } else {
                                    echo 'No Category';
                                }
                                ?>
                            </span>
                            <span><i class="far fa-clock"></i> <?php the_field('job_type'); ?></span>
                            <span><i class="fas fa-dollar-sign"></i> $<?php the_field('job_salary_min'); ?> -
                                $<?php the_field('job_salary_max'); ?></span>
                            <span><i class="fas fa-map-marker-alt"></i> <?php the_field('job-location'); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="job-body-content">
                <div class="content-section">
                    <h3>Job Description</h3>
                    <div class="text-block"><?php the_content(); ?></div>
                </div>

                <div class="content-section list-check-style">
                    <h3>Key Responsibilities</h3>
                    <?php the_field('key-resposibilities'); ?>
                </div>

                <div class="content-section list-check-style">
                    <h3>Professional Skills</h3>
                    <?php the_field('professional-skills'); ?>
                </div>

                <div class="job-tags-area">
                    <strong>Tags:</strong>
                    <div class="tags-row">
                        <?php
                        $tags = get_the_terms(get_the_ID(), 'job_skill');
                        if ($tags && !is_wp_error($tags)) {
                            foreach ($tags as $tag) {
                                echo '<span class="tag-pill">' . $tag->name . '</span>';
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>

            <div class="related-jobs-area">
                <h3>Related Jobs</h3>
                <?php
                $related = new WP_Query([
                    'post_type' => 'jobs',
                    'posts_per_page' => 3,
                    'post__not_in' => [get_the_ID()]
                ]);
                if ($related->have_posts()):
                    while ($related->have_posts()):
                        $related->the_post(); ?>

                        <div class="rel-card">
                            <div class="rel-card-flex">
                                <div class="rel-logo-box">
                                    <i class="fas fa-building"></i>
                                </div>
                                <div class="rel-title-meta">
                                    <h4><?php the_title(); ?></h4>
                                    <div class="rel-meta-pills">
                                        <span><i class="fas fa-briefcase"></i>
                                            <?php echo get_the_term_list(get_the_ID(), 'job_category', '', ', '); ?></span>
                                        <span><i class="far fa-clock"></i> <?php the_field('job_type'); ?></span>
                                        <span><i class="fas fa-money-bill-wave"></i>
                                            <?php
                                            $min = get_field('job_salary_min');
                                            $max = get_field('job_salary_max');

                                            if ($min && $max) {
                                                echo '$' . number_format($min) . ' - $' . number_format($max);
                                            } else {
                                                echo 'Not specified';
                                            }
                                            ?>
                                        </span>
                                    </div>
                                </div>
                                <a href="<?php the_permalink(); ?>" class="job-details-btn">Job Details</a>
                            </div>
                        </div>

                    <?php endwhile;
                    wp_reset_postdata();
                endif; ?>
            </div>
        </div>

        <div class="job-right-sidebar">
           <a href="<?php echo get_permalink(get_page_by_path('contact-us')); ?>?job-title=<?php echo urlencode(get_the_title()); ?>"
class="apply-full-btn">Apply Job</a>

            <div class="sidebar-box overview-box">
                <h4>Job Overview</h4>
                <div class="overview-item"><span><i class="fas fa-user-tie"></i> Job Title</span>
                    <strong><?php the_title(); ?></strong>
                </div>
                <div class="overview-item"><span><i class="far fa-clock"></i> Job Type</span>
                    <strong><?php the_field('job_type'); ?></strong>
                </div>
                <div class="overview-item"><span><i class="fas fa-list"></i> Category</span> <strong>
                        <?php
                        $side_cat = get_the_term_list(get_the_ID(), 'job_category', '', ', ');
                        echo (!is_wp_error($side_cat)) ? strip_tags($side_cat) : 'N/A';
                        ?></strong></div>
                <div class="overview-item"><span><i class="fas fa-history"></i> Experience</span>
                    <strong><?php the_field('job-experience'); ?></strong>
                </div>
                <div class="overview-item"><span><i class="fas fa-graduation-cap"></i> Degree</span>
                    <strong><?php the_field('job-degree'); ?></strong>
                </div>
                <div class="overview-item"><span><i class="fas fa-wallet"></i> Salary</span>
                    <strong>
                        <?php
                        $min = get_field('job_salary_min');
                        $max = get_field('job_salary_max');

                        if ($min && $max) {
                            echo '$' . number_format($min) . ' - $' . number_format($max);
                        } else {
                            echo 'Not specified';
                        }
                        ?>
                    </strong>
                </div>
                <div class="overview-item"><span><i class="fas fa-map-location-dot"></i> Location</span>
                    <strong><?php the_field('job-location'); ?></strong>
                </div>

                <div class="sidebar-map">
                    <iframe width="100%" height="200" frameborder="0" style="border:0"
                        src="https://maps.google.com/maps?q=<?php echo urlencode(get_field('job-location')); ?>&t=&z=13&ie=UTF8&iwloc=&output=embed"></iframe>
                </div>
            </div>

            <div class="sidebar-box contact-box" id="job-contact-form">
                <h4>Send Us Message</h4>
                <div class="custom-cf7-style">
                    <?php
                    echo do_shortcode('[contact-form-7 id="4ef25e4" title="Contact form 1" job-title="' . get_the_title() . '"]');
                    ?>
                </div>
            </div>
        </div>

    </div>
</div>

<?php get_footer(); ?>