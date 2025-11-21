<?php
// Register additional endpoints if needed
add_action('rest_api_init', function(){
    register_rest_route('mytheme/v1', '/user-posts', [
        'methods' => 'GET',
        'callback' => function($request){
            $user_id = get_current_user_id();
            if(!$user_id) return new WP_Error('no_user', 'User not authenticated', ['status'=>401]);
            $args = ['author' => $user_id, 'post_type' => 'post', 'post_status' => 'any'];
            $posts = get_posts($args);
            return rest_ensure_response($posts);
        },
        'permission_callback' => function(){ return is_user_logged_in(); }
    ]);
});