# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

This is a WordPress plugin that integrates Elementor Pro Forms with GoHighLevel CRM. The plugin enables automatic form submission to GoHighLevel with field mapping, UTM tracking, and logging capabilities.

## Project Structure

```
elementor-gohighlevel-v2/
├── elementor-gohighlevel.php     # Main plugin file - entry point
├── form-actions/
│   └── gohighlevel.php          # Elementor form action handler (GHL_Form_Action class)
└── assets/
    ├── css/admin.css            # Admin interface styling
    └── js/
        ├── admin.js             # Admin panel functionality
        └── elementor-editor.js  # Elementor editor integration
```

## Development Commands

This is a standard WordPress plugin without build tools or package managers. Key development tasks:

### Testing the Plugin
1. Install in a WordPress environment with Elementor Pro active
2. Navigate to Settings → Elementor GoHighLevel to configure
3. Use the "Test Connection" button to verify API connectivity
4. Create a test form in Elementor to verify integration

### Code Standards
- Follow WordPress Coding Standards for PHP
- Use WordPress APIs for database operations, HTTP requests, and security
- Sanitize all inputs using WordPress sanitization functions
- Verify nonces and check user capabilities for admin actions

## Architecture

### Core Components

**Main Plugin Class (`ElementorGoHighLevel`)**
- Singleton pattern implementation
- Handles plugin initialization, admin menu, and database setup
- Creates custom logging table `wp_ghl_form_logs`

**Form Action Handler (`GHL_Form_Action`)**
- Extends Elementor's form action system
- Handles field mapping between Elementor forms and GoHighLevel
- Processes form submissions and sends to GoHighLevel API v2

### GoHighLevel API Integration

- **Base URL**: `https://services.leadconnectorhq.com/`
- **Authentication**: Bearer token (API Key or OAuth Access Token)
- **Version Header**: `2021-04-15` (required for all v2 API calls)
- **Key Endpoints**: 
  - `/contacts/` - Create/update contacts
  - `/contacts/search` - Find existing contacts by email
  - `/contacts/{id}` - Update specific contact

### Database Schema

Custom table `wp_ghl_form_logs`:
- `id` - Primary key
- `form_name` - Name of the submitted form
- `submitted_at` - Timestamp
- `email` - Contact email
- `response_status` - Success/failure status
- `response_body` - API response or error message

### Security Considerations

- API keys stored in WordPress options (encrypted)
- All admin actions require `manage_options` capability
- Nonce verification on all admin forms
- Input sanitization using `sanitize_text_field()` and related functions
- No direct file access (`defined('ABSPATH') or die`)

## Important Implementation Details

### Field Mapping System
- Maps Elementor form field IDs to GoHighLevel contact fields
- Supports standard fields (email, firstName, lastName, phone)
- Handles unlimited custom fields via dynamic mapping interface
- UTM parameters automatically detected when using specific field IDs

### Contact Duplicate Prevention
- Searches for existing contact by email before creation
- Updates existing contact if found
- Prevents duplicate entries in GoHighLevel

### Error Handling
- Comprehensive logging of all API interactions
- User-friendly error messages in admin interface
- Detailed debug information stored in logs table

## Credits

**Author**: Arifur Rahman  
**Title**: Specialist in CRM Management, Marketing Automation & eLearning Solutions  
**Website**: earif.com  
**Team**: freelanceAi.net