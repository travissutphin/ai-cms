# AI-CMS Development Guide (for Claude Code)

This file contains project-specific instructions for AI assistants (like Claude Code) working on the AI-CMS project.

## Project: AI-CMS

**Core Principle**: Keep it simple, efficient, robust, best practice, and scalable. No overengineering.

## Development Philosophy

1. **Simplicity First** - Avoid unnecessary abstractions
2. **File-Based** - No database complexity
3. **Standard PHP** - No frameworks, minimal dependencies
4. **Developer-Friendly** - Easy to understand and modify
5. **AI-Integrated** - Designed for conversational development

## Development Guidelines

### Code Quality
1. Don't create files unless necessary
2. Prefer editing existing files over creating new ones
3. Keep animations simple and working
4. Minimize comments (self-documenting code preferred)
5. Test all changes before marking complete
6. Follow PSR-12 coding standards
7. Use type hints in PHP 8+ code

### Security
1. Always escape output with `e()` function
2. Use CSRF tokens on forms
3. Validate all user input
4. Never trust user data
5. Use safe mode for Markdown parsing

### Performance
1. Avoid expensive operations in loops
2. Use file caching when appropriate
3. Minimize file reads
4. Consider lazy loading for large datasets

## Tech Stack

- **Backend**: PHP 8+ (file-based, no database)
- **Frontend**: Tailwind CSS (via CDN), Vanilla JavaScript
- **Content**: Markdown with YAML frontmatter (Parsedown)
- **Server**: PHP built-in server, Apache, or Nginx
- **Version Control**: Git

## Project Structure

```
/ai-cms
├── /public          # Web root (document root points here)
│   ├── index.php    # Main router
│   ├── /assets      # Static assets
│   ├── /css         # Stylesheets
│   └── /js          # JavaScript
├── /content         # Content files
│   ├── /blog        # Blog posts (markdown)
│   └── /pages       # Page data (JSON)
├── /templates       # PHP templates
│   ├── /layouts     # Base layouts
│   ├── /pages       # Page templates
│   └── /partials    # Reusable components
├── /lib             # Core functions
│   ├── functions.php
│   └── Parsedown.php
├── /docs            # Documentation
├── config.php       # Configuration (not in git)
└── config.example.php
```

## Common Commands

```bash
# Check PHP syntax
php -l filename.php

# Start local development server
cd public && php -S localhost:8080

# Test all PHP files
find . -name "*.php" -exec php -l {} \;

# Check for TODO/FIXME comments
grep -r "TODO\|FIXME" --include="*.php" .
```

## Local Development

- **Development Server**: `cd public && php -S localhost:8080`
- **Access URL**: http://localhost:8080
- **Document Root**: `/public` folder
- **Hot Reload**: Not available, refresh browser after changes
- **Alternative**: XAMPP, WAMP, or other local server on port 80

## Creating Content

### Blog Posts

1. Create markdown file: `/content/blog/YYYY-MM-DD-slug.md`
2. Add frontmatter (YAML):
```yaml
---
title: "Post Title"
date: "2025-01-15"
excerpt: "Brief summary"
tags: ["Tag1", "Tag2"]
author: "Author Name"
readingTime: 5
image: "/assets/images/blogs/YYYY-MM-DD-slug.png"
---
```
3. Write markdown content below frontmatter
4. Slug is auto-generated from filename

### Blog Image Requirements

- **Format**: PNG preferred (or JPG)
- **Dimensions**: 1200x630px (optimal for social sharing)
- **Location**: `/public/assets/images/blogs/YYYY-MM-DD-slug.png`
- **Display Sizes**: 256px height (mobile), 384px height (desktop)
- **Aspect Ratio**: 16:9 recommended

### Page Content

1. Create JSON file: `/content/pages/pagename.json`
2. Structure:
```json
{
    "title": "Page Title",
    "meta_description": "SEO description",
    "sections": [...]
}
```

## Testing Checklist

Before committing changes:

- [ ] PHP syntax check passes (`php -l`)
- [ ] No fatal errors in browser console
- [ ] Links work correctly with BASE_PATH
- [ ] Mobile responsive (test iOS-style bottom nav)
- [ ] Blog posts render without blank pages
- [ ] Dark/light theme switching works
- [ ] Forms submit correctly (if modified)
- [ ] Schema.org shows BlogPosting for blog posts
- [ ] Images load (lazy loading works)
- [ ] No XSS vulnerabilities (all output escaped)

