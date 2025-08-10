/**
 * Elementor Editor JavaScript for GoHighLevel Integration
 * Version: 2.0.0
 * Author: Arifur Rahman
 */

(function($) {
    'use strict';

    // Wait for Elementor to be ready
    $(window).on('elementor:init', function() {
        
        // When the GoHighLevel action is loaded
        elementor.hooks.addAction('panel/open_editor/widget/form', function(panel, model, view) {
            
            // Wait for panel to render
            setTimeout(function() {
                initializeFieldSelectors();
            }, 500);
            
            // Re-initialize when switching tabs
            panel.$el.on('click', '.elementor-tab-control-content', function() {
                setTimeout(function() {
                    initializeFieldSelectors();
                }, 100);
            });
        });

        function initializeFieldSelectors() {
            // Check if GoHighLevel action is selected
            var $ghlSection = $('.elementor-control-section_gohighlevel');
            if (!$ghlSection.length) return;

            // Get all form fields from the current form
            var formFields = getFormFields();
            
            // Update each field selector
            updateFieldSelector('ghl_email_field', formFields, 'Select Email Field');
            updateFieldSelector('ghl_first_name_field', formFields, 'Select First Name Field');
            updateFieldSelector('ghl_last_name_field', formFields, 'Select Last Name Field');
            updateFieldSelector('ghl_phone_field', formFields, 'Select Phone Field');
            
            // UTM field selectors
            updateFieldSelector('ghl_utm_source_field', formFields, 'Select UTM Source Field');
            updateFieldSelector('ghl_utm_medium_field', formFields, 'Select UTM Medium Field');
            updateFieldSelector('ghl_utm_campaign_field', formFields, 'Select UTM Campaign Field');
            updateFieldSelector('ghl_utm_content_field', formFields, 'Select UTM Content Field');
            updateFieldSelector('ghl_utm_term_field', formFields, 'Select UTM Term Field');
        }

        function getFormFields() {
            var fields = [];
            
            // Get the current form widget
            var activeWidget = elementor.channels.editor.request('widget:activeSectionView');
            if (!activeWidget) return fields;
            
            var formModel = activeWidget.model;
            var formFields = formModel.get('settings').get('form_fields');
            
            if (formFields && formFields.models) {
                formFields.models.forEach(function(field) {
                    var fieldData = field.attributes;
                    fields.push({
                        id: fieldData.custom_id || fieldData._id,
                        label: fieldData.field_label || fieldData.custom_id || fieldData._id,
                        type: fieldData.field_type
                    });
                });
            }
            
            return fields;
        }

        function updateFieldSelector(controlName, fields, placeholder) {
            var $control = $('.elementor-control-' + controlName);
            if (!$control.length) return;
            
            var $input = $control.find('input[type="text"]');
            if (!$input.length) return;
            
            // Check if already converted
            if ($input.data('select2')) return;
            
            // Get current value
            var currentValue = $input.val();
            
            // Create select element
            var $select = $('<select>')
                .attr('data-setting', controlName)
                .addClass('ghl-field-selector')
                .css('width', '100%');
            
            // Add placeholder option
            $select.append($('<option>').val('').text(placeholder));
            
            // Add field options
            fields.forEach(function(field) {
                var optionText = field.label + ' (' + field.id + ') - ' + field.type;
                $select.append(
                    $('<option>')
                        .val(field.id)
                        .text(optionText)
                        .prop('selected', field.id === currentValue)
                );
            });
            
            // Replace input with select
            $input.hide().after($select);
            
            // Initialize Select2
            $select.select2({
                placeholder: placeholder,
                allowClear: true,
                width: '100%'
            });
            
            // Handle change event
            $select.on('change', function() {
                var value = $(this).val();
                $input.val(value).trigger('input');
            });
        }

        // Enhanced custom field mapping
        elementor.hooks.addAction('panel/open_editor/widget/form', function(panel, model, view) {
            enhanceCustomFieldMapping(panel, model, view);
        });

        function enhanceCustomFieldMapping(panel, model, view) {
            setTimeout(function() {
                var $repeaterControls = $('.elementor-control-ghl_custom_fields .elementor-repeater-fields');
                
                $repeaterControls.each(function() {
                    var $fieldControl = $(this).find('.elementor-control-ghl_form_field_id input');
                    if ($fieldControl.length && !$fieldControl.data('enhanced')) {
                        enhanceFieldInput($fieldControl);
                        $fieldControl.data('enhanced', true);
                    }
                });
            }, 500);
        }

        function enhanceFieldInput($input) {
            var formFields = getFormFields();
            var currentValue = $input.val();
            
            var $wrapper = $('<div class="ghl-field-input-wrapper"></div>');
            $input.wrap($wrapper);
            
            var $dropdown = $('<select class="ghl-field-dropdown" style="width:100%; margin-top:5px;">');
            $dropdown.append('<option value="">-- Select Form Field --</option>');
            
            formFields.forEach(function(field) {
                $dropdown.append(
                    $('<option>')
                        .val(field.id)
                        .text(field.label + ' (' + field.id + ')')
                        .prop('selected', field.id === currentValue)
                );
            });
            
            $input.after($dropdown);
            
            $dropdown.select2({
                placeholder: 'Select form field',
                allowClear: true
            });
            
            $dropdown.on('change', function() {
                $input.val($(this).val()).trigger('input');
            });
        }

    });

})(jQuery);