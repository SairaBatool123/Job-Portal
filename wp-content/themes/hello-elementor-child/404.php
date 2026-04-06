<?php get_header(); ?>
<!-- SAME BANNER -->
<div class="cs-404-container">

    <div class="cs-404-box">

        <h1 class="cs-404-title">404</h1>

        <h2 class="cs-404-subtitle">Page Not Found</h2>

        <p class="cs-404-text">
            Oops! The page you are looking for doesn’t exist or has been moved.
        </p>

        <!-- Search -->
        <div class="cs-404-search">
            <?php get_search_form(); ?>
        </div>

        <!-- Buttons -->
        <div class="cs-404-actions">
            <a href="<?php echo home_url(); ?>" class="cs-404-home-btn">
                Go to Home
            </a>
        </div>

    </div>

</div>

<?php get_footer(); ?>