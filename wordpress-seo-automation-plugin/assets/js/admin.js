/**
 * Admin JavaScript for SEO Automation Plugin
 */

(function($) {
    'use strict';

    // Save keywords
    $('#seo-auto-keywords-form').on('submit', function(e) {
        e.preventDefault();
        
        var $form = $(this);
        var $spinner = $('#seo-auto-keywords-spinner');
        var $message = $('#seo-auto-keywords-message');
        var keywords = $('#seo-auto-keywords-textarea').val();
        
        $spinner.addClass('is-active');
        $message.text('');
        
        $.ajax({
            url: seoAutoData.ajaxUrl,
            type: 'POST',
            data: {
                action: 'seo_auto_save_keywords',
                nonce: seoAutoData.nonce,
                keywords: keywords
            },
            success: function(response) {
                if (response.success) {
                    $message.html('<span style="color:#4CAF50;">' + response.data + '</span>');
                } else {
                    $message.html('<span style="color:#F44336;">Error: ' + response.data + '</span>');
                }
            },
            error: function() {
                $message.html('<span style="color:#F44336;">An error occurred. Please try again.</span>');
            },
            complete: function() {
                $spinner.removeClass('is-active');
                setTimeout(function() {
                    $message.text('');
                }, 3000);
            }
        });
    });

    // Keyword research
    $('#seo-auto-research-btn').on('click', function() {
        var seedKeyword = $('#seo-auto-seed-keyword').val().trim();
        
        if (!seedKeyword) {
            alert('Please enter a seed keyword');
            return;
        }
        
        var $btn = $(this);
        $btn.prop('disabled', true).text('Researching...');
        
        $.ajax({
            url: seoAutoData.ajaxUrl,
            type: 'POST',
            data: {
                action: 'seo_auto_get_suggestions',
                nonce: seoAutoData.nonce,
                keyword: seedKeyword
            },
            success: function(response) {
                if (response.success) {
                    displayResearchResults(response.data);
                    $('#seo-auto-research-results').slideDown();
                } else {
                    alert('Error: ' + response.data);
                }
            },
            error: function() {
                alert('An error occurred. Please try again.');
            },
            complete: function() {
                $btn.prop('disabled', false).text('Research');
            }
        });
    });

    function displayResearchResults(data) {
        var lists = {
            'primary': '#seo-auto-primary-list',
            'related': '#seo-auto-related-list',
            'questions': '#seo-auto-questions-list',
            'long_tail': '#seo-auto-longtail-list'
        };
        
        $.each(lists, function(key, selector) {
            var $list = $(selector);
            $list.empty();
            
            if (data[key] && data[key].length > 0) {
                $.each(data[key], function(i, keyword) {
                    $list.append('<li data-keyword="' + escapeHtml(keyword) + '">' + escapeHtml(keyword) + '</li>');
                });
            } else {
                $list.append('<li style="color:#999;">No suggestions</li>');
            }
        });
        
        // Make keywords clickable
        $('.keyword-list li').on('click', function() {
            $(this).toggleClass('selected');
        });
    }

    // Add selected keywords to main list
    $('#seo-auto-add-to-keywords').on('click', function() {
        var $selected = $('.keyword-list li.selected');
        var currentKeywords = $('#seo-auto-keywords-textarea').val();
        var newKeywords = [];
        
        $selected.each(function() {
            var keyword = $(this).data('keyword');
            if (currentKeywords.indexOf(keyword) === -1) {
                newKeywords.push(keyword);
            }
            $(this).removeClass('selected');
        });
        
        if (newKeywords.length > 0) {
            var updatedKeywords = currentKeywords ? currentKeywords + '\n' + newKeywords.join('\n') : newKeywords.join('\n');
            $('#seo-auto-keywords-textarea').val(updatedKeywords);
            alert(newKeywords.length + ' keyword(s) added to your list!');
        } else {
            alert('No new keywords selected or all selected keywords already exist in your list.');
        }
    });

    function escapeHtml(text) {
        var map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, function(m) { return map[m]; });
    }

})(jQuery);
