# SEO Research & Content Automation Plugin

A powerful WordPress plugin that automates SEO research and optimizes content based on your desired keywords.

## Features

### 🔍 Keyword Research
- Generate keyword suggestions from seed keywords
- Get primary variations, related keywords, question-based keywords, and long-tail keywords
- Click-to-add keywords to your target list
- Simulated keyword difficulty and search volume metrics

### 📊 Content Analysis
- Real-time SEO score calculation (0-100)
- Keyword density monitoring with customizable thresholds
- Content structure analysis (headings, word count, images, links)
- Readability assessment

### ✨ Auto-Optimization
- Automatic detection of missing keywords in content
- Smart suggestions for keyword placement (title, first paragraph, headings)
- Keyword stuffing prevention
- Content length recommendations

### 🎯 Admin Dashboard
- Centralized keyword management
- SEO meta box in post editor
- Visual score indicators with color coding
- Detailed issue and suggestion lists

## Installation

### Using Docker WordPress Setup

1. Copy the plugin folder to your WordPress installation:
   ```bash
   cp -r wordpress-seo-automation-plugin /path/to/wordpress/wp-content/plugins/
   ```

2. Or if using the Docker setup:
   ```bash
   # Add volume to docker-compose.yml
   volumes:
     - ./wordpress-seo-automation-plugin:/var/www/html/wp-content/plugins/wordpress-seo-automation-plugin
   ```

3. Activate the plugin:
   - Go to WordPress Admin → Plugins
   - Find "SEO Research & Content Automation"
   - Click "Activate"

### Manual Installation

1. Download the plugin folder
2. Upload to `/wp-content/plugins/` directory
3. Activate through 'Plugins' menu in WordPress

## Usage

### 1. Configure Keywords
1. Go to **SEO Automation → Keywords** in WordPress admin
2. Enter your target keywords (one per line)
3. Click "Save Keywords"
4. Use the Keyword Research Tool to discover new keywords

### 2. Adjust Settings
1. Go to **SEO Automation → Settings**
2. Configure:
   - Minimum/Maximum keyword density thresholds
   - Enable/disable real-time analysis
   - Set minimum word count warnings

### 3. Optimize Content
1. Create or edit a post/page
2. Look for the "SEO Analysis" meta box on the right
3. Click "Analyze Content" or let real-time analysis work
4. Review the SEO score and follow suggestions
5. Check keyword usage for each target keyword

## SEO Score Breakdown

- **90-100 (Excellent)**: Content is well optimized
- **70-89 (Good)**: Good optimization, minor improvements possible
- **50-69 (Fair)**: Several improvements needed
- **0-49 (Needs Improvement)**: Significant optimization required

### Factors Affecting Score:
- Keyword presence and density (-15 for missing, -10 for low/high density)
- Content length (-10 for under 300 words)
- Heading structure (-10 for no headings)
- Keyword placement in title, first paragraph, and headings

## File Structure

```
wordpress-seo-automation-plugin/
├── seo-automation.php          # Main plugin file
├── includes/
│   ├── class-seo-research.php   # Keyword research functionality
│   └── class-content-analyzer.php # Content analysis logic
├── admin/
│   ├── class-admin-settings.php # Admin interface handler
│   └── views/
│       ├── keywords-page.php    # Keywords management page
│       └── settings-page.php    # Settings page
└── assets/
    ├── css/
    │   └── admin.css            # Admin styles
    └── js/
        ├── admin.js             # Admin page JavaScript
        └── editor.js            # Post editor JavaScript
```

## AJAX Endpoints

The plugin uses the following AJAX actions:

- `seo_auto_save_keywords` - Save target keywords
- `seo_auto_analyze_content` - Analyze content for SEO
- `seo_auto_get_suggestions` - Get keyword suggestions

## Customization

### Extend Keyword Research
Modify `class-seo-research.php` to integrate with real APIs:
- Google Keyword Planner API
- SEMrush API
- Ahrefs API
- Moz API

### Add Custom Analysis
Extend `class-content-analyzer.php` to add:
- Meta description analysis
- Internal linking suggestions
- Competitor analysis
- Schema markup recommendations

## Requirements

- WordPress 5.0 or higher
- PHP 7.4 or higher
- jQuery (included with WordPress)

## License

GPL v2 or later

## Support

For issues and feature requests, please open an issue on the repository.

---

**Note**: This plugin uses simulated data for keyword research. For production use, integrate with real SEO APIs for accurate data.
