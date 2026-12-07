# CaseConverta – Case Converter

A fast, SEO-friendly text case converter for WordPress, with an Elementor widget and a shortcode. It powers [caseconverta.com](https://caseconverta.com).

Type or paste text once and get it in 12 formats, each with a one-click copy button. Everything runs in the visitor's browser: the text is never sent to a server.

**Try it online: [caseconverta.com](https://caseconverta.com)**

## Formats

UPPERCASE · lowercase · Title Case · Sentence case · camelCase · PascalCase · snake_case · kebab-case · CONSTANT_CASE · dot.case · aLtErNaTiNg · iNVERSE

## Features

- **Elementor widget** "Case Converter", with content and style settings (texts, heading levels, colors, typography, columns, text size).
- **Shortcode** `[caseconverta]` for Gutenberg, the classic editor or Elementor's Shortcode widget.
- **Hide tools per page**, on three levels: site-wide (Settings › CaseConverta), per page (a box in the page editor) and per widget or shortcode.
- **SEO**: server-rendered HTML that search engines can read (each format with a short explanation), configurable heading levels, `WebApplication` JSON-LD, and assets loaded only on pages that use the converter.
- **Accessible**: labelled text area, named buttons, keyboard-friendly preview dialog.
- **Mobile**: text areas grow with the text when only one tool is shown, and a compact counter bar.
- **Works with smooth-scroll scripts** (Lenis, Locomotive…): the text area and the preview dialog stay scrollable.
- No jQuery, no external library.

## Requirements

- WordPress 5.8 or later
- PHP 7.4 or later
- Elementor (optional: only needed for the widget)

## Installation

1. Download the latest release as a `.zip`.
2. In WordPress: **Plugins › Add New › Upload Plugin**, choose the zip, then **Install** and **Activate**.
3. Go to **Settings › CaseConverta** to choose which tools are enabled site-wide.
4. In Elementor, add the **Case Converter** widget, or use `[caseconverta]` anywhere else.

## Shortcode examples

```
[caseconverta]
[caseconverta hide="alternating,inverse"]
[caseconverta show="uppercase,lowercase,title"]
[caseconverta title="Case Converter" title_tag="h1" align="center"]
[caseconverta header="no" stats="no" schema="no"]
```

Tool IDs: `uppercase`, `lowercase`, `title`, `sentence`, `camel`, `pascal`, `snake`, `kebab`, `constant`, `dot`, `alternating`, `inverse`.

The full list of attributes, the developer filters and the changelog are in [readme.txt](readme.txt).

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).
