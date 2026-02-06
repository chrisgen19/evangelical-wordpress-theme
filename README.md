# Evangelical WordPress Theme

A simple, clean WordPress theme.

## Features

- Responsive layout
- Primary navigation menu
- Sidebar with widget support
- Post thumbnails (featured images)
- Custom logo support
- Comments support
- 404 error page with search

## Template Files

- `index.php` - Main template
- `header.php` - Site header and navigation
- `footer.php` - Site footer
- `sidebar.php` - Widget sidebar
- `single.php` - Single post view
- `page.php` - Static page view
- `404.php` - Page not found
- `comments.php` - Comments display
- `functions.php` - Theme setup and configuration
- `style.css` - Theme styles

## Setup

1. Place this folder in `wp-content/themes/`
2. Go to **Appearance > Themes** in WP Admin
3. Activate the **Evangelical** theme
4. Set up your menu under **Appearance > Menus** (assign to "Primary Menu")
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
├── _variables.scss     Colors, fonts, breakpoints
├── _base.scss          Reset & base styles
├── _layout.scss        Site layout, container
├── _header.scss        Header & navigation
├── _content.scss       Posts, pages, pagination, 404
├── _sidebar.scss       Widget area
├── _footer.scss        Footer
├── _comments.scss      Comments area
└── _responsive.scss    Media queries
```

> **Note:** Do not edit `style.css` directly. Edit the `.scss` files in `sass/` and compile.

## Requirements

- WordPress 5.0 or higher
- PHP 7.4 or higher
- Node.js 18+ (for Sass compilation)

## License

GNU General Public License v2 or later
