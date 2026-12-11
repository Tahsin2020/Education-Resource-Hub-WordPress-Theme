# Education Resource Hub — WordPress Theme

<img width="1918" height="900" alt="image" src="https://github.com/user-attachments/assets/a3aad094-ddd0-44bb-934a-ac9805f75903" />



A custom WordPress theme developed to demonstrate my understanding of PHP, WordPress theme development, and MySQL. The project uses custom PHP templates, custom post types, and taxonomies to organize educational programs and news content. It also includes Gutenberg compatibility, responsive front-end styling, and accessibility-focused features.

> This project is not affiliated with or endorsed by UBC and does not use UBC's official branding.

## Features

- Custom PHP theme with WordPress template files.
- Custom `program` post type with archive and single templates.
- `program_area` taxonomy for organizing programs.
- Gutenberg / block editor compatibility via `show_in_rest` and theme support.
- Dynamic program and news cards powered by `WP_Query`.
- Responsive mobile navigation with an accessible expanded state.
- Skip link, semantic landmarks, keyboard focus styles, and reduced-motion support.
- Escaped output and WordPress APIs for URLs, titles, content, and asset loading.
- Custom editor color palette and registered navigation locations.

## Requirements

- WordPress 6.0+
- PHP 8.0+
- MySQL or MariaDB (provided by the WordPress installation).
- LocalWP, XAMPP, MAMP, or another local WordPress environment.

## Installation with LocalWP

1. Install [LocalWP](https://localwp.com/).
2. Create a new local WordPress site using a compatible PHP version.
3. Open the site's application folder.
4. Copy the `education-resource-hub` theme folder into `./wp-content/themes/`.
5. In WordPress Admin, navigate to **Appearance → Themes** and activate **Education Resource Hub**.
6. Open **Settings → Permalinks** and click **Save Changes** once to refresh rewrite rules.
7. Create a navigation menu and assign it to **Primary Navigation** under **Appearance → Menus** (or the navigation editor, depending on your WordPress setup).
8. Navigate to **Programs → Add New** to start creating program entries.

## Tutorial: Populating the Website

After activating the theme, follow these steps to populate the website:

1. Navigate to **Programs → Add New** and create a few program entries (e.g., Bachelor of Education, Educational Studies, Curriculum and Pedagogy).
2. Add a title, description, excerpt, and featured image to each program.
3. Assign programs to the appropriate `program_area` taxonomy categories, if applicable.
4. Navigate to **Posts → Add New** to create regular news posts.
5. Add featured images and excerpts to your posts so they can appear in the homepage News section.

Once content has been added, the homepage and Programs archive should populate dynamically.

## Project Structure

```text
education-resource-hub/
├── assets/
│   ├── css/main.css
│   └── js/main.js
├── template-parts/
│   └── content-program-card.php
├── archive-program.php
├── footer.php
├── front-page.php
├── functions.php
├── header.php
├── index.php
├── page.php
├── single-program.php
├── single.php
└── style.css
```

## How the WordPress Pieces Work

- `functions.php`: Registers theme support, navigation menus, stylesheets/scripts, the Program post type, and its taxonomy.
- `front-page.php`: Renders the homepage and queries the three most recent Program items and two recent Posts.
- `archive-program.php`: Displays all published Programs.
- `single-program.php`: Displays an individual Program using WordPress's template hierarchy.
- `template-parts/content-program-card.php`: Keeps repeated Program card markup reusable.
- `show_in_rest => true`: Exposes the Program post type and taxonomy through the WordPress REST API and enables compatibility with the block editor.

## Accessibility and Testing

The theme includes several accessibility-focused features:

- Skip navigation link.
- Semantic HTML landmarks.
- Keyboard-visible focus indicators.
- Accessible mobile navigation with an expanded state.
- Reduced-motion support.
- Responsive layouts for different screen sizes.

The following checks are recommended but have not necessarily been completed:

- Test keyboard-only navigation, including opening and closing the mobile menu.
- Verify visible focus indicators and skip-link functionality.
- Review heading hierarchy and meaningful link text.
- Test layouts at narrow mobile widths.
- Run accessibility audits using Lighthouse or axe DevTools.
- Check browser console errors, PHP debug logs, and WordPress Site Health.

Accessibility was considered throughout development, but the theme has not been formally audited or certified as WCAG-conformant.

## Suggested Future Improvements

1. Add a custom Gutenberg block (e.g., a Program Highlight block) using `block.json` and `@wordpress/scripts`.
2. Add automated PHP linting and WordPress Coding Standards checks.
3. Add Playwright tests for mobile navigation and the Programs archive.
4. Add screenshots of the running local website and a short architecture diagram to the README.
