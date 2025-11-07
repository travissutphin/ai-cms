# Changelog

All notable changes to AI-CMS will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Planned
- Docker support for easy deployment
- Multi-language support (i18n)
- RSS feed generation
- XML sitemap automation
- Search functionality
- Comment system integration
- Media library management UI
- Plugin architecture
- REST API endpoints
- Automated testing suite (PHPUnit)
- CI/CD pipeline (GitHub Actions)

## [1.0.0] - 2025-01-XX

### Added - Initial Release

#### Core Features
- File-based content management system (no database required)
- Markdown blog posts with YAML frontmatter
- JSON-based page content system
- Custom PHP routing system with BASE_PATH auto-detection
- Template engine with layouts, pages, and partials
- Environment auto-detection (development/production)
- Configuration system with environment variable support

#### Content Management
- Blog post system with:
  - Automatic slug generation from filenames
  - Reading time calculation
  - Tag-based categorization
  - Featured images
  - Related posts based on tags
  - SEO-optimized frontmatter
- Markdown parsing with Parsedown (safe mode enabled)
- Content pagination (20 posts per page)

#### UI/UX
- Responsive mobile-first design
- Dark/light theme switching with localStorage persistence
- iOS-style bottom navigation for mobile
- Lazy loading for images with Intersection Observer
- Smooth scroll animations
- Reading progress bar for blog posts
- Mobile hamburger menu

#### Security
- CSRF token protection on forms
- XSS prevention via output sanitization (`htmlspecialchars`)
- HTTPS enforcement in production
- Safe markdown parsing (no unsafe HTML)
- Session security with custom session names
- Environment-based debug mode

#### Performance
- Zero database overhead (pure file reads)
- Image lazy loading
- CDN-based assets (Tailwind CSS, Lucide icons)
- Efficient file scanning for blog posts
- No build step required

#### SEO & Metadata
- Schema.org structured data (BlogPosting for posts, WebSite for pages)
- Open Graph meta tags
- Twitter Card support
- Canonical URLs
- Configurable meta descriptions
- Automatic sitemap structure

#### Developer Experience
- Clean, modern PHP 8+ code
- Well-organized directory structure
- Comprehensive inline documentation
- Environment-agnostic deployment
- Works on shared hosting, VPS, cloud platforms
- Git-friendly content management

#### Pages & Templates
- Home page with customizable sections
- Blog listing with featured post
- Individual blog post pages with related posts
- Services page
- Projects showcase page
- Team page with AI team members
- Contact form with email delivery
- 404 error page

#### Styling & Design
- Tailwind CSS (CDN) for utility-first styling
- Custom CSS variables for theming
- Gradient backgrounds and accents
- Card-based layouts
- Professional color scheme (green/blue)
- Font Awesome icons
- Lucide icon integration

#### Documentation
- Comprehensive README with quick start guide
- Architecture documentation (ARCHITECTURE.md)
- Security policy and best practices (SECURITY.md)
- Contributing guidelines (CONTRIBUTING.md)
- Code of Conduct (CODE_OF_CONDUCT.md)
- Branding guide (BRANDING.md)
- Example blog posts demonstrating features
- Deployment workflows
- Testing guidelines

#### Configuration
- Configurable site name, URL, and email
- Optional Google Analytics integration
- Optional social media links (GitHub, LinkedIn, Twitter, Reddit)
- Customizable meta descriptions
- Blog posts per page setting
- Debug mode toggle
- Production host detection

### Technical Stack
- **Backend**: PHP 8.0+
- **Frontend**: Tailwind CSS 3.x, Vanilla JavaScript (ES6+)
- **Content**: Markdown with YAML frontmatter
- **Parser**: Parsedown 1.7+
- **Icons**: Lucide Icons, Font Awesome 6.x
- **Server**: Apache/Nginx/PHP Built-in
- **Version Control**: Git

### Dependencies
- **Required**: PHP 8.0+
- **Bundled**: Parsedown.php (markdown parser)
- **CDN**: Tailwind CSS, Lucide Icons, Font Awesome
- **Optional**: None (zero external dependencies)

### Browser Support
- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+
- Mobile browsers (iOS Safari, Chrome Mobile)

### Known Limitations
- No built-in user authentication system
- No admin panel (content managed via files/git)
- No built-in comment system
- No built-in search functionality
- No automatic image optimization
- No RSS feed (planned)
- No XML sitemap (planned)
- Contact form uses PHP mail() (may not work on all hosts)

### Migration Notes
This is the initial public release. If you're migrating from a personal/private version:
1. Update `config.php` with your site details
2. Replace logo files in `/public/assets/images/`
3. Update blog posts and page content
4. Review and update team/projects pages
5. Test all functionality before deploying

### Security Notes
- Ensure `config.php` is not in version control (.gitignore included)
- Set proper file permissions (755 for directories, 644 for files)
- Enable HTTPS in production
- Configure `PRODUCTION_HOSTS` environment variable
- Review [SECURITY.md](SECURITY.md) for best practices

### Credits
- Original concept and development: Travis Sutphin
- Markdown parser: [Parsedown](https://github.com/erusev/parsedown)
- CSS framework: [Tailwind CSS](https://tailwindcss.com)
- Icons: [Lucide](https://lucide.dev), [Font Awesome](https://fontawesome.com)
- AI assistance: Claude (Anthropic)

---

## Release Types

- **Major (x.0.0)**: Breaking changes, major features
- **Minor (1.x.0)**: New features, non-breaking
- **Patch (1.0.x)**: Bug fixes, security patches

## How to Update

```bash
# Check for updates
git fetch origin
git log HEAD..origin/main --oneline

# Update (test on staging first!)
git pull origin main

# Verify
php -l config.php
# Test site functionality
```

## Reporting Issues

Found a bug? [Create an issue](https://github.com/travissutphin/ai-cms/issues)

Security vulnerability? See [SECURITY.md](SECURITY.md)

---

[Unreleased]: https://github.com/travissutphin/ai-cms/compare/v1.0.0...HEAD
[1.0.0]: https://github.com/travissutphin/ai-cms/releases/tag/v1.0.0
