<?php
/*
Plugin Name: Job Portal Plugin
Description: Jobs CPT + Taxonomy + Shortcode
Version: 1.0
Author: Sakina
*/

if ( ! defined( 'ABSPATH' ) ) exit;

//////////////////////////////
// 1. CUSTOM POST TYPE (JOBS)
//////////////////////////////

function jpp_create_jobs_post_type() {

    register_post_type('jobs', array(
        'labels' => array(
            'name' => 'Jobs',
            'singular_name' => 'Job'
        ),
        'public' => true,
        'menu_icon' => 'dashicons-briefcase',
        'supports' => array('title', 'editor','thumbnail'),
        'has_archive' => true,
        'rewrite' => array('slug' => 'jobs')
    ));
}
add_action('init', 'jpp_create_jobs_post_type');

//////////////////////////////
// 2. TAXONOMY (JOB TYPES)
//////////////////////////////

function jpp_create_job_taxonomy() {

    register_taxonomy('job_type', 'jobs', array(
        'label' => 'Job Types',
        'hierarchical' => true,
        'rewrite' => array('slug' => 'job-type')
    ));
}
add_action('init', 'jpp_create_job_taxonomy');

//////////////////////////////
// 3. SHORTCODE (RECENT JOBS UI)
//////////////////////////////

function jpp_recent_jobs_shortcode() {

    $args = array(
        'post_type' => 'jobs',
        'posts_per_page' => 5
    );

    $query = new WP_Query($args);

    $output = '<div class="jobs-wrapper">';

    if($query->have_posts()) {
        while($query->have_posts()) {
            $query->the_post();

            $output .= '
            <div class="job-card" style="border:1px solid #eee; padding:15px; margin-bottom:15px; border-radius:10px;">
                
                <h3>' . get_the_title() . '</h3>
                
                <p>' . get_the_excerpt() . '</p>
                
                <a href="' . get_permalink() . '" 
                style="background:#20c997; color:#fff; padding:8px 15px; border-radius:5px; text-decoration:none;">
                Job Details
                </a>

            </div>';
        }
    } else {
        $output .= '<p>No jobs found</p>';
    }

    wp_reset_postdata();

    $output .= '</div>';

    return $output;
}

add_shortcode('recent_jobs', 'jpp_recent_jobs_shortcode');

//////////////////////////////
// 3. TAXONOMY (LOCATION)
//////////////////////////////

function jpp_create_location_taxonomy() {

    register_taxonomy('job_location', 'jobs', array(
        'label' => 'Locations',
        'hierarchical' => true,
        'rewrite' => array('slug' => 'job-location'),
        'show_admin_column' => true
    ));
}
add_action('init', 'jpp_create_location_taxonomy');

//////////////////////////////
// 4. FILTER + JOB LIST SHORTCODE
//////////////////////////////

function jpp_filter_jobs_shortcode() {

    // Get selected values
    $selected_type = isset($_GET['job_type']) ? $_GET['job_type'] : '';
    $selected_location = isset($_GET['job_location']) ? $_GET['job_location'] : '';

    ob_start();
    ?>

    <!-- FILTER FORM -->
    <form method="GET" style="margin-bottom:20px;">
        
        <!-- Job Type Dropdown -->
        <select name="job_type">
            <option value="">Select Category</option>
            <?php
            $types = get_terms(array('taxonomy' => 'job_type', 'hide_empty' => false));
            foreach($types as $type){
                ?>
                <option value="<?php echo $type->slug; ?>" 
                <?php selected($selected_type, $type->slug); ?>>
                    <?php echo $type->name; ?>
                </option>
                <?php
            }
            ?>
        </select>

        <!-- Location Dropdown -->
        <select name="job_location">
            <option value="">Select Location</option>
            <?php
            $locations = get_terms(array('taxonomy' => 'job_location', 'hide_empty' => false));
            foreach($locations as $loc){
                ?>
                <option value="<?php echo $loc->slug; ?>" 
                <?php selected($selected_location, $loc->slug); ?>>
                    <?php echo $loc->name; ?>
                </option>
                <?php
            }
            ?>
        </select>

        <button type="submit">Filter</button>

    </form>

    <?php

    // QUERY
    $args = array(
        'post_type' => 'jobs',
        'posts_per_page' => -1,
    );

    // Apply filters
    $tax_query = array();

    if($selected_type){
        $tax_query[] = array(
            'taxonomy' => 'job_type',
            'field' => 'slug',
            'terms' => $selected_type
        );
    }

    if($selected_location){
        $tax_query[] = array(
            'taxonomy' => 'job_location',
            'field' => 'slug',
            'terms' => $selected_location
        );
    }

    if(!empty($tax_query)){
        $args['tax_query'] = $tax_query;
    }

    $query = new WP_Query($args);

    // RESULTS
    if($query->have_posts()){
        while($query->have_posts()){
            $query->the_post();
            ?>
            
            <div style="border:1px solid #eee; padding:15px; margin-bottom:10px; border-radius:10px;">
                <h3><?php the_title(); ?></h3>
                <a href="<?php the_permalink(); ?>">Job Details</a>
            </div>

            <?php
        }
    } else {
        echo "<p>No jobs found</p>";
    }

    wp_reset_postdata();

    return ob_get_clean();
}

add_shortcode('filter_jobs', 'jpp_filter_jobs_shortcode');