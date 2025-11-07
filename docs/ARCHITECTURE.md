# AI-CMS Architecture Guide

This document provides a comprehensive overview of AI-CMS architecture, design decisions, and extension points.

## Table of Contents

- [System Overview](#system-overview)
- [Request Lifecycle](#request-lifecycle)
- [Directory Structure](#directory-structure)
- [Core Components](#core-components)
- [Design Patterns](#design-patterns)
- [Extension Points](#extension-points)
- [Performance Considerations](#performance-considerations)
- [Security Architecture](#security-architecture)

## System Overview

AI-CMS is a **file-based content management system** built on these principles:

1. **Simplicity First** - No unnecessary abstractions or frameworks
2. **File-Based Storage** - Content in markdown/JSON, no database
3. **Environment Agnostic** - Works on any PHP 8+ server
4. **AI Integration Ready** - Designed for conversational content management
5. **Performance Optimized** - Minimal overhead, maximum speed

### Technology Stack

```
┌─────────────────────────────────────┐
│         Frontend Layer              │
│  Tailwind CSS + Vanilla JavaScript  │
└─────────────────────────────────────┘
                 ↓
┌─────────────────────────────────────┐
│         Presentation Layer          │
│       PHP Templates + Partials      │
└─────────────────────────────────────┘
                 ↓
┌─────────────────────────────────────┐
│         Business Logic Layer        │
│         Helper Functions            │
└─────────────────────────────────────┘
                 ↓
┌─────────────────────────────────────┐
│         Data Layer                  │
│    File System (Markdown + JSON)    │
└─────────────────────────────────────┘
```

## Request Lifecycle

### 1. Entry Point (`/public/index.php`)

```
User Request
     ↓
Apache/Nginx → /public/index.php
     ↓
Load config.php (environment detection)
     ↓
Parse REQUEST_URI and strip BASE_PATH
     ↓
Match route from $routes array
     ↓
Execute route handler (anonymous function)
     ↓
Render template with data
     ↓
Send HTTP response
```

### 2. Routing System

```php
// Simple array-based routing
$routes = [
    'home' => fn() => render_page('home', get_home_data()),
    'blog' => fn() => render_page('blog-list'),
    'blog/{slug}' => fn($slug) => render_blog_post($slug),
    'contact' => fn() => render_page('contact'),
];

// Route matching
$path = trim(str_replace(BASE_PATH, '', $_SERVER['REQUEST_URI']), '/');
$route = $routes[$path] ?? $routes['404'];
$route(); // Execute
```

**Design Decision**: Array-based routing instead of router library
- **Pro**: Zero dependencies, easy to understand
- **Pro**: Sufficient for most use cases
- **Con**: No regex patterns (handled with simple slug extraction)

### 3. Template Rendering

```
render_page($template, $data)
         ↓
Extract $data into variables
         ↓
Start output buffering (ob_start)
         ↓
Include /templates/pages/$template.php
         ↓
Capture output (ob_get_clean) into $content
         ↓
Include /templates/layouts/base.php
         ↓
Base layout includes partials (header, footer, etc.)
         ↓
Send complete HTML to browser
```

## Directory Structure

### `/public` - Web Root

```
/public
├── index.php          # Main entry point, router
├── /assets            # Static assets
│   └── /images        # Images (logos, blog, team, projects)
├── /css               # Stylesheets
│   ├── theme-variables.css
│   ├── home-sections.css
│   └── [page]-sections.css
├── /js                # JavaScript
│   ├── theme-switcher.js
│   └── lazy-loading.js
└── /favicon_io        # Favicon set
```

**Why `/public` as web root?**
- Security: Keeps sensitive files (config, templates) outside web root
- Standard: Follows modern PHP application structure
- Flexible: Easy to deploy to any hosting environment

### `/content` - Content Storage

```
/content
├── /blog              # Blog posts
│   └── YYYY-MM-DD-slug.md
└── /pages             # Page data
    └── home.json
```

**Content Format Design**:

#### Blog Posts (Markdown + YAML Frontmatter)

```yaml
---
title: "Post Title"
date: "2025-01-15"
excerpt: "Summary"
tags: ["Tag1", "Tag2"]
author: "Author Name"
readingTime: 5
image: "/assets/images/blogs/..."
---

# Markdown Content
```

**Why this format?**
- Human-readable and editable
- Git-friendly (plain text)
- AI-friendly (easy to parse and generate)
- Standard (YAML frontmatter is widely used)

#### Pages (JSON)

```json
{
    "title": "Page Title",
    "sections": [...]
}
```

**Why JSON for pages?**
- Structured data
- Easy to parse in PHP
- Supports complex nested data
- AI can generate/modify easily

### `/templates` - Presentation Layer

```
/templates
├── /layouts           # Base HTML structure
│   └── base.php       # Main layout wrapper
├── /pages             # Page templates
│   ├── home.php
│   ├── blog-list.php
│   └── blog-post.php
└── /partials          # Reusable components
    ├── header.php
    ├── footer.php
    ├── nav.php
    └── meta.php
```

**Template Hierarchy**:

```
base.php (layout)
    │
    ├── header.php (partial)
    ├── $content (from page template)
    ├── footer.php (partial)
    └── bottom-nav.php (partial)
```

**Why PHP templates instead of template engine?**
- No learning curve
- No compilation step
- Full PHP power when needed
- Easy debugging
- Zero dependencies

### `/lib` - Business Logic

```
/lib
├── functions.php      # Helper functions
└── Parsedown.php      # Markdown parser (vendored)
```

**Core Functions**:

| Function | Purpose | Returns |
|----------|---------|---------|
| `render_page()` | Render full page with layout | void |
| `render_partial()` | Render reusable component | void |
| `get_blog_posts()` | Fetch and parse blog posts | array |
| `render_blog_post()` | Render individual post | void |
| `parse_markdown()` | Convert markdown to HTML | string |
| `generate_csrf_token()` | Create CSRF token | string |
| `verify_csrf_token()` | Validate CSRF token | bool |
| `e()` | Escape HTML output | string |

## Core Components

### 1. Configuration System (`config.php`)

```php
// Environment detection
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$production_hosts = getenv('PRODUCTION_HOSTS')
    ? explode(',', getenv('PRODUCTION_HOSTS'))
    : [];
$is_production = in_array($host, $production_hosts);

// BASE_PATH auto-detection
$script_name = $_SERVER['SCRIPT_NAME'] ?? '';
$public_pos = strpos($script_name, '/public/');
define('BASE_PATH', $public_pos !== false
    ? substr($script_name, 0, $public_pos + 7)
    : '');
```

**Design Decision**: Environment variable support with fallbacks
- Can use `.env` file via `getenv()`
- Can use hardcoded values
- Can use server environment variables
- Supports multiple deployment scenarios

### 2. Content Parser

```php
function parse_markdown_frontmatter($content) {
    // Extract YAML frontmatter
    preg_match('/^---\s*\n(.*?)\n---\s*\n(.*)$/s', $content, $matches);

    $frontmatter = [];
    $markdown = $matches[2] ?? $content;

    if (!empty($matches[1])) {
        // Parse YAML (simple implementation)
        preg_match_all('/^(\w+):\s*(.+)$/m', $matches[1], $fields);
        foreach ($fields[1] as $i => $key) {
            $frontmatter[$key] = trim($fields[2][$i], ' "\'');
        }
    }

    return [$frontmatter, $markdown];
}
```

**Why custom YAML parser?**
- Avoids dependency on YAML extension
- Sufficient for simple frontmatter
- Fallback to full YAML library if needed

### 3. Blog System

```php
function get_blog_posts($limit = null) {
    $posts = [];
    $files = glob(__DIR__ . '/../content/blog/*.md');

    foreach ($files as $file) {
        $content = file_get_contents($file);
        [$frontmatter, $markdown] = parse_markdown_frontmatter($content);

        // Extract slug from filename
        $filename = basename($file, '.md');
        preg_match('/^\d{4}-\d{2}-\d{2}-(.+)$/', $filename, $matches);
        $slug = $matches[1] ?? $filename;

        $posts[] = array_merge($frontmatter, [
            'slug' => $slug,
            'content' => $markdown,
            'file' => $file
        ]);
    }

    // Sort by date (newest first)
    usort($posts, fn($a, $b) => strtotime($b['date']) - strtotime($a['date']));

    return $limit ? array_slice($posts, 0, $limit) : $posts;
}
```

**Features**:
- Automatic slug generation from filename
- Date sorting
- Lazy loading (only parse when needed)
- Caching opportunity (not yet implemented)

## Design Patterns

### 1. Front Controller Pattern

Single entry point (`/public/index.php`) handles all requests:

```php
// All requests → index.php
// Apache/Nginx rewrite rules direct everything here
```

**Benefits**:
- Centralized request handling
- Easy to add middleware (auth, logging, etc.)
- Consistent error handling

### 2. Template View Pattern

Separation of logic and presentation:

```php
// Logic
$data = get_blog_posts(10);

// Presentation
render_page('blog-list', ['posts' => $data]);
```

### 3. Helper Function Pattern

Global utility functions for common tasks:

```php
// Instead of classes/services
e($string);              // Escape HTML
render_partial('header'); // Render component
```

**Why functions instead of classes?**
- Simpler for small-medium projects
- Less boilerplate
- Easy to understand
- Sufficient for this use case

### 4. Configuration Over Convention

Explicit configuration instead of magic:

```php
// Explicit route definition
'blog/{slug}' => fn($slug) => render_blog_post($slug)

// vs implicit route discovery (not used)
// /blog/my-post → BlogController@show
```

## Extension Points

### 1. Adding New Routes

```php
// In /public/index.php
$routes = [
    // ... existing routes
    'portfolio' => fn() => render_page('portfolio', get_portfolio_data()),
];
```

### 2. Creating New Templates

```php
// /templates/pages/portfolio.php
<section class="py-16">
    <div class="max-w-7xl mx-auto">
        <h1>Portfolio</h1>
        <?php foreach ($projects as $project): ?>
            <?php render_partial('project-card', ['project' => $project]); ?>
        <?php endforeach; ?>
    </div>
</section>
```

### 3. Adding New Helper Functions

```php
// In /lib/functions.php
function get_portfolio_data() {
    $json = file_get_contents(__DIR__ . '/../content/pages/portfolio.json');
    return json_decode($json, true);
}
```

### 4. Custom Content Types

```php
// Create /content/portfolio/
// Add parser function
function get_portfolio_items() {
    // Similar to get_blog_posts()
}
```

### 5. Middleware/Hooks

Currently not implemented, but easy to add:

```php
// Before request
function before_request() {
    // Auth check
    // Logging
    // Rate limiting
}

// In index.php
before_request();
// ... route handling
```

## Performance Considerations

### Current Optimizations

1. **No Database Overhead**
   - Direct file reads (fast on modern SSD)
   - No connection pooling needed
   - No query optimization needed

2. **Lazy Loading**
   - Templates loaded only when needed
   - Blog posts parsed on demand
   - Images lazy-loaded in browser

3. **Minimal Dependencies**
   - One external library (Parsedown)
   - CDN assets (Tailwind, icons)
   - No Composer autoloading overhead

### Potential Optimizations

1. **File Caching**
```php
function get_blog_posts_cached($limit = null) {
    $cache_file = __DIR__ . '/../cache/blog-posts.json';
    $cache_time = 3600; // 1 hour

    if (file_exists($cache_file) &&
        (time() - filemtime($cache_file)) < $cache_time) {
        return json_decode(file_get_contents($cache_file), true);
    }

    $posts = get_blog_posts($limit);
    file_put_contents($cache_file, json_encode($posts));
    return $posts;
}
```

2. **OPcache** (PHP)
```php
// php.ini
opcache.enable=1
opcache.memory_consumption=128
opcache.max_accelerated_files=10000
```

3. **HTTP Caching**
```php
// Add headers for static assets
header('Cache-Control: public, max-age=31536000');
```

## Security Architecture

### Input Validation

```php
// CSRF tokens for forms
$token = generate_csrf_token();
verify_csrf_token($_POST['csrf_token']);

// Email validation
filter_var($email, FILTER_VALIDATE_EMAIL);

// Output escaping
echo e($user_input);
```

### Output Sanitization

```php
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// Used in all templates
<h1><?php echo e($title); ?></h1>
```

### File Security

- `config.php` outside web root
- Templates outside web root
- `.htaccess` protection (Apache)
- No file upload functionality (reduces attack surface)

### HTTPS Enforcement

```php
function enforce_https() {
    if ($is_production && !is_https()) {
        header('Location: https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
        exit;
    }
}
```

## Deployment Architecture

### Development
```
/xampp/htdocs/ai-cms/
└── public/  ← Document root (http://localhost/ai-cms/public)
```

### Production (Shared Hosting)
```
/public_html/  ← Document root
/ai-cms/       ← Application files
```

### Production (VPS)
```
/var/www/yoursite.com/
├── public/    ← Nginx/Apache document root
├── content/
├── templates/
└── lib/
```

### Environment Detection Flow

```
1. Check $_SERVER['HTTP_HOST']
2. Compare against PRODUCTION_HOSTS env var
3. Set $is_production flag
4. Apply environment-specific config
   - HTTPS enforcement
   - Debug mode
   - Error reporting
```

## Future Architecture Considerations

### Plugin System

```php
// Potential plugin architecture
$plugins = [
    'comments' => new CommentsPlugin(),
    'search' => new SearchPlugin(),
];

foreach ($plugins as $plugin) {
    $plugin->register();
}
```

### Event System

```php
// Event hooks
trigger_event('before_post_render', $post);
trigger_event('after_post_save', $post);
```

### API Endpoints

```php
// RESTful API for headless usage
'/api/posts' => fn() => json_response(get_blog_posts()),
'/api/posts/{slug}' => fn($slug) => json_response(get_post($slug)),
```

---

## Summary

AI-CMS architecture prioritizes:

✅ **Simplicity** - Easy to understand and modify
✅ **Performance** - No database, minimal overhead
✅ **Security** - Small attack surface, proper sanitization
✅ **Flexibility** - Easy to extend and customize
✅ **Portability** - Works anywhere PHP 8+ runs
✅ **AI-Friendly** - File-based, easy for AI to parse/modify

**Philosophy**: Start simple, add complexity only when needed.
