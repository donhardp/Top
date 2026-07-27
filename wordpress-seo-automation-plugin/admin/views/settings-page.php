<div class="wrap">
    <h1>SEO Automation Settings</h1>
    
    <form method="post" action="options.php">
        <?php settings_fields('seo_auto_settings_group'); ?>
        <?php do_settings_sections('seo_auto_settings_group'); ?>
        
        <table class="form-table" style="max-width:800px;">
            <tr>
                <th scope="row">Minimum Keyword Density (%)</th>
                <td>
                    <input type="number" name="seo_auto_settings[min_keyword_density]" 
                           value="<?php echo esc_attr(get_option('seo_auto_settings', array('min_keyword_density' => 1))['min_keyword_density']); ?>" 
                           min="0.5" max="5" step="0.5" class="small-text">
                    <p class="description">Minimum acceptable keyword density. Below this triggers a warning.</p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">Maximum Keyword Density (%)</th>
                <td>
                    <input type="number" name="seo_auto_settings[max_keyword_density]" 
                           value="<?php echo esc_attr(get_option('seo_auto_settings', array('max_keyword_density' => 3))['max_keyword_density']); ?>" 
                           min="2" max="10" step="0.5" class="small-text">
                    <p class="description">Maximum acceptable keyword density. Above this triggers keyword stuffing warning.</p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">Real-time Analysis</th>
                <td>
                    <label>
                        <input type="checkbox" name="seo_auto_settings[enable_real_time]" 
                               value="1" <?php checked(get_option('seo_auto_settings', array('enable_real_time' => true))['enable_real_time'], 1); ?>>
                        Enable real-time content analysis while typing
                    </label>
                </td>
            </tr>
            
            <tr>
                <th scope="row">Auto Suggestions</th>
                <td>
                    <label>
                        <input type="checkbox" name="seo_auto_settings[auto_suggestions]" 
                               value="1" <?php checked(get_option('seo_auto_settings', array('auto_suggestions' => true))['auto_suggestions'], 1); ?>>
                        Show automatic optimization suggestions
                    </label>
                </td>
            </tr>
            
            <tr>
                <th scope="row">Content Length Minimum</th>
                <td>
                    <input type="number" name="seo_auto_settings[min_word_count]" 
                           value="<?php echo esc_attr(get_option('seo_auto_settings', array('min_word_count' => 300))['min_word_count']); ?>" 
                           min="100" max="2000" step="50" class="small-text">
                    <p class="description">Minimum word count before showing length warnings.</p>
                </td>
            </tr>
        </table>
        
        <?php submit_button(); ?>
    </form>
    
    <div class="card" style="max-width:800px; margin-top:20px;">
        <h2>Plugin Information</h2>
        <table class="widefat" style="border:none; box-shadow:none;">
            <tbody>
                <tr>
                    <td style="font-weight:bold; width:200px;">Version:</td>
                    <td><?php echo SEO_AUTO_VERSION; ?></td>
                </tr>
                <tr>
                    <td style="font-weight:bold;">Status:</td>
                    <td><span style="color:#4CAF50; font-weight:bold;">Active</span></td>
                </tr>
                <tr>
                    <td style="font-weight:bold;">Features:</td>
                    <td>
                        <ul style="margin:10px 0;">
                            <li>Keyword research and suggestions</li>
                            <li>Real-time content analysis</li>
                            <li>SEO score calculation</li>
                            <li>Keyword density monitoring</li>
                            <li>Content structure analysis</li>
                            <li>Auto-optimization suggestions</li>
                        </ul>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
