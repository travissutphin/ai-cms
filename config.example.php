<?php
// AI-CMS Configuration Example
// Copy this file to config.php and customize your settings

// =============================================================================
// SITE CONFIGURATION
// =============================================================================

// Site Name - Displayed in page titles and metadata
define('SITE_NAME', 'AI-CMS');

// Site URL - Your production URL (include https://)
define('SITE_URL', 'http://localhost:8080');

// Site Email - Used for contact form submissions
define('SITE_EMAIL', 'hello@example.com');

// =============================================================================
// ANALYTICS (OPTIONAL)
// =============================================================================

// Google Analytics ID - Leave empty to disable tracking
// Example: 'G-XXXXXXXXXX'
define('ANALYTICS_ID', '');

// =============================================================================
// SOCIAL MEDIA LINKS (OPTIONAL)
// =============================================================================

// Leave empty to hide social links in header/footer
// These will only display if values are provided

// GitHub Profile URL
// Example: 'https://github.com/yourusername'
define('GITHUB_URL', '');

// LinkedIn Profile URL
// Example: 'https://linkedin.com/in/yourusername'
define('LINKEDIN_URL', '');

// Twitter/X Handle (without @)
// Example: 'yourusername'
define('TWITTER_HANDLE', '');

// Reddit Profile or Subreddit URL
// Example: 'https://www.reddit.com/r/yoursubreddit/'
define('REDDIT_URL', '');

// =============================================================================
// SITE METADATA
// =============================================================================

// Default meta description for pages without custom descriptions
define('DEFAULT_META_DESCRIPTION', 'AI-powered file-based CMS for modern developers. No database required.');

// Default Open Graph image (1200x630px recommended)
define('DEFAULT_OG_IMAGE', '/assets/images/og-default.png');

// =============================================================================
// BLOG CONFIGURATION
// =============================================================================

// Number of posts to display per page in blog listing
define('POSTS_PER_PAGE', 20);

// =============================================================================
// ENVIRONMENT
// =============================================================================

// Enable debug mode (shows detailed error messages)
// Set to true for development, false for production
define('DEBUG_MODE', false);

// =============================================================================
// PRODUCTION ENVIRONMENT DETECTION
// =============================================================================

// Environment Detection and BASE_PATH Configuration
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

// Production Hosts - Add your production domains here
// Can also be set via PRODUCTION_HOSTS environment variable (comma-separated)
// Example: ['example.com', 'www.example.com']
$production_hosts = getenv('PRODUCTION_HOSTS') ? explode(',', getenv('PRODUCTION_HOSTS')) : [];

// Check if running in production
$is_production = in_array($host, $production_hosts) || getenv('ENVIRONMENT') === 'production';

if ($is_production) {
    // Production: Use SITE_URL as configured above
    define('BASE_PATH', '');
} else {
    // Local development - auto-detect if running from subfolder or root
    $script_name = $_SERVER['SCRIPT_NAME'] ?? '';
    $public_pos = strpos($script_name, '/public/');

    if ($public_pos !== false) {
        // Running from subfolder (e.g., /ai-cms/public)
        define('BASE_PATH', substr($script_name, 0, $public_pos + 7));
    } else {
        // Running from root (e.g., localhost:8080)
        define('BASE_PATH', '');
    }
}

// =============================================================================
// SESSION CONFIGURATION
// =============================================================================

// Initialize session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_name('ai_cms_session');
    session_start();
}

// =============================================================================
// ENVIRONMENT VARIABLE SUPPORT
// =============================================================================

// This configuration supports environment variables via getenv()
// You can set these in your hosting environment or .env file
//
// Supported variables:
// - SITE_NAME
// - SITE_URL
// - SITE_EMAIL
// - ANALYTICS_ID
// - GITHUB_URL
// - LINKEDIN_URL
// - TWITTER_HANDLE
// - REDDIT_URL
// - META_DESCRIPTION
// - DEBUG_MODE (set to 'true' to enable)
// - PRODUCTION_HOSTS (comma-separated list)
// - ENVIRONMENT (set to 'production' to force production mode)
