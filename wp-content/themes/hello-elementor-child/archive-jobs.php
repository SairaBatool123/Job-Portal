
<?php get_header(); ?>
<!-- Banner Section -->
<!-- <div class="jobs-banner">
    <i class="fas fa-briefcase"></i>
     Jobs
</div> -->
<div class="jobs-container">
    <!-- Sidebar -->
    <form method="GET" class="jobs-sidebar">

    <!-- Search -->
    <div class="filter-box">
        <h4>Search by Job Title</h4>
        <div class="input-icon">
             <i class="fas fa-search"></i>
            <input type="text" name="keyword" placeholder="Job title or company">
        </div>
    </div>
<!-- Location -->
<div class="filter-box">
    <h4>Location</h4>
    <div class="input-icon">
        <i class="fas fa-map-marker-alt"></i><!-- Location icon -->
        <select name="location">
            <option value=""  >Choose city</option>
            <?php
            // Get all locations, including empty ones
            $locations = get_terms(array(
                'taxonomy'   => 'job_location',
                'hide_empty' => false, // Show all terms
            ));

            // Make sure there are terms and no errors
            if(!empty($locations) && !is_wp_error($locations)){
                foreach($locations as $loc){
                    echo "<option value='{$loc->slug}'>{$loc->name}</option>";
                }
            }
            ?>
        </select>
    </div>
</div>

    <!-- Category -->
    <div class="filter-box">
        <h4>Category</h4>
        <?php
       $categories = get_terms(array(
    'taxonomy'   => 'job_category',
    'hide_empty' => false, // Show all categories even if no job assigned
));

if (!empty($categories) && !is_wp_error($categories)) {
    foreach($categories as $cat) {
        echo '<label class="check-item">';
        echo '<input type="checkbox" name="category[]" value="' . esc_attr($cat->slug) . '">';
        echo '<span>' . esc_html($cat->name) . '</span>';
       echo '<small>' . $cat->count . '</small>';
        echo '</label>';
    }
} else {
    echo '<p>No categories found.</p>';
} ?>
    </div>


    <!-- Job Type -->
    <!-- Job Type -->
<div class="filter-box">
    <h4>Job Type</h4>

    <?php
    $job_types = array(
        'full_time'   => 'Full Time',
        'part_time'   => 'Part Time',
        'freelance'   => 'Freelance',
        'seasonal'    => 'Seasonal',
        'fixed_price' => 'Fixed-Price'
    );

    foreach ($job_types as $key => $label):

        $count = new WP_Query(array(
            'post_type' => 'jobs',
            'meta_query' => array(
                array(
                    'key'   => 'job_type',
                    'value' => $key,
                    'compare' => '='
                )
            )
        ));
    ?>

        <label class="check-item">
            <input type="checkbox" name="job_type[]" value="<?php echo esc_attr($key); ?>">
            <span><?php echo esc_html($label); ?></span>
            <small><?php echo $count->found_posts; ?></small>
        </label>

    <?php
        wp_reset_postdata();
    endforeach;
    ?>
</div>

    <!-- Experience -->
    <!-- Experience -->
<div class="filter-box">
    <h4>Experience Level</h4>

    <?php
    $experiences = array(
        'no_experience' => 'No-experience',
        'fresher'       => 'Fresher',
        'intermediate'  => 'Intermediate',
        'expert'        => 'Expert'
    );

    foreach ($experiences as $key => $label):

        $count = new WP_Query(array(
            'post_type' => 'jobs',
            'meta_query' => array(
                array(
                    'key'   => 'job_experience',
                    'value' => $key,
                    'compare' => '='
                )
            )
        ));
    ?>

        <label class="check-item">
            <input type="checkbox" name="job_experience[]" value="<?php echo esc_attr($key); ?>">
            <span><?php echo esc_html($label); ?></span>
            <small><?php echo $count->found_posts; ?></small>
        </label>

    <?php
        wp_reset_postdata();
    endforeach;
    ?>
</div>

    <!-- Date -->
 <!-- Date -->
