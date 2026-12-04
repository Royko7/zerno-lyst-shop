---
name: "Зерно & Лист — Specialty Coffee & Tea"
description: "Warm, editorial e-commerce design system for an independent Ukrainian specialty coffee roastery and tea shop."
---

## Overview

Зерно & Лист is an independent specialty coffee roastery and loose-leaf tea shop in Kyiv. The visual language is warm, modern, minimal, and editorial—reminiscent of printed roastery tasting cards and sunlit café counters. Generous whitespace, tactile cream surfaces, crisp photography, and restrained caramel and tea-green accents let the beans, leaves, and Ukrainian typography take center stage without visual noise, heavy gradients, or complex motion.

## Colors

The palette pairs a warm cream canvas (`#F7F1E8`) and crisp white product surfaces (`#FFFFFF`) with deep espresso brown typography (`#2B1D14`) and muted taupe secondary text (`#7A6A5D`). Caramel (`#B8692E`) serves as the primary interactive accent for buttons, links, active navigation indicators, and coffee category badges, while tea green (`#5C7A4A`) marks tea badges and confirmation states. Hairline warm borders (`#E6DCCF`) structure cards and dividers without heavy shadows.

```yaml
colors:
  background: "#F7F1E8"
  on-background: "#2B1D14"
  surface: "#FFFFFF"
  on-surface: "#2B1D14"
  on-surface-muted: "#7A6A5D"
  surface-container: "#F7F1E8"
  surface-dark: "#2B1D14"
  on-surface-dark: "#F7F1E8"
  primary: "#B8692E"
  on-primary: "#131313"
  primary-hover: "#924B11"
  secondary: "#5C7A4A"
  on-secondary: "#FFFFFF"
  error: "#C0392B"
  on-error: "#FFFFFF"
  outline: "#E6DCCF"
  outline-strong: "#7A6A5D"
```

## Typography

**Playfair Display** brings editorial warmth and craft to display titles, section headings, and brand wordmarks. **Inter** handles all navigation, product descriptions, metadata, prices, and buttons with clean Cyrillic legibility. Prices and weights use tabular numerals (`tabular-nums`) for tidy alignment across cards and tables.

```yaml
typography:
  display-lg:
    fontFamily: "Playfair Display"
    fontSize: 56px
    fontWeight: 700
    lineHeight: 64px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Playfair Display"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Playfair Display"
    fontSize: 36px
    fontWeight: 600
    lineHeight: 44px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Playfair Display"
    fontSize: 28px
    fontWeight: 600
    lineHeight: 34px
    letterSpacing: 0px
  headline-md:
    fontFamily: "Playfair Display"
    fontSize: 28px
    fontWeight: 600
    lineHeight: 36px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Inter"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-md:
    fontFamily: "Inter"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Inter"
    fontSize: 18px
    fontWeight: 400
    lineHeight: 28px
    letterSpacing: 0px
  body-md:
    fontFamily: "Inter"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-sm:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
```

## Layout & Spacing

The desktop layout targets a `1440px` viewport with a centered `1280px` content container (`80px` horizontal outer margins on `1440px`, collapsing to `24px` on tablet and `16px` on mobile). Sections and product grids use simple CSS Grid and Flexbox on an `8px` spacing scale so the markup is clean and easy to hand-code in plain HTML and CSS. Generous vertical section padding (`64px`–`80px`) separates editorial blocks without divider clutter.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  section-lg: 80px
  page-margin: 80px
```

## Elevation & Depth

Depth is conveyed primarily through surface contrast—white (`#FFFFFF`) cards resting on the warm cream (`#F7F1E8`) background—paired with subtle `1px` borders (`#E6DCCF`) and very soft, diffused ambient shadows (`0 4px 20px rgba(43, 29, 20, 0.05)`). No heavy drop shadows, no backdrop blur, and no heavy gradients are used.

## Shapes

Cards, category tiles, and editorial image frames use `12px` to `16px` rounded corners (`rounded-md` and `rounded-lg`) for a welcoming, tactile feel. Buttons use `12px` corners (`rounded-md`), while status and category badges use `9999px` pill corners (`rounded-full`).

```yaml
rounded:
  sm: 8px
  DEFAULT: 12px
  md: 12px
  lg: 16px
  full: 9999px
```

## Motion & Micro-interaction

Motion is understated and functional. Hover states on buttons, links, and product cards transition color or subtle elevation smoothly without layout shifts, carousels, or decorative looping animations. Respect `prefers-reduced-motion`.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 200ms
    delay: 0ms
    timingFunction: ease-out
```

## Voice & Content Strategy

All interface copy is written in natural, warm, concise Ukrainian.

- **Tone of voice:** Warm, knowledgeable, and grounded—like a friendly barista explaining a roast profile, never overly formal or salesy.
- **Capitalisation:** Sentence case for headings, navigation links, buttons, and badges.
- **Currency and units:** Ukrainian hryvnia formatted as `<amount> ₴` (e.g., `320 ₴`, `1000 ₴`); weights formatted as `250 г` with a space before the unit.
- **Action labels:** Clear, concise Ukrainian verbs and destinations (`До каталогу`, `Детальніше`, `В кошик`, `Дивитись`, `Весь каталог →`).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
