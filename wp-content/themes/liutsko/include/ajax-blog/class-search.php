<?php
class CustomSearchHandler {
    public static function handle() {
        if (!wp_doing_ajax()) {
            wp_send_json_error('Forbidden', 403);
        }

        $search_raw = isset($_GET['s']) ? wp_unslash($_GET['s']) : '';
        $search = sanitize_text_field($search_raw);

        if (strlen($search) < 2) {
            wp_send_json([]);
        }

        global $wpdb;
        $like = '%' . $wpdb->esc_like($search) . '%';

        $posts = $wpdb->get_results($wpdb->prepare("
            SELECT ID, post_title FROM $wpdb->posts
            WHERE post_status = 'publish' AND post_type = 'post'
            AND (post_title LIKE %s OR post_content LIKE %s)
            LIMIT 10
        ", $like, $like));

        $response = array_map(function($post) {
            return [
                'id' => (int)$post->ID,
                'title' => $post->post_title,
                'url' => get_permalink($post->ID)
            ];
        }, $posts);

        wp_send_json($response);
    }
}