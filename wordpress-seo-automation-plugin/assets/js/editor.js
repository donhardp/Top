/**
 * Editor JavaScript for SEO Automation Plugin
 * Provides real-time content analysis in the post editor
 */

(function($) {
    'use strict';

    var analyzeTimeout;

    // Initialize when document is ready
    $(document).ready(function() {
        initSEOMetaBox();
    });

    function initSEOMetaBox() {
        var $analyzeBtn = $('#seo-auto-analyze-btn');
        
        if ($analyzeBtn.length === 0) {
            return;
        }

        // Analyze button click
        $analyzeBtn.on('click', function() {
            analyzeContent();
        });

        // Real-time analysis (debounced)
        var settings = getSettings();
        if (settings && settings.enable_real_time) {
            $('#content, #title').on('input', function() {
                clearTimeout(analyzeTimeout);
                analyzeTimeout = setTimeout(function() {
                    analyzeContent();
                }, 1500); // Wait 1.5 seconds after typing stops
            });
        }
    }

    function analyzeContent() {
        var content = getContent();
        var title = getTitle();
        
        if (!content || content.length < 10) {
            updateScoreDisplay(0, 'Enter some content to analyze');
            return;
        }

        var $btn = $('#seo-auto-analyze-btn');
        $btn.prop('disabled', true).text('Analyzing...');

        $.ajax({
            url: seoAutoData.ajaxUrl,
            type: 'POST',
            data: {
                action: 'seo_auto_analyze_content',
                nonce: seoAutoData.nonce,
                content: content,
                post_title: title
            },
            success: function(response) {
                if (response.success) {
                    displayAnalysis(response.data);
                } else {
                    updateScoreDisplay(0, 'Error analyzing content');
                }
            },
            error: function() {
                updateScoreDisplay(0, 'Connection error');
            },
            complete: function() {
                $btn.prop('disabled', false).text('Analyze Content');
            }
        });
    }

    function getContent() {
        // Try Gutenberg first
        if (typeof wp !== 'undefined' && wp.data && wp.data.select('core/editor')) {
            return wp.data.select('core/editor').getEditorSettings().template || 
                   wp.data.select('core/editor').getEditedPostAttribute('content');
        }
        
        // Fallback to classic editor
        var content = $('#content').val();
        return content ? content : '';
    }

    function getTitle() {
        // Try Gutenberg first
        if (typeof wp !== 'undefined' && wp.data && wp.data.select('core/editor')) {
            return wp.data.select('core/editor').getEditedPostAttribute('title');
        }
        
        // Fallback to classic editor
        var title = $('#title').val();
        return title ? title : '';
    }

    function displayAnalysis(data) {
        var score = data.score || 0;
        var explanation = getScoreExplanation(score);
        
        updateScoreDisplay(score, explanation.message);
        displayIssues(data.issues || []);
        displaySuggestions(data.suggestions || []);
        displayKeywordData(data.keyword_data || []);
    }

    function updateScoreDisplay(score, text) {
        var $circle = $('#seo-auto-score-circle');
        var $score = $('#seo-auto-score');
        var $text = $('#seo-auto-score-text');
        
        $score.text(score);
        $text.text(text);
        
        // Remove all class modifiers
        $circle.removeClass('excellent good fair poor');
        
        // Add appropriate class
        if (score >= 90) {
            $circle.addClass('excellent');
        } else if (score >= 70) {
            $circle.addClass('good');
        } else if (score >= 50) {
            $circle.addClass('fair');
        } else {
            $circle.addClass('poor');
        }
    }

    function displayIssues(issues) {
        var $container = $('#seo-auto-issues');
        var $list = $('#seo-auto-issues-list');
        
        if (issues.length === 0) {
            $container.hide();
            return;
        }
        
        $list.empty();
        $.each(issues, function(i, issue) {
            var className = issue.severity === 'high' ? 'high' : 'medium';
            $list.append('<li class="' + className + '">⚠ ' + escapeHtml(issue.message) + '</li>');
        });
        
        $container.show();
    }

    function displaySuggestions(suggestions) {
        var $container = $('#seo-auto-suggestions');
        var $list = $('#seo-auto-suggestions-list');
        
        if (suggestions.length === 0) {
            $container.hide();
            return;
        }
        
        $list.empty();
        $.each(suggestions, function(i, suggestion) {
            $list.append('<li>💡 ' + escapeHtml(suggestion) + '</li>');
        });
        
        $container.show();
    }

    function displayKeywordData(keywordData) {
        var $container = $('#seo-auto-keyword-data');
        var $list = $('#seo-auto-keyword-list');
        
        if (keywordData.length === 0) {
            $container.hide();
            return;
        }
        
        $list.empty();
        $.each(keywordData, function(i, kw) {
            var statusClass = kw.count === 0 ? 'missing' : 
                             (kw.density < 1 ? 'low' : 'good');
            var densityPercent = Math.min(100, kw.density * 20); // Scale for visual
            
            $list.append(
                '<div class="keyword-item ' + statusClass + '">' +
                    '<span class="keyword-name">' + escapeHtml(kw.keyword) + '</span>' +
                    '<div class="keyword-stats">' +
                        'Count: ' + kw.count + ' | ' +
                        'Density: ' + kw.density + '%' +
                    '</div>' +
                    '<div class="seo-auto-density-bar">' +
                        '<div class="seo-auto-density-fill ' + (kw.density > 3 ? 'danger' : (kw.density < 1 ? 'warning' : '')) + '" ' +
                             'style="width: ' + densityPercent + '%"></div>' +
                    '</div>' +
                '</div>'
            );
        });
        
        $container.show();
    }

    function getScoreExplanation(score) {
        if (score >= 90) {
            return { rating: 'Excellent', color: '#4CAF50', message: 'Your content is well optimized!' };
        } else if (score >= 70) {
            return { rating: 'Good', color: '#8BC34A', message: 'Good optimization. Address suggestions to improve.' };
        } else if (score >= 50) {
            return { rating: 'Fair', color: '#FFC107', message: 'Several improvements needed.' };
        } else {
            return { rating: 'Needs Improvement', color: '#F44336', message: 'Significant optimization required.' };
        }
    }

    function escapeHtml(text) {
        if (!text) return '';
        var map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return String(text).replace(/[&<>"']/g, function(m) { return map[m]; });
    }

    function getSettings() {
        // Settings would typically come from localized script data
        // For now, return defaults
        return {
            enable_real_time: true,
            min_keyword_density: 1,
            max_keyword_density: 3
        };
    }

})(jQuery);