<div class="filter-box">
    <h4>Date Posted</h4>

    <?php
    $dates = array(
        'all'       => 'All',
        'last_hour' => 'Last Hour',
        'last_24'   => 'Last 24 Hours',
        'last_7'    => 'Last 7 Days',
        'last_30'   => 'Last 30 Days'
    );

    foreach ($dates as $key => $label):

        $args = array(
            'post_type' => 'jobs',
        );

        if($key !== 'all'){
            $after = '';
            switch($key){
                case 'last_hour': $after = '1 hour ago'; break;
                case 'last_24':   $after = '24 hours ago'; break;
                case 'last_7':    $after = '7 days ago'; break;
                case 'last_30':   $after = '30 days ago'; break;
            }

            $args['date_query'] = array(
                array(
                    'after' => $after
                )
            );
        }

        $count = new WP_Query($args);
    ?>

        <label class="check-item">
            <input type="radio" name="date_posted" value="<?php echo esc_attr($key); ?>" <?php checked($key, 'all'); ?>>
            <span><?php echo esc_html($label); ?></span>
            <small><?php echo $count->found_posts; ?></small>
        </label>

    <?php
        wp_reset_postdata();
    endforeach;
    ?>
</div>
 <div class="filter-box">
    <h4>Salary</h4>
    <!-- Slider container -->
    <div id="salarySlider"></div>
    <!-- Hidden inputs to submit values -->
    <input type="hidden" name="salary_min" id="salaryMin" value="0">
    <input type="hidden" name="salary_max" id="salaryMax" value="10000">

    <!-- Display values -->
    <p>Salary: $<span id="salaryMinVal">0</span> - $<span id="salaryMaxVal">10000</span></p>

    <button type="submit" class="apply-btn">Apply</button>
</div>
    <!-- Tags -->
    <div class="filter-box">
        <h4>Tags</h4>
        <div class="tags">
<?php
$skills = get_terms(array(
    'taxonomy'   => 'job_skill',
    'hide_empty' => false,
));

if (!empty($skills) && !is_wp_error($skills)) {
    foreach($skills as $skill){
        $term_link = get_term_link($skill);
        if (!is_wp_error($term_link)) {
            echo '<a href="' . esc_url($term_link) . '" class="job-tag">' . esc_html($skill->name) . '</a>';
        }
    }
} else {
    echo '<p>No skills found.</p>';
}
?>
</div>
    </div>

</form>

 <!-- Jobs List -->
<div class="jobs-list">

    <!-- Sort Dropdown -->
    <form method="GET" class="sort-form" style="margin-bottom:10px; text-align:right;">
        <?php
        // Preserve filters in hidden fields
        foreach($_GET as $key => $value){
            if($key === 'sort') continue;
            if(is_array($value)){
                foreach($value as $v){
                    echo '<input type="hidden" name="'.$key.'[]" value="'.esc_attr($v).'">';
                }
            } else {
                echo '<input type="hidden" name="'.$key.'" value="'.esc_attr($value).'">';
            }
        }
        ?>
        <select name="sort" onchange="this.form.submit()">
            <option value="latest" <?php selected($_GET['sort'] ?? '', 'latest'); ?>>Sort by Latest</option>
            <option value="oldest" <?php selected($_GET['sort'] ?? '', 'oldest'); ?>>Sort by Oldest</option>
        </select>
    </form>

    <?php
   $page = isset($_GET['page']) ? intval($_GET['page']) : 1;

// FIX for page 1
if(isset($_GET['page']) && $_GET['page'] == 1){
    $page = 1;
}
    $args = array(
        'post_type' => 'jobs',
        'posts_per_page' => 5,
        'paged' => $page,
        'meta_query' => array('relation'=>'AND'),
        'tax_query' => array('relation'=>'AND'),
    );
    //salary
