# Evangelical WordPress Theme

A warm, intellectual WordPress theme designed for faith and culture content. Built with Crimson Pro + Inter typography, a sage green and parchment color palette, and a scripture-focused aesthetic.

## Features

- Dedicated homepage layout with hero post, trending sidebar, card grid, scripture quote, deep dives, and newsletter section
- Sticky navigation bar with animated mobile hamburger menu
- Responsive design (900px and 600px breakpoints)
- 3 configurable menu locations (Primary, Footer Explore, Footer About)
- Post thumbnails (featured images)
- Reading time estimates on posts
- Google Fonts (Crimson Pro, Inter)
- Sidebar with widget support
- Comments support
- 404 error page with search

## Template Files

- `front-page.php` - Homepage layout (hero, cards, scripture, deep dives, newsletter)
- `index.php` - Blog post listing
- `single.php` - Single post view with category tag and reading time
- `page.php` - Static page view
- `header.php` - Sticky navbar with logo, menu, and action buttons
- `footer.php` - 3-column footer (brand, explore, about)
- `sidebar.php` - Widget sidebar
- `404.php` - Page not found
- `comments.php` - Comments display
- `functions.php` - Theme setup, fonts, menus, scripts, reading time helper

## Setup

1. Place this folder in `wp-content/themes/`
2. Go to **Appearance > Themes** in WP Admin
3. Activate the **Evangelical** theme
4. Set up your menus under **Appearance > Menus**:
   - **Primary Menu** - Main navigation in the header
   - **Footer Explore** - Links in the footer "Explore" column
   - **Footer About** - Links in the footer "About" column
5. Add widgets under **Appearance > Widgets**

## Development

This theme uses Sass (SCSS) for styling.

### Prerequisites

- Node.js (v18+)

### Install dependencies

```bash
npm install
```

### Build CSS

```bash
npm run sass:build
```

### Watch for changes (auto-compile)

```bash
npm run sass:watch
```

### SCSS Structure

```
sass/
├── style.scss          Main entry file (WP theme header + imports)
├── _variables.scss     Design tokens (palette, fonts, shadows, breakpoints)
├── _base.scss          Reset & base styles (Crimson Pro body, parchment bg)
├── _layout.scss        Container, section spacing, utility classes (tags, meta)
├── _header.scss        Sticky navbar, logo, nav links, donate button, hamburger
├── _content.scss       Hero, card grid, scripture, deep dives, posts, pagination
├── _sidebar.scss       Widget area
├── _footer.scss        3-column footer grid
├── _comments.scss      Comments area
├── _newsletter.scss    Newsletter section with email form
└── _responsive.scss    Mobile menu, grid collapses (900px / 600px)
```

> **Note:** Do not edit `style.css` directly. Edit the `.scss` files in `sass/` and compile.

## Requirements

- WordPress 5.0 or higher
- PHP 7.4 or higher
- Node.js 18+ (for Sass compilation)

## License

GNU General Public License v2 or later
