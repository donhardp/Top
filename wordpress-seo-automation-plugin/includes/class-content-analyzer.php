<?php
/**
 * Content Analyzer Class
 * Analyzes content for keyword usage and provides optimization suggestions
 */

if (!defined('ABSPATH')) {
    exit;
}

class SEO_Auto_Content_Analyzer {
    
    /**
     * Analyze content for keyword usage
     */
    public function analyze_content($content, $keywords) {
        if (empty($content) || empty($keywords)) {
            return array(
                'score' => 0,
                'issues' => array(),
                'suggestions' => array()
            );
        }
        
        $analysis = array(
            'score' => 100,
            'issues' => array(),
            'suggestions' => array(),
            'keyword_data' => array()
        );
        
        $word_count = str_word_count(strip_tags($content));
        $content_lower = strtolower($content);
        
        foreach ($keywords as $keyword) {
            $keyword_lower = strtolower($keyword);
            $keyword_count = substr_count($content_lower, $keyword_lower);
            
            // Calculate keyword density
            $keyword_words = str_word_count($keyword);
            $density = $keyword_words > 0 ? ($keyword_count / $word_count) * 100 : 0;
            
            $keyword_analysis = array(
                'keyword' => $keyword,
                'count' => $keyword_count,
                'density' => round($density, 2),
                'in_title' => false,
                'in_first_paragraph' => false,
                'in_headings' => false,
                'in_meta' => false
            );
            
            // Check keyword placement
            $settings = get_option('seo_auto_settings', array());
            $min_density = isset($settings['min_keyword_density']) ? $settings['min_keyword_density'] : 1;
            $max_density = isset($settings['max_keyword_density']) ? $settings['max_keyword_density'] : 3;
            
            // Check if keyword is in title
            if (isset($_POST['post_title'])) {
                $title_lower = strtolower($_POST['post_title']);
                $keyword_analysis['in_title'] = (strpos($title_lower, $keyword_lower) !== false);
            }
            
            // Check first paragraph
            $first_paragraph = $this->get_first_paragraph($content);
            $keyword_analysis['in_first_paragraph'] = (strpos(strtolower($first_paragraph), $keyword_lower) !== false);
            
            // Check headings
            $keyword_analysis['in_headings'] = $this->check_headings($content, $keyword_lower);
            
            // Evaluate density
            if ($keyword_count === 0) {
                $analysis['issues'][] = array(
                    'type' => 'missing',
                    'severity' => 'high',
                    'message' => sprintf('Keyword "%s" not found in content', $keyword),
                    'keyword' => $keyword
                );
                $analysis['score'] -= 15;
            } elseif ($density < $min_density) {
                $analysis['issues'][] = array(
                    'type' => 'low_density',
                    'severity' => 'medium',
                    'message' => sprintf('Keyword "%s" density is too low (%.2f%%). Aim for at least %.1f%%', 
                        $keyword, $density, $min_density),
                    'keyword' => $keyword
                );
                $analysis['score'] -= 10;
            } elseif ($density > $max_density) {
                $analysis['issues'][] = array(
                    'type' => 'high_density',
                    'severity' => 'medium',
                    'message' => sprintf('Keyword "%s" density is too high (%.2f%%). Reduce to below %.1f%% to avoid keyword stuffing', 
                        $keyword, $density, $max_density),
                    'keyword' => $keyword
                );
                $analysis['score'] -= 10;
            }
            
            // Add suggestions for better placement
            if (!$keyword_analysis['in_title']) {
                $analysis['suggestions'][] = sprintf('Add "%s" to your post title', $keyword);
            }
            
            if (!$keyword_analysis['in_first_paragraph']) {
                $analysis['suggestions'][] = sprintf('Include "%s" in the first paragraph', $keyword);
            }
            
            if (!$keyword_analysis['in_headings']) {
                $analysis['suggestions'][] = sprintf('Use "%s" in at least one heading (H2, H3)', $keyword);
            }
            
            $analysis['keyword_data'][] = $keyword_analysis;
        }
        
        // Additional content analysis
        $analysis = $this->analyze_content_structure($content, $analysis);
        
        // Ensure score doesn't go below 0
        $analysis['score'] = max(0, $analysis['score']);
        
        return $analysis;
    }
    
    /**
     * Get first paragraph from content
     */
    private function get_first_paragraph($content) {
        $content = strip_tags($content);
        $paragraphs = preg_split('/\n\s*\n/', $content, 2);
        return isset($paragraphs[0]) ? $paragraphs[0] : '';
    }
    
