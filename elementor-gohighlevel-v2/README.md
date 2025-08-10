# Elementor GoHighLevel Integration

**Version:** 1.0.0  
**Author:** Arifur Rahman  
**Website:** [earif.com](https://earif.com) | [freelanceAi.net](https://freelanceAi.net)  
**License:** GPL v2 or later

## Description

A professional WordPress plugin that seamlessly integrates Elementor Pro Forms with GoHighLevel CRM. This plugin allows you to automatically send form submissions to GoHighLevel with advanced field mapping, UTM tracking, and comprehensive logging capabilities.

## Features

- ✅ **Direct GoHighLevel Integration** - Connect using your GoHighLevel API key
- ✅ **Advanced Field Mapping** - Map any Elementor form field to GoHighLevel contact fields
- ✅ **Custom Fields Support** - Map to unlimited GoHighLevel custom fields
- ✅ **UTM Parameter Tracking** - Automatically capture and send UTM parameters
- ✅ **Duplicate Prevention** - Intelligently updates existing contacts instead of creating duplicates
- ✅ **Tags Support** - Apply tags to contacts on form submission
- ✅ **Comprehensive Logging** - Track all submissions with success/error status
- ✅ **Test Connection** - Verify API connection before going live
- ✅ **Secure** - API keys stored securely, proper WordPress security practices

## Requirements

- WordPress 5.0 or higher
- Elementor Pro (with Forms module)
- GoHighLevel account with API access
- PHP 7.0 or higher

## Installation

1. Download the plugin files
2. Upload the `elementor-gohighlevel` folder to `/wp-content/plugins/` directory
3. Activate the plugin through the 'Plugins' menu in WordPress
4. Configure your GoHighLevel API key in Settings → Elementor GoHighLevel

## Configuration

### Step 1: Get Your GoHighLevel Credentials

1. Log into your GoHighLevel account
2. Navigate to Settings → API Keys (or use OAuth Access Token)
3. Create a new API key or copy an existing one
4. Go to Settings → Business Profile to find your Location ID

### Step 2: Configure the Plugin

1. Go to WordPress Admin → Settings → Elementor GoHighLevel
2. Enter your GoHighLevel API key (or Access Token)
3. Enter your Location ID (Sub-account ID)
4. Click "Save API Key"
5. Click "Test Connection" to verify the integration

### Step 3: Set Up Form Integration

1. Edit any Elementor Pro form
2. In the form settings, go to "Actions After Submit"
3. Add the "GoHighLevel" action
4. Map your form fields:
   - **Email Field ID** (Required) - The form field containing the email
   - **First Name Field ID** - The form field for first name
   - **Last Name Field ID** - The form field for last name
   - **Phone Field ID** - The form field for phone number
   - **Tags** - Comma-separated tags to apply
   - **Custom Field Mappings** - Map additional fields

### Step 4: Add UTM Tracking (Optional)

To track UTM parameters, add hidden fields to your form with these exact IDs:
- `utm_source`
- `utm_medium`
- `utm_campaign`
- `utm_content`
- `utm_term`

The plugin will automatically detect and send these to GoHighLevel.

## Field Mapping Guide

### Finding Field IDs

1. In Elementor form editor, click on any form field
2. Go to the "Advanced" tab
3. Look for the "ID" field - this is what you'll use for mapping

### Standard Fields

The plugin maps to these GoHighLevel fields:
- `email` - Contact email address
- `firstName` - Contact first name
- `lastName` - Contact last name
- `phone` - Contact phone number

### Custom Fields

For custom fields:
1. Get the custom field key from GoHighLevel
2. Add a custom field mapping in the form action settings
3. Enter the GoHighLevel field key and your form field ID

## Logging

The plugin maintains a comprehensive log of all form submissions:

- View logs at Settings → Elementor GoHighLevel
- Logs show: Date/Time, Form Name, Email, Status, Error Messages
- Clear logs with one click when needed

## Troubleshooting

### Connection Test Fails

- Verify your API key is correct
- Verify your Location ID is correct (found in Settings → Business Profile)
- Ensure your GoHighLevel account has API access enabled
- Check if your server can make outbound HTTPS requests
- For OAuth tokens, ensure the token has not expired

### Form Submissions Not Appearing in GoHighLevel

1. Check the plugin logs for error messages
2. Verify email field is mapped correctly (it's required)
3. Ensure form field IDs match exactly (case-sensitive)
4. Test with a simple form first (just email and name)

### Duplicate Contacts Being Created

The plugin automatically attempts to update existing contacts based on email. If duplicates still occur:
- Check if your GoHighLevel account has duplicate prevention settings
- Verify the email field is correctly mapped

## API Information

The plugin uses the GoHighLevel REST API v2:
- Base URL: `https://services.leadconnectorhq.com/`
- Authentication: Bearer token (API Key or Access Token)
- Version Header: `2021-04-15` (required for all v2 API calls)
- Endpoints: `/contacts/` for creation and updates
- Required: Location ID (Sub-account ID) for all contact operations

## Security

- API keys are stored encrypted in the WordPress database
- All form inputs are sanitized before processing
- Admin capabilities required for plugin settings
- Nonces used for all admin actions
- No sensitive data exposed in logs

## Developer Notes

### Hooks and Filters

The plugin follows WordPress coding standards and can be extended.

### File Structure

```
elementor-gohighlevel/
├── elementor-gohighlevel.php    # Main plugin file
├── form-actions/
│   └── gohighlevel.php          # Elementor form action class
└── README.md                     # Documentation
```

## Support

For issues or feature requests, please contact:
- Website: [earif.com](https://earif.com)
- Team: [freelanceAi.net](https://freelanceAi.net)

## Changelog

### Version 1.0.0
- Initial release
- Full GoHighLevel integration
- Field mapping interface
- UTM tracking
- Logging system
- Test connection feature

## Credits

Developed by **Arifur Rahman**  
Specialist in CRM Management, Marketing Automation & eLearning Solutions

---

© 2024 Arifur Rahman. All rights reserved.