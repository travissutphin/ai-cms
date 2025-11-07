# Security Policy

## Supported Versions

We release patches for security vulnerabilities in the following versions:

| Version | Supported          |
| ------- | ------------------ |
| 1.x.x   | :white_check_mark: |
| < 1.0   | :x:                |

## Reporting a Vulnerability

We take the security of AI-CMS seriously. If you discover a security vulnerability, please follow these steps:

### 1. **Do Not** Create a Public Issue

Please **do not** create a public GitHub issue for security vulnerabilities. This puts all users at risk.

### 2. Report Privately

Send vulnerability reports to: **security@ai-cms.dev** (or create a private security advisory on GitHub)

Include:
- Description of the vulnerability
- Steps to reproduce
- Potential impact
- Suggested fix (if available)
- Your contact information

### 3. What to Expect

- **Acknowledgment**: Within 48 hours
- **Initial Assessment**: Within 7 days
- **Fix Timeline**: Depends on severity
  - **Critical**: 1-7 days
  - **High**: 7-30 days
  - **Medium**: 30-90 days
  - **Low**: Best effort

### 4. Disclosure Process

1. We fix the vulnerability
2. We release a security patch
3. We credit you in the release notes (unless you prefer to remain anonymous)
4. We publish a security advisory (24 hours after patch release)

### 5. Bug Bounty

We currently do not offer a paid bug bounty program, but we deeply appreciate security research and will publicly acknowledge your contribution.

---

## Security Features

AI-CMS includes these built-in security features:

### ✅ CSRF Protection

```php
// Automatic CSRF token generation
$token = generate_csrf_token();

// Validation on form submission
if (!verify_csrf_token($_POST['csrf_token'])) {
    die('Invalid CSRF token');
}
```

**Used in**: Contact forms, any POST requests

### ✅ XSS Prevention

```php
// Output escaping
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// Usage in templates
<h1><?php echo e($user_input); ?></h1>
```

**Coverage**: All user-generated content, frontmatter data, form inputs

### ✅ HTTPS Enforcement

```php
// Automatic HTTPS redirect in production
function enforce_https() {
    if ($is_production && !is_https()) {
        header('Location: https://...');
        exit;
    }
}
```

**Environment**: Enabled automatically in production

### ✅ Safe Markdown Parsing

```php
// Parsedown in safe mode
$Parsedown = new Parsedown();
$Parsedown->setSafeMode(true);
```

**Protection**: Prevents HTML injection via markdown content

### ✅ Email Validation

```php
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'Invalid email address';
}
```

**Used in**: Contact form validation

### ✅ Session Security

```php
session_name('ai_cms_session');
session_start();

// Regenerate session ID on login (if auth is added)
session_regenerate_id(true);
```

---

## Security Best Practices

Follow these guidelines when deploying AI-CMS:

### 1. File Permissions

```bash
# Directories
find /path/to/ai-cms -type d -exec chmod 755 {} \;

# PHP files
find /path/to/ai-cms -type f -name "*.php" -exec chmod 644 {} \;

# Config file (more restrictive)
chmod 600 config.php

# Content files
chmod 644 content/**/*
```

### 2. Environment Configuration

```php
// config.php

// NEVER commit with debug enabled
define('DEBUG_MODE', false);

// Use environment variables for sensitive data
define('SITE_EMAIL', getenv('SITE_EMAIL') ?: 'default@example.com');
define('ANALYTICS_ID', getenv('ANALYTICS_ID') ?: '');

// Production hosts (prevents accidental non-HTTPS)
$production_hosts = getenv('PRODUCTION_HOSTS')
    ? explode(',', getenv('PRODUCTION_HOSTS'))
    : [];
```

### 3. Web Server Configuration

#### Apache (.htaccess)

```apache
# Disable directory listing
Options -Indexes

# Prevent access to sensitive files
<FilesMatch "^(config\.php|\.env)$">
    Require all denied
</FilesMatch>

# Force HTTPS (if SSL enabled)
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

#### Nginx

```nginx
# Hide config files
location ~ ^/(config\.php|\.env) {
    deny all;
    return 404;
}

# Force HTTPS
if ($scheme != "https") {
    return 301 https://$server_name$request_uri;
}
```

### 4. PHP Configuration

```ini
# php.ini recommendations

# Display errors (development only)
display_errors = Off
log_errors = On
error_log = /var/log/php_errors.log

# Disable dangerous functions
disable_functions = exec,passthru,shell_exec,system,proc_open,popen

# File upload (AI-CMS doesn't use uploads, disable it)
file_uploads = Off

# Session security
session.cookie_httponly = 1
session.cookie_secure = 1  # If using HTTPS
session.use_strict_mode = 1

# Enable opcache (performance + security)
opcache.enable=1
opcache.validate_timestamps=0  # Production only
```

### 5. Content Security Policy

Add to `/templates/layouts/base.php`:

```php
<?php
header("Content-Security-Policy: default-src 'self'; " .
       "script-src 'self' 'unsafe-inline' https://cdn.tailwindcss.com " .
       "https://unpkg.com https://www.googletagmanager.com; " .
       "style-src 'self' 'unsafe-inline' https://cdnjs.cloudflare.com; " .
       "img-src 'self' data: https:; " .
       "font-src 'self' https://cdnjs.cloudflare.com;");
