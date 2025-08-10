<?php
/**
 * Plugin Name: Elementor GoHighLevel Integration
 * Description: Integrates Elementor Pro Forms with GoHighLevel CRM. Sends form data to GoHighLevel with field mapping and UTM tracking.
 * Version: 2.0.0
 * Author: Arifur Rahman
 * Author URI: https://earif.com
 * Text Domain: elementor-gohighlevel
 * License: GPL v2 or later
 * 
 * Developed by: Arifur Rahman - Specialist in CRM Management, Marketing Automation & eLearning Solutions
 * Website: earif.com | FreelanceAi Team: freelanceAi.net
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('GHL_PLUGIN_VERSION', '2.0.0');
define('GHL_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('GHL_PLUGIN_URL', plugin_dir_url(__FILE__));
define('GHL_PLUGIN_BASENAME', plugin_basename(__FILE__));

/**
 * Main plugin class
 */
class ElementorGoHighLevel {
    
    /**
     * Instance of this class
     */
    private static $instance = null;
    
    /**
     * Get instance of this class
     */
    public static function get_instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Constructor
     */
    private function __construct() {
        $this->init_hooks();
    }
    
    /**
     * Initialize hooks
     */
    private function init_hooks() {
        // Check dependencies
        add_action('admin_init', array($this, 'check_dependencies'));
        
        // Register activation hook
        register_activation_hook(__FILE__, array($this, 'activate'));
        
        // Register deactivation hook
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
        
        // Add admin menu
        add_action('admin_menu', array($this, 'add_admin_menu'));
        
        // Register Elementor form action
        add_action('elementor_pro/forms/actions/register', array($this, 'register_form_action'));
        
        // Handle admin post actions
        add_action('admin_post_ghl_save_settings', array($this, 'save_settings'));
        add_action('admin_post_ghl_test_connection', array($this, 'test_connection'));
        add_action('admin_post_ghl_clear_logs', array($this, 'clear_logs'));
        
        // AJAX handlers
        add_action('wp_ajax_ghl_fetch_custom_fields', array($this, 'ajax_fetch_custom_fields'));
        add_action('wp_ajax_ghl_search_tags', array($this, 'ajax_search_tags'));
        add_action('wp_ajax_ghl_test_connection_ajax', array($this, 'ajax_test_connection'));
        
        // Enqueue scripts
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
        add_action('elementor/editor/after_enqueue_scripts', array($this, 'enqueue_elementor_scripts'));
        
        // Load text domain
        add_action('init', array($this, 'load_textdomain'));
    }
    
    /**
     * Check plugin dependencies
     */
    public function check_dependencies() {
        if (!is_plugin_active('elementor-pro/elementor-pro.php')) {
            add_action('admin_notices', array($this, 'elementor_pro_missing_notice'));
        }
    }
    
