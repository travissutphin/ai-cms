# Regression Testing Documentation

## Overview
Regression tests ensure that new changes don't break existing functionality in AI-CMS.

## Test Checklist
Run after each feature implementation or bug fix:

### Core Functionality
- [ ] Home page loads correctly
- [ ] Navigation works (desktop & mobile)
- [ ] All links use correct BASE_PATH
- [ ] 404 page displays for invalid routes

### Blog System
- [ ] Blog listing page displays all posts
- [ ] Individual blog posts render correctly
- [ ] Blog dates parse and display properly
- [ ] No blank pages in blog section

### Dark Mode
- [ ] Toggle switches between themes
- [ ] Theme preference persists (localStorage)
- [ ] All pages respect theme setting
- [ ] No flash of wrong theme on load

### Mobile Experience
- [ ] Bottom navigation displays on mobile
- [ ] Touch interactions work correctly
- [ ] Content is responsive at all breakpoints
- [ ] No horizontal scroll issues

### Performance
- [ ] Page load time < 3 seconds
- [ ] No console errors in browser
- [ ] All assets load correctly
- [ ] Tailwind CDN loads properly

### Configuration & Setup
- [ ] `config.php` exists (copied from `config.example.php`)
- [ ] SITE_NAME, SITE_URL, SITE_EMAIL configured
- [ ] Analytics ID works (if configured)
- [ ] Social links display (if configured)
- [ ] Production environment detected correctly

### Security
- [ ] CSRF tokens present on forms
- [ ] Form submissions validate CSRF tokens
- [ ] Output is properly escaped (no XSS)
- [ ] HTTPS redirects work in production
- [ ] No console security warnings

### Content Management
- [ ] Blog posts load from markdown files
- [ ] Frontmatter parses correctly (title, date, tags, etc.)
- [ ] Related posts display based on tags
- [ ] Reading time calculates correctly
- [ ] Author names display from config or frontmatter

### Template System
- [ ] Header displays with correct logo references
- [ ] Footer shows configured social links
- [ ] Bottom nav works on mobile
- [ ] Meta tags populate correctly
- [ ] Schema.org structured data present

## Running Regression Tests

### Quick Test (5 minutes)
1. Clear browser cache (Ctrl+Shift+Del)
2. Visit homepage
3. Click through all main navigation links
4. Test theme toggle
5. Submit contact form
6. Check one blog post

### Full Test (30 minutes)
1. Clear browser cache
2. Test in multiple browsers:
   - Chrome (latest)
   - Firefox (latest)
   - Safari (if available)
3. Test on mobile device or emulator
4. Go through complete checklist above
5. Test all forms and interactions
6. Check console for errors

### PHP Syntax Check
```bash
# Quick syntax check
find . -name "*.php" -exec php -l {} \; | grep -v "No syntax errors"

# If no output, all files passed
```

### Performance Check
```bash
# Using curl to check response time
curl -w "@curl-format.txt" -o /dev/null -s http://localhost:8080/

# curl-format.txt contents:
time_namelookup:  %{time_namelookup}\n
time_connect:  %{time_connect}\n
time_total:  %{time_total}\n
```

## Automated Testing (Future)

Currently, AI-CMS uses manual regression testing. Planned for future releases:

- PHPUnit for unit tests
- Selenium/Playwright for browser automation
- GitHub Actions for CI/CD
- Lighthouse CI for performance monitoring

## Reporting Issues

### For Internal Testing
Document in `docs/testing/test-results.md`:
- Date of test
- Version/commit tested
- Test results
- Issues found

### For Public Issues
Report on GitHub Issues with:
- **Browser/Device:** Chrome 120, Windows 11
- **Steps to Reproduce:** Clear numbered list
- **Expected Behavior:** What should happen
- **Actual Behavior:** What actually happens
- **Screenshots:** If visual issue
- **Console Errors:** Copy/paste any errors
- **Environment:** PHP version, deployment scenario

## Test Results Log

| Date | Version | Tester | Result | Notes |
|------|---------|--------|--------|-------|
| 2025-01-XX | 1.0.0 | Team | ✅ Pass | Initial release tests |

## Critical Regression Tests (Must Pass)

These are non-negotiable. If any fail, do not deploy:

1. ❗ **PHP Syntax:** All files must pass `php -l`
2. ❗ **Homepage Loads:** Homepage must display without errors
3. ❗ **Blog Posts Render:** At least one blog post must load
4. ❗ **Forms Work:** Contact form must validate and submit
5. ❗ **Theme Toggle:** Light/dark mode must switch
6. ❗ **Mobile Navigation:** Bottom nav must appear on mobile
7. ❗ **No Console Errors:** Browser console must be error-free
8. ❗ **HTTPS Works:** Production must enforce HTTPS

**Rule:** If any critical test fails, stop deployment and fix immediately.