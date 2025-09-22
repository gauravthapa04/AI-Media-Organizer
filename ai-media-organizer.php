<?php
/*
Plugin Name: AI Media Organizer
Description: Automatically tags and organizes images in the Media Library using AI image recognition APIs. Adds smart tags, smart folders, and natural language search to the Media Library.
Version: 1.0.0
Author: Your Name
Text Domain: ai-media-organizer
*/

if ( ! defined( 'ABSPATH' ) ) exit;

// Load helpers
require_once __DIR__ . '/includes/helpers.php';
// Load classes
require_once __DIR__ . '/includes/class-aimo-settings.php';
require_once __DIR__ . '/includes/class-aimo-tags.php';
require_once __DIR__ . '/includes/class-aimo-api.php';
require_once __DIR__ . '/includes/class-aimo-folders.php';
require_once __DIR__ . '/includes/class-aimo-search.php';

// Initialize plugin components
new AIMOS_Settings();
new AIMOS_Tags();
new AIMOS_Folders();
// AIMOS_Search is reserved for future use