    /**
     * Check if keyword appears in headings
     */
    private function check_headings($content, $keyword) {
        $heading_pattern = '/<h[1-6][^>]*>(.*?)<\/h[1-6]>/i';
        preg_match_all($heading_pattern, $content, $matches);
        
        if (!empty($matches[1])) {
            foreach ($matches[1] as $heading) {
                if (strpos(strtolower($heading), $keyword) !== false) {
                    return true;
                }
            }
        }
        
        return false;
    }
    
    /**
     * Analyze content structure
     */
    private function analyze_content_structure($content, $analysis) {
        $word_count = str_word_count(strip_tags($content));
        
        // Check word count
        if ($word_count < 300) {
            $analysis['issues'][] = array(
                'type' => 'short_content',
                'severity' => 'medium',
                'message' => sprintf('Content is too short (%d words). Aim for at least 300 words for better SEO', $word_count)
            );
            $analysis['score'] -= 10;
        } elseif ($word_count < 600) {
            $analysis['suggestions'][] = sprintf('Consider expanding content (currently %d words). Longer content tends to rank better', $word_count);
        }
        
        // Check for headings
        $heading_count = preg_match_all('/<h[1-6]/i', $content);
        if ($heading_count === 0) {
            $analysis['issues'][] = array(
                'type' => 'no_headings',
                'severity' => 'medium',
                'message' => 'No headings found. Use H2-H6 tags to structure your content'
            );
            $analysis['score'] -= 10;
        }
        
        // Check for images
        $image_count = preg_match_all('/<img[^>]+>/i', $content);
        if ($image_count === 0) {
            $analysis['suggestions'][] = 'Add images to make your content more engaging';
        }
        
        // Check for internal/external links
        $link_count = preg_match_all('/<a[^>]+href=[\'"][^\'"]+[\'"]/i', $content);
        if ($link_count < 2) {
            $analysis['suggestions'][] = 'Add more internal and external links to improve SEO';
        }
        
        // Check readability (simple sentence length check)
        $sentences = preg_split('/[.!?]+/', strip_tags($content));
        $avg_sentence_length = 0;
        if (!empty($sentences)) {
            $total_words = 0;
            foreach ($sentences as $sentence) {
                $total_words += str_word_count(trim($sentence));
            }
            $avg_sentence_length = $total_words / count($sentences);
        }
        
        if ($avg_sentence_length > 25) {
            $analysis['suggestions'][] = 'Consider breaking up long sentences for better readability';
        }
        
        return $analysis;
    }
    
    /**
     * Auto-optimize content with suggestions
     */
    public function auto_optimize($content, $keywords) {
        $optimized = $content;
        $changes = array();
        
        foreach ($keywords as $keyword) {
            $keyword_lower = strtolower($keyword);
            $count = substr_count(strtolower($optimized), $keyword_lower);
            
            if ($count === 0) {
                // Try to insert keyword naturally
                $optimized = $this->insert_keyword_naturally($optimized, $keyword);
                $changes[] = sprintf('Added keyword: "%s"', $keyword);
            }
        }
        
        return array(
            'content' => $optimized,
            'changes' => $changes
        );
    }
    
    /**
     * Insert keyword naturally into content
     */
    private function insert_keyword_naturally($content, $keyword) {
        // Try to insert in first paragraph
        $first_para_pattern = '/(<p[^>]*>)(.*?)(<\/p>)/i';
        
        if (preg_match($first_para_pattern, $content, $matches)) {
            $first_para = $matches[0];
            $words = explode(' ', $matches[2]);
            
            if (count($words) > 5) {
                // Insert after first few words
                $insert_position = min(5, count($words) - 1);
                array_splice($words, $insert_position, 0, array($keyword));
                $new_para = implode(' ', $words);
                
                $content = str_replace($matches[2], $new_para, $content);
                return $content;
            }
        }
        
        // If can't insert naturally, append to end
        return $content . ' <p>' . $keyword . '</p>';
    }
    
    /**
     * Generate SEO score explanation
     */
    public function get_score_explanation($score) {
        if ($score >= 90) {
            return array(
                'rating' => 'Excellent',
                'color' => '#4CAF50',
                'message' => 'Your content is well optimized!'
            );
        } elseif ($score >= 70) {
            return array(
                'rating' => 'Good',
                'color' => '#8BC34A',
                'message' => 'Good optimization. Address the suggestions to improve further.'
            );
        } elseif ($score >= 50) {
            return array(
                'rating' => 'Fair',
                'color' => '#FFC107',
                'message' => 'Several improvements needed. Follow the suggestions.'
            );
        } else {
            return array(
                'rating' => 'Needs Improvement',
                'color' => '#F44336',
                'message' => 'Significant optimization required. Please address all issues.'
            );
        }
    }
}
