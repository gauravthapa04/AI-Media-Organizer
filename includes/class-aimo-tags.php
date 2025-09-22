<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class AIMOS_Tags {
    public function __construct() {
        add_action('add_attachment', array($this, 'maybe_auto_tag_attachment'));
        add_filter('wp_generate_attachment_metadata', array($this, 'maybe_auto_tag_metadata'), 10, 2);
        add_filter('attachment_fields_to_edit', array($this, 'add_smart_tags_field'), 10, 2);
        add_action('wp_ajax_aimo_save_tags', array($this, 'ajax_save_tags'));
        add_action('rest_api_init', array($this, 'register_rest_routes'));
    }

    public function maybe_auto_tag_attachment($post_ID) {
        if (get_option('aimo_auto_tagging', '1') !== '1') return;
        $this->auto_tag_attachment($post_ID);
    }

    public function maybe_auto_tag_metadata($metadata, $post_ID) {
        if (get_option('aimo_auto_tagging', '1') !== '1') return $metadata;
        $this->auto_tag_attachment($post_ID);
        return $metadata;
    }

    public function auto_tag_attachment($post_ID) {
        $mime = get_post_mime_type($post_ID);
        if (strpos($mime, 'image/') !== 0) return;
        $file = get_attached_file($post_ID);
        if (!$file || !file_exists($file)) return;
        $tags = AIMOS_API::call_image_recognition_api($file);
        if ($tags && is_array($tags)) {
            update_post_meta($post_ID, '_aimo_tags', $tags);
        }
    }

    public function add_smart_tags_field($form_fields, $post) {
        $tags = get_post_meta($post->ID, '_aimo_tags', true);
        if (is_array($tags)) {
            $tags = implode(', ', $tags);
        }
        $nonce = wp_create_nonce('aimo_save_tags_' . $post->ID);
        $form_fields['aimo_tags'] = array(
            'label' => __('Smart Tags', 'ai-media-organizer'),
            'input' => 'text',
            'value' => esc_attr($tags),
            'helps' => __('Edit AI-detected tags (comma-separated)', 'ai-media-organizer'),
            'nonce' => $nonce,
        );
        return $form_fields;
    }

    public function ajax_save_tags() {
        if (!current_user_can('upload_files')) wp_send_json_error('Permission denied');
        $post_id = intval($_POST['post_id']);
        check_ajax_referer('aimo_save_tags_' . $post_id, 'nonce');
        $tags = sanitize_text_field($_POST['tags']);
        $tags_arr = array_filter(array_map('trim', explode(',', $tags)));
        update_post_meta($post_id, '_aimo_tags', $tags_arr);
        wp_send_json_success(['tags' => $tags_arr]);
    }

    public function register_rest_routes() {
        register_rest_route('aimo/v1', '/tags/(?P<id>\d+)', array(
            'methods' => 'POST',
            'callback' => array($this, 'rest_save_tags'),
            'permission_callback' => function ($request) {
                $post_id = intval($request['id']);
                $nonce = $request->get_header('X-WP-Nonce');
                return current_user_can('upload_files') && wp_verify_nonce($nonce, 'aimo_save_tags_' . $post_id);
            },
        ));
    }

    public function rest_save_tags($request) {
        $post_id = intval($request['id']);
        $tags = sanitize_text_field($request['tags']);
        $tags_arr = array_filter(array_map('trim', explode(',', $tags)));
        update_post_meta($post_id, '_aimo_tags', $tags_arr);
        return rest_ensure_response(['tags' => $tags_arr]);
    }
}
