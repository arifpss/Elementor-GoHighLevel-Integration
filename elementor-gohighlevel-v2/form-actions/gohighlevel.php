<?php
/**
 * GoHighLevel Form Action for Elementor Pro
 * 
 * Handles sending Elementor form submissions to GoHighLevel CRM via API
 * 
 * @author Arifur Rahman
 * @website earif.com | freelanceAi.net
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * GoHighLevel Form Action Class
 */
class GHL_Form_Action extends \ElementorPro\Modules\Forms\Classes\Action_Base {
    
    /**
     * Get action name
     */
    public function get_name() {
        return 'gohighlevel';
    }
    
    /**
     * Get action label
     */
    public function get_label() {
        return __('GoHighLevel', 'elementor-gohighlevel');
    }
    
    /**
     * Register action controls
     */
    public function register_settings_section($widget) {
        $widget->start_controls_section(
            'section_gohighlevel',
            [
                'label' => __('GoHighLevel', 'elementor-gohighlevel'),
                'condition' => [
                    'submit_actions' => $this->get_name(),
                ],
            ]
        );
        
        // Add notice about field mapping
        $widget->add_control(
            'ghl_field_mapping_notice',
            [
                'type' => \Elementor\Controls_Manager::RAW_HTML,
                'raw' => '<div style="background:#f0f0f1;padding:10px;border-radius:3px;margin-bottom:10px;">' .
                         '<strong>' . __('Field Mapping Instructions:', 'elementor-gohighlevel') . '</strong><br>' .
                         __('Select the form field from the dropdown that corresponds to each GoHighLevel field. The dropdowns will show all available form fields.', 'elementor-gohighlevel') .
                         '</div>',
            ]
        );
        
        // Email field mapping
        $widget->add_control(
            'ghl_email_field',
            [
                'label' => __('Email Field', 'elementor-gohighlevel'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'placeholder' => __('Select email field...', 'elementor-gohighlevel'),
                'description' => __('Select the form field containing the email address (Required)', 'elementor-gohighlevel'),
                'label_block' => true,
            ]
        );
        
        // First name field mapping
        $widget->add_control(
            'ghl_first_name_field',
            [
                'label' => __('First Name Field', 'elementor-gohighlevel'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'placeholder' => __('Select first name field...', 'elementor-gohighlevel'),
                'description' => __('Select the form field containing the first name', 'elementor-gohighlevel'),
                'label_block' => true,
            ]
        );
        
        // Last name field mapping
        $widget->add_control(
            'ghl_last_name_field',
            [
                'label' => __('Last Name Field', 'elementor-gohighlevel'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'placeholder' => __('Select last name field...', 'elementor-gohighlevel'),
                'description' => __('Select the form field containing the last name', 'elementor-gohighlevel'),
                'label_block' => true,
            ]
        );
        
        // Phone field mapping
        $widget->add_control(
            'ghl_phone_field',
            [
                'label' => __('Phone Field', 'elementor-gohighlevel'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'placeholder' => __('Select phone field...', 'elementor-gohighlevel'),
                'description' => __('Select the form field containing the phone number', 'elementor-gohighlevel'),
                'label_block' => true,
            ]
        );
        
        // Tags with enhanced UI
        $widget->add_control(
            'ghl_tags',
            [
                'label' => __('Tags', 'elementor-gohighlevel'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'placeholder' => __('Enter tags...', 'elementor-gohighlevel'),
                'description' => __('Enter comma-separated tags to apply to the contact (e.g., "Newsletter, Lead, Website")', 'elementor-gohighlevel'),
                'label_block' => true,
                'ai_type' => 'tags',
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );
        
        // Custom fields repeater
        $repeater = new \Elementor\Repeater();
        
        $repeater->add_control(
            'ghl_custom_field_key',
            [
                'label' => __('GoHighLevel Field Key', 'elementor-gohighlevel'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'placeholder' => 'customField1',
                'description' => __('The GoHighLevel custom field key or ID', 'elementor-gohighlevel'),
            ]
        );
        
        $repeater->add_control(
            'ghl_form_field_id',
            [
                'label' => __('Form Field ID', 'elementor-gohighlevel'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'placeholder' => 'field_id',
                'description' => __('The ID of the form field to map', 'elementor-gohighlevel'),
            ]
        );
        
        $widget->add_control(
            'ghl_custom_fields',
            [
                'label' => __('Custom Field Mappings', 'elementor-gohighlevel'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'title_field' => '{{{ ghl_custom_field_key }}} → {{{ ghl_form_field_id }}}',
                'description' => __('Map additional form fields to GoHighLevel custom fields', 'elementor-gohighlevel'),
            ]
        );
        
        // UTM field mappings
        $widget->add_control(
            'ghl_utm_source_field',
            [
                'label' => __('UTM Source Field ID', 'elementor-gohighlevel'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'placeholder' => 'utm_source',
                'description' => __('Field ID for UTM Source (leave empty to auto-detect)', 'elementor-gohighlevel'),
            ]
        );
        
        $widget->add_control(
            'ghl_utm_medium_field',
            [
                'label' => __('UTM Medium Field ID', 'elementor-gohighlevel'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'placeholder' => 'utm_medium',
                'description' => __('Field ID for UTM Medium (leave empty to auto-detect)', 'elementor-gohighlevel'),
            ]
        );
        
        $widget->add_control(
            'ghl_utm_campaign_field',
            [
                'label' => __('UTM Campaign Field ID', 'elementor-gohighlevel'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'placeholder' => 'utm_campaign',
                'description' => __('Field ID for UTM Campaign (leave empty to auto-detect)', 'elementor-gohighlevel'),
            ]
        );
        
        $widget->add_control(
            'ghl_utm_content_field',
            [
                'label' => __('UTM Content Field ID', 'elementor-gohighlevel'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'placeholder' => 'utm_content',
                'description' => __('Field ID for UTM Content (leave empty to auto-detect)', 'elementor-gohighlevel'),
            ]
        );
        
        $widget->add_control(
            'ghl_utm_term_field',
            [
                'label' => __('UTM Term Field ID', 'elementor-gohighlevel'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'placeholder' => 'utm_term',
                'description' => __('Field ID for UTM Term (leave empty to auto-detect)', 'elementor-gohighlevel'),
            ]
        );
        
        $widget->end_controls_section();
    }
    
    /**
     * Run the action
     */
    public function run($record, $ajax_handler) {
        $settings = $record->get('form_settings');
        $raw_fields = $record->get('fields');
        
        // Get API key and Location ID
        $api_key = get_option('ghl_api_key');
        $location_id = get_option('ghl_location_id');
        
        if (empty($api_key)) {
            $this->log_submission($record, '', 'error', 'No API key configured');
            return;
        }
        
        if (empty($location_id)) {
            $this->log_submission($record, '', 'error', 'No Location ID configured');
            return;
        }
        
        // Build contact data
        $contact_data = $this->build_contact_data($settings, $raw_fields);
        
        // Validate required fields
        if (empty($contact_data['email'])) {
            $this->log_submission($record, '', 'error', 'Email field is required but not mapped or empty');
            return;
        }
        
        // Add location ID to contact data
        $contact_data['locationId'] = $location_id;
        
        // Send to GoHighLevel
        $this->send_to_gohighlevel($api_key, $contact_data, $record);
    }
    
    /**
     * Build contact data from form submission
     */
    private function build_contact_data($settings, $raw_fields) {
        $contact_data = [];
        $fields_by_id = [];
        
        // Build field lookup array
        foreach ($raw_fields as $field) {
            $fields_by_id[$field['id']] = $field['value'];
        }
        
        // Map standard fields
        if (!empty($settings['ghl_email_field']) && isset($fields_by_id[$settings['ghl_email_field']])) {
            $contact_data['email'] = trim($fields_by_id[$settings['ghl_email_field']]);
        }
        
        if (!empty($settings['ghl_first_name_field']) && isset($fields_by_id[$settings['ghl_first_name_field']])) {
            $contact_data['firstName'] = trim($fields_by_id[$settings['ghl_first_name_field']]);
        }
        
        if (!empty($settings['ghl_last_name_field']) && isset($fields_by_id[$settings['ghl_last_name_field']])) {
            $contact_data['lastName'] = trim($fields_by_id[$settings['ghl_last_name_field']]);
        }
        
        if (!empty($settings['ghl_phone_field']) && isset($fields_by_id[$settings['ghl_phone_field']])) {
            $contact_data['phone'] = trim($fields_by_id[$settings['ghl_phone_field']]);
        }
        
        // Add tags
        if (!empty($settings['ghl_tags'])) {
            $tags = array_map('trim', explode(',', $settings['ghl_tags']));
            $contact_data['tags'] = array_filter($tags);
        }
        
        // Map custom fields
        if (!empty($settings['ghl_custom_fields'])) {
            $custom_fields = [];
            foreach ($settings['ghl_custom_fields'] as $mapping) {
                if (!empty($mapping['ghl_custom_field_key']) && 
                    !empty($mapping['ghl_form_field_id']) && 
                    isset($fields_by_id[$mapping['ghl_form_field_id']])) {
                    
                    $custom_fields[$mapping['ghl_custom_field_key']] = $fields_by_id[$mapping['ghl_form_field_id']];
                }
            }
            if (!empty($custom_fields)) {
                $contact_data['customField'] = $custom_fields;
            }
        }
        
        // Map UTM parameters
        $utm_fields = [
            'utm_source' => 'source',
            'utm_medium' => 'medium',
            'utm_campaign' => 'campaign',
            'utm_content' => 'adgroup',
            'utm_term' => 'keyword'
        ];
        
        foreach ($utm_fields as $utm_key => $ghl_key) {
            $setting_key = 'ghl_' . $utm_key . '_field';
            
            // Check if specific field mapping exists
            if (!empty($settings[$setting_key]) && isset($fields_by_id[$settings[$setting_key]])) {
                $contact_data[$ghl_key] = trim($fields_by_id[$settings[$setting_key]]);
            }
            // Auto-detect UTM fields
            elseif (isset($fields_by_id[$utm_key])) {
                $contact_data[$ghl_key] = trim($fields_by_id[$utm_key]);
            }
        }
        
        // Add website source
        $contact_data['website'] = home_url();
        
        return $contact_data;
    }
    
    /**
     * Send data to GoHighLevel
     */
    private function send_to_gohighlevel($api_key, $contact_data, $record) {
        // Prepare request
        $url = 'https://services.leadconnectorhq.com/contacts/';
        
        $args = [
            'method' => 'POST',
            'headers' => [
                'Authorization' => 'Bearer ' . $api_key,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Version' => '2021-04-15'
            ],
            'body' => wp_json_encode($contact_data),
            'timeout' => 30
        ];
        
        // Make API request
        $response = wp_remote_request($url, $args);
        
        // Handle response
        if (is_wp_error($response)) {
            $this->log_submission($record, $contact_data['email'] ?? '', 'error', 'Network error: ' . $response->get_error_message());
            return;
        }
        
        $response_code = wp_remote_retrieve_response_code($response);
        $response_body = wp_remote_retrieve_body($response);
        
        if ($response_code == 200 || $response_code == 201) {
            // Success
            $this->log_submission($record, $contact_data['email'] ?? '', 'success', 'Contact created/updated successfully');
        } elseif ($response_code == 400) {
            // Check if it's a duplicate error and attempt update
            $body_data = json_decode($response_body, true);
            if (isset($body_data['message']) && strpos($body_data['message'], 'duplicate') !== false) {
                // Attempt to update existing contact
                $this->update_existing_contact($api_key, $contact_data, $record);
            } else {
                $error_message = isset($body_data['message']) ? $body_data['message'] : 'Bad request';
                $this->log_submission($record, $contact_data['email'] ?? '', 'error', 'API Error: ' . $error_message);
            }
        } else {
            // Other error
            $body_data = json_decode($response_body, true);
            $error_message = isset($body_data['message']) ? $body_data['message'] : 'HTTP ' . $response_code;
            $this->log_submission($record, $contact_data['email'] ?? '', 'error', 'API Error: ' . $error_message);
        }
    }
    
    /**
     * Update existing contact
     */
    private function update_existing_contact($api_key, $contact_data, $record) {
        // First, search for the contact by email
        $location_id = $contact_data['locationId'];
        $search_url = 'https://services.leadconnectorhq.com/contacts/?locationId=' . urlencode($location_id) . '&query=' . urlencode($contact_data['email']);
        
        $search_args = [
            'method' => 'GET',
            'headers' => [
                'Authorization' => 'Bearer ' . $api_key,
                'Accept' => 'application/json',
                'Version' => '2021-04-15'
            ],
            'timeout' => 30
        ];
        
        $search_response = wp_remote_request($search_url, $search_args);
        
        if (is_wp_error($search_response)) {
            $this->log_submission($record, $contact_data['email'], 'error', 'Failed to search for existing contact');
            return;
        }
        
        $search_body = wp_remote_retrieve_body($search_response);
        $search_data = json_decode($search_body, true);
        
        if (!empty($search_data['contacts']) && isset($search_data['contacts'][0]['id'])) {
            $contact_id = $search_data['contacts'][0]['id'];
            
            // Update the contact
            $update_url = 'https://services.leadconnectorhq.com/contacts/' . $contact_id;
            
            $update_args = [
                'method' => 'PUT',
                'headers' => [
                    'Authorization' => 'Bearer ' . $api_key,
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                    'Version' => '2021-04-15'
                ],
                'body' => wp_json_encode($contact_data),
                'timeout' => 30
            ];
            
            $update_response = wp_remote_request($update_url, $update_args);
            
            if (is_wp_error($update_response)) {
                $this->log_submission($record, $contact_data['email'], 'error', 'Failed to update contact: ' . $update_response->get_error_message());
            } else {
                $update_code = wp_remote_retrieve_response_code($update_response);
                if ($update_code == 200) {
                    $this->log_submission($record, $contact_data['email'], 'success', 'Contact updated successfully');
                } else {
                    $update_body = wp_remote_retrieve_body($update_response);
                    $update_data = json_decode($update_body, true);
                    $error_message = isset($update_data['message']) ? $update_data['message'] : 'HTTP ' . $update_code;
                    $this->log_submission($record, $contact_data['email'], 'error', 'Failed to update contact: ' . $error_message);
                }
            }
        } else {
            $this->log_submission($record, $contact_data['email'], 'error', 'Contact exists but could not be found for update');
        }
    }
    
    /**
     * Log submission
     */
    private function log_submission($record, $email, $status, $message) {
        $form_name = $record->get_form_settings('form_name');
        if (empty($form_name)) {
            $form_name = 'Form #' . $record->get_form_settings('id');
        }
        
        ElementorGoHighLevel::log_submission($form_name, $email, $status, $message);
    }
    
    /**
     * On export - remove sensitive data
     */
    public function on_export($element) {
        // Remove all custom settings when exporting
        $settings_to_remove = [
            'ghl_email_field',
            'ghl_first_name_field',
            'ghl_last_name_field',
            'ghl_phone_field',
            'ghl_tags',
            'ghl_custom_fields',
            'ghl_utm_source_field',
            'ghl_utm_medium_field',
            'ghl_utm_campaign_field',
            'ghl_utm_content_field',
            'ghl_utm_term_field'
        ];
        
        foreach ($settings_to_remove as $setting) {
            if (isset($element['settings'][$setting])) {
                unset($element['settings'][$setting]);
            }
        }
        
        return $element;
    }
}