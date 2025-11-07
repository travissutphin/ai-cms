---
title: "Customizing AI-CMS: Make It Your Own"
date: "2025-03-10"
excerpt: "A comprehensive guide to customizing colors, layouts, and functionality in AI-CMS. No framework bloat, just clean PHP and CSS."
tags: ["Customization", "CSS", "PHP", "Templates"]
author: "AI-CMS Team"
readingTime: 8
image: "/assets/images/blogs/2025-03-10-customizing-your-site.png"
---

# Customizing AI-CMS

AI-CMS is designed to be easily customizable. Whether you want to change colors, modify layouts, or add new features, this guide will show you how.

## Understanding the Architecture

Before customizing, it's helpful to understand the structure:

```
/ai-cms
├── /public              # Web root
│   ├── /css            # Stylesheets
│   ├── /js             # JavaScript
│   └── index.php       # Router
├── /content            # Your content
│   ├── /blog           # Blog posts (markdown)
│   └── /pages          # Page data (JSON)
├── /templates          # PHP templates
│   ├── /layouts        # Page layouts
│   ├── /pages          # Page templates
│   └── /partials       # Reusable components
├── /lib                # Core functions
└── config.php          # Configuration
```

## Customizing Colors

### Theme Variables

All colors are defined in `/public/css/theme-variables.css`:

```css
:root {
    --color-primary-green: #2be256;
    --color-primary-blue: #3d608f;
    --color-dark: #1a1a1a;
    --color-light: #f8f9fa;
}
```

### Creating a Custom Color Scheme

Let's create a purple and orange theme:

```css
:root {
    --color-primary: #9b59b6;      /* Purple */
    --color-secondary: #e67e22;    /* Orange */
    --color-dark: #2c3e50;
    --color-light: #ecf0f1;
}

[data-theme="dark"] {
    --color-primary: #bb8fce;
    --color-secondary: #f39c12;
    --bg-primary: #1a1a1a;
    --text-primary: #ffffff;
}
```

### Gradient Customization

Update gradient classes in `/public/style.css`:

```css
.bg-gradient-custom {
    background: linear-gradient(
        135deg,
        var(--color-primary),
        var(--color-secondary)
    );
}
```

## Customizing Typography

### Fonts

AI-CMS uses system fonts by default. To add custom fonts:

```css
/* In theme-variables.css */
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');

:root {
    --font-sans: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    --font-mono: 'Fira Code', 'Courier New', monospace;
}

body {
    font-family: var(--font-sans);
}
```

### Text Sizes

Adjust default sizes:

```css
:root {
    --text-base: 1rem;
    --text-lg: 1.125rem;
    --text-xl: 1.25rem;
    --text-2xl: 1.5rem;
    --text-3xl: 1.875rem;
    --text-4xl: 2.25rem;
}
```

## Modifying Layouts

### Page Templates

Templates are in `/templates/pages/`. Here's how to customize the blog post layout:

**Original** (`/templates/pages/blog-post.php`):

```php
<article class="max-w-4xl mx-auto">
    <h1><?php echo e($title); ?></h1>
    <div class="content">
        <?php echo $html_content; ?>
    </div>
</article>
```

**Customized** (wider layout with sidebar):

```php
<div class="max-w-7xl mx-auto">
    <div class="flex gap-8">
        <!-- Main Content -->
        <article class="w-2/3">
            <h1><?php echo e($title); ?></h1>
            <div class="content">
                <?php echo $html_content; ?>
            </div>
        </article>

        <!-- Sidebar -->
        <aside class="w-1/3">
            <?php render_partial('sidebar'); ?>
        </aside>
    </div>
</div>
```

### Creating New Partials

Partials are reusable components in `/templates/partials/`.

Create `/templates/partials/sidebar.php`:

```php
<div class="bg-theme-card rounded-lg p-6">
    <h3 class="font-bold mb-4">Recent Posts</h3>
    <?php
    $recent = get_blog_posts(5);
    foreach ($recent as $post): ?>
        <div class="mb-3">
            <a href="<?php echo BASE_PATH; ?>/blog/<?php echo $post['slug']; ?>"
               class="text-sm hover:text-primary">
                <?php echo e($post['title']); ?>
            </a>
        </div>
    <?php endforeach; ?>
</div>
```

## Adding New Pages

### Step 1: Create Template

Create `/templates/pages/about.php`:

```php
<section class="py-16 px-4">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-4xl font-bold mb-8">About Us</h1>
        <div class="prose lg:prose-xl">
            <p>Your about content here...</p>
        </div>
    </div>
</section>
```