if(isset($_GET['salary_min']) && isset($_GET['salary_max'])){

    $salary_min = intval($_GET['salary_min']);
    $salary_max = intval($_GET['salary_max']);

   $args['meta_query'][] = array(
    'relation' => 'AND',
    array(
        'key'     => 'job_salary_min',
        'value'   => $salary_min,
        'compare' => '>=',
        'type'    => 'NUMERIC'
    ),
    array(
        'key'     => 'job_salary_max',
        'value'   => $salary_max,
        'compare' => '<=',
        'type'    => 'NUMERIC'
    )
);
    
}
    // Sort
    if(!empty($_GET['sort']) && $_GET['sort']=='oldest'){
        $args['orderby'] = 'date';
        $args['order'] = 'ASC';
    } else {
        $args['orderby'] = 'date';
        $args['order'] = 'DESC';
    }

    // Filters (keyword, job_type, experience, salary, location, category, skill, date)
    if(!empty($_GET['keyword'])) $args['s'] = sanitize_text_field($_GET['keyword']);
    if(!empty($_GET['job_type'])) $args['meta_query'][] = array('key'=>'job_type','value'=>$_GET['job_type'],'compare'=>'IN');
    if(!empty($_GET['job_experience'])) $args['meta_query'][] = array('key'=>'job_experience','value'=>$_GET['job_experience'],'compare'=>'IN');
 
    if(!empty($_GET['location'])) $args['tax_query'][] = array('taxonomy'=>'job_location','field'=>'slug','terms'=>$_GET['location']);
    if(!empty($_GET['category'])) $args['tax_query'][] = array('taxonomy'=>'job_category','field'=>'slug','terms'=>$_GET['category'],'operator'=>'IN');
    if(!empty($_GET['skill'])) $args['tax_query'][] = array('taxonomy'=>'job_skill','field'=>'slug','terms'=>$_GET['skill'],'operator'=>'IN');
    if(!empty($_GET['date_posted']) && $_GET['date_posted']!='all'){
        $after='';
        switch($_GET['date_posted']){
            case 'last_hour': $after='1 hour ago'; break;
            case 'last_24': $after='24 hours ago'; break;
            case 'last_7': $after='7 days ago'; break;
            case 'last_30': $after='30 days ago'; break;
        }
        if($after) $args['date_query'] = array(array('after'=>$after));
    }

    $query = new WP_Query($args);

    if($query->have_posts()):
        while($query->have_posts()): $query->the_post(); ?>
        
        <div class="job-card">
            <!-- Bookmark -->
            <!-- <span class="bookmark-icon"><i class="fas fa-bookmark"></i></span> -->

            <!-- Time -->
            <span class="top-time-tag"><?php echo human_time_diff(get_the_time('U'), current_time('timestamp')).' ago'; ?></span>

            <div class="job-header-flex">
                <div class="company-logo-box"><i class="fas fa-building"></i></div>
                <div>
                    <h3><?php the_title(); ?></h3>
                    <div class="meta-pills">
                        <span><i class="fas fa-briefcase"></i> <?php the_field('job-position'); ?></span>
                        <span><i class="fas fa-clock"></i> <?php the_field('job_type'); ?></span>
                        <span><i class="fas fa-dollar-sign"></i> $<?php the_field('job_salary_min'); ?> - $<?php the_field('job_salary_max'); ?></span>
                        <span><i class="fas fa-map-marker-alt"></i> <?php the_field('job-location'); ?></span>
                    </div>
                </div>
              <a href="<?php the_permalink(); ?>?job-title=<?php echo urlencode(get_the_title()); ?>" class="job-detailss-btn">Job Details</a>
            </div>
        </div>

    <?php endwhile;

        // Pagination
       echo '<div class="pagination">';

$links = paginate_links(array(
    'base'      => get_post_type_archive_link('jobs') . '?page=%#%',
    'format'    => '',
    'current'   => max(1, $page),
    'total'     => $query->max_num_pages,
    'prev_text' => '«',
    'next_text' => '»',
    'type'      => 'array',
));

if(!empty($links)){
    foreach($links as $link){

        // force page=1 link
        if(strpos($link, 'current') !== false && $page == 1){
            echo '<a href="'.get_post_type_archive_link('jobs').'">1</a>';
        } else {
            echo $link;
        }

    }
}
echo '</div>';


    else:
        echo '<p>No Jobs Found</p>';
    endif;

    wp_reset_postdata();
    ?>
</div>

</div>
 <div class="top-companies">
    <h2>Top Company</h2>
    <p>At eu lobortis pretium tincidunt amet lacus ut aenean aliquet. Blandit a massa elementum</p>
    <div class="company-cards">
        <?php 
        $companies = array(
            array('logo'=>'fab fa-instagram','name'=>'Instagram','jobs'=>'8','desc'=>'Elit velit mauris aliquam est diam.'),
            array('logo'=>'fas fa-car','name'=>'Tesla','jobs'=>'18','desc'=>'At pellentesque amet odio cras imperdiet.'),
            array('logo'=>'fas fa-hamburger','name'=>"McDonald’s",'jobs'=>'12','desc'=>'Odio aliquet tellus tellus maecenas.'),
            array('logo'=>'fab fa-apple','name'=>'Apple','jobs'=>'9','desc'=>'Et odio sem tellus ultrices posuere consequat.')
        );

        foreach($companies as $comp): ?>
            <div class="company-card">
                <i class="<?php echo $comp['logo']; ?>"></i>
                <h3><?php echo $comp['name']; ?></h3>
                <p><?php echo $comp['desc']; ?></p>
                <span><?php echo $comp['jobs']; ?> open jobs</span>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php get_footer(); ?>