    /**
     * Enqueue admin scripts and styles
     */
    public function enqueue_admin_scripts($hook) {
        if ($hook !== 'settings_page_ghl-integration') {
            return;
        }
        
        // Enqueue Select2
        wp_enqueue_script('select2', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js', array('jquery'), '4.1.0', true);
        wp_enqueue_style('select2', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css', array(), '4.1.0');
        
        // Enqueue our admin scripts
        wp_enqueue_script('ghl-admin', GHL_PLUGIN_URL . 'assets/js/admin.js', array('jquery', 'select2'), GHL_PLUGIN_VERSION, true);
        wp_enqueue_style('ghl-admin', GHL_PLUGIN_URL . 'assets/css/admin.css', array(), GHL_PLUGIN_VERSION);
        
        // Localize script
        wp_localize_script('ghl-admin', 'ghl_admin', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('ghl_admin_nonce')
        ));
    }
    
    /**
     * Enqueue Elementor editor scripts
     */
    public function enqueue_elementor_scripts() {
        // Enqueue Select2
        wp_enqueue_script('select2', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js', array('jquery'), '4.1.0', true);
        wp_enqueue_style('select2', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css', array(), '4.1.0');
        
        // Enqueue our Elementor editor script
        wp_enqueue_script('ghl-elementor-editor', GHL_PLUGIN_URL . 'assets/js/elementor-editor.js', array('jquery', 'select2'), GHL_PLUGIN_VERSION, true);
    }
    
    /**
     * Show admin notice when Elementor Pro is missing
     */
    public function elementor_pro_missing_notice() {
        ?>
        <div class="notice notice-warning">
            <p><?php _e('Elementor GoHighLevel Integration requires Elementor Pro to be installed and activated.', 'elementor-gohighlevel'); ?></p>
        </div>
        <?php
    }
    
    /**
     * Plugin activation
     */
    public function activate() {
        $this->create_logs_table();
        
        // Set default options
        if (!get_option('ghl_api_key')) {
            update_option('ghl_api_key', '');
        }
        if (!get_option('ghl_location_id')) {
            update_option('ghl_location_id', '');
        }
    }
    
    /**
     * Plugin deactivation
     */
    public function deactivate() {
        // Clean up transients
        delete_transient('ghl_connection_status');
    }
    
    /**
     * Create logs table
     */
    private function create_logs_table() {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'ghl_form_logs';
        $charset_collate = $wpdb->get_charset_collate();
        
        $sql = "CREATE TABLE IF NOT EXISTS $table_name (
            id int(11) NOT NULL AUTO_INCREMENT,
            time datetime DEFAULT CURRENT_TIMESTAMP,
            form_name varchar(255) DEFAULT NULL,
            email varchar(255) DEFAULT NULL,
            status varchar(50) DEFAULT NULL,
            message text DEFAULT NULL,
            PRIMARY KEY (id),
            KEY status (status),
            KEY time (time)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }
    
    /**
     * Load plugin text domain
     */
    public function load_textdomain() {
        load_plugin_textdomain('elementor-gohighlevel', false, dirname(plugin_basename(__FILE__)) . '/languages');
    }
    
    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        add_options_page(
            __('Elementor GoHighLevel Integration', 'elementor-gohighlevel'),
            __('Elementor GoHighLevel', 'elementor-gohighlevel'),
            'manage_options',
            'ghl-integration',
            array($this, 'render_settings_page')
        );
    }
    
    /**
     * Render settings page
     */
    public function render_settings_page() {
        if (!current_user_can('manage_options')) {
            return;
        }
        
        // Get current settings
        $api_key = get_option('ghl_api_key', '');
        $location_id = get_option('ghl_location_id', '');
        $connection_status = get_transient('ghl_connection_status');
        
        // Get logs
        global $wpdb;
        $table_name = $wpdb->prefix . 'ghl_form_logs';
        $logs = $wpdb->get_results("SELECT * FROM $table_name ORDER BY time DESC LIMIT 50");
        
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            
            <?php if (isset($_GET['message'])): ?>
                <?php if ($_GET['message'] == 'saved'): ?>
                    <div class="notice notice-success is-dismissible">
                        <p><?php _e('Settings saved successfully.', 'elementor-gohighlevel'); ?></p>
                    </div>
                <?php elseif ($_GET['message'] == 'tested'): ?>
                    <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
                        <div class="notice notice-success is-dismissible">
                            <p><?php _e('Connection successful! GoHighLevel API is working.', 'elementor-gohighlevel'); ?></p>
                        </div>
                    <?php else: ?>
                        <div class="notice notice-error is-dismissible">
                            <p><?php echo sprintf(__('Connection failed: %s', 'elementor-gohighlevel'), esc_html($_GET['error'] ?? 'Unknown error')); ?></p>
                        </div>
                    <?php endif; ?>
                <?php elseif ($_GET['message'] == 'logs_cleared'): ?>
                    <div class="notice notice-success is-dismissible">
                        <p><?php _e('Logs cleared successfully.', 'elementor-gohighlevel'); ?></p>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
            
            <div class="card">
                <h2><?php _e('API Configuration', 'elementor-gohighlevel'); ?></h2>
                
                <form method="post" action="<?php echo admin_url('admin-post.php'); ?>">
                    <?php wp_nonce_field('ghl_save_settings', 'ghl_nonce'); ?>
                    <input type="hidden" name="action" value="ghl_save_settings">
                    
                    <table class="form-table">
                        <tr>
                            <th scope="row">
                                <label for="ghl_api_key"><?php _e('GoHighLevel API Key', 'elementor-gohighlevel'); ?></label>
                            </th>
                            <td>
                                <input type="password" 
                                       id="ghl_api_key" 
                                       name="ghl_api_key" 
                                       value="<?php echo esc_attr($api_key); ?>" 
                                       class="regular-text" />
                                <p class="description">
                                    <?php _e('Enter your GoHighLevel API key or Access Token from your sub-account settings.', 'elementor-gohighlevel'); ?>
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <label for="ghl_location_id"><?php _e('Location ID', 'elementor-gohighlevel'); ?></label>
                            </th>
                            <td>
                                <input type="text" 
                                       id="ghl_location_id" 
                                       name="ghl_location_id" 
                                       value="<?php echo esc_attr($location_id); ?>" 
                                       class="regular-text" />
                                <p class="description">
                                    <?php _e('Enter your GoHighLevel Location ID (Sub-account ID). Found in Settings → Business Profile.', 'elementor-gohighlevel'); ?>
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php _e('Connection Status', 'elementor-gohighlevel'); ?></th>
                            <td>
                                <?php if ($connection_status === 'connected'): ?>
                                    <span style="color: green;">● <?php _e('Connected', 'elementor-gohighlevel'); ?></span>
                                <?php elseif ($connection_status === 'failed'): ?>
                                    <span style="color: red;">● <?php _e('Not Connected', 'elementor-gohighlevel'); ?></span>
                                <?php else: ?>
                                    <span style="color: gray;">● <?php _e('Not Tested', 'elementor-gohighlevel'); ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>
                    
                    <p class="submit">
                        <input type="submit" name="submit" class="button-primary" value="<?php _e('Save API Key', 'elementor-gohighlevel'); ?>">
                        <a href="<?php echo wp_nonce_url(admin_url('admin-post.php?action=ghl_test_connection'), 'ghl_test_connection'); ?>" 
                           class="button-secondary"><?php _e('Test Connection', 'elementor-gohighlevel'); ?></a>
                    </p>
                </form>
            </div>
            
            <div class="card" style="margin-top: 20px;">
                <h2><?php _e('Usage Instructions', 'elementor-gohighlevel'); ?></h2>
                <ol>
                    <li><?php _e('Enter your GoHighLevel API key above and save it.', 'elementor-gohighlevel'); ?></li>
                    <li><?php _e('Test the connection to ensure it works.', 'elementor-gohighlevel'); ?></li>
                    <li><?php _e('Edit any Elementor Pro form and add "GoHighLevel" as an Action After Submit.', 'elementor-gohighlevel'); ?></li>
                    <li><?php _e('Map your form fields to GoHighLevel fields (Email is required).', 'elementor-gohighlevel'); ?></li>
                    <li><?php _e('For UTM tracking, add hidden fields named: utm_source, utm_medium, utm_campaign, utm_content, utm_term', 'elementor-gohighlevel'); ?></li>
                </ol>
            </div>
            
            <div class="card" style="margin-top: 20px;">
                <h2><?php _e('Form Submission Logs', 'elementor-gohighlevel'); ?></h2>
                
                <?php if (!empty($logs)): ?>
                    <p>
                        <a href="<?php echo wp_nonce_url(admin_url('admin-post.php?action=ghl_clear_logs'), 'ghl_clear_logs'); ?>" 
                           class="button-secondary"
                           onclick="return confirm('<?php _e('Are you sure you want to clear all logs?', 'elementor-gohighlevel'); ?>');">
                            <?php _e('Clear All Logs', 'elementor-gohighlevel'); ?>
                        </a>
                    </p>
                    
                    <table class="wp-list-table widefat fixed striped">
                        <thead>
                            <tr>
                                <th><?php _e('Date/Time', 'elementor-gohighlevel'); ?></th>
                                <th><?php _e('Form', 'elementor-gohighlevel'); ?></th>
                                <th><?php _e('Email', 'elementor-gohighlevel'); ?></th>
                                <th><?php _e('Status', 'elementor-gohighlevel'); ?></th>
                                <th><?php _e('Message', 'elementor-gohighlevel'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($logs as $log): ?>
                                <tr>
                                    <td><?php echo esc_html($log->time); ?></td>
                                    <td><?php echo esc_html($log->form_name ?: 'Unknown'); ?></td>
                                    <td><?php echo esc_html($log->email ?: '-'); ?></td>
                                    <td>
                                        <?php if ($log->status == 'success'): ?>
                                            <span style="color: green;"><?php echo esc_html($log->status); ?></span>
                                        <?php else: ?>
                                            <span style="color: red;"><?php echo esc_html($log->status); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo esc_html($log->message); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p><?php _e('No form submissions logged yet.', 'elementor-gohighlevel'); ?></p>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }
    
    /**
     * Save settings
     */
    public function save_settings() {
        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized');
        }
        
        check_admin_referer('ghl_save_settings', 'ghl_nonce');
        
        $api_key = sanitize_text_field($_POST['ghl_api_key']);
        $location_id = sanitize_text_field($_POST['ghl_location_id']);
        update_option('ghl_api_key', $api_key);
        update_option('ghl_location_id', $location_id);
        
        wp_redirect(add_query_arg('message', 'saved', admin_url('options-general.php?page=ghl-integration')));
        exit;
    }
    
    /**
     * Test API connection
     */
    public function test_connection() {
        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized');
        }
        
        check_admin_referer('ghl_test_connection');
        
        $api_key = get_option('ghl_api_key');
        $location_id = get_option('ghl_location_id');
        
        if (empty($api_key)) {
            wp_redirect(add_query_arg(
                array('message' => 'tested', 'status' => 'error', 'error' => 'No API key configured'),
                admin_url('options-general.php?page=ghl-integration')
            ));
            exit;
        }
        
        if (empty($location_id)) {
            wp_redirect(add_query_arg(
                array('message' => 'tested', 'status' => 'error', 'error' => 'No Location ID configured'),
                admin_url('options-general.php?page=ghl-integration')
            ));
            exit;
        }
        
        // Test API call - using contacts endpoint with locationId as query parameter
        $response = wp_remote_get('https://services.leadconnectorhq.com/contacts/?locationId=' . urlencode($location_id) . '&limit=1', array(
            'headers' => array(
                'Authorization' => 'Bearer ' . $api_key,
                'Accept' => 'application/json',
                'Version' => '2021-04-15'
            ),
            'timeout' => 15
        ));
        
        if (is_wp_error($response)) {
            set_transient('ghl_connection_status', 'failed', HOUR_IN_SECONDS);
            wp_redirect(add_query_arg(
                array('message' => 'tested', 'status' => 'error', 'error' => $response->get_error_message()),
                admin_url('options-general.php?page=ghl-integration')
            ));
        } else {
            $code = wp_remote_retrieve_response_code($response);
            if ($code == 200 || $code == 201) {
                set_transient('ghl_connection_status', 'connected', HOUR_IN_SECONDS);
                wp_redirect(add_query_arg(
                    array('message' => 'tested', 'status' => 'success'),
                    admin_url('options-general.php?page=ghl-integration')
                ));
            } else {
                set_transient('ghl_connection_status', 'failed', HOUR_IN_SECONDS);
                $body = wp_remote_retrieve_body($response);
                $error = 'HTTP ' . $code;
                if ($body) {
                    $data = json_decode($body, true);
                    if (isset($data['message'])) {
                        $error = $data['message'];
                    }
                }
                wp_redirect(add_query_arg(
                    array('message' => 'tested', 'status' => 'error', 'error' => $error),
                    admin_url('options-general.php?page=ghl-integration')
                ));
            }
        }
        exit;
    }
    
    /**
     * Clear logs
     */
    public function clear_logs() {
        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized');
        }
        
        check_admin_referer('ghl_clear_logs');
        
        global $wpdb;
        $table_name = $wpdb->prefix . 'ghl_form_logs';
        $wpdb->query("TRUNCATE TABLE $table_name");
        
        wp_redirect(add_query_arg('message', 'logs_cleared', admin_url('options-general.php?page=ghl-integration')));
        exit;
    }
    
