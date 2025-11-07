# Branding Guide for AI-CMS

## Required Logo Files

Before launching your AI-CMS site, you'll need to create the following logo files:

### Primary Logos

1. **`/public/assets/images/logo-light.png`**
   - Logo for light theme (dark text/design)
   - Recommended size: 400x103px (or maintain similar aspect ratio)
   - Format: PNG with transparent background
   - Used in: Header navigation (light mode)

2. **`/public/assets/images/logo-dark.png`**
   - Logo for dark theme (light text/design)
   - Recommended size: 400x103px (or maintain similar aspect ratio)
   - Format: PNG with transparent background
   - Used in: Header navigation (dark mode), team page

### Favicon Set

Located in `/public/favicon_io/`:

3. **`apple-touch-icon.png`** - 180x180px
4. **`favicon-32x32.png`** - 32x32px
5. **`favicon-16x16.png`** - 16x16px
6. **`favicon.ico`** - Standard .ico format
7. **`site.webmanifest`** - Web app manifest file

### Social Media & Open Graph

8. **`/public/assets/images/og-default.png`**
   - Open Graph image for social media sharing
   - Recommended size: 1200x630px
   - Used when sharing links on Twitter, LinkedIn, Facebook, etc.

### Blog Post Images

For each blog post, create a featured image:

- **Location**: `/public/assets/images/blogs/YYYY-MM-DD-slug.png`
- **Size**: 1200x630px (16:9 aspect ratio)
- **Display sizes**:
  - Mobile: 256px height
  - Desktop: 384px height
- **Format**: PNG preferred

### Team Page (Optional)

If using the team page, add member photos to:

- **Location**: `/public/assets/images/team/[name].png`
- **Size**: Square (recommended 400x400px)
- **Format**: PNG

The AI team member avatars are already included:
- Codey.png
- Flow.png
- Sentinel.png
- Aesthetica.png
- Bran.png
- Verity.png

## Quick Logo Creation Tips

### Using Design Tools

- **Canva**: Free tier includes logo templates
- **Figma**: Professional design tool with templates
- **Adobe Express**: Quick logo maker
- **GIMP**: Free Photoshop alternative

### Using AI

You can use AI image generators to create placeholder logos:

```
Prompt: "Create a minimalist logo for AI-CMS,
a developer-focused content management system.
Simple, modern, tech-focused. Transparent background."
```

Recommended AI tools:
- DALL-E 3
- Midjourney
- Stable Diffusion
- Adobe Firefly

### Text-Based Logos

For a quick start, create simple text-based logos:

```html
<!-- In header.php, replace <img> with: -->
<div class="text-2xl font-bold">
    <?php echo SITE_NAME; ?>
</div>
```

## Current Status

The following placeholder references exist in the code:

- Header uses: `logo-light.png` and `logo-dark.png`
- Config example: `og-default.png`
- Projects page: `logo-dark.png`
- Team page: `logo-dark.png`

**Action required**: Create these files before deploying to production.

## Temporary Solution

Until you create custom logos, you can:

1. Use text-only navigation (edit `/templates/partials/header.php`)
2. Use a simple SVG logo
3. Generate AI placeholders
4. Commission a designer on Fiverr/Upwork

## Color Scheme

Current default colors (can be customized in `/public/css/theme-variables.css`):

- **Primary Green**: #2be256
- **Primary Blue**: #3d608f
- **Dark**: #1a1a1a
- **Light**: #f8f9fa

Your logo should work well with this color scheme or you should update the colors to match your branding.

## Testing Your Logos

After adding logos, test them:

1. Check light/dark mode switching
2. Verify responsive sizing (mobile/desktop)
3. Test social media preview (use https://www.opengraph.xyz/)
4. Ensure transparent backgrounds work properly

## Need Help?

- Check our [Customization Guide](CUSTOMIZATION.md) for more details
- Join our community discussions
- Hire a designer for professional branding

---

**Remember**: Logos are important for brand identity, but they're not required to start using AI-CMS. You can launch with text-based branding and add logos later!
