<?php
/**
 * Admin Settings Class
 * Handles admin interface and settings
 */

if (!defined('ABSPATH')) {
    exit;
}

class SEO_Auto_Admin_Settings {
    
    public function __construct() {
        add_action('admin_init', array($this, 'register_settings'));
        add_action('add_meta_boxes', array($this, 'add_seo_meta_box'));
        add_action('save_post', array($this, 'save_seo_meta'));
    }
    
    /**
     * Register plugin settings
     */
    public function register_settings() {
        register_setting('seo_auto_settings_group', 'seo_auto_keywords');
        register_setting('seo_auto_settings_group', 'seo_auto_settings');
    }
    
    /**
     * Add SEO meta box to post editor
     */
    public function add_seo_meta_box() {
        add_meta_box(
            'seo_auto_meta_box',
            'SEO Analysis',
            array($this, 'render_seo_meta_box'),
            array('post', 'page'),
            'side',
            'high'
        );
    }
    
    /**
     * Render SEO meta box content
     */
    public function render_seo_meta_box($post) {
        wp_nonce_field('seo_auto_meta_box', 'seo_auto_meta_box_nonce');
        
        $keywords = get_option('seo_auto_keywords', array());
        ?>
        <div id="seo-auto-meta-box">
            <div class="seo-auto-score-container">
                <div class="seo-auto-score-circle" id="seo-auto-score-circle">
                    <span id="seo-auto-score">--</span>
                </div>
                <p class="seo-auto-score-text" id="seo-auto-score-text">Click "Analyze" to check SEO</p>
            </div>
            
            <button type="button" class="button button-primary" id="seo-auto-analyze-btn" style="width:100%; margin-bottom:10px;">
                Analyze Content
            </button>
            
            <div id="seo-auto-issues" style="display:none; margin-top:15px;">
                <h4>Issues:</h4>
                <ul id="seo-auto-issues-list" style="font-size:12px;"></ul>
            </div>
            
            <div id="seo-auto-suggestions" style="display:none; margin-top:15px;">
                <h4>Suggestions:</h4>
                <ul id="seo-auto-suggestions-list" style="font-size:12px;"></ul>
            </div>
            
            <div id="seo-auto-keyword-data" style="display:none; margin-top:15px;">
                <h4>Keyword Usage:</h4>
                <div id="seo-auto-keyword-list" style="font-size:12px;"></div>
            </div>
            
            <?php if (empty($keywords)) : ?>
            <div style="margin-top:15px; padding:10px; background:#fff3cd; border-left:4px solid #ffc107;">
                <p style="margin:0; font-size:12px;">
                    <strong>No keywords configured!</strong><br>
                    <a href="<?php echo admin_url('admin.php?page=seo-auto-keywords'); ?>">Add keywords</a> to start analyzing.
                </p>
            </div>
            <?php endif; ?>
        </div>
        <?php
    }
    
    /**
     * Save SEO meta box data
     */
    public function save_seo_meta($post_id) {
        if (!isset($_POST['seo_auto_meta_box_nonce']) || 
            !wp_verify_nonce($_POST['seo_auto_meta_box_nonce'], 'seo_auto_meta_box')) {
            return;
        }
        
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }
        
        // Additional saving logic can be added here
    }
}