### Step 2: Add Route

In `/public/index.php`, add:

```php
$routes = [
    'home' => fn() => render_page('home', get_home_data()),
    'about' => fn() => render_page('about'),  // Add this line
    'blog' => fn() => render_page('blog-list'),
    // ... other routes
];
```

### Step 3: Add to Navigation

Update `/templates/partials/nav.php`:

```php
<a href="<?php echo BASE_PATH; ?>/about"
   class="nav-link">
    About
</a>
```

## Custom Functionality

### Adding a Newsletter Form

Create `/templates/partials/newsletter.php`:

```php
<form action="<?php echo BASE_PATH; ?>/newsletter/subscribe"
      method="POST"
      class="flex gap-2">
    <input type="email"
           name="email"
           placeholder="Enter your email"
           required
           class="flex-grow px-4 py-2 rounded-lg">
    <button type="submit"
            class="px-6 py-2 bg-primary text-white rounded-lg">
        Subscribe
    </button>
</form>
```

### Adding Search Functionality

In `/lib/functions.php`, add:

```php
function search_posts($query) {
    $posts = get_blog_posts(100);
    $results = [];

    foreach ($posts as $post) {
        $searchable = strtolower(
            $post['title'] . ' ' .
            $post['excerpt'] . ' ' .
            $post['content']
        );

        if (strpos($searchable, strtolower($query)) !== false) {
            $results[] = $post;
        }
    }

    return $results;
}
```

## Responsive Design Customization

### Mobile-First Approach

Tailwind CSS uses mobile-first breakpoints:

```html
<!-- Stack on mobile, row on desktop -->
<div class="flex flex-col md:flex-row gap-4">
    <div class="w-full md:w-1/2">Column 1</div>
    <div class="w-full md:w-1/2">Column 2</div>
</div>
```

### Custom Breakpoints

Modify Tailwind config in `/templates/layouts/base.php`:

```javascript
tailwind.config = {
    theme: {
        screens: {
            'sm': '640px',
            'md': '768px',
            'lg': '1024px',
            'xl': '1280px',
            '2xl': '1536px',
            // Add custom breakpoint
            'tablet': '900px',
        }
    }
}
```

## Dark Mode Customization

### Adjusting Dark Mode Colors

In `theme-variables.css`:

```css
[data-theme="dark"] {
    --bg-primary: #0d1117;        /* Darker background */
    --bg-secondary: #161b22;
    --text-primary: #c9d1d9;
    --text-secondary: #8b949e;
    --border-primary: #30363d;
}
```

### Adding Dark Mode to Custom Components

```css
/* Light mode */
.custom-card {
    background-color: var(--bg-primary);
    color: var(--text-primary);
    border: 1px solid var(--border-primary);
}

/* Dark mode automatically uses different CSS variables */
```

## Performance Optimization

### Lazy Loading Images

Images use lazy loading by default:

```html
<img src="<?php echo BASE_PATH; ?>/image.jpg"
     alt="Description"
     loading="lazy">
```

### Optimizing CSS

For production, minify custom CSS:

```bash
# Using cssnano
npx cssnano input.css output.min.css
```

## Best Practices

### 1. Use CSS Variables

Always define colors as variables for easy theme switching:

```css
/* Good */
.button {
    background: var(--color-primary);
}

/* Avoid */
.button {
    background: #2be256;
}
```

### 2. Keep Templates Simple

Separate logic from presentation:

```php
<!-- Good: Logic in function -->
<?php $posts = get_recent_posts(5); ?>

<!-- Avoid: Complex logic in template -->
<?php
$posts = [];
$files = scandir(__DIR__ . '/blog/');
// ... complex code ...
?>
```

### 3. Document Custom Changes

Add comments to explain customizations:

```css
/* Custom gradient for hero section
   Matches brand colors from style guide */
.hero-gradient {
    background: linear-gradient(135deg, #2be256, #3d608f);
}
```

## Troubleshooting

### Styles Not Applying?

1. Clear browser cache (Ctrl+Shift+R)
2. Check CSS file path in base.php
3. Verify CSS specificity
4. Inspect element in browser dev tools

### Template Not Showing?

1. Check file name matches route
2. Verify file exists in `/templates/pages/`
3. Check for PHP syntax errors: `php -l filename.php`

## Next Steps

Now that you understand customization:

1. Create your unique color scheme
2. Design custom page layouts
3. Add custom functionality
4. Optimize for your use case
5. Share your customizations!

**Need inspiration?** Check out our showcase gallery of customized AI-CMS sites.
