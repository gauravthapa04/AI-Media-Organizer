<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class AIMOS_Folders {
    public function __construct() {
        add_action('admin_menu', array($this, 'add_smart_folders_page'));
        add_action('wp_ajax_aimo_nl_search', array($this, 'ajax_nl_search'));
    }

    public function add_smart_folders_page() {
        add_submenu_page(
            'upload.php',
            __('Smart Folders', 'ai-media-organizer'),
            __('Smart Folders', 'ai-media-organizer'),
            'upload_files',
            'aimo-smart-folders',
            array($this, 'render_smart_folders_page')
        );
    }

    public function render_smart_folders_page() {
        echo '<div class="wrap"><h1>' . esc_html__('Smart Folders', 'ai-media-organizer') . '</h1>';
        echo '<form id="aimo-search-form" style="margin-bottom:2em;">'
            . '<input type="text" id="aimo-search-input" placeholder="Search images (e.g. blue sofa, mountain landscape)" style="width:300px;" />'
            . '<button type="submit" class="button">' . esc_html__('Search', 'ai-media-organizer') . '</button>'
            . '</form>';
        echo '<div id="aimo-search-results"></div>';
        $all_images = get_posts(array(
            'post_type' => 'attachment',
            'post_mime_type' => 'image',
            'posts_per_page' => -1,
            'post_status' => 'inherit',
        ));
        $tag_map = array();
        foreach ($all_images as $img) {
            $tags = get_post_meta($img->ID, '_aimo_tags', true);
            if (!is_array($tags)) $tags = array();
            foreach ($tags as $tag) {
                $tag_map[$tag][] = $img;
            }
        }
        echo '<div style="display:flex; flex-wrap:wrap; gap:2em;">';
        foreach ($tag_map as $tag => $images) {
            echo '<div style="min-width:200px;">';
            echo '<h3>' . esc_html($tag) . ' (' . count($images) . ')</h3>';
            foreach ($images as $img) {
                $thumb = wp_get_attachment_image($img->ID, 'thumbnail');
                echo '<a href="' . get_edit_post_link($img->ID) . '" target="_blank">' . $thumb . '</a> ';
            }
            echo '</div>';
        }
        echo '</div></div>';
        ?>
        <script>
        document.getElementById('aimo-search-form').addEventListener('submit', function(e) {
            e.preventDefault();
            var q = document.getElementById('aimo-search-input').value;
            var resultsDiv = document.getElementById('aimo-search-results');
            resultsDiv.innerHTML = 'Searching...';
            fetch(ajaxurl + '?action=aimo_nl_search&q=' + encodeURIComponent(q))
                .then(r => r.json())
                .then(data => {
                    if (data.success && data.images.length) {
                        resultsDiv.innerHTML = data.images.map(img =>
                            `<a href="${img.edit_link}" target="_blank"><img src="${img.thumb}" style="margin:2px;" /></a>`
                        ).join(' ');
                    } else {
                        resultsDiv.innerHTML = 'No results.';
                    }
                });
        });
        </script>
        <?php
    }

    public function ajax_nl_search() {
        $q = isset($_GET['q']) ? sanitize_text_field($_GET['q']) : '';
        $tokens = array_filter(array_map('trim', preg_split('/[\s,]+/', strtolower($q))));
        $all_images = get_posts(array(
            'post_type' => 'attachment',
            'post_mime_type' => 'image',
            'posts_per_page' => -1,
            'post_status' => 'inherit',
        ));
        $results = array();
        foreach ($all_images as $img) {
            $tags = get_post_meta($img->ID, '_aimo_tags', true);
            if (!is_array($tags)) $tags = array();
            $tags_lc = array_map('strtolower', $tags);
            $match = true;
            foreach ($tokens as $token) {
                if (!in_array($token, $tags_lc)) {
                    $match = false;
                    break;
                }
            }
            if ($match && $tags) {
                $results[] = array(
                    'ID' => $img->ID,
                    'thumb' => wp_get_attachment_image_url($img->ID, 'thumbnail'),
                    'edit_link' => get_edit_post_link($img->ID),
                );
            }
        }
        wp_send_json_success(['images' => $results]);
    }
}
