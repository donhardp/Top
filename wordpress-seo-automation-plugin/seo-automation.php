<?php
/**
 * Plugin Name: SEO Research & Content Automation
 * Plugin URI: https://example.com/seo-automation
 * Description: Automates SEO research and optimizes content based on desired keywords. Analyzes content for keyword usage and provides real-time suggestions.
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://example.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: seo-automation
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) {
    exit;
}

define('SEO_AUTO_VERSION', '1.0.0');
define('SEO_AUTO_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('SEO_AUTO_PLUGIN_URL', plugin_dir_url(__FILE__));

// Include required files
require_once SEO_AUTO_PLUGIN_DIR . 'includes/class-seo-research.php';
require_once SEO_AUTO_PLUGIN_DIR . 'includes/class-content-analyzer.php';
require_once SEO_AUTO_PLUGIN_DIR . 'admin/class-admin-settings.php';

// Initialize plugin
function seo_auto_init() {
    new SEO_Auto_Research();
    new SEO_Auto_Content_Analyzer();
    new SEO_Auto_Admin_Settings();
}
add_action('plugins_loaded', 'seo_auto_init');

// Register activation hook
register_activation_hook(__FILE__, 'seo_auto_activate');
function seo_auto_activate() {
    add_option('seo_auto_keywords', array());
    add_option('seo_auto_settings', array(
        'min_keyword_density' => 1,
        'max_keyword_density' => 3,
        'enable_real_time' => true,
        'auto_suggestions' => true
    ));
}

// Register deactivation hook
register_deactivation_hook(__FILE__, 'seo_auto_deactivate');
function seo_auto_deactivate() {
    // Cleanup if needed
}

// Add admin menu
add_action('admin_menu', 'seo_auto_add_admin_menu');
function seo_auto_add_admin_menu() {
    add_menu_page(
        'SEO Automation',
        'SEO Automation',
        'manage_options',
        'seo-automation',
        'seo_auto_admin_page',
        'dashicons-chart-line',
        30
    );
    
    add_submenu_page(
        'seo-automation',
        'Keywords',
        'Keywords',
        'manage_options',
        'seo-auto-keywords',
        'seo_auto_keywords_page'
    );
    
    add_submenu_page(
        'seo-automation',
        'Settings',
        'Settings',
        'manage_options',
        'seo-auto-settings',
        'seo_auto_settings_page'
    );
}

function seo_auto_admin_page() {
    echo '<div class="wrap">';
    echo '<h1>SEO Automation Dashboard</h1>';
    echo '<p>Welcome to the SEO Research & Content Automation plugin.</p>';
    
    $keywords = get_option('seo_auto_keywords', array());
    $keyword_count = count($keywords);
    
    echo '<div class="card" style="display:inline-block; margin:10px; padding:20px; width:200px;">';
    echo '<h3>Total Keywords</h3>';
    echo '<p style="font-size:2em; margin:10px 0;">' . $keyword_count . '</p>';
    echo '</div>';
    
    echo '<div class="card" style="display:inline-block; margin:10px; padding:20px; width:200px;">';
    echo '<h3>Status</h3>';
    echo '<p style="font-size:1.2em; margin:10px 0; color:green;">Active</p>';
    echo '</div>';
    
    echo '</div>';
}

function seo_auto_keywords_page() {
    include SEO_AUTO_PLUGIN_DIR . 'admin/views/keywords-page.php';
}

function seo_auto_settings_page() {
    include SEO_AUTO_PLUGIN_DIR . 'admin/views/settings-page.php';
}

// Enqueue admin scripts and styles
add_action('admin_enqueue_scripts', 'seo_auto_admin_scripts');
function seo_auto_admin_scripts($hook) {
    if (strpos($hook, 'seo-auto') !== false || $hook === 'post.php' || $hook === 'post-new.php') {
        wp_enqueue_style('seo-auto-admin-css', SEO_AUTO_PLUGIN_URL . 'assets/css/admin.css', array(), SEO_AUTO_VERSION);
        wp_enqueue_script('seo-auto-admin-js', SEO_AUTO_PLUGIN_URL . 'assets/js/admin.js', array('jquery'), SEO_AUTO_VERSION, true);
        
        wp_localize_script('seo-auto-admin-js', 'seoAutoData', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('seo_auto_nonce')
        ));
    }
    
    // Add meta box script for post editor
    if ($hook === 'post.php' || $hook === 'post-new.php') {
        wp_enqueue_script('seo-auto-editor-js', SEO_AUTO_PLUGIN_URL . 'assets/js/editor.js', array('jquery'), SEO_AUTO_VERSION, true);
    }
}

// AJAX handlers
add_action('wp_ajax_seo_auto_save_keywords', 'seo_auto_save_keywords');
function seo_auto_save_keywords() {
    check_ajax_referer('seo_auto_nonce', 'nonce');
    
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Unauthorized');
    }
    
    $keywords = isset($_POST['keywords']) ? sanitize_text_field($_POST['keywords']) : '';
    $keyword_array = array_map('trim', explode("\n", $keywords));
    $keyword_array = array_filter($keyword_array);
    
    update_option('seo_auto_keywords', $keyword_array);
    wp_send_json_success('Keywords saved successfully');
}

add_action('wp_ajax_seo_auto_analyze_content', 'seo_auto_analyze_content');
function seo_auto_analyze_content() {
    check_ajax_referer('seo_auto_nonce', 'nonce');
    
    if (!current_user_can('edit_posts')) {
        wp_send_json_error('Unauthorized');
    }
    
    $content = isset($_POST['content']) ? $_POST['content'] : '';
    $keywords = get_option('seo_auto_keywords', array());
    
    $analyzer = new SEO_Auto_Content_Analyzer();
    $analysis = $analyzer->analyze_content($content, $keywords);
    
    wp_send_json_success($analysis);
}

add_action('wp_ajax_seo_auto_get_suggestions', 'seo_auto_get_suggestions');
function seo_auto_get_suggestions() {
    check_ajax_referer('seo_auto_nonce', 'nonce');
    
    if (!current_user_can('edit_posts')) {
        wp_send_json_error('Unauthorized');
    }
    
    $keyword = isset($_POST['keyword']) ? sanitize_text_field($_POST['keyword']) : '';
    
    $research = new SEO_Auto_Research();
    $suggestions = $research->get_keyword_suggestions($keyword);
    
    wp_send_json_success($suggestions);
}
