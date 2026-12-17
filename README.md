# Guten Claude – block theme prototype

Generated from the Figma file **Guten Claude Options**. Requires WordPress 6.6+ (section styles from theme.json partials).

## Live QA

Open the latest `main` in WordPress Playground (fresh site each load, logged in as admin):

https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/Matt633/guten-claude/main/blueprint.json

It installs this theme straight from GitHub and creates three pages:

- **Sample WP Page** (front page) – the Figma sample with the four colour variations
- **Sample WP Page (Figma greys)** – `/neutral/`, for side-by-side comparison with Figma
- **All Text & Media variants** – `/all-variants/`, all eight Figma variants

Reload the link after each commit to see the change. Edits made inside Playground are not saved.

## Figma → WordPress mapping

| Figma | WordPress | Where |
|---|---|---|
| Variables `Color Brand DK` / `Font` (#042b68) | Palette `brand-dk` | `theme.json` |
| Color Variations (Purple, Blue/Green, Dark Blue, Blue/Blue) | **Color scheme** panel in the block sidebar when a Text & Media section is selected (two-tone swatches like the Figma component), backed by Group **section styles**: `section-purple`, `section-blue-green`, `section-dark-blue`, `section-blue-blue` (+ `section-neutral` = Figma greys) | `assets/js/color-scheme.js`, `functions.php`, `styles/sections/*.json`, decoration tokens in `assets/css/blocks.css` |
| `Base Font` (Inclusive Sans) | Font family `base`, loaded from Google Fonts (variable 300–700) | `theme.json`, `functions.php` |
| `Secondary Font` (Switzer) | Font family `secondary`, loaded from the Fontshare API (ITF licence asks for the API rather than self-hosting) | `theme.json`, `functions.php` |
| Text style `h2` 50/1.0 Medium | `elements.h2` + font size `h2` (fluid 34–50) | `theme.json` |
| Text style `p text` 20/1.4 | Root typography + font size `body` | `theme.json` |
| Text style `Kicker 14` (Bold, 10% tracking, uppercase) | Paragraph block style **Kicker** | `styles/blocks/kicker.json` |
| Text style `Button` / Button component (+ Outline) | `elements.button` + Button **Outline** variation | `theme.json` |
| Shape Component (D, Lemon, Quote, Teardrop) | Image block styles `shape-d`, `shape-lemon`, `shape-quote`, `shape-teardrop` | `functions.php`, `assets/css/blocks.css` |
| Text & Media Contained – decoration (HalfL Behind, Quarter Front, Quarter Behind, Dual HalfL Behind) | Columns block styles `deco-*` | `functions.php`, `assets/css/blocks.css` |
| `… Rev` variants | Same block style; put the image column first and everything mirrors automatically | `assets/css/blocks.css` (`:has()`) |
| 8 Text & Media variants + Sample WP Page | Patterns in category **Text & Media (Figma)**, all generated from one template | `inc/patterns.php` |

## Block structure of a section

```
Group (full width, .tm-section, section style = colour)
└─ Columns (align full, .tm-columns, block style = decoration)
   ├─ Column .tm-text  → Kicker · H2 · Paragraph · Buttons
   └─ Column .tm-media → Image (block style = shape)
```

Layout is a full-bleed split: the text column's outer edge sits on the 1300px content grid (text is 650px wide on desktop), while the media column fills the other half (`50% − 60px` gap) right to the browser edge and scales with the window. Reversed sections mirror this. Below 782px the columns stack and the image runs edge to edge.

Colour, decoration and shape are three independent block-style pickers, so editors can mix any colour with any layout and any shape.

## Notes

- The Figma decorative shapes and media are grey/black placeholders. The colour mapping per section style (strong = accent, soft = tint of the background, deep = darkened accent) is an interpretation – adjust the `--deco-*` tokens in `assets/css/blocks.css`.
- Placeholder images in `assets/images/` (SVG) stand in for the black shape fills.
- Decoration geometry is the exact Figma geometry, scaled to the section width (`--tm-u` = 1% of the section width).
- Fonts load from Google Fonts / Fontshare. For production, self-host Inclusive Sans (OFL) via theme.json `fontFace`; keep Switzer on the Fontshare API unless ITF grants self-hosting.
