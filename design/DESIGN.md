---
name: "Sucky Maritime University Portal"
description: "Modern, clean academic and maritime operations design system with warm cream surfaces, maritime terracotta-orange primary, and deep sea-green accents."
---

# Sucky Maritime University — Design System

## Overview

The **Sucky Maritime University** web portal design system balances academic prestige with operational clarity for maritime education, seafarer training, and training-vessel scheduling. Built for prospective students, cadets, faculty, and university administrators, it pairs a warm, sun-bleached cream canvas with authoritative maritime terracotta-orange and deep sea-green accents.

The visual direction is **Corporate / Modern with Editorial Restraint**: generous whitespace, crisp card surfaces, clear typographic hierarchy, and zero visual clutter.

## Colors

The palette preserves the university's exact brand colors while providing accessible surface tiers and semantic status roles:

- **Primary (`#C2500F`):** Maritime terracotta-orange used for primary calls to action, active navigation indicators, and key institutional highlights.
- **Secondary (`#1F6F54`):** Deep sea-green accent used for maritime training programs, vessel readiness statuses, and secondary actions.
- **Surface (`#FFF8F2`):** Very light warm cream canvas that reduces glare and gives the portal an inviting, editorial feel, paired with crisp `#FFFFFF` elevated cards (`surface-container`) and `#F6F0EA` subtle bands (`surface-container-low`).
- **On-Surface (`#1F2933`):** Deep maritime slate-charcoal for primary body text and headings.

```yaml
colors:
  primary: "#C2500F"
  on-primary: "#FFFFFF"
  primary-container: "#FFDBCD"
  on-primary-container: "#581E00"
  secondary: "#1F6F54"
  on-secondary: "#FFFFFF"
  secondary-container: "#D1F7E5"
  on-secondary-container: "#003827"
  surface: "#FFF8F2"
  on-surface: "#1F2933"
  on-surface-variant: "#4A4642"
  surface-container-low: "#F6F0EA"
  surface-container: "#FFFFFF"
  surface-container-high: "#E8E1DC"
  outline: "#8C857E"
  outline-variant: "#E2D9D0"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
  error-container: "#FFDAD6"
  on-error-container: "#410002"
  warning: "#9A5B00"
  on-warning: "#FFFFFF"
  warning-container: "#FFE8C2"
  on-warning-container: "#3B2000"
  success: "#1F6F54"
  on-success: "#FFFFFF"
  success-container: "#D1F7E5"
  on-success-container: "#003827"
  info: "#004882"
  on-info: "#FFFFFF"
  info-container: "#D3E3FF"
  on-info-container: "#001C39"
```

## Typography

A three-font pairing balances academic heritage with modern portal legibility:
- **Crimson Pro** (`headline`) brings editorial authority to page titles, hero headlines, and section headers.
- **PT Sans** (`body`) provides crisp, open-counter legibility for navigation, cards, forms, and long-form articles down to 360px viewports.
- **Spline Sans Mono** (`mono`) formats vessel IMO numbers, voyage codes, timestamps, and tabular schedule data.

```yaml
typography:
  display-lg:
    fontFamily: "Crimson Pro"
    fontSize: 48px
    fontWeight: 700
    lineHeight: 56px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Crimson Pro"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Crimson Pro"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 42px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Crimson Pro"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: 0px
  headline-md:
    fontFamily: "Crimson Pro"
    fontSize: 28px
    fontWeight: 600
    lineHeight: 34px
    letterSpacing: 0px
  headline-sm:
    fontFamily: "Crimson Pro"
    fontSize: 22px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-lg:
    fontFamily: "PT Sans"
    fontSize: 20px
    fontWeight: 700
    lineHeight: 28px
    letterSpacing: 0px
  title-md:
    fontFamily: "PT Sans"
    fontSize: 16px
    fontWeight: 700
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "PT Sans"
    fontSize: 18px
    fontWeight: 400
    lineHeight: 28px
    letterSpacing: 0px
  body-md:
    fontFamily: "PT Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-sm:
    fontFamily: "PT Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  label-lg:
    fontFamily: "PT Sans"
    fontSize: 14px
    fontWeight: 700
    lineHeight: 20px
    letterSpacing: 0.25px
  label-sm:
    fontFamily: "PT Sans"
    fontSize: 12px
    fontWeight: 700
    lineHeight: 16px
    letterSpacing: 0.5px
  mono-md:
    fontFamily: "Spline Sans Mono"
    fontSize: 14px
    fontWeight: 500
    lineHeight: 20px
    letterSpacing: 0px
  mono-sm:
    fontFamily: "Spline Sans Mono"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0px
```

## Layout & Spacing

The portal uses a **Fixed-Max-Width Grid** (`max-w-7xl` / 1280px) on desktop with a 12-column grid and `24px` gutters, collapsing gracefully to 1-column fluid stacks down to `360px` mobile viewports. All spacing follows an 8px base rhythm (`4px` half-step for compact controls).

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 48px
  page-margin: 24px
```

## Elevation & Depth

Hierarchy relies on **tonal surface layering** (`surface` `#FFF8F2` base, `surface-container-low` `#F6F0EA` alternating bands, and `surface-container` `#FFFFFF` cards) paired with subtle `1px` `outline-variant` borders. Featured cards and floating controls may apply a **light frosted glass effect** (`bg-surface-container/85` + `backdrop-blur-md`) blended with subtle warm terracotta (`primary-container/15–20`) or sea-green (`secondary-container/15–20`) gradients over soft tinted section backdrops, preserving high text contrast and calm readability. Interactive cards use soft, low-opacity ambient shadows on hover rather than heavy drop shadows.

## Shapes

Clean, approachable maritime geometry: `8px` default corner radius for buttons and inputs, `12px` for cards, `16px` for feature panels and modals, and `9999px` pill badges for vessel statuses and category tags.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Motion is crisp and purposeful. Button hovers, tab switches, and card elevation transitions resolve in `150ms` using `ease-out`. Drawers and hero slides transition over `300ms` with smooth deceleration. Only `transform`, `opacity`, and color properties are animated.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 300ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 200ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Tone:** Authoritative, welcoming, and clear—reflecting an internationally accredited maritime university.
- **Language:** All UI text, navigation, labels, dates, and sample data are written in **English**.
- **Capitalisation:** Title Case for navigation, headings, and primary buttons; Sentence case for body copy, descriptions, and table cells.
- **Action Labels:** Verb-first, outcome-oriented labels (`Explore Programs`, `Register for Course`, `Publish Article`, `Export Schedule`).
- **Numbers & Dates:** Use `tabular-nums` for all dates, vessel capacities, and metrics (e.g., `Jan 14, 2027`, `IMO 9421805`, `120 Cadets`).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
