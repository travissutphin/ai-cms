---
title: "Getting Started with AI-CMS: A File-Based Approach"
date: "2025-01-15"
excerpt: "Learn how AI-CMS simplifies website management with a file-based architecture. No database required, just PHP and markdown."
tags: ["Getting Started", "PHP", "File-Based CMS"]
author: "AI-CMS Team"
readingTime: 6
image: "/assets/images/blogs/2025-01-15-getting-started-with-ai-cms.png"
---

# Getting Started with AI-CMS

Welcome to AI-CMS, a modern file-based content management system designed for developers who value simplicity and performance.

## Why File-Based?

Traditional CMS platforms require databases, complex configurations, and ongoing maintenance. AI-CMS takes a different approach:

- **No Database Required**: All content is stored in markdown files
- **Version Control Ready**: Track changes with Git
- **Lightning Fast**: No database queries means faster page loads
- **Easy Backups**: Just copy your files
- **Portable**: Move your site anywhere with PHP support

## Quick Setup

Getting started takes just minutes:

```bash
# Clone the repository
git clone https://github.com/travissutphin/ai-cms.git

# Copy config template
cp config.example.php config.php

# Start local server
cd public && php -S localhost:8080
```

That's it! Your site is running.

## Content Structure

AI-CMS organizes content in two ways:

### Blog Posts

Blog posts live in `/content/blog/` as markdown files with frontmatter:

```markdown
---
title: "Your Post Title"
date: "2025-01-15"
excerpt: "A brief summary"
tags: ["Tag1", "Tag2"]
author: "Your Name"
readingTime: 5
image: "/assets/images/blogs/your-image.png"
---

Your content here...
```

The filename format `YYYY-MM-DD-slug.md` automatically sets the URL structure.

### Pages

Page content is stored in JSON files in `/content/pages/`:

```json
{
  "title": "About Us",
  "sections": [
    {
      "type": "hero",
      "content": "..."
    }
  ]
}
```

## AI Integration

AI-CMS is designed to work seamlessly with AI tools like Claude Code:

- **Content Generation**: Use AI to draft blog posts
- **Code Refactoring**: AI can help customize templates
- **Deployment**: AI-assisted deployment workflows
- **Maintenance**: AI-guided updates and improvements

## Configuration

Edit `config.php` to customize your site:

- **SITE_NAME**: Your site's name
- **SITE_URL**: Production URL
- **SITE_EMAIL**: Contact email
- **ANALYTICS_ID**: Google Analytics (optional)
- **Social Links**: GitHub, LinkedIn, Twitter, Reddit

## Next Steps

Now that you're up and running:

1. Customize your configuration in `config.php`
2. Update the homepage content in `/content/pages/home.json`
3. Write your first blog post
4. Customize the theme colors in `/public/css/theme-variables.css`
5. Deploy to your hosting provider

## Learn More

Check out our other guides:

- Customizing Your Theme
- Creating Blog Posts with AI
- Deployment Best Practices

Welcome to the AI-CMS community! 🚀
