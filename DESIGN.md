# Design System: Pizza Hut Web Ordering (Runway Dark Direction)

Derived from `VoltAgent/awesome-design-md` (`runwayml/DESIGN.md`) and adapted for Pizza Hut Restaurant & Delivery (dark mode only).

Dial: ENERGY 2 / RHYTHM 2 / MOTION 1

## 1. Visual Theme & Atmosphere

Dark editorial interface modeled after Runway's cinematic dark theme: near-black canvas (`#000000`), elevated charcoal surfaces (`#1a1a1a`), minimal hairline borders (`#27272a` for containers, `#71717a` for interactive control borders meeting 3:1 non-text contrast), zero drop shadows, and zero background gradients. Food photography carries the visual color and warmth; UI chrome stays quiet and sharp.

Dark mode only (no light mode toggle), per explicit project direction.

## 2. Color Palette & Verified WCAG AA Contrast

- **Canvas (`--bg-canvas`)**: `#000000` (Runway Black)
- **Layered Dark (`--bg-subtle`)**: `#0a0a0a` (header, sidebar, alternating sections)
- **Card Surface (`--bg-surface`)**: `#1a1a1a` (Dark Surface for cards, modals, tables)
- **Elevated Hover (`--bg-hover`)**: `#222226`
- **Container Border (`--border-subtle`)**: `#27272a`
- **Interactive Border (`--border-control`)**: `#71717a` (3.60:1 on `#1a1a1a`, passes WCAG 1.4.11)
- **Primary Ink (`--text-primary`)**: `#ffffff` (21.00:1 on `#000000`, 17.40:1 on `#1a1a1a`)
- **Secondary Ink (`--text-secondary`)**: `#a7a7a7` (8.73:1 on `#000000`, 7.23:1 on `#1a1a1a`)
- **Cool Slate (`--text-slate`)**: `#9ba1ae` (6.72:1 on `#1a1a1a`, adapted from Runway `#767d88` to guarantee >= 4.5:1 AA on dark surfaces)
- **Brand Accent (`--accent-brand`)**: `#c62828` fill with `#ffffff` text (5.62:1 AA PASS), `#fb4a36` highlight on `#000000` (6.13:1 AA PASS) — used sparingly on brand wordmark, primary checkout/order actions, and active navigation indicator.
- **Primary Solid CTA**: `#ffffff` background with `#000000` text (21.00:1 AA PASS), matching Runway high-contrast monochrome CTA.
- **Semantic Status Colors (on `#1a1a1a`, always paired with text label)**:
  - Completed / Available / Successful: `#4ade80` (9.99:1)
  - Pending / Processing: `#fbbf24` (10.43:1)
  - On the way: `#60a5fa` (6.85:1)
  - Cancelled / Unavailable / Rejected: `#f87171` (6.29:1)

## 3. Typography

- **Single Typeface**: `DM Sans`, fallback `-apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif` (recommended close substitute in `runwayml/DESIGN.md` for `abcNormal`; chosen to preserve Runway's single-geometric-grotesque discipline without falling back to AI default stacks).
- **Scale (fluid via `clamp()` for mobile responsiveness)**:
  - Display / Hero H1: `clamp(2.25rem, 5vw, 3.25rem)`, weight 400, line-height `1.04`, tracking `-0.03em`
  - Section H2: `clamp(1.75rem, 3.2vw, 2.5rem)`, weight 400, line-height `1.08`, tracking `-0.025em`
  - Card Title H3: `1.25rem`, weight 500, line-height `1.2`
  - Body: `1rem`, weight 400, line-height `1.45`, tracking `-0.01em`
  - Micro / Section Labels: `0.75rem`, weight 500, uppercase, tracking `0.06em`

## 4. Component & Layout Rules

- **Zero drop shadows** (`box-shadow: none`) across all components.
- **Sharp geometric radii**: `4px` buttons & inputs, `8px` cards & product photos, `12px` modals & alerts. Never pill-shaped buttons or inputs.
- **Min touch target**: `44px` height on all interactive buttons, nav links, inputs, and table action controls.
- **Keyboard & Focus**: Visible `2px solid #ffffff` with `2px` offset on `:focus-visible`; `cursor: pointer` on all enabled interactive controls, `cursor: not-allowed` on disabled controls.
- **Motion (MOTION 1)**: Subtle hover color/border transitions only (`150ms ease`), disabled under `prefers-reduced-motion: reduce`.
- **Responsive Reflow**: 3 explicit states (mobile <640px single-column + labeled Menu drawer, tablet 640-1024px 2-column grid, desktop >1024px full editorial grid up to `1440px` max-width).
