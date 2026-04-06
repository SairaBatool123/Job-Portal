<?php
// Enqueue parent and child theme styles
function my_child_theme_enqueue_styles()
{
    $parent_style = 'Hello-elementor';
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/style.css');
    wp_enqueue_style(
        'child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array($parent_style),
        wp_get_theme()->get('Version')
    );


function load_custom_styles()
{

    wp_enqueue_style(
        'custom-style',
        get_stylesheet_directory_uri() . '/assets/style.css',
        array(),
        '1.0',
        'all'
    );

}

}
add_action('wp_enqueue_scripts', 'my_child_theme_enqueue_styles');

//fontawsome 
function enqueue_font_awesome()
{
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');
}
add_action('wp_enqueue_scripts', 'enqueue_font_awesome');
//search page k liye
function morphis_fix_search($query)
{
    if (!is_admin() && $query->is_main_query() && $query->is_search()) {

        // Only search jobs
        $query->set('post_type', 'jobs');

        // If user searches "job" or empty → show all jobs
        if (empty($query->query_vars['s']) || strtolower($query->query_vars['s']) == 'job') {
            $query->set('posts_per_page', -1);
            $query->set('s', ''); // remove keyword filter
        }
    }
}
add_action('pre_get_posts', 'morphis_fix_search');
//search k liyeh
function morphis_redirect_exact_match()
{
    if (is_search()) {

        $query = get_search_query();

        $args = array(
            'post_type' => 'jobs',
            'title' => $query,
            'post_status' => 'publish',
            'posts_per_page' => 1
        );

        $search_query = new WP_Query($args);

        if ($search_query->have_posts()) {
            while ($search_query->have_posts()) {
                $search_query->the_post();
                wp_redirect(get_permalink());
                exit;
            }
        }
    }
}
add_action('template_redirect', 'morphis_redirect_exact_match');

//for google recaptcha
function cf7_recaptcha_v2_script() {
    echo '<script src="https://www.google.com/recaptcha/api.js" async defer></script>';
}
add_action('wp_head', 'cf7_recaptcha_v2_script');

add_action('wpcf7_before_send_mail', 'cf7_recaptcha_v2_verify');
function cf7_recaptcha_v2_verify($contact_form) {
    $secret = '6LcJW5gsAAAAAJl1eJnjB9_ELADclwaq67bOj7io';
    $response = $_POST['g-recaptcha-response'];
    $remoteip = $_SERVER['REMOTE_ADDR'];

    $verify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$secret}&response={$response}&remoteip={$remoteip}");
    $result = json_decode($verify);

    if(!$result->success){
        $contact_form->skip_mail = true; // Form send na ho
        wp_die('reCAPTCHA verification failed, please go back and try again.');
    }
}

// Dynamic Job Dropdown for Contact Form 7
function get_jobs_dropdown_cf7() {

    $args = array(
        'post_type' => 'jobs',
        'post_status' => 'publish',
        'posts_per_page' => -1
    );

    $jobs = get_posts($args);

    $output = '<select name="select-job">';
    $output .= '<option value="">Select Job</option>';

    foreach ($jobs as $job) {
        $output .= '<option value="' . esc_attr($job->post_title) . '">' . esc_html($job->post_title) . '</option>';
    }

    $output .= '</select>';

    return $output;
}

add_shortcode('jobs_dropdown', 'get_jobs_dropdown_cf7');


function enqueue_salary_slider() {
    wp_enqueue_style('nouislider-css', 'https://cdnjs.cloudflare.com/ajax/libs/noUiSlider/15.7.0/nouislider.min.css');
    wp_enqueue_script('nouislider-js', 'https://cdnjs.cloudflare.com/ajax/libs/noUiSlider/15.7.0/nouislider.min.js', array(), null, true);

    $salary_min = isset($_GET['salary_min']) ? intval($_GET['salary_min']) : 0;
    $salary_max = isset($_GET['salary_max']) ? intval($_GET['salary_max']) : 10000;

    wp_add_inline_script('nouislider-js', "
        document.addEventListener('DOMContentLoaded', function() {
            var slider = document.getElementById('salarySlider');
            if(!slider) return;

            noUiSlider.create(slider, {
                start: [".json_encode($salary_min).", ".json_encode($salary_max)."],
                connect: true,
                range: { min: 0, max: 100000 },
                step: 1000,
                
                format: {
                    to: function(value){ return Math.round(value); },
                    from: function(value){ return Number(value); }
                }
            });

            var minInput = document.getElementById('salaryMin');
            var maxInput = document.getElementById('salaryMax');
            var minText = document.getElementById('salaryMinVal');
            var maxText = document.getElementById('salaryMaxVal');

            slider.noUiSlider.on('update', function(values){
                var min = Math.round(values[0]);
                var max = Math.round(values[1]);
                minInput.value = min;
                maxInput.value = max;
                minText.textContent = min.toLocaleString();
                maxText.textContent = max.toLocaleString();
            });

        
        });
    ");
}
add_action('wp_enqueue_scripts', 'enqueue_salary_slider');