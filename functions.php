<?php 

function wp_stage_enqueue_assets() {
    wp_enqueue_style('Bootstrap icons', "https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css", array(), null);
    wp_enqueue_style('wp-stage-style', get_template_directory_uri() . '/assets/css/style.css', array(), null);
    wp_enqueue_script('BS Script', get_template_directory_uri() . '/nodes_modules/bootstrap/dist/js/bootstrap.bundle.js', null, true);
}
add_action('wp_enqueue_scripts', 'wp_stage_enqueue_assets');

add_action('after_setup_theme', function() {
    // Place ici d'autres fonctionnalités à charger après le setup du thème
});