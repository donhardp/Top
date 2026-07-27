<div class="wrap">
    <h1>SEO Keywords Management</h1>
    
    <div class="card" style="max-width:800px; margin-top:20px;">
        <h2>Target Keywords</h2>
        <p>Enter your target keywords, one per line. The plugin will analyze your content for these keywords and provide optimization suggestions.</p>
        
        <form id="seo-auto-keywords-form">
            <?php wp_nonce_field('seo_auto_nonce', 'seo_auto_nonce_field'); ?>
            
            <textarea name="seo_auto_keywords" id="seo-auto-keywords-textarea" rows="15" style="width:100%; font-family:monospace;"><?php 
                $keywords = get_option('seo_auto_keywords', array());
                echo esc_textarea(implode("\n", $keywords));
            ?></textarea>
            
            <p class="description">
                <strong>Tips:</strong>
                <ul>
                    <li>Add 3-10 primary keywords for best results</li>
                    <li>Include both short-tail and long-tail keywords</li>
                    <li>Use specific phrases your audience searches for</li>
                </ul>
            </p>
            
            <button type="submit" class="button button-primary" id="seo-auto-save-keywords">
                Save Keywords
            </button>
            
            <span class="spinner" id="seo-auto-keywords-spinner"></span>
            <span id="seo-auto-keywords-message" style="margin-left:10px;"></span>
        </form>
    </div>
    
    <div class="card" style="max-width:800px; margin-top:20px;">
        <h2>Keyword Research Tool</h2>
        <p>Generate keyword suggestions based on a seed keyword.</p>
        
        <div style="display:flex; gap:10px; margin-bottom:15px;">
            <input type="text" id="seo-auto-seed-keyword" placeholder="Enter seed keyword..." style="flex:1; padding:8px;">
            <button type="button" class="button" id="seo-auto-research-btn">Research</button>
        </div>
        
        <div id="seo-auto-research-results" style="display:none;">
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
                <div>
                    <h3>Primary Variations</h3>
                    <ul id="seo-auto-primary-list" class="keyword-list"></ul>
                </div>
                
                <div>
                    <h3>Related Keywords</h3>
                    <ul id="seo-auto-related-list" class="keyword-list"></ul>
                </div>
                
                <div>
                    <h3>Question Keywords</h3>
                    <ul id="seo-auto-questions-list" class="keyword-list"></ul>
                </div>
                
                <div>
                    <h3>Long-Tail Keywords</h3>
                    <ul id="seo-auto-longtail-list" class="keyword-list"></ul>
                </div>
            </div>
            
            <button type="button" class="button button-secondary" id="seo-auto-add-to-keywords" style="margin-top:15px;">
                Add Selected to Keywords
            </button>
        </div>
    </div>
</div>

<style>
    .keyword-list {
        list-style: none;
        padding: 0;
        margin: 0;
        max-height: 200px;
        overflow-y: auto;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 10px;
    }
    
    .keyword-list li {
        padding: 5px 8px;
        margin: 3px 0;
        background: #f9f9f9;
        border-radius: 3px;
        cursor: pointer;
        transition: background 0.2s;
    }
    
    .keyword-list li:hover {
        background: #e5f5ff;
    }
    
    .keyword-list li.selected {
        background: #0073aa;
        color: white;
    }
</style>
