---
name: "Paperclip PDF — Ivory Studio"
description: "A warm, tactile creamy-white and tangerine-orange design system for fast, single-purpose PDF web utilities."
---

## Overview

Paperclip PDF is a suite of single-purpose browser PDF tools—Merge, Extract, and Image to PDF—each hosted on its own clean subdomain. The interface feels like fine stationery on a sunlit desk: warm ivory paper surfaces, crisp charcoal ink for effortless legibility, and vibrant tangerine-orange highlights that mark active dropzones, selected pages, and primary outcomes. Built for students, freelancers, and everyday office tasks, the design stays calm, airy, and free of marketing clutter so users can drop files and export in seconds.

## Colors

The palette pairs warm **Ivory Cream** (`#FCF9F0`) paper surfaces with **Charcoal Ink** (`#1F1D1A`) for crisp contrast and **Tangerine Orange** (`#F97316` / `#FB923C`) for tactile highlights, active steps, and primary tool accents.

- **Surface & Containers:** Layered warm creams (`#FCF9F0` → `#FFFFFF` → `#F6F3EB` → `#F1EEE5`) separate the main workbench from secondary controls without heavy borders.
- **Primary Ink & Orange Accent:** Charcoal ink (`#1F1D1A`) anchors primary text and high-contrast action buttons, while tangerine orange (`#F97316`) and soft apricot (`#FFEDD5`) spotlight dropzones, selected page badges, and active tool states.
- **Semantic Status:** Error states use deep crimson (`#BA1A1A`) on soft blush (`#FFDAD6`); neutral warm stone (`#7C766E`) handles secondary metadata and hairline dividers (`#CDC5BC`).

```yaml
colors:
  primary: "#1F1D1A"
  on-primary: "#FFFFFF"
  primary-container: "#32302D"
  on-primary-container: "#F6F0EA"
  secondary: "#9A3412"
  on-secondary: "#FFFFFF"
  secondary-container: "#FB923C"
  on-secondary-container: "#1F1D1A"
  accent: "#F97316"
  on-accent: "#1F1D1A"
  accent-soft: "#FFEDD5"
  on-accent-soft: "#431407"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
  error-container: "#FFDAD6"
  on-error-container: "#93000A"
  background: "#FCF9F0"
  on-background: "#1C1C17"
  surface: "#FCF9F0"
  surface-dim: "#DCDAD1"
  surface-bright: "#FCF9F0"
  surface-container-lowest: "#FFFFFF"
  surface-container-low: "#F6F3EB"
  surface-container: "#F1EEE5"
  surface-container-high: "#EBE8DF"
  surface-container-highest: "#E5E2DA"
  on-surface: "#1C1C17"
  on-surface-variant: "#4A463F"
  outline: "#7C766E"
  outline-variant: "#CDC5BC"
```

## Typography

A three-family pairing balances approachable character with utility precision:

- **Space Grotesk** handles display titles and section headings with geometric warmth and tight tracking.
- **Public Sans** powers body copy, buttons, and form labels for clean readability at every size.
- **Space Mono** renders file sizes, page counts, and page-range expressions with tabular alignment.

```yaml
typography:
  display-lg:
    fontFamily: "Space Grotesk"
    fontSize: 40px
    fontWeight: 700
    lineHeight: 46px
    letterSpacing: -0.75px
  display-lg-mobile:
    fontFamily: "Space Grotesk"
    fontSize: 30px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.5px
  headline-lg:
    fontFamily: "Space Grotesk"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: -0.4px
  headline-md:
    fontFamily: "Space Grotesk"
    fontSize: 22px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: -0.2px
  title-md:
    fontFamily: "Space Grotesk"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: -0.1px
  body-lg:
    fontFamily: "Public Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-md:
    fontFamily: "Public Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Public Sans"
    fontSize: 15px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0px
  label-md:
    fontFamily: "Public Sans"
    fontSize: 13px
    fontWeight: 600
    lineHeight: 18px
    letterSpacing: 0.1px
  label-sm:
    fontFamily: "Public Sans"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0.15px
  mono-md:
    fontFamily: "Space Mono"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 18px
    letterSpacing: 0px
  mono-sm:
    fontFamily: "Space Mono"
    fontSize: 12px
    fontWeight: 400
    lineHeight: 16px
    letterSpacing: 0px
```

## Layout & Spacing

Desktop workspaces sit inside a centered `1120px` max-width container with generous `32px` page margins and an airy top-to-bottom rhythm: compact subdomain header, horizontal 3-step strip (`Upload → Arrange → Export`), and the full-width tool workbench below. All spacing follows an `8px` base grid (with a `4px` micro-step). On mobile viewports (`< 768px`), multi-column split workbenches stack vertically with `16px` page margins.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 48px
  page-margin: 32px
```

## Elevation & Depth

Depth comes from warm tonal layering and soft, diffused ambient shadows rather than heavy drop shadows or harsh dark borders. The main paper workbench sits on `surface-container-lowest` (`#FFFFFF`) over the `surface` (`#FCF9F0`) canvas, framed by a subtle `1px` `outline-variant` (`#CDC5BC`) border and a gentle warm shadow (`0 12px 32px -12px rgba(31, 29, 26, 0.08)`). Interactive file cards and page thumbnails lift slightly on hover.

## Shapes

A **Rounded Friendly** geometry softens utility tasks: `24px` (`xl`) for the main dropzone and outer workbench, `14px` (`lg`) for file rows and page cards, `10px` (`md`) for buttons and inputs, and `9999px` (`full`) for step pills and status badges.

```yaml
rounded:
  sm: 6px
  DEFAULT: 10px
  md: 10px
  lg: 14px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Interactions feel immediate and tactile. Button presses, drag-handle hovers, and page-selection toggles respond within `120ms`; file cards entering or reordering ease smoothly over `220ms`. Nothing loops or bounces purely for decoration, and `prefers-reduced-motion` disables transitions.

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Tone:** Calm, direct, and reassuring—never salesy or technical. Speak plainly ("Drop PDFs here to combine them" rather than "Revolutionize your document workflow").
- **Capitalisation:** Sentence case for headings, step labels, and buttons ("Merge 3 PDFs", "Extract selected pages", "Convert to PDF").
- **Terminology:** Use "PDF", "pages", "images", and "download" consistently.
- **Action labels:** Verb + outcome (`Merge 3 PDFs`, `Extract 4 pages`, `Download PDF`).
- **Numbers & units:** Monospace `tabular-nums` for file sizes (`2.4 MB`, `840 KB`) and page counts (`12 pages`, `pp. 1–4, 7`).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Chip** → `@components/chip.html` — `chip-action`, `chip-input`, `chip-with-icon`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
