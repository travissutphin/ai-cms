# Known Issues & Limitations

This document tracks known issues, limitations, and planned improvements for AI-CMS.

**Version:** 1.0.0
**Last Updated:** January 2025

---

## Table of Contents

- [Current Limitations](#current-limitations)
- [Known Issues](#known-issues)
- [Browser-Specific Issues](#browser-specific-issues)
- [Hosting Compatibility](#hosting-compatibility)
- [Planned Improvements](#planned-improvements)
- [Workarounds](#workarounds)

---

## Current Limitations

### 1. Email Delivery

**Issue:** Contact form uses PHP `mail()` function

**Impact:** 🟡 Medium
- May not work on all hosting providers
- No SMTP authentication
- Emails may go to spam
- No delivery confirmation

**Affected:** Contact form submissions

**Workaround:**
```php
// Option 1: Use PHPMailer (requires Composer)
composer require phpmailer/phpmailer

// Option 2: Use third-party email service
// - SendGrid
// - Mailgun
// - AWS SES

// Option 3: Use hosting provider's SMTP settings
```

**Status:** ⏳ SMTP support planned for v1.1.0

---

### 2. No Rate Limiting

**Issue:** Contact form has no built-in spam protection

**Impact:** 🟡 Medium
- Vulnerable to spam submissions
- No cooldown period
- No CAPTCHA integration

**Affected:** Contact form

**Workaround:**
```php
// Add simple rate limiting in contact.php
$ip = $_SERVER['REMOTE_ADDR'];
$rate_file = __DIR__ . "/../cache/rate-{$ip}.txt";

if (file_exists($rate_file)) {
    $last_request = (int)file_get_contents($rate_file);
    if (time() - $last_request < 60) {  // 1 minute cooldown
        $error = 'Please wait before submitting again.';
    }
}

if (!$error) {
    file_put_contents($rate_file, time());
}
```

**Alternative:** Use Cloudflare's rate limiting or add Google reCAPTCHA

**Status:** ⏳ Rate limiting planned for v1.1.0

---

### 3. No Content Caching

**Issue:** Blog posts parsed on every request

**Impact:** 🟢 Low (acceptable for most sites)
- Slight performance impact with many posts (100+)
- File reads on every page load
- No in-memory caching

**Affected:** Blog listing and individual posts

**Performance:**
- < 50 posts: Negligible impact
- 50-100 posts: Minor impact (<100ms)
- 100+ posts: Noticeable (consider caching)

**Workaround:**
```php
// Add to lib/functions.php
function get_blog_posts_cached($limit = null) {
    $cache_file = __DIR__ . '/../cache/blog-posts.json';
    $cache_time = 3600; // 1 hour

    if (file_exists($cache_file) &&
        (time() - filemtime($cache_file)) < $cache_time) {
        $posts = json_decode(file_get_contents($cache_file), true);
    } else {
        $posts = get_blog_posts($limit);
        file_put_contents($cache_file, json_encode($posts));
    }

    return $limit ? array_slice($posts, 0, $limit) : $posts;
}
```

**Status:** ⏳ File caching system planned for v1.2.0

---

### 4. No Search Functionality

**Issue:** No built-in search feature

**Impact:** 🟡 Medium (for sites with many posts)
- Users must scroll through blog listing
- No keyword search
- No tag filtering (except URL parameters)

**Workaround:**
```php
// Simple search implementation
function search_posts($query) {
    $posts = get_blog_posts();
    $results = [];

    foreach ($posts as $post) {
        $searchable = strtolower(
            $post['title'] . ' ' .
            $post['excerpt'] . ' ' .
            implode(' ', $post['tags'] ?? [])
        );

        if (stripos($searchable, strtolower($query)) !== false) {
            $results[] = $post;
        }
    }

    return $results;
}
```

**Alternative:** Use Google Custom Search Engine

**Status:** ⏳ Search feature planned for v1.3.0

---

### 5. CDN Dependencies

**Issue:** External dependencies loaded from CDNs

**Affected:**
- Tailwind CSS (`cdn.tailwindcss.com`)
- Font Awesome (`cdnjs.cloudflare.com`)
- Lucide Icons (`unpkg.com`)

**Impact:** 🟢 Low
- Faster loading (CDN edge servers)
- No build step required
- Risk: CDN downtime affects site

**Workaround:** Self-host assets
```bash
# Download and self-host
mkdir -p public/vendor
cd public/vendor

# Tailwind (use standalone build)
wget https://cdn.tailwindcss.com/standalone.js

# Update base.php to use local files
```

**Status:** ℹ️ By design (simplicity over redundancy)

---

### 6. No User Authentication

**Issue:** No built-in auth system

**Impact:** ℹ️ By Design
- Content managed via files/git
- No user accounts needed
- No admin panel

**Use Cases Where This Matters:**
- Multiple content contributors
- User-generated content
- Private/protected content

**Workaround:**
- Use basic auth at web server level
- Add auth library (e.g., PHP-Auth)
- Use OAuth providers

**Status:** ℹ️ Not planned (file-based CMS by design)

---

### 7. No RSS Feed

**Issue:** No automatic RSS/Atom feed generation

**Impact:** 🟢 Low
- Blog readers can't subscribe via RSS
- Manual feed creation required

**Workaround:**
```php
// Create rss.php in /public/
header('Content-Type: application/rss+xml; charset=UTF-8');
echo '<?xml version="1.0" encoding="UTF-8"?>';
// ... generate RSS XML from blog posts
```

**Status:** ⏳ RSS generation planned for v1.2.0

---

### 8. No Automated Sitemap

**Issue:** No automatic XML sitemap generation

**Impact:** 🟡 Medium (SEO)
- Search engines may miss some pages
- Manual sitemap maintenance required

**Workaround:**
```php
// Create sitemap.php in /public/
header('Content-Type: application/xml; charset=UTF-8');
echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
// ... generate sitemap from files
echo '</urlset>';
```

**Alternative:** Use online sitemap generators

**Status:** ⏳ Sitemap generation planned for v1.2.0

---

## Known Issues

### Issue #1: Logo Files Missing After Install

**Severity:** 🟡 Medium
**Affected Versions:** 1.0.0
**Status:** ⚠️ Known (documentation)

**Description:**
After fresh install, logo files referenced in templates don't exist, causing broken images.

**Affected Files:**
- `/public/assets/images/logo-light.png`
- `/public/assets/images/logo-dark.png`

**Symptoms:**
- Broken image icons in header
- 404 errors in browser console for logo files

**Solution:**
1. See `BRANDING.md` for logo requirements
2. Create your own logos or use text-based branding
3. Update `/templates/partials/header.php` to use text instead:

```php
<!-- Instead of images -->
<div class="text-2xl font-bold">
    <?php echo SITE_NAME; ?>
</div>
```

**Priority:** 📝 Documenting better in README

---

### Issue #2: Example Blog Post Images Missing

**Severity:** 🟢 Low
**Affected Versions:** 1.0.0
**Status:** ⚠️ Known (by design)

**Description:**
Example blog posts reference images that don't exist in repository.

**Affected:**
- `2025-01-15-getting-started-with-ai-cms.md`
- `2025-02-01-creating-blog-posts-with-ai.md`
- `2025-03-10-customizing-your-site.md`

**Solution:**
- Create placeholder images (1200x630px)
- Or remove image references from frontmatter
- Or add your own images

**Priority:** ℹ️ By design (users add their own images)

---

### Issue #3: Windows Path Compatibility

**Severity:** 🟢 Low
**Affected Versions:** 1.0.0
**Platform:** Windows only
**Status:** ⚠️ Known

**Description:**
Some file operations may use forward slashes that don't work on Windows.

**Symptoms:**
- File not found errors on Windows
- Paths with backslashes causing issues

**Solution:**
Use `DIRECTORY_SEPARATOR` constant or normalize paths:

```php
$path = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path);
```

**Current Status:** Most paths work correctly, rarely affects users

**Priority:** 🔧 Will fix in v1.0.1 if reported

---

## Browser-Specific Issues

### Safari (macOS/iOS)

**Issue:** Date input styling differs from other browsers
**Severity:** 🟢 Low (cosmetic)
**Status:** ℹ️ By design (browser default)

**Issue:** CSS animations may have slight timing differences
**Severity:** 🟢 Low
**Status:** ℹ️ Acceptable (browser rendering)

---

### Internet Explorer

**Support:** ❌ Not supported
**Reason:** No ES6 JavaScript support
**Alternative:** Recommend modern browser

**Impact:** Users on IE will see errors

---

### Mobile Browsers (General)

**Issue:** Social popup may not prevent background scroll on some Android browsers
**Severity:** 🟢 Low
**Status:** 📝 Investigating

**Workaround:** Added `overflow: hidden` on body when popup open

---

## Hosting Compatibility

### Shared Hosting

**✅ Compatible:** Most shared hosting works

**Known Issues:**
1. `mail()` function may not work → Use SMTP
2. File permissions may need adjustment → Contact support
3. `.htaccess` rules may be restricted → Check with host

---

### Serverless (Vercel, Netlify)

**⚠️ Partial Support**

**Limitations:**
- No persistent file writes (contact form submissions)
- No session state (theme preference lost)
- Read-only filesystem

**Workaround:**
- Use static export for blog
- Disable features requiring writes
- Use external form service (Formspree, etc.)

---

### Docker

**✅ Compatible** (with proper configuration)

**Requirements:**
- PHP 8.0+ image
- Writable `/cache` directory (if caching added)
- Proper volume mounts

**Note:** Docker configuration not included in v1.0.0

**Status:** ⏳ Dockerfile planned for v1.1.0

---

## Planned Improvements

### v1.0.1 (Patch - Bug Fixes)
- [ ] Fix Windows path compatibility
- [ ] Add missing logo placeholder
- [ ] Improve error messages
- [ ] Update documentation

### v1.1.0 (Minor - New Features)
- [ ] SMTP email support
- [ ] Rate limiting on contact form
- [ ] Google reCAPTCHA integration
- [ ] Docker support
- [ ] Improved setup wizard

### v1.2.0 (Minor - Content Features)
- [ ] RSS feed generation
- [ ] XML sitemap generation
- [ ] File caching system
- [ ] Content search functionality
- [ ] Tag filtering UI

### v1.3.0 (Minor - Advanced Features)
- [ ] Comment system integration
- [ ] Multi-language support (i18n)
- [ ] Media library UI
- [ ] Plugin architecture
- [ ] REST API endpoints

### v2.0.0 (Major - Breaking Changes)
- [ ] PHP 8.2+ minimum
- [ ] Optional database support
- [ ] Admin panel (optional)
- [ ] User authentication
- [ ] Advanced caching

---

## Workarounds

### Email Not Sending

**Problem:** Contact form submissions don't send emails

**Solutions:**
1. **Check PHP mail() configuration:**
```bash
php -i | grep sendmail
```

2. **Use PHPMailer:**
```bash
composer require phpmailer/phpmailer
```

3. **Use external email service:**
- Form integration: Formspree, Netlify Forms
- SMTP: SendGrid, Mailgun, AWS SES

4. **Check hosting support:**
- Contact your hosting provider
- Enable SMTP in control panel

---

### Slow Blog Listing

**Problem:** Blog page loads slowly with many posts

**Solutions:**
1. **Enable OPcache:**
```ini
; php.ini
opcache.enable=1
opcache.memory_consumption=128
```

2. **Implement caching:**
```php
// See "No Content Caching" workaround above
```

3. **Optimize images:**
```bash
# Use WebP format
# Reduce dimensions
# Compress with tools like TinyPNG
```

---

### Theme Not Persisting

**Problem:** Theme preference resets on page reload

**Possible Causes:**
- localStorage blocked (private browsing)
- JavaScript errors preventing save
- Browser compatibility

**Solutions:**
1. Check browser console for errors
2. Disable ad blockers
3. Exit private/incognito mode
4. Update browser to latest version

---

## Reporting New Issues

Found a bug? Here's how to report it:

### GitHub Issues

1. Go to: https://github.com/travissutphin/ai-cms/issues
2. Click "New Issue"
3. Choose template: "Bug Report"
4. Fill in all sections
5. Submit

### Required Information

- **Version:** Check `CHANGELOG.md`
- **PHP Version:** Run `php -v`
- **Browser:** Name and version
- **OS:** Windows/Mac/Linux
- **Steps to Reproduce:** Numbered list
- **Expected:** What should happen
- **Actual:** What actually happens
- **Logs:** Console errors, PHP errors

### Priority Guidelines

| Priority | Response Time | Description |
|----------|---------------|-------------|
| 🔴 Critical | 24 hours | Site down, data loss |
| 🟡 High | 3 days | Major feature broken |
| 🟠 Medium | 1 week | Minor feature broken |
| 🟢 Low | 2 weeks | Cosmetic, enhancement |

---

## Security Issues

**Do NOT report security issues publicly!**

Instead, email: security@ai-cms.dev

See [SECURITY.md](SECURITY.md) for details.

---

**Last Review:** January 2025
**Next Review:** Quarterly or before major release

