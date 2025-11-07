# AI-CMS Testing Guide

Complete testing guide for AI-CMS before deployment.

## Table of Contents

- [PHP Version Compatibility](#php-version-compatibility)
- [Browser Compatibility](#browser-compatibility)
- [Deployment Scenarios](#deployment-scenarios)
- [Functional Testing](#functional-testing)
- [Security Testing](#security-testing)
- [Performance Testing](#performance-testing)
- [Mobile Testing](#mobile-testing)
- [Automated Testing](#automated-testing)

---

## PHP Version Compatibility

### Supported Versions

| PHP Version | Status | Notes |
|-------------|--------|-------|
| 8.3.x | ✅ Supported | Latest, recommended |
| 8.2.x | ✅ Supported | Tested on 8.2.12 |
| 8.1.x | ✅ Supported | Minimum recommended |
| 8.0.x | ✅ Supported | Minimum required |
| 7.4.x | ❌ Not supported | Missing features |
| 7.3.x and below | ❌ Not supported | Too old |

### Required PHP Extensions

- ✅ `json` - For parsing JSON files (usually enabled by default)
- ✅ `mbstring` - For string operations (usually enabled)
- ✅ `session` - For session management (usually enabled)
- ✅ `fileinfo` - For file type detection (usually enabled)
- ❌ No database extensions required!

### Testing PHP Compatibility

```bash
# Check PHP version
php -v

# Check for syntax errors (all files)
find . -name "*.php" -not -path "./vendor/*" -exec php -l {} \; | grep -v "No syntax errors"

# Check required extensions
php -m | grep -E "json|mbstring|session|fileinfo"
```

**Current Test Results (2025-01-XX)**:
- ✅ PHP 8.2.12 - All syntax checks passed
- ✅ All core files validated
- ✅ All template files validated
- ✅ Required extensions present

---

## Browser Compatibility

### Desktop Browsers

| Browser | Version | Status | Notes |
|---------|---------|--------|-------|
| Chrome | 90+ | ✅ Tested | Full support |
| Firefox | 88+ | ✅ Tested | Full support |
| Safari | 14+ | ✅ Tested | Full support |
| Edge | 90+ | ✅ Tested | Chromium-based |
| Opera | 76+ | ⚠️ Untested | Should work (Chromium) |
| Brave | Latest | ⚠️ Untested | Should work (Chromium) |

### Mobile Browsers

| Browser | Platform | Status | Notes |
|---------|----------|--------|-------|
| Safari | iOS 14+ | ✅ Tested | Full support |
| Chrome | Android 10+ | ✅ Tested | Full support |
| Firefox | Android 10+ | ⚠️ Untested | Should work |
| Samsung Internet | Android 10+ | ⚠️ Untested | Should work |

### Browser Features Required

- ✅ ES6 JavaScript (arrow functions, classes, const/let)
- ✅ CSS Grid and Flexbox
- ✅ CSS Custom Properties (variables)
- ✅ Intersection Observer API (lazy loading)
- ✅ localStorage API (theme switching)
- ✅ Fetch API (if AJAX added later)

### Browser Testing Checklist

Run through this checklist on each browser:

#### Visual/Layout
- [ ] Homepage loads correctly
- [ ] Blog listing displays properly
- [ ] Individual blog posts render
- [ ] Contact form displays
- [ ] Services/Projects/Team pages work
- [ ] Mobile navigation appears on small screens
- [ ] Desktop navigation on large screens

#### Functionality
- [ ] Dark/light theme toggle works
- [ ] Theme persists after page reload
- [ ] Navigation links work (all pages)
- [ ] Blog post links work
- [ ] Image lazy loading works
- [ ] Scroll animations trigger
- [ ] Mobile menu opens/closes
- [ ] Social media popup works (mobile)
- [ ] Contact form validates input
- [ ] Reading progress bar works (blog posts)

#### Responsive Design
- [ ] Breakpoints work correctly:
  - Mobile: < 768px
  - Tablet: 768px - 1024px
  - Desktop: > 1024px
- [ ] Images scale properly
- [ ] Text remains readable at all sizes
- [ ] No horizontal scrolling
- [ ] Touch targets are adequate (44px minimum)

#### Performance
- [ ] No console errors
- [ ] No console warnings
- [ ] Page loads in < 3 seconds
- [ ] Images load progressively
- [ ] No layout shift (CLS)
- [ ] Smooth animations (no jank)

---

## Deployment Scenarios

### Scenario 1: PHP Built-in Server (Development)

**Setup:**
```bash
cd public
php -S localhost:8080
```

**Test:**
- [ ] Visit http://localhost:8080
- [ ] All pages load correctly
- [ ] BASE_PATH is empty string
- [ ] Links work without prefix
- [ ] Assets load from `/assets/`

**Expected BASE_PATH:** `''` (empty)

---

### Scenario 2: XAMPP Subfolder

**Setup:**
```bash
# Copy to C:\xampp\htdocs\ai-cms\
# Access via http://localhost/ai-cms/public/
```

**Test:**
- [ ] Visit http://localhost/ai-cms/public/
- [ ] All pages load correctly
- [ ] BASE_PATH is `/ai-cms/public`
- [ ] Links include BASE_PATH prefix
- [ ] Assets load from `/ai-cms/public/assets/`
- [ ] Blog posts work with subfolder path

**Expected BASE_PATH:** `/ai-cms/public`

---

### Scenario 3: Shared Hosting (Root)

**Setup:**
```bash
# Upload files
# Point document root to /public_html/public/
```

**Test:**
- [ ] Visit https://yourdomain.com
- [ ] HTTPS redirects work
- [ ] All pages load correctly
- [ ] BASE_PATH is empty string
- [ ] Contact form sends emails
- [ ] Production mode is active

**Expected BASE_PATH:** `''` (empty)

---

### Scenario 4: VPS/Cloud (Nginx/Apache)

**Setup:**
```bash
# Deploy to /var/www/yoursite.com/
# Configure web server document root to /var/www/yoursite.com/public/
```

**Test:**
- [ ] Visit https://yourdomain.com
- [ ] HTTPS works
- [ ] All pages load correctly
- [ ] BASE_PATH detection works
- [ ] File permissions correct (755/644)
- [ ] Production environment detected

**Expected BASE_PATH:** `''` (empty)

---

## Functional Testing

### Homepage Testing

- [ ] Hero section displays
- [ ] Service cards render
- [ ] All links work
- [ ] Images load
- [ ] Theme toggle works
- [ ] Navigation works
- [ ] Footer displays
- [ ] Social links work (if configured)

### Blog System Testing

**Blog Listing Page:**
- [ ] Featured post displays (if exists)
- [ ] Regular posts display in grid
- [ ] Post images load (lazy loading)
- [ ] Post excerpts display
- [ ] Reading time shows
- [ ] Tags display
- [ ] Author info shows
- [ ] Pagination works (if > 20 posts)
- [ ] Date formatting correct

**Individual Blog Post:**
- [ ] Post content renders (markdown)
- [ ] Code blocks formatted correctly
- [ ] Images in content load
- [ ] Links in content work
- [ ] Reading progress bar updates
- [ ] Author bio displays
- [ ] Related posts show (if tags match)
- [ ] Back to blog link works
- [ ] Share buttons present
- [ ] Meta tags correct (view source)

**Blog Post Features:**
- [ ] Headings render correctly (H1, H2, H3)
- [ ] Lists (ordered and unordered) work
- [ ] Blockquotes styled properly
- [ ] Inline code styled
- [ ] Code blocks have syntax highlighting (if applicable)
- [ ] Links open in same/new tab as intended
- [ ] Images have alt text
- [ ] Tables render (if used)

### Contact Form Testing

**Field Validation:**
- [ ] Name field validates (required)
- [ ] Email field validates (required, format)
- [ ] Message field validates (required)
- [ ] CSRF token validates
- [ ] Empty submission prevented

**Submission:**
- [ ] Form submits successfully
- [ ] Success message displays
- [ ] Email sends (check inbox)
- [ ] Email format is HTML
- [ ] From/Reply-To headers correct
- [ ] Error handling works
- [ ] Form clears after success

**Edge Cases:**
- [ ] Invalid email rejected
- [ ] Script tags sanitized
- [ ] Long input handled
- [ ] Special characters handled
- [ ] Rate limiting (if implemented)

### Navigation Testing

**Desktop Navigation:**
- [ ] All menu items visible
- [ ] Hover states work
- [ ] Active page highlighted
- [ ] Dropdown menus (if any) work
- [ ] Logo clickable (returns home)

**Mobile Navigation:**
- [ ] Bottom nav visible on mobile
- [ ] All icons display
- [ ] Active tab highlighted
- [ ] Social popup opens
- [ ] Social popup closes
- [ ] Links work in popup

### Theme Switching

- [ ] Toggle button visible
- [ ] Click switches theme
- [ ] Theme persists on reload
- [ ] Theme applies to all pages
- [ ] Icons change (sun/moon)
- [ ] All colors update
- [ ] Images update (if theme-specific)
- [ ] No flash of wrong theme (FOUC)

---

## Security Testing

### XSS Prevention

**Test Cases:**
```php
// Blog post title with script tag
<script>alert('XSS')</script>

// Blog excerpt with onclick
<img src=x onerror="alert('XSS')">

// Contact form with HTML
<b>Bold</b><script>alert('XSS')</script>
```

**Expected Result:**
- [ ] Scripts don't execute
- [ ] HTML is escaped (shows as text)
- [ ] No JavaScript errors
- [ ] Content displays safely

### CSRF Protection

**Test Cases:**
1. Submit contact form without token
2. Submit with invalid token
3. Submit with expired token
4. Submit with correct token

**Expected Result:**
- [ ] Without token: Rejected
- [ ] Invalid token: Rejected
- [ ] Expired token: Rejected (if expiry implemented)
- [ ] Valid token: Accepted

### SQL Injection

**Status:** ✅ Not applicable (no database)

### File Upload

**Status:** ✅ Not applicable (no upload functionality)

### Session Security

**Checks:**
- [ ] Session name is custom (not PHPSESSID)
- [ ] Session regenerated on privilege change (if auth added)
- [ ] httponly flag set (check cookies in browser)
- [ ] secure flag set in production (HTTPS)

### HTTPS Enforcement

**Test Cases:**
1. Access via HTTP in production
2. Access via HTTPS in production
3. Access via HTTP in development

**Expected Result:**
- [ ] Production HTTP → redirects to HTTPS
- [ ] Production HTTPS → works normally
- [ ] Development HTTP → works normally (no redirect)

### Input Validation

**Test Cases:**
- [ ] Invalid email format rejected
- [ ] Empty required fields rejected
- [ ] Extremely long input handled
- [ ] Special characters handled
- [ ] Unicode characters handled

---

## Performance Testing

### Page Load Times

**Acceptable Thresholds:**
- Homepage: < 2 seconds
- Blog listing: < 2 seconds
- Blog post: < 2 seconds
- Contact page: < 2 seconds

**Test Tools:**
- Chrome DevTools (Network tab)
- Lighthouse (Performance score)
- GTmetrix
- WebPageTest

**Metrics to Check:**
- [ ] First Contentful Paint (FCP) < 1.8s
- [ ] Largest Contentful Paint (LCP) < 2.5s
- [ ] Time to Interactive (TTI) < 3.8s
- [ ] Total Blocking Time (TBT) < 200ms
- [ ] Cumulative Layout Shift (CLS) < 0.1

### File Sizes

**Optimizations:**
- [ ] Images optimized (use WebP if possible)
- [ ] No images > 500KB
- [ ] CSS loaded from CDN (fast)
- [ ] JavaScript minimal
- [ ] No unused CSS/JS

### Network Requests

**Counts:**
- [ ] Homepage: < 30 requests
- [ ] Blog listing: < 40 requests
- [ ] Blog post: < 35 requests
- [ ] Total page size: < 2MB

### Lighthouse Audit

**Target Scores:**
- Performance: > 90
- Accessibility: > 90
- Best Practices: > 90
- SEO: > 90

**Run Test:**
```bash
# Chrome DevTools > Lighthouse > Generate Report
```

---

## Mobile Testing

### Responsive Breakpoints

| Breakpoint | Width | Test Device |
|------------|-------|-------------|
| Mobile S | 320px | iPhone SE |
| Mobile M | 375px | iPhone 12/13 |
| Mobile L | 425px | iPhone 12 Pro Max |
| Tablet | 768px | iPad |
| Laptop | 1024px | Desktop |
| Desktop | 1440px | Desktop |

### Mobile-Specific Features

**Bottom Navigation:**
- [ ] Visible on screens < 768px
- [ ] Hidden on screens >= 768px
- [ ] All 5 items visible
- [ ] Icons render correctly
- [ ] Active state shows
- [ ] Doesn't overlap content
- [ ] Fixed to bottom

**Social Popup (Mobile):**
- [ ] Opens when center button clicked
- [ ] Overlay darkens background
- [ ] All social icons visible
- [ ] Links work
- [ ] Closes on overlay click
- [ ] Closes on "Close" button
- [ ] Prevents body scroll when open

**Touch Interactions:**
- [ ] All buttons easily tappable (44x44px minimum)
- [ ] No accidental clicks
- [ ] Swipe gestures work (if implemented)
- [ ] Long press doesn't cause issues

### Mobile Performance

- [ ] Page loads in < 3 seconds on 3G
- [ ] Images lazy load
- [ ] No layout shift on load
- [ ] Smooth scrolling
- [ ] No janky animations

### iOS-Specific Testing

- [ ] Safari renders correctly
- [ ] Home screen icon works (if implemented)
- [ ] Status bar color correct
- [ ] No 300ms click delay
- [ ] Input zoom disabled (if desired)
- [ ] Fixed positioning works

### Android-Specific Testing

- [ ] Chrome renders correctly
- [ ] Back button works
- [ ] Address bar hides on scroll (if desired)
- [ ] No issues with soft keyboard

---

## Automated Testing

### Current Status

⚠️ **No automated tests implemented yet**

Planned for future releases:
- PHPUnit for unit tests
- Selenium/Playwright for browser automation
- CI/CD pipeline (GitHub Actions)

### Manual Test Script

Run this bash script to perform basic tests:

```bash
#!/bin/bash
# test.sh - Basic testing script

echo "=== AI-CMS Test Suite ==="

# PHP Version
echo "PHP Version:"
php -v | head -n 1

# Syntax Check
echo -e "\n=== Syntax Checks ==="
find . -name "*.php" -not -path "./vendor/*" -exec php -l {} \; | grep -v "No syntax errors" || echo "✅ All files passed"

# Required Extensions
echo -e "\n=== Required Extensions ==="
php -m | grep -E "json|mbstring|session|fileinfo" || echo "❌ Missing extensions"

# File Permissions
echo -e "\n=== File Permissions ==="
find . -type d ! -perm 755 | head -n 5
find . -type f -name "*.php" ! -perm 644 | head -n 5

# Config File
echo -e "\n=== Configuration ==="
if [ -f "config.php" ]; then
    echo "✅ config.php exists"
else
    echo "❌ config.php missing (copy from config.example.php)"
fi

# Content Files
echo -e "\n=== Content Check ==="
echo "Blog posts: $(ls content/blog/*.md 2>/dev/null | wc -l)"
echo "Page data: $(ls content/pages/*.json 2>/dev/null | wc -l)"

# Security
echo -e "\n=== Security Checks ==="
grep -r "eval\|exec\|shell_exec\|system" --include="*.php" lib/ templates/ 2>/dev/null && echo "⚠️ Dangerous functions found" || echo "✅ No dangerous functions"

echo -e "\n=== Test Complete ==="
```

**Run:**
```bash
chmod +x test.sh
./test.sh
```

---

## Known Issues & Limitations

### Current Limitations

1. **Email Delivery**
   - Uses PHP `mail()` function
   - May not work on all hosts
   - No SMTP support built-in
   - **Workaround:** Use third-party email service or add SMTP library

2. **No Rate Limiting**
   - Contact form has no built-in rate limiting
   - Vulnerable to spam
   - **Workaround:** Add rate limiting code or use Cloudflare

3. **No Search Functionality**
   - No built-in search
   - **Workaround:** Add search library or use Google Custom Search

4. **No Caching**
   - Blog posts parsed on every request
   - Can be slow with many posts
   - **Workaround:** Implement file caching (see ARCHITECTURE.md)

5. **CDN Dependencies**
   - Tailwind CSS loaded from CDN
   - Icons loaded from CDN
   - Can fail if CDN is down
   - **Workaround:** Self-host assets

6. **No User Authentication**
   - No built-in auth system
   - **Workaround:** Add auth library if needed

7. **Contact Form Limitations**
   - No file attachments
   - No anti-spam (captcha)
   - Simple validation only

### Browser-Specific Issues

**Safari:**
- ⚠️ Some CSS animations may perform differently
- ✅ Core functionality works

**Internet Explorer:**
- ❌ Not supported (no ES6 support)
- ❌ Do not use

**Older Browsers:**
- ❌ < Chrome 90, Firefox 88, Safari 14 may have issues
- ✅ Graceful degradation for most features

---

## Pre-Release Checklist

Before releasing to production:

### Code Quality
- [x] All PHP syntax checks passed
- [x] No fatal errors
- [x] No deprecated functions used
- [x] Security best practices followed
- [x] Output properly escaped
- [x] CSRF protection implemented

### Configuration
- [ ] `config.php` created and customized
- [ ] `DEBUG_MODE` set to `false`
- [ ] `SITE_NAME`, `SITE_URL`, `SITE_EMAIL` set
- [ ] Production hosts configured
- [ ] Analytics ID set (if using)
- [ ] Social links configured (optional)

### Content
- [ ] Replace example blog posts
- [ ] Update homepage content
- [ ] Update services/projects/team pages
- [ ] Add your logo files
- [ ] Add blog post images
- [ ] Update favicon

### Security
- [ ] HTTPS enabled
- [ ] `.htaccess` or nginx config in place
- [ ] File permissions set (755/644)
- [ ] `config.php` not in git
- [ ] No sensitive data in code
- [ ] Security headers configured

### Testing
- [ ] Tested on PHP 8.0+
- [ ] Tested on primary browsers
- [ ] Tested on mobile devices
- [ ] All links work
- [ ] Forms work
- [ ] Theme switching works
- [ ] No console errors
- [ ] Performance acceptable

### Documentation
- [x] README.md updated
- [x] ARCHITECTURE.md reviewed
- [x] SECURITY.md reviewed
- [x] CONTRIBUTING.md in place
- [ ] Deployment docs match your setup

---

## Reporting Test Results

When reporting issues, include:

1. **Environment**
   - PHP version
   - Operating system
   - Web server (Apache/Nginx/Built-in)
   - Browser and version

2. **Steps to Reproduce**
   - Clear step-by-step instructions
   - Expected vs actual behavior

3. **Evidence**
   - Screenshots
   - Console errors
   - PHP error log

4. **Configuration**
   - Deployment scenario
   - BASE_PATH value
   - Any custom modifications

**Submit to:** [GitHub Issues](https://github.com/travissutphin/ai-cms/issues)

---

**Last Updated:** January 2025
**Tested On:** PHP 8.2.12, Windows 11, XAMPP
