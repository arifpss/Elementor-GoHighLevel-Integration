/**
 * Admin JavaScript for Elementor GoHighLevel Integration
 * Version: 2.0.0
 * Author: Arifur Rahman
 */

(function($) {
    'use strict';

    $(document).ready(function() {
        
        // Initialize Select2 for tag selection
        if ($('#ghl_test_tags').length) {
            $('#ghl_test_tags').select2({
                placeholder: 'Search and select tags...',
                allowClear: true,
                width: '100%',
                ajax: {
                    url: ajaxurl,
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            action: 'ghl_search_tags',
                            search: params.term,
                            nonce: ghl_admin.nonce
                        };
                    },
                    processResults: function(data) {
                        if (data.success) {
                            return {
                                results: $.map(data.data, function(tag) {
                                    return {
                                        id: tag.id || tag.name,
                                        text: tag.name
                                    };
                                })
                            };
                        }
                        return { results: [] };
                    },
                    cache: true
                },
                minimumInputLength: 0
            });
        }

        // Fetch available fields button
        $('#ghl_fetch_fields').on('click', function(e) {
            e.preventDefault();
            
            var $button = $(this);
            var $status = $('#ghl_field_fetch_status');
            
            $button.prop('disabled', true).text('Fetching...');
            $status.html('<span style="color: blue;">Fetching fields from GoHighLevel...</span>');
            
            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'ghl_fetch_custom_fields',
                    nonce: ghl_admin.nonce
                },
                success: function(response) {
                    if (response.success) {
                        $status.html('<span style="color: green;">✓ Fields fetched successfully! Check the field mapping guide below.</span>');
                        if (response.data.fields) {
                            displayAvailableFields(response.data.fields);
                        }
                    } else {
                        $status.html('<span style="color: red;">✗ ' + response.data + '</span>');
                    }
                },
                error: function() {
                    $status.html('<span style="color: red;">✗ Network error occurred</span>');
                },
                complete: function() {
                    $button.prop('disabled', false).text('Fetch Available Fields');
                }
            });
        });

        // Display available fields
        function displayAvailableFields(fields) {
            var html = '<div class="ghl-available-fields">';
            html += '<h4>Available GoHighLevel Fields:</h4>';
            html += '<div class="field-grid">';
            
            // Standard fields
            html += '<div class="field-group"><strong>Standard Fields:</strong><ul>';
            html += '<li><code>email</code> - Email Address</li>';
            html += '<li><code>firstName</code> - First Name</li>';
            html += '<li><code>lastName</code> - Last Name</li>';
            html += '<li><code>phone</code> - Phone Number</li>';
            html += '<li><code>address1</code> - Address Line 1</li>';
            html += '<li><code>city</code> - City</li>';
            html += '<li><code>state</code> - State</li>';
            html += '<li><code>postalCode</code> - Postal Code</li>';
            html += '<li><code>website</code> - Website</li>';
            html += '<li><code>dateOfBirth</code> - Date of Birth</li>';
            html += '</ul></div>';
            
            // Custom fields
            if (fields.customFields && fields.customFields.length > 0) {
                html += '<div class="field-group"><strong>Custom Fields:</strong><ul>';
                fields.customFields.forEach(function(field) {
                    html += '<li><code>' + field.id + '</code> - ' + field.name + '</li>';
                });
                html += '</ul></div>';
            }
            
            html += '</div></div>';
            
            $('#ghl_fields_display').html(html);
        }

        // Test connection with enhanced feedback
        $('#ghl_test_connection_btn').on('click', function(e) {
            e.preventDefault();
            
            var $button = $(this);
            var $status = $('#ghl_connection_test_status');
            
            $button.prop('disabled', true).text('Testing...');
            $status.html('<span style="color: blue;">Testing connection...</span>');
            
            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'ghl_test_connection_ajax',
                    nonce: ghl_admin.nonce
                },
                success: function(response) {
                    if (response.success) {
                        $status.html('<span style="color: green;">✓ ' + response.data + '</span>');
                    } else {
                        $status.html('<span style="color: red;">✗ ' + response.data + '</span>');
                    }
                },
                error: function() {
                    $status.html('<span style="color: red;">✗ Network error occurred</span>');
                },
                complete: function() {
                    $button.prop('disabled', false).text('Test Connection');
                }
            });
        });

    });

})(jQuery);