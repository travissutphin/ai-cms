# Contributing to AI-CMS

Thank you for your interest in contributing to AI-CMS! This document provides guidelines and instructions for contributing.

## Code of Conduct

By participating in this project, you agree to abide by our [Code of Conduct](CODE_OF_CONDUCT.md). Please read it before contributing.

## How Can I Contribute?

### 🐛 Reporting Bugs

Before creating bug reports, please check existing issues. When creating a bug report, include:

- **Clear title** and description
- **Steps to reproduce** the behavior
- **Expected behavior**
- **Actual behavior**
- **Environment** (PHP version, OS, web server)
- **Screenshots** (if applicable)
- **Error messages** (full stack trace)

**Template**:
```markdown
## Bug Description
[Clear description]

## Steps to Reproduce
1. Go to '...'
2. Click on '....'
3. See error

## Expected Behavior
[What should happen]

## Actual Behavior
[What actually happens]

## Environment
- PHP Version: 8.2
- OS: Ubuntu 22.04
- Web Server: Nginx 1.18
```

### 💡 Suggesting Enhancements

Enhancement suggestions are welcome! Please include:

- **Use case**: Why is this enhancement needed?
- **Proposed solution**: How should it work?
- **Alternatives**: Other approaches you've considered
- **Additional context**: Mockups, examples, etc.

### 📝 Pull Requests

1. **Fork** the repository
2. **Create a branch** (`git checkout -b feature/amazing-feature`)
3. **Make changes** following our coding standards
4. **Test** your changes thoroughly
5. **Commit** with clear messages (`git commit -m 'Add amazing feature'`)
6. **Push** to your branch (`git push origin feature/amazing-feature`)
7. **Open a Pull Request**

## Development Setup

### Prerequisites
- PHP 8.0+
- Git
- Text editor (VS Code, PhpStorm, etc.)

### Setup Steps

```bash
# Fork and clone
git clone https://github.com/your-username/ai-cms.git
cd ai-cms

# Copy config
cp config.example.php config.php

# Start development server
cd public && php -S localhost:8080

# Visit http://localhost:8080
```

### Project Structure

```
/ai-cms
├── /public          # Web root
├── /content         # Content files
├── /templates       # PHP templates
├── /lib             # Core functions
├── /docs            # Documentation
└── /tests           # Tests (when available)
```

## Coding Standards

### PHP Code Style

Follow **PSR-12** coding standards:

```php
<?php

// Class names: PascalCase
class BlogPost
{
    // Properties: camelCase
    private string $postTitle;

    // Methods: camelCase
    public function getTitle(): string
    {
        return $this->postTitle;
    }

    // Constants: UPPER_CASE
    public const MAX_POSTS = 100;
}

// Functions: snake_case (for compatibility with existing code)
function get_blog_posts($limit = null)
{
    // Function body
}
```

### Code Formatting

```php
// ✅ Good
if ($condition) {
    do_something();
} else {
    do_something_else();
}

// ✅ Good (arrays)
$array = [
    'key1' => 'value1',
    'key2' => 'value2',
];

// ✅ Good (function calls)
$result = some_function(
    $param1,
    $param2,
    $param3
);
```

### HTML/PHP Templates

```php
<!-- ✅ Good: Clear separation -->
<?php
$posts = get_blog_posts(10);
?>

<div class="posts">
    <?php foreach ($posts as $post): ?>
        <article>
            <h2><?php echo e($post['title']); ?></h2>
        </article>
    <?php endforeach; ?>
</div>

<!-- ❌ Bad: Mixed logic -->
<div>
    <?php
    $posts = get_blog_posts(10);
    foreach ($posts as $post) {
        echo '<article><h2>' . $post['title'] . '</h2></article>';
    }
    ?>
</div>
```

### JavaScript

```javascript
// Use modern ES6+
const posts = await fetchPosts();

// Clear function names
function initThemeSwitcher() {
    // Implementation
}

// Proper error handling
try {
    loadData();
} catch (error) {
    console.error('Failed to load:', error);
}
```

### CSS

```css
/* Follow existing naming conventions */
.blog-post-card { }
.theme-toggle { }

/* Use CSS variables for theme values */
.custom-element {
    background-color: var(--bg-primary);
    color: var(--text-primary);
}
```

## Testing

### Manual Testing Checklist

Before submitting a PR, test:

- [ ] PHP syntax: `php -l your-file.php`
- [ ] All pages load without errors
- [ ] Mobile responsive design
- [ ] Dark/light theme switching
- [ ] Forms submit correctly
- [ ] Links work with BASE_PATH
- [ ] No console errors (browser dev tools)
- [ ] Cross-browser (Chrome, Firefox, Safari)

### Future: Automated Testing

We plan to add:
- PHPUnit tests
- Browser automation (Selenium/Playwright)
- CI/CD pipeline

## Commit Message Guidelines

### Format

```
<type>(<scope>): <subject>

<body>

<footer>
```

### Types

- `feat`: New feature
- `fix`: Bug fix
- `docs`: Documentation changes
- `style`: Code style changes (formatting)
- `refactor`: Code refactoring
- `perf`: Performance improvements
- `test`: Adding/updating tests
- `chore`: Maintenance tasks

### Examples

```
feat(blog): add reading time calculation

Automatically calculate and display reading time for blog posts
based on word count. Uses 200 words per minute as baseline.

Closes #42
```

```
fix(contact): validate email before sending

Added email validation to prevent invalid submissions.
Returns user-friendly error message.

Fixes #38
```

## Documentation

### When to Update Docs

Update documentation when:
- Adding new features
- Changing existing functionality
- Adding configuration options
- Changing API/function signatures

### Documentation Files

- `README.md` - Overview and quick start
- `docs/ARCHITECTURE.md` - System design
- `SECURITY.md` - Security policies
- `CONTRIBUTING.md` - This file
- `CHANGELOG.md` - Version history

### Documentation Style

- Use clear, simple language
- Include code examples
- Add screenshots when helpful
- Keep it up-to-date

## Review Process

### What We Look For

1. **Code Quality**
   - Follows coding standards
   - Well-organized and readable
   - Proper error handling

2. **Functionality**
   - Works as expected
   - Doesn't break existing features
   - Handles edge cases

3. **Testing**
   - Manually tested
   - Test cases provided (if applicable)

4. **Documentation**
   - Code comments (where needed)
   - Updated relevant docs
   - Clear commit messages

### Review Timeline

- **Initial review**: Within 7 days
- **Follow-up**: Within 3 days of updates
- **Merge**: After approval + passing tests

## Questions?

- **GitHub Discussions**: For questions and ideas
- **GitHub Issues**: For bugs and feature requests
- **Email**: dev@ai-cms.dev

## Recognition

Contributors will be:
- Listed in README acknowledgments
- Credited in release notes
- Added to CONTRIBUTORS.md (if substantial contribution)

## License

By contributing, you agree that your contributions will be licensed under the MIT License.

---

**Thank you for contributing to AI-CMS!** 🎉