?>
```

### 6. Regular Updates

```bash
# Check for updates
git fetch origin
git log HEAD..origin/main --oneline

# Update safely
git pull origin main
php -l config.php  # Validate syntax
# Test on staging first!
```

### 7. Backup Strategy

```bash
# Backup script (run daily)
#!/bin/bash
tar -czf backup-$(date +%Y%m%d).tar.gz \
    /path/to/ai-cms \
    --exclude='*.log' \
    --exclude='.git'

# Store offsite (S3, Dropbox, etc.)
aws s3 cp backup-$(date +%Y%m%d).tar.gz s3://my-backups/
```

---

## Common Vulnerabilities & Mitigations

### 1. File Upload Attacks

**Risk**: Malicious file upload leading to code execution

**Mitigation**: AI-CMS has **no file upload functionality** by design. Content is managed via files directly on the server or through git.

**If you add uploads**: Validate file types, store outside web root, randomize filenames.

### 2. SQL Injection

**Risk**: Malicious SQL queries

**Mitigation**: AI-CMS has **no database** - file-based storage eliminates this attack vector entirely.

### 3. Cross-Site Scripting (XSS)

**Risk**: Injecting malicious scripts into pages

**Mitigation**:
- All user input escaped with `htmlspecialchars()`
- Markdown parsed in safe mode
- No `eval()` or unsafe HTML rendering

**Checklist**:
```php
// ✅ Good
<h1><?php echo e($title); ?></h1>

// ❌ Bad
<h1><?php echo $title; ?></h1>
```

### 4. Cross-Site Request Forgery (CSRF)

**Risk**: Unauthorized actions on behalf of authenticated users

**Mitigation**:
- CSRF tokens on all forms
- Token validation before processing

**Implementation**:
```php
// In form
<input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">

// In handler
if (!verify_csrf_token($_POST['csrf_token'])) {
    die('Invalid request');
}
```

### 5. Directory Traversal

**Risk**: Accessing files outside intended directories

**Mitigation**:
```php
// ✅ Safe (predefined templates)
render_page('blog-post');  // Only allows known templates

// ❌ Unsafe (don't do this)
include $_GET['template'];
```

### 6. Session Hijacking

**Risk**: Stealing user sessions

**Mitigation**:
- `httponly` cookies
- Secure cookies (HTTPS)
- Session regeneration on privilege changes

### 7. Denial of Service (DoS)

**Risk**: Resource exhaustion

**Mitigation**:
- No database (can't exhaust connections)
- No expensive computations
- Consider rate limiting for contact form

**Example rate limiting**:
```php
// Simple rate limiting
$ip = $_SERVER['REMOTE_ADDR'];
$rate_file = __DIR__ . "/cache/rate-{$ip}.txt";

if (file_exists($rate_file)) {
    $last_request = (int)file_get_contents($rate_file);
    if (time() - $last_request < 60) {  // 1 minute cooldown
        die('Rate limit exceeded. Try again later.');
    }
}

file_put_contents($rate_file, time());
```

---

## Security Checklist

Before deploying to production:

- [ ] `DEBUG_MODE` set to `false`
- [ ] HTTPS enabled and enforced
- [ ] File permissions set correctly (755/644)
- [ ] Sensitive files protected (.htaccess/nginx config)
- [ ] `config.php` not in version control (use .gitignore)
- [ ] Environment variables used for secrets
- [ ] CSRF tokens on all forms
- [ ] All output escaped with `e()`
- [ ] Error logging enabled (not display)
- [ ] Backups configured and tested
- [ ] Security headers configured (CSP, HSTS)
- [ ] Session security settings enabled
- [ ] PHP security settings applied
- [ ] Regular update schedule established

---

## Known Limitations

1. **No Built-in Authentication**: AI-CMS doesn't include user authentication. If you add it:
   - Use password_hash() / password_verify()
   - Implement rate limiting on login
   - Use 2FA if handling sensitive data
   - Consider OAuth providers

2. **No Rate Limiting**: Contact form doesn't have built-in rate limiting. Add this for production.

3. **File System Permissions**: Security depends on proper server configuration.

4. **Third-Party CDNs**: Dependencies loaded from CDNs (Tailwind, icons). Consider:
   - Subresource Integrity (SRI)
   - Self-hosting critical assets
   - Fallback if CDN fails

---

## Security Resources

- [OWASP Top 10](https://owasp.org/www-project-top-ten/)
- [PHP Security Best Practices](https://www.php.net/manual/en/security.php)
- [Content Security Policy](https://developer.mozilla.org/en-US/docs/Web/HTTP/CSP)
- [Snyk PHP Security](https://snyk.io/blog/php-security-vulnerabilities/)

---

**Questions?** Contact us at **security@ai-cms.dev**

**Last Updated**: January 2025
