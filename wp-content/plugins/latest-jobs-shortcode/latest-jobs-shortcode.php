<?php
/*
Plugin Name: Latest Jobs Shortcode
Description: Show latest jobs using shortcode [latest_jobs]
Version: 1.0
Author: Sakina Zehra
*/

if (!defined('ABSPATH')) exit; // direct access prevent

// Latest Jobs Shortcode
function latest_jobs_shortcode($atts) {
    $atts = shortcode_atts(array(
        'posts' => 5, // kitne jobs show karne hain
    ), $atts, 'latest_jobs');

    $args = array(
        'post_type' => 'jobs',
        'posts_per_page' => intval($atts['posts']),
        'orderby' => 'date',
        'order' => 'DESC',
    );

    $query = new WP_Query($args);

    $output = '<div class="jobs-list">';

    if($query->have_posts()){
        while($query->have_posts()){
            $query->the_post();

            $output .= '<div class="job-card">';
            $output .= '<span class="top-time-tag">'.human_time_diff(get_the_time('U'), current_time('timestamp')).' ago</span>';
            $output .= '<div class="job-header-flex">';
            $output .= '<div class="company-logo-box"><i class="fas fa-building"></i></div>';
            $output .= '<div>';
            $output .= '<h3><a href="'.get_the_permalink().'">'.get_the_title().'</a></h3>';
            $output .= '<div class="meta-pills">';
            $output .= '<span><i class="fas fa-briefcase"></i> '.get_field('job-position').'</span>';
            $output .= '<span><i class="fas fa-clock"></i> '.get_field('job_type').'</span>';

            // Salary safely show karna
            $salary_min = get_field('job_salary_min');
            $salary_max = get_field('job_salary_max');
            if(is_numeric($salary_min) && is_numeric($salary_max)){
                $output .= '<span><i class="fas fa-dollar-sign"></i> $' . number_format($salary_min) . ' - $' . number_format($salary_max) . '</span>';
            }

            $output .= '<span><i class="fas fa-map-marker-alt"></i> '.get_field('job-location').'</span>';
            $output .= '</div>'; // meta-pills
            $output .= '</div>'; // div inner
            $output .= '<a href="'.get_the_permalink().'" class="job-detailss-btn">Job Details</a>';
            $output .= '</div>'; // job-header-flex
            $output .= '</div>'; // job-card
        }
    } else {
        $output .= '<p>No Jobs Found</p>';
    }

    $output .= '</div>'; // jobs-list
    wp_reset_postdata();
    return $output;
}
add_shortcode('latest_jobs', 'latest_jobs_shortcode');