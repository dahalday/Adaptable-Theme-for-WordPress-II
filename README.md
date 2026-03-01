# CME Classic WordPress Theme

A WordPress theme built to mirror the **Moodle Classic** color scheme and top-navigation layout used at [sunshinelearner.com](https://sunshinelearner.com/).

## Color Scheme (from Moodle Classic)

| Token      | Value     | Usage                              |
|------------|-----------|------------------------------------|
| `--primary` | `#0f6cbf` | Links, active nav, buttons, accents |
| `--dark`    | `#343a40` | Footer background, dark text       |
| `--light`   | `#f8f9fa` | Page background, sidebar tints     |
| `--secondary`| `#ced4da`| Borders, dividers                  |
| Navbar bg  | `#ffffff`  | White top bar (matches Moodle)     |

## Files

```
cme-classic/
├── style.css         ← Theme header + all styles
├── functions.php     ← Enqueue, menus, widgets, nav walker
├── header.php        ← Navbar + page-header card + breadcrumb
├── footer.php        ← Footer widgets + copyright bar
├── index.php         ← Blog / archive loop (cards)
├── single.php        ← Single post
├── page.php          ← Static page
├── front-page.php    ← Optional front-page override
└── js/
    └── navigation.js ← Mobile hamburger + sub-menu toggle
```

## Installation

1. Zip the `cme-classic/` folder.
2. Go to **WordPress Admin → Appearance → Themes → Add New → Upload Theme**.
3. Upload the zip and activate.
4. Go to **Appearance → Menus** and assign your menu to the **Primary Menu** location.
5. Optionally add widgets to **Main Sidebar** and the three **Footer Widget Areas**.

## Customization

All design tokens live at the top of `style.css` in the `:root {}` block — change any color there and it cascades everywhere.
