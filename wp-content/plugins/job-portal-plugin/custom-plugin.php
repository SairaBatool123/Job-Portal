<?php
/*
Plugin Name: Job Portal CPT & Taxonomies
Description: Adds Job Post Type with Categories and Locations.
Version: 1.0
Author: Sakina badami
*/

function jp_register_job_system() {

    // 1. REGISTER CUSTOM POST TYPE (JOBS)
    $job_labels = array(
        'name'               => 'Jobs',
        'singular_name'      => 'Job',
        'add_new'            => 'Add New Job',
        'add_new_item'       => 'Add New Job Post',
        'edit_item'          => 'Edit Job',
        'all_items'          => 'All Jobs',
        'menu_name'          => 'Jobs'
    );

    $job_args = array(
        'labels'             => $job_labels,
        'public'             => true,
        'has_archive'        => true,
        'rewrite'=>array('slug'=>'jobs', 'with_front' => false),
        'menu_icon'          => 'dashicons-id-alt',
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt'),
        'show_in_rest'       => true, 
        'taxonomies'         => array('job_category', 'job_location', 'job_skill'), // Explicitly link them
    );

    register_post_type('jobs', $job_args);

    // 2. REGISTER TAXONOMY: JOB CATEGORIES
    register_taxonomy('job_category', 'jobs', array(
        'labels' => array(
            'name' => 'Categories',
            'add_new_item' => 'Add New Category',
        ),
        'hierarchical'      => true, 
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
    ));

    // 3. REGISTER TAXONOMY: JOB LOCATIONS
    register_taxonomy('job_location', 'jobs', array(
        'labels' => array(
            'name' => 'Job Locations',
            'add_new_item' => 'Add New Location',
        ),
        'hierarchical'      => true, 
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
    ));

    // 4. REGISTER TAXONOMY: JOB SKILLS (Tags)
    register_taxonomy('job_skill', 'jobs', array(
        'labels' => array(
            'name' => 'Skills Tags',
            'add_new_item' => 'Add New Skill',
        ),
        'hierarchical'      => false, 
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
    ));
}

add_action('init', 'jp_register_job_system');


