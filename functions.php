<?php
// functions.php
add_action('after_setup_theme', function(){
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
});

// Enqueue styles
add_action('wp_enqueue_scripts', function(){
    wp_enqueue_style('my-theme-style', get_template_directory_uri() . '/assets/css/theme.css');
    wp_enqueue_script('my-theme-rest-js', get_template_directory_uri() . '/assets/js/rest-auth.js', ['jquery'], null, true);
});

// Allow REST API CORS for our frontend Vercel domain
add_action('rest_api_init', function(){
    remove_filter('rest_pre_serve_request', 'rest_send_cors_headers');
    add_filter('rest_pre_serve_request', function($value){
        header('Access-Control-Allow-Origin: https://your-vercel-app.vercel.app');
        header('Access-Control-Allow-Methods: POST, GET, OPTIONS, PUT, DELETE');
        header('Access-Control-Allow-Headers: Authorization, Content-Type');
        return $value;
    });
});

// Load custom REST endpoints file
require get_template_directory() . '/inc/rest-api.php';