## Common Tasks

### Adding a New Page

1. Create template: `/templates/pages/newpage.php`
2. Add route in `/public/index.php`:
```php
'newpage' => fn() => render_page('newpage', $data),
```
3. Add navigation link in `/templates/partials/nav.php`
4. Test with BASE_PATH in different environments

### Modifying Templates

1. Read existing template first
2. Preserve existing structure
3. Use `e()` for all dynamic output
4. Test responsive design
5. Check dark/light theme compatibility

### Updating Styles

1. Edit `/public/css/theme-variables.css` for theme colors
2. Edit page-specific CSS in `/public/css/[page]-sections.css`
3. Use CSS variables for theme compatibility
4. Test in both light and dark modes

### Adding Functionality

1. Add helper function to `/lib/functions.php`
2. Document with PHPDoc comments
3. Use type hints
4. Handle errors gracefully
5. Test edge cases

## AI-Specific Guidelines

When working with AI tools (Claude Code, GitHub Copilot, etc.):

### Content Generation
- AI can draft blog posts with proper frontmatter
- AI should suggest SEO-friendly titles and meta descriptions
- AI should calculate reading time based on word count
- AI should suggest relevant tags

### Code Generation
- AI should follow existing coding patterns
- AI should use existing helper functions
- AI should maintain security best practices
- AI should test code before marking complete

### File Operations
- AI should read files before editing
- AI should use Edit tool for modifications (not Write)
- AI should preserve existing structure
- AI should validate PHP syntax after changes

## Debugging Tips

### Common Issues

**Blank page:**
- Check PHP error log
- Enable DEBUG_MODE in config.php (development only)
- Check for PHP syntax errors: `php -l filename.php`

**BASE_PATH issues:**
- Verify BASE_PATH is correctly detected
- Check that all links use `<?php echo BASE_PATH; ?>`
- Test in different deployment scenarios

**Template not found:**
- Check file exists in `/templates/pages/`
- Verify route in `/public/index.php`
- Check for typos in template name

**Markdown not parsing:**
- Verify frontmatter format (YAML)
- Check for unclosed frontmatter (needs `---` at start and end)
- Ensure Parsedown is loaded

## Performance Notes

### What's Fast
- File reads (modern SSDs are fast)
- Parsedown markdown parsing
- Template rendering
- No database queries!

### What to Watch
- Scanning large numbers of blog posts (consider caching)
- Complex regex operations
- Multiple file operations in loops
- Large image files (optimize before upload)

## Security Reminders

**Always:**
- Escape output: `<?php echo e($variable); ?>`
- Validate input: `filter_var($email, FILTER_VALIDATE_EMAIL)`
- Use CSRF tokens: `generate_csrf_token()` / `verify_csrf_token()`
- Enable safe mode: `$Parsedown->setSafeMode(true)`

**Never:**
- Trust user input
- Use `eval()` or similar
- Include files based on user input
- Echo raw user data

## Git Workflow

```bash
# Create feature branch
git checkout -b feature/your-feature

# Make changes
# ... edit files ...

# Test changes
php -l changed-file.php
# Test in browser

# Commit with clear message
git add .
git commit -m "feat: add new feature description"

# Push to remote
git push origin feature/your-feature

# Create pull request on GitHub
```

## Documentation

When making changes:

1. Update README.md if adding features
2. Update ARCHITECTURE.md if changing structure
3. Update CHANGELOG.md for version changes
4. Add inline comments for complex logic (sparingly)
5. Update this file (CLAUDE.md) for AI-specific workflows

## Resources

- [PHP Documentation](https://www.php.net/manual/en/)
- [Tailwind CSS](https://tailwindcss.com/docs)
- [Parsedown](https://github.com/erusev/parsedown)
- [PSR-12 Coding Standard](https://www.php-fig.org/psr/psr-12/)
- [Markdown Guide](https://www.markdownguide.org/)

---

**Remember**: This project values simplicity, security, and performance. When in doubt, choose the simpler solution.

**For Claude Code**: This file provides context for development. Follow these guidelines when modifying code, creating content, or debugging issues.