    /**
     * Register Elementor form action
     */
    public function register_form_action($form_actions_registrar) {
        require_once GHL_PLUGIN_PATH . 'form-actions/gohighlevel.php';
        $form_actions_registrar->register(new \GHL_Form_Action());
    }
    
    /**
     * AJAX handler to fetch custom fields from GoHighLevel
     */
    public function ajax_fetch_custom_fields() {
        check_ajax_referer('ghl_admin_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized');
        }
        
        $api_key = get_option('ghl_api_key');
        $location_id = get_option('ghl_location_id');
        
        if (empty($api_key) || empty($location_id)) {
            wp_send_json_error('API key or Location ID not configured');
        }
        
        // Fetch custom fields from GoHighLevel
        $response = wp_remote_get('https://services.leadconnectorhq.com/locations/' . $location_id . '/customFields', array(
            'headers' => array(
                'Authorization' => 'Bearer ' . $api_key,
                'Accept' => 'application/json',
                'Version' => '2021-04-15'
            ),
            'timeout' => 15
        ));
        
        if (is_wp_error($response)) {
            wp_send_json_error($response->get_error_message());
        }
        
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);
        
        if (wp_remote_retrieve_response_code($response) == 200) {
            wp_send_json_success(array('fields' => array('customFields' => $data['customFields'] ?? [])));
        } else {
            wp_send_json_error($data['message'] ?? 'Failed to fetch fields');
        }
    }
    
    /**
     * AJAX handler to search tags
     */
    public function ajax_search_tags() {
        check_ajax_referer('ghl_admin_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized');
        }
        
        $search = sanitize_text_field($_GET['search'] ?? '');
        $api_key = get_option('ghl_api_key');
        $location_id = get_option('ghl_location_id');
        
        if (empty($api_key) || empty($location_id)) {
            wp_send_json_error('API key or Location ID not configured');
        }
        
        // Fetch tags from GoHighLevel
        $url = 'https://services.leadconnectorhq.com/locations/' . $location_id . '/tags';
        if (!empty($search)) {
            $url .= '?query=' . urlencode($search);
        }
        
        $response = wp_remote_get($url, array(
            'headers' => array(
                'Authorization' => 'Bearer ' . $api_key,
                'Accept' => 'application/json',
                'Version' => '2021-04-15'
            ),
            'timeout' => 15
        ));
        
        if (is_wp_error($response)) {
            wp_send_json_error($response->get_error_message());
        }
        
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);
        
        if (wp_remote_retrieve_response_code($response) == 200) {
            $tags = $data['tags'] ?? [];
            // If no tags from API, provide some default suggestions
            if (empty($tags)) {
                $tags = [
                    ['name' => 'New Lead'],
                    ['name' => 'Website Form'],
                    ['name' => 'Elementor Form'],
                    ['name' => 'Contact Form'],
                    ['name' => 'Newsletter']
                ];
            }
            wp_send_json_success($tags);
        } else {
            // Return default tags on error
            wp_send_json_success([
                ['name' => 'New Lead'],
                ['name' => 'Website Form'],
                ['name' => 'Elementor Form']
            ]);
        }
    }
    
    /**
     * AJAX test connection
     */
    public function ajax_test_connection() {
        check_ajax_referer('ghl_admin_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized');
        }
        
        $api_key = get_option('ghl_api_key');
        $location_id = get_option('ghl_location_id');
        
        if (empty($api_key)) {
            wp_send_json_error('No API key configured');
        }
        
        if (empty($location_id)) {
            wp_send_json_error('No Location ID configured');
        }
        
        // Test API call
        $response = wp_remote_get('https://services.leadconnectorhq.com/contacts/?locationId=' . urlencode($location_id) . '&limit=1', array(
            'headers' => array(
                'Authorization' => 'Bearer ' . $api_key,
                'Accept' => 'application/json',
                'Version' => '2021-04-15'
            ),
            'timeout' => 15
        ));
        
        if (is_wp_error($response)) {
            wp_send_json_error('Network error: ' . $response->get_error_message());
        }
        
        $code = wp_remote_retrieve_response_code($response);
        if ($code == 200 || $code == 201) {
            set_transient('ghl_connection_status', 'connected', HOUR_IN_SECONDS);
            wp_send_json_success('Connection successful! GoHighLevel API is working.');
        } else {
            set_transient('ghl_connection_status', 'failed', HOUR_IN_SECONDS);
            $body = wp_remote_retrieve_body($response);
            $data = json_decode($body, true);
            $error = isset($data['message']) ? $data['message'] : 'HTTP ' . $code;
            wp_send_json_error('Connection failed: ' . $error);
        }
    }
    
    /**
     * Log form submission
     */
    public static function log_submission($form_name, $email, $status, $message) {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'ghl_form_logs';
        
        $wpdb->insert(
            $table_name,
            array(
                'time' => current_time('mysql'),
                'form_name' => substr($form_name, 0, 255),
                'email' => substr($email, 0, 255),
                'status' => $status,
                'message' => $message
            ),
            array('%s', '%s', '%s', '%s', '%s')
        );
    }
}

// Initialize plugin
ElementorGoHighLevel::get_instance();