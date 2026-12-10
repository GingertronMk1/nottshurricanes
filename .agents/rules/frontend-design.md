---
trigger: model_decision
description: Apply when creating, editing, or reviewing public frontend Blade templates, CSS, or UI copy for the Nottinghamshire Hurricanes site.
---

# Nottinghamshire Hurricanes Frontend Design Rules

Follow the **Frontend Design Conventions** section in `README.md` for all public pages and components:

- **Palette:** Use the `@theme` tokens in `resources/css/app.css` (`hurricanes-purple` `#b05870` / `rgb(176 88 112)`, `hurricanes-purple-dark` `#8c3e54` / `rgb(140 62 84)`, `hurricanes-purple-light` `#cc7e93` / `rgb(204 126 147)`, `hurricanes-black` `#0c0c0e` / `rgb(12 12 14)`, `hurricanes-surface` `#16161a` / `rgb(22 22 26)`). Support both light and dark modes.
- **No LLM UI smells:**
    - No generic indigo/violet (`#6366f1` / `rgb(99 102 241)`, `#8b5cf6` / `rgb(139 92 246)`), diagonal gradients, aurora blobs, or glassmorphism blur.
    - No monospace eyebrows or tactical furniture (`01 // OVERVIEW`).
    - No pulsing dots (`animate-pulse`, `animate-ping`) or static status badges (`ACTIVE`, `LIVE`, `VERIFIED`).
    - No nested bordered rounded cards or identical 3-column rounded card grids; use full-bleed bands, whitespace, and divider rules (`divide-y`, `border-y`).
    - No emojis in headings, nav links, or buttons.
    - Keep copy plain-spoken and club-focused; avoid startup clichés and never leak implementation details into UI text.
- **Routes:** Preserve existing URLs and named routes; use `route(...)` with `wire:navigate` for internal links.
