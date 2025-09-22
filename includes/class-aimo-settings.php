<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class AIMOS_Settings {
    public function __construct() {
        add_action('admin_menu', array($this, 'add_settings_page'));
        add_action('admin_init', array($this, 'register_settings'));
    }

    public function add_settings_page() {
        add_media_page(
            __('AI Media Organizer', 'ai-media-organizer'),
            __('AI Media Organizer', 'ai-media-organizer'),
            'manage_options',
            'ai-media-organizer',
            array($this, 'render_settings_page')
        );
    }

    public function register_settings() {
        register_setting('aimo_settings_group', 'aimo_api_provider');
        register_setting('aimo_settings_group', 'aimo_api_key');
        register_setting('aimo_settings_group', 'aimo_auto_tagging');
        register_setting('aimo_settings_group', 'aimo_tag_vocabulary');

        add_settings_section(
            'aimo_main_section',
            __('AI Media Organizer Settings', 'ai-media-organizer'),
            null,
            'ai-media-organizer'
        );

        add_settings_field(
            'aimo_api_provider',
            __('Image Recognition API', 'ai-media-organizer'),
            array($this, 'api_provider_field'),
            'ai-media-organizer',
            'aimo_main_section'
        );
        add_settings_field(
            'aimo_api_key',
            __('API Key', 'ai-media-organizer'),
            array($this, 'api_key_field'),
            'ai-media-organizer',
            'aimo_main_section'
        );
        add_settings_field(
            'aimo_auto_tagging',
            __('Enable Auto-Tagging', 'ai-media-organizer'),
            array($this, 'auto_tagging_field'),
            'ai-media-organizer',
            'aimo_main_section'
        );
        add_settings_field(
            'aimo_tag_vocabulary',
            __('Tag Vocabulary (comma-separated)', 'ai-media-organizer'),
            array($this, 'tag_vocabulary_field'),
            'ai-media-organizer',
            'aimo_main_section'
        );
    }

    public function api_provider_field() {
        $value = get_option('aimo_api_provider', 'openai');
        echo '<select name="aimo_api_provider">
            <option value="openai"' . selected($value, 'openai', false) . '>OpenAI Vision</option>
            <option value="google"' . selected($value, 'google', false) . '>Google Vision</option>
            <option value="aws"' . selected($value, 'aws', false) . '>AWS Rekognition</option>
        </select>';
    }

    public function api_key_field() {
        $value = esc_attr(get_option('aimo_api_key', ''));
        echo '<input type="text" name="aimo_api_key" value="' . $value . '" size="40" />';
    }

    public function auto_tagging_field() {
        $value = get_option('aimo_auto_tagging', '1');
        echo '<input type="checkbox" name="aimo_auto_tagging" value="1"' . checked($value, '1', false) . ' /> ' . __('Automatically tag new uploads', 'ai-media-organizer');
    }

    public function tag_vocabulary_field() {
        $value = esc_attr(get_option('aimo_tag_vocabulary', ''));
        echo '<input type="text" name="aimo_tag_vocabulary" value="' . $value . '" size="60" placeholder="e.g. sofa, mountain, blue, landscape" />';
    }

    public function render_settings_page() {
        echo '<div class="wrap"><h1>' . esc_html__('AI Media Organizer Settings', 'ai-media-organizer') . '</h1>';
        echo '<form method="post" action="options.php">';
        settings_fields('aimo_settings_group');
        do_settings_sections('ai-media-organizer');
        submit_button();
        echo '</form></div>';
    }
}
