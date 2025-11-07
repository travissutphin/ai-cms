# AI-CMS: File-Based Content Management for Modern Developers

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](https://opensource.org/licenses/MIT)
[![PHP Version](https://img.shields.io/badge/PHP-8.0%2B-purple.svg)](https://php.net)
[![PRs Welcome](https://img.shields.io/badge/PRs-welcome-brightgreen.svg)](CONTRIBUTING.md)

A modern, file-based CMS designed for developers who value simplicity, performance, and AI integration. No database required, no complexity—just clean PHP and markdown content.

## 🚀 Features

### AI-Powered Content Management
- **Claude Code Integration** - Manage content conversationally
- **Automated Blog Posts** - AI-generated frontmatter and SEO
- **Smart Content Updates** - Version-controlled, git-based workflow

### File-Based Architecture
- **Zero Database** - All content in markdown files
- **Lightning Fast** - No database queries, pure file reads
- **Version Control Ready** - Track everything with git
- **Easy Backups** - Just copy your files

### Developer Experience
- **5-Minute Setup** - No complex installation
- **Environment Auto-Detection** - Works anywhere
- **Clean Codebase** - Modern PHP 8+ with best practices
- **Fully Customizable** - Templates, themes, functionality

### Production Ready
- **Security First** - CSRF protection, HTTPS enforcement
- **Performance Optimized** - Lazy loading, caching headers
- **SEO Built-In** - Schema.org structured data, Open Graph
- **Mobile Responsive** - iOS-style navigation, dark mode

## 📁 Project Structure

```
/ai-cms
├── /public                 # Web root (point your server here)
│   ├── /assets            # Static assets (CSS, JS, images)
│   ├── /css               # Theme stylesheets
│   ├── /js                # JavaScript (theme switcher, lazy loading)
│   └── index.php          # Main router
├── /content               # Your content
│   ├── /blog              # Blog posts (markdown with frontmatter)
│   └── /pages             # Page data (JSON)
├── /templates             # PHP templates
│   ├── /layouts           # Base page layouts
│   ├── /pages             # Page templates
│   └── /partials          # Reusable components
├── /lib                   # Core functions
│   ├── functions.php      # Helper functions
│   └── Parsedown.php      # Markdown parser
├── config.php             # Site configuration
└── config.example.php     # Configuration template
```

## 🔧 Quick Start

### Prerequisites
- PHP 8.0 or higher
- Web server (Apache, Nginx, or PHP built-in)
- Optional: Composer (not required, but useful)

### Installation

```bash
# Clone the repository
git clone https://github.com/travissutphin/ai-cms.git
cd ai-cms

# Copy configuration template
cp config.example.php config.php

# Edit configuration with your details
nano config.php
```

### Local Development

**Option 1: PHP Built-in Server (Recommended for Development)**
```bash
cd public
php -S localhost:8080
```
Visit: `http://localhost:8080`

**Option 2: XAMPP/WAMP**
```bash
# Copy project to htdocs
cp -r ai-cms /xampp/htdocs/

# Visit http://localhost/ai-cms/public
```

**Option 3: Docker** (coming soon)

### Production Deployment

1. Upload files to your server
2. Point web root to `/public` directory
3. Update `config.php` with production settings
4. Ensure PHP 8.0+ is enabled
5. Set appropriate file permissions (755 for directories, 644 for files)

Works with: **Shared hosting, VPS, Cloud (AWS, DigitalOcean, Heroku), Vercel, Netlify**

## ⚙️ Configuration

Edit `config.php` to customize your site:

```php
// Site Information
define('SITE_NAME', 'Your Site Name');
define('SITE_URL', 'https://yoursite.com');
define('SITE_EMAIL', 'hello@yoursite.com');

// Optional: Analytics
define('ANALYTICS_ID', 'G-XXXXXXXXXX');

// Optional: Social Media
define('GITHUB_URL', 'https://github.com/travissutphin');
define('LINKEDIN_URL', 'https://linkedin.com/in/yourusername');
define('TWITTER_HANDLE', 'yourusername');

// Environment (auto-detected, can override)
define('DEBUG_MODE', false);
```

See `config.example.php` for complete documentation.

## ✍️ Creating Content

### Blog Posts

Create markdown files in `/content/blog/` with this format:

**Filename:** `YYYY-MM-DD-slug.md`

**Content:**
```markdown
---
title: "Your Post Title"
date: "2025-01-15"
excerpt: "A brief summary of your post"
tags: ["Tag1", "Tag2", "Tag3"]
author: "Your Name"
readingTime: 5
image: "/assets/images/blogs/2025-01-15-slug.png"
---

# Your Post Title

Your markdown content here...
```

### Pages

Page data is stored in `/content/pages/` as JSON files.

**Example** (`home.json`):
```json
{
    "title": "Home",
    "headline": "Welcome to AI-CMS",
    "services": [
        {
            "icon": "zap",
            "title": "Fast",
            "description": "Lightning-fast performance"
        }
    ]
}
```

## 🎨 Customization

### Theme Colors

Edit `/public/css/theme-variables.css`:

```css
:root {
    --color-primary-green: #2be256;
    --color-primary-blue: #3d608f;
    --color-dark: #1a1a1a;
    --color-light: #f8f9fa;
}
```

### Templates

All templates are in `/templates/`:
- **Layouts:** Base HTML structure
- **Pages:** Individual page templates
- **Partials:** Reusable components (header, footer, cards, etc.)

See [ARCHITECTURE.md](docs/ARCHITECTURE.md) for detailed customization guide.

### Adding New Pages

1. Create template in `/templates/pages/yourpage.php`
2. Add route in `/public/index.php`
3. Add navigation link in `/templates/partials/nav.php`

## 🤖 AI Integration

AI-CMS is designed to work seamlessly with AI tools:

### With Claude Code

```
You: "Create a blog post about [topic]"
AI: [Generates markdown file with frontmatter, content, SEO]

You: "Update the about page"
AI: [Modifies templates/content, maintains structure]

You: "Deploy to production"
AI: [Handles git workflow, file uploads, testing]
```

### Best Practices
- Use AI for content generation and formatting
- Review AI-generated code before deploying
- Leverage AI for tedious tasks (meta descriptions, tags, etc.)
- Maintain human oversight for critical decisions

## 📚 Documentation

- **[Architecture Guide](docs/ARCHITECTURE.md)** - System design and structure
- **[Customization Guide](BRANDING.md)** - Theming and branding
- **[Security Policy](SECURITY.md)** - Security best practices
- **[Contributing Guidelines](CONTRIBUTING.md)** - How to contribute
- **[Deployment Guide](docs/workflows/deployment.md)** - Production deployment
- **[Git Workflow](docs/workflows/git-workflow.md)** - Version control practices

## 🧪 Testing

```bash
# Check PHP syntax
php -l config.php
php -l lib/functions.php

# Run regression tests
php tests/regression-tests.php

# Browser testing checklist
- Chrome, Firefox, Safari, Edge
- Mobile: iOS Safari, Chrome Mobile
- Dark/light mode switching
- Responsive layouts
```

See [Testing Documentation](docs/testing/) for details.

## 🛡️ Security

AI-CMS follows security best practices:

- ✅ CSRF token protection on forms
- ✅ Output sanitization (XSS prevention)
- ✅ HTTPS enforcement in production
- ✅ Safe markdown parsing (no unsafe HTML)
- ✅ Environment-based configuration
- ✅ No SQL injection risk (no database!)

Report security vulnerabilities to: [SECURITY.md](SECURITY.md)

## 🤝 Contributing

We welcome contributions! Please see [CONTRIBUTING.md](CONTRIBUTING.md) for:
- Code of Conduct
- Development setup
- Pull request process
- Coding standards

## 📊 Roadmap

- [ ] Docker support
- [ ] Multi-language support (i18n)
- [ ] Comment system integration
- [ ] RSS feed generation
- [ ] Sitemap automation
- [ ] Search functionality
- [ ] Media library management
- [ ] Plugin system

## 💡 Why AI-CMS?

### vs Traditional CMS (WordPress, Drupal)
- **Simpler:** No database, no complex admin
- **Faster:** Pure file reads, no ORM overhead
- **Safer:** Smaller attack surface, no admin vulnerabilities
- **Cleaner:** Version-controlled content, no database migrations

### vs Static Site Generators (Hugo, Jekyll)
- **Dynamic:** No build step required
- **Flexible:** Real-time content updates
- **AI-Friendly:** Conversational content management
- **PHP-Native:** Works on any PHP host

### vs Headless CMS (Contentful, Strapi)
- **No Dependencies:** Self-hosted, no external APIs
- **Zero Cost:** No subscription fees
- **Full Control:** Own your content and code
- **Git-Based:** True version control

## 📖 Learn More

- [Blog: Getting Started with AI-CMS](content/blog/2025-01-15-getting-started-with-ai-cms.md)
- [Blog: Creating Content with AI](content/blog/2025-02-01-creating-blog-posts-with-ai.md)
- [Blog: Customizing Your Site](content/blog/2025-03-10-customizing-your-site.md)

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🙏 Acknowledgments

- [Parsedown](https://github.com/erusev/parsedown) - Markdown parser
- [Tailwind CSS](https://tailwindcss.com) - Utility-first CSS framework
- [Lucide Icons](https://lucide.dev) - Beautiful icon set
- Claude AI - AI integration and development assistance

## 💬 Community & Support

- **Issues:** [GitHub Issues](https://github.com/travissutphin/ai-cms/issues)
- **Discussions:** [GitHub Discussions](https://github.com/travissutphin/ai-cms/discussions)
- **Email:** support@ai-cms.dev

---

**Built with ❤️ for developers who value simplicity**

⭐ Star this repo if you find it useful!
